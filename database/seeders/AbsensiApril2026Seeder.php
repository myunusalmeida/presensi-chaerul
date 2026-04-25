<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Pengaturan;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AbsensiApril2026Seeder extends Seeder
{
    // Tanggal libur khusus yang di-skip (selain Sabtu & Minggu)
    private const HARI_LIBUR = [
        '2026-04-03', // Libur
    ];

    // Rentang tanggal yang di-seed
    private const TANGGAL_MULAI = '2026-04-01';
    private const TANGGAL_AKHIR = '2026-04-07';

    public function run(): void
    {
        $pengaturan     = Pengaturan::first();
        $jamMasukBatas  = $pengaturan?->jam_masuk  ?? '07:00:00';
        $jamPulangBatas = $pengaturan?->jam_pulang ?? '13:00:00';

        // Hapus data absensi di rentang ini agar tidak duplikat
        DB::table('absensi')
            ->whereBetween('tanggal', [self::TANGGAL_MULAI, self::TANGGAL_AKHIR])
            ->delete();

        $allKelas = Kelas::with('siswa')->get();

        if ($allKelas->isEmpty()) {
            $this->command->warn('Tidak ada kelas ditemukan.');
            return;
        }

        $batch     = [];
        $batchSize = 500;

        $current = Carbon::parse(self::TANGGAL_MULAI);
        $endDate = Carbon::parse(self::TANGGAL_AKHIR);

        while ($current->lessThanOrEqualTo($endDate)) {
            $tanggal = $current->format('Y-m-d');

            // Skip akhir pekan
            if ($current->isWeekend()) {
                $current->addDay();
                continue;
            }

            // Skip hari libur khusus
            if (in_array($tanggal, self::HARI_LIBUR)) {
                $this->command->line("  Skip hari libur: {$tanggal}");
                $current->addDay();
                continue;
            }

            $this->command->line("  Membuat absensi: {$tanggal}");
            $counter = 0;

            foreach ($allKelas as $kelas) {
                foreach ($kelas->siswa as $siswa) {
                    [$status, $jamMasuk, $jamPulang, $keterangan, $createdAt, $updatedAt] =
                        $this->randomAbsensi($tanggal, $jamMasukBatas, $jamPulangBatas, $counter);

                    $batch[] = [
                        'kelas_id'   => $kelas->id,
                        'siswa_id'   => $siswa->id,
                        'tanggal'    => $tanggal,
                        'jam_masuk'  => $jamMasuk,
                        'jam_pulang' => $jamPulang,
                        'status'     => $status,
                        'keterangan' => $keterangan,
                        'created_at' => $createdAt,
                        'updated_at' => $updatedAt,
                    ];

                    $counter++;

                    if (count($batch) >= $batchSize) {
                        DB::table('absensi')->insert($batch);
                        $batch = [];
                    }
                }
            }

            $current->addDay();
        }

        if (!empty($batch)) {
            DB::table('absensi')->insert($batch);
        }

        $total = DB::table('absensi')
            ->whereBetween('tanggal', [self::TANGGAL_MULAI, self::TANGGAL_AKHIR])
            ->count();

        $this->command->info("Selesai! {$total} record absensi April 2026 berhasil dibuat.");
    }

    private function randomAbsensi(
        string $tanggal,
        string $jamMasukBatas,
        string $jamPulangBatas,
        int $counter
    ): array {
        $rand            = rand(1, 100);
        $scanMasukStart  = Carbon::createFromTimeString('06:45:00');
        $scanPulangStart = Carbon::createFromTimeString($jamPulangBatas);
        $nowStr          = $tanggal . ' ' . $jamMasukBatas;

        // 83% hadir
        if ($rand <= 83) {
            $menitMasuk = $counter % 50;
            $jamMasuk   = $scanMasukStart->copy()->addMinutes($menitMasuk);
            $keterangan = $jamMasuk->format('H:i:s') > $jamMasukBatas ? 'Terlambat' : 'Tepat Waktu';
            $createdAt  = $tanggal . ' ' . $jamMasuk->format('H:i:s');

            $menitPulang = $counter % 35;
            $jamPulang   = $scanPulangStart->copy()->addMinutes($menitPulang)->format('H:i:s');
            $updatedAt   = $tanggal . ' ' . $jamPulang;

            return ['Hadir', $jamMasuk->format('H:i:s'), $jamPulang, $keterangan, $createdAt, $updatedAt];
        }

        // 7% izin
        if ($rand <= 90) {
            $ket = collect(['Acara keluarga', 'Urusan pribadi', 'Kegiatan lomba', 'Izin pulang lebih awal'])->random();
            return ['Izin', null, null, $ket, $nowStr, $nowStr];
        }

        // 7% sakit
        if ($rand <= 97) {
            $ket = collect(['Demam', 'Flu', 'Sakit perut', 'Sakit kepala', 'Kontrol ke dokter'])->random();
            return ['Sakit', null, null, $ket, $nowStr, $nowStr];
        }

        // 3% alfa
        return ['Alfa', null, null, null, $nowStr, $nowStr];
    }
}
