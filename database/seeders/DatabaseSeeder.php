<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin
        User::create([
            'name'     => 'Admin Sekolah',
            'email'    => 'admin@smp.sch.id',
            'role'     => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        // 2. Pengaturan sekolah
        Pengaturan::create([
            'nama_sekolah'   => 'SMP Negeri 1 Contoh',
            'alamat'         => 'Jl. Raya Pendidikan No. 1, Jakarta',
            'jam_masuk'      => '07:00:00',
            'jam_pulang'     => '13:00:00',
            'kepala_sekolah' => 'Dr. H. Suharto, M.Pd.',
        ]);

        // 3. Tahun ajaran: 2024/2025 (Ganjil & Genap) + 2025/2026 (Ganjil & Genap)
        $this->call(TahunAjaranSeeder::class);

        // 4. Hari libur nasional 2024–2026
        $this->call(HariLiburSeeder::class);

        // 5. Guru & wali kelas (9 guru, 1 per kelas)
        $this->call(GuruSeeder::class);

        // 6. Kelas: 7A-9C × 2 tahun ajaran = 18 kelas (1 kelas per tahun, bukan per semester)
        $this->call(KelasSeeder::class);

        // 7. Siswa: 17 per kelas × 18 kelas = 306 siswa
        $this->call(SiswaSeeder::class);

        // 8. Absensi: semua hari kerja di 4 semester
        $this->call(AbsensiSeeder::class);
    }
}
