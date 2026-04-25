<?php

namespace App\Console\Commands;

use App\Models\Absensi;
use App\Models\HariLibur;
use App\Models\Pengaturan;
use App\Models\TahunAjaran;
use App\Services\WhatsappService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class KirimWaHadirHarian extends Command
{
    protected $signature = 'absensi:kirim-wa-hadir
                            {--tanggal= : Tanggal spesifik format Y-m-d, default hari ini}
                            {--delay=3 : Jeda antar pengiriman dalam detik}';

    protected $description = 'Kirim WhatsApp ke orang tua siswa yang hadir pada hari ini (batch harian)';

    public function __construct(private WhatsappService $whatsapp)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $tanggal = $this->option('tanggal')
            ? Carbon::parse($this->option('tanggal'))
            : today();

        $delay = (int) $this->option('delay');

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

        if (! $tahunAjaran) {
            $this->warn("Tidak ada tahun ajaran aktif untuk tanggal {$tanggal->toDateString()}. Proses dihentikan.");

            return self::SUCCESS;
        }

        $pengaturan = Pengaturan::first();
        $namaSekolah = $pengaturan?->nama_sekolah ?? 'Sekolah';

        $absensiHadir = Absensi::with('siswa')
            ->whereDate('tanggal', $tanggal)
            ->where('status', 'Hadir')
            ->get();

        if ($absensiHadir->isEmpty()) {
            $this->info("Tidak ada siswa Hadir pada tanggal {$tanggal->toDateString()}.");

            return self::SUCCESS;
        }

        $this->info("Mengirim WA ke {$absensiHadir->count()} orang tua...");

        $totalTerkirim = 0;
        $totalGagal = 0;

        foreach ($absensiHadir as $index => $absensi) {
            $siswa = $absensi->siswa;

            if (empty($siswa->no_hp)) {
                $this->warn("  [{$siswa->nama}] Nomor HP tidak tersedia. Dilewati.");
                $totalGagal++;

                continue;
            }

            $tanggalFormatted = $tanggal->translatedFormat('l, d F Y');
            $pesan = "Yth. Bapak/Ibu orang tua {$siswa->nama},\n\n"
                ."{$siswa->nama} telah *HADIR* di sekolah pada:\n"
                ."{$tanggalFormatted}\n\n"
                ."— {$namaSekolah}";

            $this->whatsapp->send($pesan, $siswa->no_hp);
            $this->line("  [{$siswa->nama}] Terkirim ke {$siswa->no_hp}");
            $totalTerkirim++;

            // Jeda antar pesan agar tidak terblokir Fonnte/WhatsApp
            if ($index < $absensiHadir->count() - 1) {
                sleep($delay);
            }
        }

        $this->info("Selesai. Terkirim: {$totalTerkirim}, Gagal/Dilewati: {$totalGagal}.");

        return self::SUCCESS;
    }
}
