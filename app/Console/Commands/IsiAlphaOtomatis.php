<?php

namespace App\Console\Commands;

use App\Models\Absensi;
use App\Models\HariLibur;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Carbon\Carbon;
use Illuminate\Console\Command;

class IsiAlphaOtomatis extends Command
{
    protected $signature = 'absensi:isi-alpha
                            {--tanggal= : Tanggal spesifik format Y-m-d, default hari ini}';

    protected $description = 'Isi absensi Alfa otomatis untuk siswa yang belum tercatat pada hari tersebut';

    public function handle(): int
    {
        $tanggal = $this->option('tanggal')
            ? Carbon::parse($this->option('tanggal'))
            : today();

        if ($tanggal->isWeekend()) {
            $this->info("Tanggal {$tanggal->toDateString()} adalah akhir pekan. Dilewati.");
            return self::SUCCESS;
        }

        $hariLibur = HariLibur::where('tanggal', $tanggal->toDateString())->first();
        if ($hariLibur) {
            $this->info("Tanggal {$tanggal->toDateString()} adalah hari libur: {$hariLibur->keterangan}. Dilewati.");
            return self::SUCCESS;
        }

        $tahunAjaran = TahunAjaran::where('tanggal_mulai', '<=', $tanggal->toDateString())
            ->where('tanggal_selesai', '>=', $tanggal->toDateString())
            ->first();

        if (!$tahunAjaran) {
            $this->warn("Tidak ada tahun ajaran aktif untuk tanggal {$tanggal->toDateString()}. Proses dihentikan.");
            return self::SUCCESS;
        }

        $this->info("Tahun ajaran: {$tahunAjaran->tahun_ajaran} Semester {$tahunAjaran->semester}");

        $kelas = Kelas::where('tahun_ajaran_id', $tahunAjaran->id)->with('siswa')->get();

        if ($kelas->isEmpty()) {
            $this->warn("Tidak ada kelas pada tahun ajaran ini.");
            return self::SUCCESS;
        }

        $totalDibuat = 0;

        foreach ($kelas as $k) {
            $sudahAbsen = Absensi::where('kelas_id', $k->id)
                ->whereDate('tanggal', $tanggal)
                ->pluck('siswa_id')
                ->toArray();

            $belumAbsen = $k->siswa->whereNotIn('id', $sudahAbsen);

            foreach ($belumAbsen as $siswa) {
                Absensi::create([
                    'kelas_id'   => $k->id,
                    'siswa_id'   => $siswa->id,
                    'tanggal'    => $tanggal->toDateString(),
                    'status'     => 'Alfa',
                    'keterangan' => 'Otomatis',
                ]);
                $totalDibuat++;
            }

            if ($belumAbsen->count() > 0) {
                $this->line("  Kelas {$k->nama_kelas}: {$belumAbsen->count()} siswa dicatat Alfa.");
            }
        }

        $this->info("Selesai. Total {$totalDibuat} siswa dicatat Alfa pada tanggal {$tanggal->toDateString()}.");
        return self::SUCCESS;
    }
}
