<?php

namespace Database\Seeders;

use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;

class TahunAjaranSeeder extends Seeder
{
    public function run(): void
    {
        TahunAjaran::insert([
            [
                'tahun_ajaran'    => '2024/2025',
                'semester'        => 'Ganjil',
                'tanggal_mulai'   => '2024-07-15',
                'tanggal_selesai' => '2024-12-20',
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'tahun_ajaran'    => '2024/2025',
                'semester'        => 'Genap',
                'tanggal_mulai'   => '2025-01-06',
                'tanggal_selesai' => '2025-06-20',
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'tahun_ajaran'    => '2025/2026',
                'semester'        => 'Ganjil',
                'tanggal_mulai'   => '2025-07-14',
                'tanggal_selesai' => '2025-12-19',
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'tahun_ajaran'    => '2025/2026',
                'semester'        => 'Genap',
                'tanggal_mulai'   => '2026-01-05',
                'tanggal_selesai' => '2026-03-13',
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
        ]);
    }
}
