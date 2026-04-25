<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Models\WaliKelas;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $namaKelas    = ['7A', '7B', '7C', '8A', '8B', '8C', '9A', '9B', '9C'];
        $waliKelasIds = WaliKelas::orderBy('id')->pluck('id')->toArray();

        // Satu kelas berlaku selama satu tahun ajaran (bukan per semester).
        // Gunakan semester Ganjil sebagai anchor per tahun ajaran.
        $anchors = TahunAjaran::orderBy('tanggal_mulai')
            ->get()
            ->groupBy('tahun_ajaran')                                           // grup: "2024/2025", "2025/2026"
            ->map(fn($sems) => $sems->firstWhere('semester', 'Ganjil') ?? $sems->first());

        $rows = [];
        foreach ($anchors as $ta) {
            foreach ($namaKelas as $idx => $nama) {
                $rows[] = [
                    'nama_kelas'      => $nama,
                    'tahun_ajaran_id' => $ta->id,
                    'wali_kelas_id'   => $waliKelasIds[$idx],
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ];
            }
        }

        Kelas::insert($rows);
    }
}
