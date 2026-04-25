<?php

namespace Database\Seeders;

use App\Models\HariLibur;
use Illuminate\Database\Seeder;

class HariLiburSeeder extends Seeder
{
    public function run(): void
    {
        $hariLibur = [
            // ── 2024 ────────────────────────────────────────────────
            ['tanggal' => '2024-01-01', 'keterangan' => 'Tahun Baru 2024'],
            ['tanggal' => '2024-02-08', 'keterangan' => 'Tahun Baru Imlek 2575'],
            ['tanggal' => '2024-02-14', 'keterangan' => 'Isra Miraj Nabi Muhammad SAW'],
            ['tanggal' => '2024-03-11', 'keterangan' => 'Hari Suci Nyepi (Tahun Baru Saka 1946)'],
            ['tanggal' => '2024-03-29', 'keterangan' => 'Wafat Isa Al Masih'],
            ['tanggal' => '2024-04-10', 'keterangan' => 'Hari Raya Idul Fitri 1445 H'],
            ['tanggal' => '2024-04-11', 'keterangan' => 'Hari Raya Idul Fitri 1445 H'],
            ['tanggal' => '2024-05-01', 'keterangan' => 'Hari Buruh Internasional'],
            ['tanggal' => '2024-05-09', 'keterangan' => 'Kenaikan Isa Al Masih'],
            ['tanggal' => '2024-05-23', 'keterangan' => 'Hari Raya Waisak 2568 BE'],
            ['tanggal' => '2024-06-01', 'keterangan' => 'Hari Lahir Pancasila'],
            ['tanggal' => '2024-06-17', 'keterangan' => 'Hari Raya Idul Adha 1445 H'],
            ['tanggal' => '2024-07-07', 'keterangan' => 'Tahun Baru Islam 1446 H'],
            ['tanggal' => '2024-08-17', 'keterangan' => 'Hari Kemerdekaan Republik Indonesia'],
            ['tanggal' => '2024-09-16', 'keterangan' => 'Maulid Nabi Muhammad SAW'],
            ['tanggal' => '2024-12-25', 'keterangan' => 'Hari Raya Natal'],
            ['tanggal' => '2024-12-26', 'keterangan' => 'Cuti Bersama Hari Raya Natal'],

            // ── 2025 ────────────────────────────────────────────────
            ['tanggal' => '2025-01-01', 'keterangan' => 'Tahun Baru 2025'],
            ['tanggal' => '2025-01-28', 'keterangan' => 'Tahun Baru Imlek 2576'],
            ['tanggal' => '2025-01-29', 'keterangan' => 'Cuti Bersama Tahun Baru Imlek'],
            ['tanggal' => '2025-03-28', 'keterangan' => 'Isra Miraj Nabi Muhammad SAW'],
            ['tanggal' => '2025-03-29', 'keterangan' => 'Hari Suci Nyepi (Tahun Baru Saka 1947)'],
            ['tanggal' => '2025-04-18', 'keterangan' => 'Wafat Isa Al Masih'],
            ['tanggal' => '2025-03-31', 'keterangan' => 'Hari Raya Idul Fitri 1446 H'],
            ['tanggal' => '2025-04-01', 'keterangan' => 'Hari Raya Idul Fitri 1446 H'],
            ['tanggal' => '2025-05-01', 'keterangan' => 'Hari Buruh Internasional'],
            ['tanggal' => '2025-05-12', 'keterangan' => 'Hari Raya Waisak 2569 BE'],
            ['tanggal' => '2025-05-29', 'keterangan' => 'Kenaikan Isa Al Masih'],
            ['tanggal' => '2025-06-01', 'keterangan' => 'Hari Lahir Pancasila'],
            ['tanggal' => '2025-06-06', 'keterangan' => 'Hari Raya Idul Adha 1446 H'],
            ['tanggal' => '2025-06-27', 'keterangan' => 'Tahun Baru Islam 1447 H'],
            ['tanggal' => '2025-08-17', 'keterangan' => 'Hari Kemerdekaan Republik Indonesia'],
            ['tanggal' => '2025-09-05', 'keterangan' => 'Maulid Nabi Muhammad SAW'],
            ['tanggal' => '2025-12-25', 'keterangan' => 'Hari Raya Natal'],
            ['tanggal' => '2025-12-26', 'keterangan' => 'Cuti Bersama Hari Raya Natal'],

            // ── 2026 ────────────────────────────────────────────────
            ['tanggal' => '2026-01-01', 'keterangan' => 'Tahun Baru 2026'],
            ['tanggal' => '2026-02-17', 'keterangan' => 'Tahun Baru Imlek 2577'],
            ['tanggal' => '2026-03-17', 'keterangan' => 'Isra Miraj Nabi Muhammad SAW'],
            ['tanggal' => '2026-03-19', 'keterangan' => 'Hari Suci Nyepi (Tahun Baru Saka 1948)'],
            ['tanggal' => '2026-03-20', 'keterangan' => 'Hari Raya Idul Fitri 1447 H'],
            ['tanggal' => '2026-03-21', 'keterangan' => 'Hari Raya Idul Fitri 1447 H'],
            ['tanggal' => '2026-04-03', 'keterangan' => 'Wafat Isa Al Masih'],
            ['tanggal' => '2026-05-01', 'keterangan' => 'Hari Buruh Internasional'],
            ['tanggal' => '2026-05-14', 'keterangan' => 'Kenaikan Isa Al Masih'],
            ['tanggal' => '2026-05-26', 'keterangan' => 'Hari Raya Waisak 2570 BE'],
            ['tanggal' => '2026-05-27', 'keterangan' => 'Hari Raya Idul Adha 1447 H'],
            ['tanggal' => '2026-06-01', 'keterangan' => 'Hari Lahir Pancasila'],
            ['tanggal' => '2026-08-17', 'keterangan' => 'Hari Kemerdekaan Republik Indonesia'],
            ['tanggal' => '2026-12-25', 'keterangan' => 'Hari Raya Natal'],
        ];

        foreach ($hariLibur as $item) {
            $item['created_at'] = now();
            $item['updated_at'] = now();
            HariLibur::firstOrCreate(['tanggal' => $item['tanggal']], $item);
        }
    }
}
