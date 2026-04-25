<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Siswa\ProcessQrRequest;
use App\Models\Absensi;
use App\Models\Pengaturan;
use App\Services\QrTokenService;
use App\Services\WhatsappService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SiswaScanController extends Controller
{
    public function __construct(
        private QrTokenService $qrToken,
        private WhatsappService $whatsapp,
    ) {}

    public function scanPage(): View
    {
        return view('pages.siswa.scan');
    }

    public function processQr(ProcessQrRequest $request): JsonResponse
    {
        if (!$this->qrToken->isValid($request->token)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'QR code tidak valid atau sudah kedaluwarsa.',
            ]);
        }

        $pengaturan = Pengaturan::first();
        if (!$pengaturan) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Pengaturan sekolah belum dikonfigurasi.',
            ]);
        }

        /** @var \App\Models\Siswa $siswa */
        $siswa   = Auth::guard('siswa')->user();
        $siswa->load('kelas');
        $absensi = $siswa->absensi()->whereDate('tanggal', today())->first();
        $jamNow  = now()->format('H:i:s');

        // ── Absen pulang ──────────────────────────────────────────────────
        if ($absensi !== null && $jamNow >= $pengaturan->jam_pulang) {
            if ($absensi->jam_pulang) {
                return response()->json(['status' => 'info', 'message' => 'sudah absen pulang']);
            }

            $absensi->update(['jam_pulang' => $jamNow]);
            $this->whatsapp->send(
                "Siswa dengan nama {$siswa->nama} sudah absen pulang pada jam {$jamNow}\n\nTerima kasih",
                $siswa->no_hp
            );

            return response()->json([
                'status'  => 'success',
                'message' => 'pulang',
                'nama'    => $siswa->nama,
                'kelas'   => $siswa->kelas?->nama_kelas,
                'jam'     => now()->format('H:i'),
            ]);
        }

        // ── Sudah absen masuk tapi belum waktunya pulang ──────────────────
        if ($absensi) {
            return response()->json(['status' => 'error', 'message' => 'sudah absen']);
        }

        // ── Absen masuk ───────────────────────────────────────────────────
        $terlambat  = $jamNow > $pengaturan->jam_masuk;
        $keterangan = $terlambat ? 'Terlambat' : 'Tepat Waktu';

        Absensi::create([
            'kelas_id'   => $siswa->kelas_id,
            'siswa_id'   => $siswa->id,
            'tanggal'    => today(),
            'jam_masuk'  => $jamNow,
            'status'     => 'Hadir',
            'keterangan' => $keterangan,
        ]);

        $waMsg = $terlambat
            ? "Siswa dengan nama {$siswa->nama} sudah absen terlambat pada jam {$jamNow}\n\nTerima kasih"
            : "Siswa dengan nama {$siswa->nama} sudah absen pada jam {$jamNow}\n\nTerima kasih";

        $this->whatsapp->send($waMsg, $siswa->no_hp);

        return response()->json([
            'status'  => 'success',
            'message' => $terlambat ? 'terlambat' : 'tepat waktu',
            'nama'    => $siswa->nama,
            'kelas'   => $siswa->kelas?->nama_kelas,
            'jam'     => now()->format('H:i'),
        ]);
    }
}
