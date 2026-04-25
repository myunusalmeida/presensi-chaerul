<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    private array $namaLaki = [
        'Rizky Ramadhan',    'Fajar Nugroho',      'Dimas Pratama',      'Arif Hidayat',       'Bagas Saputra',
        'Gilang Permana',    'Hanif Maulana',       'Irfan Setiawan',     'Kevin Wijaya',        'Lutfi Kurniawan',
        'Muhammad Fiqri',    'Nanda Putra',          'Oka Prayoga',        'Panji Santoso',       'Rafi Firmansyah',
        'Satria Wibowo',     'Teguh Prasetyo',      'Umar Hakim',         'Vino Purnama',        'Wahyu Susanto',
        'Yusuf Akbar',       'Zaky Fauzan',         'Andre Sutrisno',     'Bima Aditya',         'Cahyo Wicaksono',
        'Daffa Hafizh',      'Erwin Nasyad',        'Farel Putra',        'Haikal Farhan',       'Ilham Prabowo',
        'Aldi Setiawan',     'Bintang Pratama',     'Chandra Kusuma',     'Deni Firmansyah',     'Eko Saputro',
        'Fathan Maulana',    'Galih Wicaksono',     'Hafidz Nugroho',     'Ivan Prasetyo',       'Jefri Kurniawan',
        'Karim Hidayatullah','Luthfi Hamdani',      'Maul Ananda',        'Naufal Aziz',         'Oscar Ramadan',
        'Prasetyo Adi',      'Qori Abdurrahman',    'Renaldi Putra',      'Syahrul Gunawan',     'Taufan Hidayat',
        'Ubaidillah Mas\'ud','Valdi Permana',        'Wildan Fauzy',       'Xander Mahardika',    'Yoga Pramono',
        'Zulfikar Alamsyah', 'Abi Santoso',         'Bayu Darmawan',      'Ciko Adyatma',        'Divo Saputra',
        'Evan Nugraha',      'Fauzan Arifin',       'Ghani Wibawa',       'Hasbi Ash-Shidiq',    'Ivan Darmawan',
        'Jaka Mulyana',      'Khoirul Anam',        'Lanang Prayitno',    'Miftah Fauzi',        'Nizar Habibi',
        'Okto Prasetya',     'Pandu Wardana',       'Raka Yudhantara',    'Sidiq Permana',       'Trio Haryanto',
        'Ucok Napitupulu',   'Vian Herdiansyah',    'Wisnu Aji',          'Yogi Prabowo',        'Zahran Maulidan',
        'Aditya Nugraha',    'Bramantyo Sanjaya',   'Daka Firmansyah',    'Farel Hernanda',      'Gama Adhitya',
        'Hendra Saputra',    'Ichsan Rasyid',       'Juanda Prasetyo',    'Krisna Mahardika',    'Leon Wijaksono',
    ];

    private array $namaPerempuan = [
        'Anisa Rahayu',      'Bella Safitri',       'Citra Dewi',         'Dina Anggraeni',      'Elsa Putri',
        'Feni Kusuma',       'Gita Lestari',        'Hana Pertiwi',       'Indah Sari',          'Julia Wulandari',
        'Kirana Nabila',     'Laila Fitriani',      'Mira Andriani',      'Nabila Aulia',        'Okta Mayasari',
        'Putri Cahaya',      'Qiara Amelia',        'Rara Ayunisa',       'Siska Hermawati',     'Tika Novitasari',
        'Ulfa Zahra',        'Vina Ramadhani',      'Winda Puspita',      'Yola Angeline',       'Zalfa Adinda',
        'Ayu Septiani',      'Bunga Maharani',      'Devi Listyaningrum', 'Eva Nurhaliza',       'Fira Susanti',
        'Gloria Anastasya',  'Hesti Lestari',       'Imelda Pratiwi',     'Jessy Oktaviani',     'Kartika Sari',
        'Leni Marlena',      'Maya Kusumawati',     'Nurul Hidayah',      'Olivia Pramesti',     'Puja Astuti',
        'Rahma Yunita',      'Salma Azzahra',       'Tiara Permata',      'Uni Hasanah',         'Vivi Andriani',
        'Wulan Sulistyowati','Yeni Rahmawati',      'Zahra Fadillah',     'Adinda Permata',      'Berliana Putri',
        'Clarita Anggraini', 'Dara Puspitasari',    'Erna Wahyuni',       'Fitri Handayani',     'Gadis Permata',
        'Hasna Maulida',     'Ika Suryani',         'Junita Sari',        'Khairani Nisa',       'Lilis Andriani',
        'Melisa Anggraeni',  'Nilam Cahyani',       'Opi Ratnasari',      'Pita Dewi',           'Qonita Azzah',
        'Resti Febriani',    'Syifa Aulia',         'Tamara Berlian',     'Uswatun Khasanah',    'Veronika Santika',
        'Widya Astuti',      'Yasmin Khoiriyah',    'Zulfa Nabilah',      'Alya Ramadhani',      'Binar Sukma',
        'Callista Medina',   'Difa Aurellia',       'Erina Safitri',      'Farah Maulidia',      'Gracia Putri',
        'Haura Nabila',      'Irma Sulistiani',     'Jannat Taqiyya',     'Kania Rahayu',        'Luna Pratiwi',
        'Meutia Rizka',      'Nadia Saraswati',     'Ophelia Mardiana',   'Peni Wahyuningsih',   'Riana Lestari',
    ];

    public function run(): void
    {
        // Ambil semua kelas dengan tahun ajarannya, urut per id
        $kelasList = Kelas::with('tahunAjaran')->orderBy('id')->get();

        $poolLaki      = $this->namaLaki;
        $poolPerempuan = $this->namaPerempuan;
        shuffle($poolLaki);
        shuffle($poolPerempuan);
        $sizeLaki      = count($poolLaki);
        $sizePerempuan = count($poolPerempuan);

        $idxLaki      = 0;
        $idxPerempuan = 0;
        $nisCounter   = []; // counter per tahun_masuk

        $kota  = ['Jakarta', 'Surabaya', 'Bandung', 'Yogyakarta', 'Semarang', 'Malang', 'Medan', 'Makassar', 'Palembang', 'Denpasar'];
        $jalan = ['Merdeka', 'Sudirman', 'Diponegoro', 'Ahmad Yani', 'Gajah Mada', 'Hayam Wuruk', 'Pahlawan', 'Pattimura', 'Imam Bonjol', 'Veteran'];
        $ortu  = ['Haryanto', 'Sugianto', 'Wahyudi', 'Bambang Susilo', 'Agus Purnomo', 'Slamet Riyadi', 'Darmawan', 'Eko Prasetyo', 'Suranto', 'Mulyono'];

        foreach ($kelasList as $kelas) {
            // Hitung tahun masuk berdasarkan tingkat kelas dan tahun ajaran
            $grade          = (int) substr($kelas->nama_kelas, 0, 1); // 7, 8, atau 9
            $schoolYearStr  = $kelas->tahunAjaran->tahun_ajaran;      // "2024/2025"
            $startYear      = (int) explode('/', $schoolYearStr)[0];  // 2024
            $tahunMasuk     = $startYear - ($grade - 7);              // grade 7→2024, 8→2023, 9→2022

            if (!isset($nisCounter[$tahunMasuk])) {
                $nisCounter[$tahunMasuk] = 1;
            }

            $rows = [];

            for ($i = 0; $i < 9; $i++) {
                $nama   = $poolLaki[$idxLaki % $sizeLaki];
                $idxLaki++;
                $rows[] = $this->buatSiswa($nama, 'Laki-laki', $kelas->id, $tahunMasuk, $nisCounter[$tahunMasuk]++, $kota, $jalan, $ortu);
            }

            for ($i = 0; $i < 8; $i++) {
                $nama   = $poolPerempuan[$idxPerempuan % $sizePerempuan];
                $idxPerempuan++;
                $rows[] = $this->buatSiswa($nama, 'Perempuan', $kelas->id, $tahunMasuk, $nisCounter[$tahunMasuk]++, $kota, $jalan, $ortu);
            }

            shuffle($rows);
            Siswa::insert($rows);
        }
    }

    private function buatSiswa(string $nama, string $jk, int $kelasId, int $tahunMasuk, int $no, array $kota, array $jalan, array $ortu): array
    {
        return [
            'nis'            => $tahunMasuk . str_pad($no, 3, '0', STR_PAD_LEFT),
            'nama'           => $nama,
            'kelas_id'       => $kelasId,
            'tempat_lahir'   => $kota[array_rand($kota)],
            'tanggal_lahir'  => now()->subYears(rand(12, 15))->subDays(rand(0, 364))->format('Y-m-d'),
            'jenis_kelamin'  => $jk,
            'alamat'         => 'Jl. ' . $jalan[array_rand($jalan)] . ' No. ' . rand(1, 150),
            'nama_orang_tua' => $ortu[array_rand($ortu)],
            'no_hp'          => '08' . rand(1, 9) . rand(10000000, 99999999),
            'foto'           => null,
            'created_at'     => now(),
            'updated_at'     => now(),
        ];
    }
}
