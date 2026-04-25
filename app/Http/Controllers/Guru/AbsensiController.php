<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\HariLibur;
use App\Models\Kelas;
use App\Models\Pengaturan;
use App\Models\Siswa;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    public function __construct(private WhatsappService $whatsapp) {}

    private function authorizeKelas($id): Kelas
    {
        $waliKelas = Auth::user()->waliKelas;
        if (!$waliKelas || !$waliKelas->kelas->contains('id', (int) $id)) {
            abort(403, 'Anda tidak memiliki akses ke kelas ini.');
        }
        return Kelas::findOrFail($id);
    }

    public function show($id)
    {
        $kelas     = $this->authorizeKelas($id);
        $hariLibur = HariLibur::where('tanggal', today())->first();
        $pengaturan = Pengaturan::first();
        $title     = 'Absensi Kelas ' . $kelas->nama_kelas;

        return view('pages.guru.absensi', compact('title', 'kelas', 'hariLibur', 'pengaturan'));
    }

    public function data($id)
    {
        $this->authorizeKelas($id);

        $kelas = Kelas::with([
            'siswa',
            'absensi' => fn($q) => $q->whereDate('tanggal', today()),
        ])->findOrFail($id);

        $data = $kelas->siswa->map(function ($siswa) use ($kelas) {
            $absensi = $kelas->absensi->firstWhere('siswa_id', $siswa->id);
            return [
                'id'          => $siswa->id,
                'nama'        => $siswa->nama,
                'nis'         => $siswa->nis,
                'jenis_kelamin' => $siswa->jenis_kelamin,
                'status'      => $absensi?->status,
                'keterangan'  => $absensi?->keterangan,
                'jam_masuk'   => $absensi?->jam_masuk ? substr($absensi->jam_masuk, 0, 5) : null,
                'jam_pulang'  => $absensi?->jam_pulang ? substr($absensi->jam_pulang, 0, 5) : null,
                'absensi_id'  => $absensi?->id,
            ];
        });

        return response()->json($data);
    }

    public function storeQr(Request $request)
    {
        $siswa = Siswa::where('nis', $request->siswa_id)->first();

        if (!$siswa) {
            return response()->json(['status' => 'error', 'message' => 'siswa tidak terdaftar']);
        }

        $absensi    = $siswa->absensi()->whereDate('tanggal', today())->first();
        $pengaturan = Pengaturan::first();

        if (now()->format('H:i:s') >= $pengaturan->jam_pulang && $absensi != null) {
            $absensi->update(['jam_pulang' => now()->format('H:i:s')]);
            $this->whatsapp->send(
                "Siswa dengan nama $siswa->nama sudah absen pulang pada jam " . now()->format('H:i:s') . "\n\nTerima kasih",
                $siswa->no_hp
            );
            return response()->json(['status' => 'success', 'message' => 'pulang']);
        }

        if ($absensi) {
            return response()->json(['status' => 'error', 'message' => 'sudah absen']);
        }

        $absensiMasuk = Absensi::create([
            'kelas_id' => $siswa->kelas_id,
            'siswa_id' => $siswa->id,
            'tanggal'  => today(),
            'jam_masuk' => now()->format('H:i:s'),
            'status'   => 'Hadir',
        ]);

        if (now()->format('H:i:s') > $pengaturan->jam_masuk) {
            $absensiMasuk->update(['keterangan' => 'Terlambat']);
            $this->whatsapp->send(
                "Siswa dengan nama $siswa->nama sudah absen terlambat pada jam " . now()->format('H:i:s') . "\n\nTerima kasih",
                $siswa->no_hp
            );
            return response()->json(['status' => 'success', 'message' => 'terlambat']);
        }

        $absensiMasuk->update(['keterangan' => 'Tepat Waktu']);
        $this->whatsapp->send(
            "Siswa dengan nama $siswa->nama sudah absen pada jam " . now()->format('H:i:s') . "\n\nTerima kasih",
            $siswa->no_hp
        );
        return response()->json(['status' => 'success', 'message' => 'tepat waktu']);
    }

    public function storeManual(Request $request)
    {
        $siswa      = Siswa::findOrFail($request->siswa_id);
        $absensi    = $siswa->absensi()->whereDate('tanggal', today())->first();
        $pengaturan = Pengaturan::first();
        $now        = now()->format('H:i:s');

        if ($absensi) {
            $absensi->update([
                'status'     => $request->status,
                'keterangan' => $request->keterangan ?? $absensi->keterangan,
            ]);
        } else {
            $keterangan = $request->keterangan ?? ($now > $pengaturan->jam_masuk ? 'Terlambat' : 'Tepat Waktu');
            $jamMasuk   = in_array($request->status, ['Hadir']) ? $now : null;

            Absensi::create([
                'kelas_id'   => $siswa->kelas_id,
                'siswa_id'   => $siswa->id,
                'tanggal'    => today(),
                'jam_masuk'  => $jamMasuk,
                'status'     => $request->status,
                'keterangan' => $keterangan,
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json(['status' => 'success', 'message' => 'Absensi berhasil diperbarui']);
        }

        return redirect()->back()->with('success', 'Absensi berhasil ditambahkan');
    }
}
