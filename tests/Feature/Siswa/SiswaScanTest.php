<?php

namespace Tests\Feature\Siswa;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Pengaturan;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\WaliKelas;
use App\Services\QrTokenService;
use App\Services\WhatsappService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiswaScanTest extends TestCase
{
    use RefreshDatabase;

    private Siswa $siswa;
    private Pengaturan $pengaturan;

    protected function setUp(): void
    {
        parent::setUp();

        $tahunAjaran = TahunAjaran::create([
            'tahun_ajaran'    => '2025/2026',
            'semester'        => 'Ganjil',
            'tanggal_mulai'   => '2025-07-15',
            'tanggal_selesai' => '2025-12-20',
        ]);

        $user = User::create([
            'name'     => 'Wali Kelas',
            'email'    => 'wali@smp.sch.id',
            'role'     => 'guru',
            'password' => bcrypt('secret'),
        ]);

        $waliKelas = WaliKelas::create([
            'user_id'       => $user->id,
            'nip'           => '1234567890',
            'nama'          => 'Bu Guru',
            'jenis_kelamin' => 'Perempuan',
            'tempat_lahir'  => 'Jakarta',
            'tanggal_lahir' => '1985-01-01',
            'alamat'        => 'Jl. Guru No. 1',
        ]);

        $kelas = Kelas::create([
            'nama_kelas'      => '7A',
            'tahun_ajaran_id' => $tahunAjaran->id,
            'wali_kelas_id'   => $waliKelas->id,
        ]);

        $this->siswa = Siswa::create([
            'nis'            => '20250001',
            'nama'           => 'Budi Santoso',
            'kelas_id'       => $kelas->id,
            'tempat_lahir'   => 'Bandung',
            'tanggal_lahir'  => '2012-05-10',
            'jenis_kelamin'  => 'Laki-laki',
            'alamat'         => 'Jl. Siswa No. 1',
            'nama_orang_tua' => 'Pak Budi',
            'no_hp'          => '081234567890',
        ]);

        $this->pengaturan = Pengaturan::create([
            'nama_sekolah'   => 'SMP Test',
            'alamat'         => 'Jl. Test',
            'jam_masuk'      => '07:00:00',
            'jam_pulang'     => '13:00:00',
            'kepala_sekolah' => 'Kepala Test',
        ]);

        $this->mock(WhatsappService::class, function ($mock) {
            $mock->shouldReceive('send')->andReturn(null);
        });
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function actingAsSiswa(): static
    {
        return $this->actingAs($this->siswa, 'siswa');
    }

    private function mockValidToken(): void
    {
        $this->mock(QrTokenService::class, function ($mock) {
            $mock->shouldReceive('isValid')->andReturn(true);
        });
    }

    private function mockInvalidToken(): void
    {
        $this->mock(QrTokenService::class, function ($mock) {
            $mock->shouldReceive('isValid')->andReturn(false);
        });
    }

    // ── Token tidak valid ─────────────────────────────────────────────────────

    public function test_token_tidak_valid_mengembalikan_error(): void
    {
        $this->mockInvalidToken();

        $response = $this->actingAsSiswa()
            ->postJson(route('siswa.scan.process'), ['token' => 'salah123']);

        $response->assertOk()
            ->assertJson(['status' => 'error', 'message' => 'QR code tidak valid atau sudah kedaluwarsa.']);
    }

    // ── Token tidak ada (validasi Form Request) ───────────────────────────────

    public function test_request_tanpa_token_mengembalikan_validation_error(): void
    {
        $this->mockValidToken();

        $response = $this->actingAsSiswa()
            ->postJson(route('siswa.scan.process'), []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('token');
    }

    // ── Absen masuk tepat waktu ───────────────────────────────────────────────

    public function test_absen_masuk_tepat_waktu(): void
    {
        Carbon::setTestNow('2026-04-25 06:55:00'); // sebelum jam_masuk 07:00
        $this->mockValidToken();

        $response = $this->actingAsSiswa()
            ->postJson(route('siswa.scan.process'), ['token' => 'abc123']);

        $response->assertOk()
            ->assertJson(['status' => 'success', 'message' => 'tepat waktu', 'nama' => 'Budi Santoso']);

        $this->assertDatabaseHas('absensi', [
            'siswa_id'   => $this->siswa->id,
            'status'     => 'Hadir',
            'keterangan' => 'Tepat Waktu',
        ]);
    }

    // ── Absen masuk terlambat ─────────────────────────────────────────────────

    public function test_absen_masuk_terlambat(): void
    {
        Carbon::setTestNow('2026-04-25 08:15:00'); // setelah jam_masuk 07:00
        $this->mockValidToken();

        $response = $this->actingAsSiswa()
            ->postJson(route('siswa.scan.process'), ['token' => 'abc123']);

        $response->assertOk()
            ->assertJson(['status' => 'success', 'message' => 'terlambat']);

        $this->assertDatabaseHas('absensi', [
            'siswa_id'   => $this->siswa->id,
            'status'     => 'Hadir',
            'keterangan' => 'Terlambat',
        ]);
    }

    // ── Sudah absen masuk, belum jam pulang ───────────────────────────────────

    public function test_sudah_absen_masuk_sebelum_jam_pulang_mengembalikan_error(): void
    {
        Carbon::setTestNow('2026-04-25 07:05:00');
        $this->mockValidToken();

        Absensi::create([
            'kelas_id'   => $this->siswa->kelas_id,
            'siswa_id'   => $this->siswa->id,
            'tanggal'    => '2026-04-25',
            'jam_masuk'  => '07:05:00',
            'status'     => 'Hadir',
            'keterangan' => 'Tepat Waktu',
        ]);

        $response = $this->actingAsSiswa()
            ->postJson(route('siswa.scan.process'), ['token' => 'abc123']);

        $response->assertOk()
            ->assertJson(['status' => 'error', 'message' => 'sudah absen']);
    }

    // ── Absen pulang ──────────────────────────────────────────────────────────

    public function test_absen_pulang_berhasil(): void
    {
        Carbon::setTestNow('2026-04-25 13:30:00'); // setelah jam_pulang 13:00
        $this->mockValidToken();

        $absensi = Absensi::create([
            'kelas_id'   => $this->siswa->kelas_id,
            'siswa_id'   => $this->siswa->id,
            'tanggal'    => '2026-04-25',
            'jam_masuk'  => '06:55:00',
            'status'     => 'Hadir',
            'keterangan' => 'Tepat Waktu',
        ]);

        $response = $this->actingAsSiswa()
            ->postJson(route('siswa.scan.process'), ['token' => 'abc123']);

        $response->assertOk()
            ->assertJson(['status' => 'success', 'message' => 'pulang', 'nama' => 'Budi Santoso']);

        $this->assertDatabaseHas('absensi', [
            'id'         => $absensi->id,
            'jam_pulang' => '13:30:00',
        ]);
    }

    // ── Sudah absen pulang ────────────────────────────────────────────────────

    public function test_sudah_absen_pulang_mengembalikan_info(): void
    {
        Carbon::setTestNow('2026-04-25 14:00:00');
        $this->mockValidToken();

        Absensi::create([
            'kelas_id'   => $this->siswa->kelas_id,
            'siswa_id'   => $this->siswa->id,
            'tanggal'    => '2026-04-25',
            'jam_masuk'  => '06:55:00',
            'jam_pulang' => '13:05:00',
            'status'     => 'Hadir',
            'keterangan' => 'Tepat Waktu',
        ]);

        $response = $this->actingAsSiswa()
            ->postJson(route('siswa.scan.process'), ['token' => 'abc123']);

        $response->assertOk()
            ->assertJson(['status' => 'info', 'message' => 'sudah absen pulang']);
    }

    // ── Pengaturan belum dikonfigurasi ────────────────────────────────────────

    public function test_tanpa_pengaturan_mengembalikan_error(): void
    {
        $this->pengaturan->delete();
        $this->mockValidToken();

        $response = $this->actingAsSiswa()
            ->postJson(route('siswa.scan.process'), ['token' => 'abc123']);

        $response->assertOk()
            ->assertJson(['status' => 'error', 'message' => 'Pengaturan sekolah belum dikonfigurasi.']);
    }
}
