<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Pengaturan;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AbsensiHariIniSeeder extends Seeder
{
    public function run(): void
    {
        $today      = today()->format('Y-m-d');
        $pengaturan = Pengaturan::first();

        $jamMasukBatas  = $pengaturan?->jam_masuk  ?? '07:00:00';
        $jamPulangBatas = $pengaturan?->jam_pulang ?? '13:00:00';

        // Hapus absensi hari ini agar tidak duplikat
        DB::table('absensi')->whereDate('tanggal', $today)->delete();

        $allKelas = Kelas::with('siswa')->get();

        if ($allKelas->isEmpty()) {
            $this->command->warn('Tidak ada kelas ditemukan. Jalankan KelasSeeder & SiswaSeeder terlebih dahulu.');
            return;
        }

        $batch   = [];
        $counter = 0;

        // Simulasi scan masuk bertahap dari 06:45 s.d. 07:30
        // Pulang: ~60% siswa sudah pulang (scan dari 13:00 s.d. 13:30)
        $scanMasukStart  = Carbon::createFromTimeString('06:45:00');
        $scanPulangStart = Carbon::createFromTimeString($jamPulangBatas);

        foreach ($allKelas as $kelas) {
            foreach ($kelas->siswa as $siswa) {
                $rand = rand(1, 100);

                // 85% hadir, 7% izin, 5% sakit, 3% alfa
                if ($rand <= 85) {
                    $menitMasuk  = $counter * 1; // setiap siswa selisih ~1 menit
                    $jamMasuk    = $scanMasukStart->copy()->addMinutes($menitMasuk % 50);
                    $keterangan  = $jamMasuk->format('H:i:s') > $jamMasukBatas ? 'Terlambat' : 'Tepat Waktu';

                    // 60% dari yang hadir sudah pulang
                    $sudahPulang = rand(1, 100) <= 60;
                    $jamPulang   = null;
                    $updatedAt   = $jamMasuk->toDateTimeString();

                    if ($sudahPulang) {
                        $menitPulang = $counter * 1;
                        $jamPulang   = $scanPulangStart->copy()->addMinutes($menitPulang % 35)->format('H:i:s');
                        $updatedAt   = today()->format('Y-m-d') . ' ' . $jamPulang;
                    }

                    $batch[] = [
                        'kelas_id'   => $kelas->id,
                        'siswa_id'   => $siswa->id,
                        'tanggal'    => $today,
                        'jam_masuk'  => $jamMasuk->format('H:i:s'),
                        'jam_pulang' => $jamPulang,
                        'status'     => 'Hadir',
                        'keterangan' => $keterangan,
                        'created_at' => $jamMasuk->toDateTimeString(),
                        'updated_at' => $updatedAt,
                    ];
                } elseif ($rand <= 92) {
                    $ket     = collect(['Acara keluarga', 'Urusan pribadi', 'Kegiatan lomba'])->random();
                    $batch[] = [
                        'kelas_id'   => $kelas->id,
                        'siswa_id'   => $siswa->id,
                        'tanggal'    => $today,
                        'jam_masuk'  => null,
                        'jam_pulang' => null,
                        'status'     => 'Izin',
                        'keterangan' => $ket,
                        'created_at' => now()->toDateTimeString(),
                        'updated_at' => now()->toDateTimeString(),
                    ];
                } elseif ($rand <= 97) {
                    $ket     = collect(['Demam', 'Flu', 'Sakit perut', 'Sakit kepala'])->random();
                    $batch[] = [
                        'kelas_id'   => $kelas->id,
                        'siswa_id'   => $siswa->id,
                        'tanggal'    => $today,
                        'jam_masuk'  => null,
                        'jam_pulang' => null,
                        'status'     => 'Sakit',
                        'keterangan' => $ket,
                        'created_at' => now()->toDateTimeString(),
                        'updated_at' => now()->toDateTimeString(),
                    ];
                } else {
                    $batch[] = [
                        'kelas_id'   => $kelas->id,
                        'siswa_id'   => $siswa->id,
                        'tanggal'    => $today,
                        'jam_masuk'  => null,
                        'jam_pulang' => null,
                        'status'     => 'Alfa',
                        'keterangan' => null,
                        'created_at' => now()->toDateTimeString(),
                        'updated_at' => now()->toDateTimeString(),
                    ];
                }

                $counter++;

                if (count($batch) >= 500) {
                    DB::table('absensi')->insert($batch);
                    $batch = [];
                }
            }
        }

        if (!empty($batch)) {
            DB::table('absensi')->insert($batch);
        }

        $total = DB::table('absensi')->whereDate('tanggal', $today)->count();
        $this->command->info("Selesai! {$total} record absensi hari ini ({$today}) berhasil dibuat.");
    }
}
