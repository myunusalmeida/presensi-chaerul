<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\TahunAjaran;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AbsensiSeeder extends Seeder
{
    private const JAM_MASUK  = '07:00:00';
    private const JAM_PULANG = '13:00:00';

    public function run(): void
    {
        // Kelompokkan semua semester per tahun ajaran (school year)
        $taByYear = TahunAjaran::orderBy('tanggal_mulai')
            ->get()
            ->groupBy('tahun_ajaran'); // ["2024/2025" => [Ganjil, Genap], ...]

        // Semua kelas beserta siswa dan tahun ajarannya
        $allKelas = Kelas::with(['siswa', 'tahunAjaran'])->orderBy('id')->get();

        $batch     = [];
        $batchSize = 500;
        $nowStr    = now()->toDateTimeString();

        foreach ($allKelas as $kelas) {
            $siswaIds = $kelas->siswa->pluck('id')->toArray();

            if (empty($siswaIds)) {
                continue;
            }

            // Ambil semua semester untuk tahun ajaran kelas ini
            $schoolYear = $kelas->tahunAjaran->tahun_ajaran;
            $semesters  = $taByYear[$schoolYear] ?? collect();

            foreach ($semesters as $semester) {
                $current = Carbon::parse($semester->tanggal_mulai);
                $endDate = Carbon::parse($semester->tanggal_selesai);

                while ($current->lessThanOrEqualTo($endDate)) {
                    if ($current->isWeekend()) {
                        $current->addDay();
                        continue;
                    }

                    $tanggal = $current->format('Y-m-d');

                    foreach ($siswaIds as $siswaId) {
                        [$status, $jamMasuk, $jamPulang, $keterangan] = $this->randomAbsensi();

                        $batch[] = [
                            'kelas_id'   => $kelas->id,
                            'siswa_id'   => $siswaId,
                            'tanggal'    => $tanggal,
                            'jam_masuk'  => $jamMasuk,
                            'jam_pulang' => $jamPulang,
                            'status'     => $status,
                            'keterangan' => $keterangan,
                            'created_at' => $nowStr,
                            'updated_at' => $nowStr,
                        ];

                        if (count($batch) >= $batchSize) {
                            DB::table('absensi')->insert($batch);
                            $batch = [];
                        }
                    }

                    $current->addDay();
                }
            }
        }

        if (!empty($batch)) {
            DB::table('absensi')->insert($batch);
        }

        $total = DB::table('absensi')->count();
        $this->command->info("Selesai! Total {$total} record absensi berhasil dibuat.");
    }

    private function randomAbsensi(): array
    {
        $rand = rand(1, 100);

        if ($rand <= 80) {
            [$jamMasuk, $keterangan] = $this->acakJamMasuk();
            return ['Hadir', $jamMasuk, $this->acakJamPulang(), $keterangan];
        }

        if ($rand <= 87) {
            $ket = collect(['Acara keluarga', 'Urusan pribadi', 'Kegiatan lomba', 'Izin pulang lebih awal'])->random();
            return ['Izin', null, null, $ket];
        }

        if ($rand <= 95) {
            $ket = collect(['Demam', 'Flu', 'Sakit perut', 'Sakit kepala', 'Kontrol ke dokter'])->random();
            return ['Sakit', null, null, $ket];
        }

        return ['Alfa', null, null, null];
    }

    private function acakJamMasuk(): array
    {
        $selisih = rand(-15, 30);
        $jam     = Carbon::createFromTimeString(self::JAM_MASUK)->addMinutes($selisih);
        $ket     = $jam->gt(Carbon::createFromTimeString(self::JAM_MASUK)) ? 'Terlambat' : 'Tepat Waktu';
        return [$jam->format('H:i:s'), $ket];
    }

    private function acakJamPulang(): string
    {
        return Carbon::createFromTimeString(self::JAM_PULANG)->addMinutes(rand(-10, 15))->format('H:i:s');
    }
}
