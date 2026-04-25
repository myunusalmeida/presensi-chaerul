<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WaliKelas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        // 9 guru — masing-masing menjadi wali kelas satu kelas
        $gurus = [
            // Wali kelas 7A, 7B, 7C
            ['name' => 'Budi Santoso',   'email' => 'budi.santoso@smp.sch.id',   'nip' => '197801012005011001', 'jenis_kelamin' => 'Laki-laki',  'tempat_lahir' => 'Jakarta',    'tanggal_lahir' => '1978-01-01', 'alamat' => 'Jl. Mawar No. 1, Jakarta'],
            ['name' => 'Siti Rahayu',    'email' => 'siti.rahayu@smp.sch.id',    'nip' => '198203152008012002', 'jenis_kelamin' => 'Perempuan',  'tempat_lahir' => 'Surabaya',   'tanggal_lahir' => '1982-03-15', 'alamat' => 'Jl. Melati No. 5, Surabaya'],
            ['name' => 'Ahmad Fauzi',    'email' => 'ahmad.fauzi@smp.sch.id',    'nip' => '198507222010011003', 'jenis_kelamin' => 'Laki-laki',  'tempat_lahir' => 'Bandung',    'tanggal_lahir' => '1985-07-22', 'alamat' => 'Jl. Anggrek No. 12, Bandung'],
            // Wali kelas 8A, 8B, 8C
            ['name' => 'Dewi Kusuma',    'email' => 'dewi.kusuma@smp.sch.id',    'nip' => '198011102006012004', 'jenis_kelamin' => 'Perempuan',  'tempat_lahir' => 'Yogyakarta', 'tanggal_lahir' => '1980-11-10', 'alamat' => 'Jl. Dahlia No. 8, Yogyakarta'],
            ['name' => 'Hendra Wijaya',  'email' => 'hendra.wijaya@smp.sch.id',  'nip' => '197905302004011005', 'jenis_kelamin' => 'Laki-laki',  'tempat_lahir' => 'Semarang',   'tanggal_lahir' => '1979-05-30', 'alamat' => 'Jl. Kenanga No. 3, Semarang'],
            ['name' => 'Rina Pertiwi',   'email' => 'rina.pertiwi@smp.sch.id',   'nip' => '198312252009012006', 'jenis_kelamin' => 'Perempuan',  'tempat_lahir' => 'Malang',     'tanggal_lahir' => '1983-12-25', 'alamat' => 'Jl. Cempaka No. 7, Malang'],
            // Wali kelas 9A, 9B, 9C
            ['name' => 'Joko Susilo',    'email' => 'joko.susilo@smp.sch.id',    'nip' => '197602182003011007', 'jenis_kelamin' => 'Laki-laki',  'tempat_lahir' => 'Solo',       'tanggal_lahir' => '1976-02-18', 'alamat' => 'Jl. Flamboyan No. 15, Solo'],
            ['name' => 'Yuni Astuti',    'email' => 'yuni.astuti@smp.sch.id',    'nip' => '198609012011012008', 'jenis_kelamin' => 'Perempuan',  'tempat_lahir' => 'Medan',      'tanggal_lahir' => '1986-09-01', 'alamat' => 'Jl. Bougenville No. 20, Medan'],
            ['name' => 'Fahmi Hidayat',  'email' => 'fahmi.hidayat@smp.sch.id',  'nip' => '198804142012011009', 'jenis_kelamin' => 'Laki-laki',  'tempat_lahir' => 'Makassar',   'tanggal_lahir' => '1988-04-14', 'alamat' => 'Jl. Teratai No. 9, Makassar'],
        ];

        foreach ($gurus as $data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'role'     => 'guru',
                'password' => Hash::make('guru123'),
            ]);

            WaliKelas::create([
                'user_id'       => $user->id,
                'nip'           => $data['nip'],
                'nama'          => $data['name'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'tempat_lahir'  => $data['tempat_lahir'],
                'tanggal_lahir' => $data['tanggal_lahir'],
                'alamat'        => $data['alamat'],
            ]);
        }
    }
}
