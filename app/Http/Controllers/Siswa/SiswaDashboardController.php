<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SiswaDashboardController extends Controller
{
    public function index(): View
    {
        $siswa = Auth::guard('siswa')->user();

        $absensiHariIni = $siswa->absensi()
            ->whereDate('tanggal', today())
            ->first();

        $rekap = $siswa->absensi()
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $riwayat = $siswa->absensi()
            ->orderByDesc('tanggal')
            ->limit(30)
            ->get();

        $title = 'Dashboard Siswa';

        return view('pages.siswa.dashboard', compact('siswa', 'absensiHariIni', 'rekap', 'riwayat', 'title'));
    }
}
