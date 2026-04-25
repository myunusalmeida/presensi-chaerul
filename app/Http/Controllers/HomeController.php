<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Pengaturan;
use App\Models\Siswa;
use App\Models\User;
use App\Models\WaliKelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function dashboardAdmin()
    {
        $title           = 'Dashboard';
        $jumlahSiswa     = Siswa::count();
        $jumlahWaliKelas = WaliKelas::count();
        $jumlahKelas     = Kelas::count();
        $jumlahAdmin     = User::count();
        $pengaturan      = Pengaturan::first();

        // ── 1. Ringkasan kehadiran hari ini ───────────────────────────────
        $kehadiranHariIni = Absensi::whereDate('tanggal', today())
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalHadir = $kehadiranHariIni->get('Hadir', 0);
        $totalIzin  = $kehadiranHariIni->get('Izin', 0);
        $totalSakit = $kehadiranHariIni->get('Sakit', 0);
        $totalAlfa  = $kehadiranHariIni->get('Alfa', 0);
        $totalAbsen = $totalHadir + $totalIzin + $totalSakit + $totalAlfa;
        $pctHadir   = $totalAbsen > 0 ? round($totalHadir / $totalAbsen * 100) : 0;

        // ── 2. Grafik kehadiran 7 hari terakhir ───────────────────────────
        $grafik = collect(range(6, 0))->map(function ($i) {
            $tanggal = now()->subDays($i)->format('Y-m-d');
            $counts  = Absensi::whereDate('tanggal', $tanggal)
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');
            return [
                'label'  => now()->subDays($i)->translatedFormat('D, d M'),
                'hadir'  => $counts->get('Hadir', 0),
                'izin'   => $counts->get('Izin', 0),
                'sakit'  => $counts->get('Sakit', 0),
                'alfa'   => $counts->get('Alfa', 0),
            ];
        });

        // ── 3. Siswa paling sering alfa bulan ini ─────────────────────────
        $siswaSeringAlfa = Absensi::with('siswa.kelas')
            ->where('status', 'Alfa')
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->selectRaw('siswa_id, count(*) as total_alfa')
            ->groupBy('siswa_id')
            ->orderByDesc('total_alfa')
            ->limit(5)
            ->get();

        // ── 4. Kelas kehadiran terendah hari ini ──────────────────────────
        $kelasList = Kelas::with(['siswa',
            'absensi' => fn($q) => $q->whereDate('tanggal', today()),
        ])->get()->map(function ($kelas) {
            $totalSiswa  = $kelas->siswa->count();
            $hadirCount  = $kelas->absensi->where('status', 'Hadir')->count();
            $pct         = $totalSiswa > 0 ? round($hadirCount / $totalSiswa * 100) : 0;
            return [
                'nama'        => $kelas->nama_kelas,
                'total_siswa' => $totalSiswa,
                'hadir'       => $hadirCount,
                'pct'         => $pct,
            ];
        })->sortBy('pct')->values()->take(5);

        // ── 5. Status hari ini ────────────────────────────────────────────
        $hariLibur = \App\Models\HariLibur::where('tanggal', today())->first();

        return view('pages.admin.home', compact(
            'title',
            'jumlahSiswa',
            'jumlahWaliKelas',
            'jumlahKelas',
            'jumlahAdmin',
            'pengaturan',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalAlfa',
            'totalAbsen',
            'pctHadir',
            'grafik',
            'siswaSeringAlfa',
            'kelasList',
            'hariLibur'
        ));
    }

    public function scannerPage()
    {
        $pengaturan = Pengaturan::first();
        $recentAbsensi = Absensi::with('siswa.kelas')
            ->whereDate('tanggal', now()->format('Y-m-d'))
            ->whereIn('status', ['Hadir'])
            ->orderByDesc('updated_at')
            ->limit(15)
            ->get();

        return view('pages.scanner', compact('pengaturan', 'recentAbsensi'));
    }

    public function scannerActivity()
    {
        $items = Absensi::with('siswa.kelas')
            ->whereDate('tanggal', now()->format('Y-m-d'))
            ->whereIn('status', ['Hadir'])
            ->orderByDesc('updated_at')
            ->limit(15)
            ->get();

        return response()->json($items->map(function ($item) {
            $isPulang = !is_null($item->jam_pulang);
            return [
                'siswa_nama' => $item->siswa?->nama,
                'siswa_nis'  => $item->siswa?->nis,
                'kelas_nama' => $item->siswa?->kelas?->nama_kelas,
                'status'     => $item->status,
                'type'       => $isPulang ? 'pulang' : 'masuk',
                'jam'        => $isPulang ? $item->jam_pulang : $item->jam_masuk,
            ];
        }));
    }

    public function dashboardGuru()
    {
        $pengaturan = Pengaturan::first();
        $hariLibur  = \App\Models\HariLibur::where('tanggal', today())->first();

        $kelas       = collect();
        $kelasIds    = [];
        $jumlahSiswa = 0;

        if (Auth::user()->waliKelas) {
            $kelas    = Kelas::with('siswa')->where('wali_kelas_id', Auth::user()->waliKelas->id)->get();
            $kelasIds = $kelas->pluck('id')->toArray();
            $jumlahSiswa = $kelas->sum(fn($k) => $k->siswa->count());
        }

        // ── 1. Ringkasan kehadiran hari ini (kelas sendiri) ───────────────
        $kehadiranHariIni = $kelasIds
            ? Absensi::whereDate('tanggal', today())
                ->whereIn('kelas_id', $kelasIds)
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status')
            : collect();

        $totalHadir = $kehadiranHariIni->get('Hadir', 0);
        $totalIzin  = $kehadiranHariIni->get('Izin', 0);
        $totalSakit = $kehadiranHariIni->get('Sakit', 0);
        $totalAlfa  = $kehadiranHariIni->get('Alfa', 0);
        $totalAbsen = $totalHadir + $totalIzin + $totalSakit + $totalAlfa;
        $pctHadir   = $totalAbsen > 0 ? round($totalHadir / $totalAbsen * 100) : 0;

        // ── 2. Grafik kehadiran 7 hari terakhir (kelas sendiri) ───────────
        $grafik = collect(range(6, 0))->map(function ($i) use ($kelasIds) {
            $tanggal = now()->subDays($i)->format('Y-m-d');
            $query   = Absensi::whereDate('tanggal', $tanggal);
            if ($kelasIds) $query->whereIn('kelas_id', $kelasIds);
            $counts  = $query->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
            return [
                'label' => now()->subDays($i)->translatedFormat('D, d M'),
                'hadir' => $counts->get('Hadir', 0),
                'izin'  => $counts->get('Izin', 0),
                'sakit' => $counts->get('Sakit', 0),
                'alfa'  => $counts->get('Alfa', 0),
            ];
        });

        // ── 3. Siswa sering alfa bulan ini (kelas sendiri) ────────────────
        $siswaSeringAlfa = $kelasIds
            ? Absensi::with('siswa.kelas')
                ->where('status', 'Alfa')
                ->whereIn('kelas_id', $kelasIds)
                ->whereMonth('tanggal', now()->month)
                ->whereYear('tanggal', now()->year)
                ->selectRaw('siswa_id, count(*) as total_alfa')
                ->groupBy('siswa_id')
                ->orderByDesc('total_alfa')
                ->limit(5)
                ->get()
            : collect();

        // ── 4. Kehadiran per kelas hari ini ───────────────────────────────
        $kelasList = Kelas::with(['siswa',
            'absensi' => fn($q) => $q->whereDate('tanggal', today()),
        ])->whereIn('id', $kelasIds)->get()->map(function ($k) {
            $totalSiswa = $k->siswa->count();
            $hadirCount = $k->absensi->where('status', 'Hadir')->count();
            $pct        = $totalSiswa > 0 ? round($hadirCount / $totalSiswa * 100) : 0;
            return [
                'nama'        => $k->nama_kelas,
                'total_siswa' => $totalSiswa,
                'hadir'       => $hadirCount,
                'pct'         => $pct,
            ];
        })->sortBy('pct')->values();

        $title = 'Selamat Datang, ' . Auth::user()->name;
        return view('pages.guru.dashboard', compact(
            'title',
            'jumlahSiswa',
            'kelas',
            'pengaturan',
            'hariLibur',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalAlfa',
            'totalAbsen',
            'pctHadir',
            'grafik',
            'siswaSeringAlfa',
            'kelasList'
        ));
    }
}
