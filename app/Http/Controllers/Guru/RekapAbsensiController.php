<?php

namespace App\Http\Controllers\Guru;

use App\Exports\RekapSemesterExport;
use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class RekapAbsensiController extends Controller
{
    public function index()
    {
        $title       = 'Rekap Absensi';
        $tahunAjaran = TahunAjaran::orderBy('tanggal_mulai', 'desc')->get();

        return view('pages.guru.rekap.index', compact('title', 'tahunAjaran'));
    }

    public function show($id, Request $request)
    {
        $tahunAjaran = TahunAjaran::findOrFail($request->input('tahun_ajaran_id'));
        $kelas       = Kelas::with('siswa')->findOrFail($id);

        $rawStats = Absensi::where('kelas_id', $id)
            ->whereBetween('tanggal', [$tahunAjaran->tanggal_mulai, $tahunAjaran->tanggal_selesai])
            ->selectRaw('siswa_id, status, COUNT(*) as total')
            ->groupBy('siswa_id', 'status')
            ->get()
            ->groupBy('siswa_id');

        $statsPerSiswa = $kelas->siswa->map(function ($siswa) use ($rawStats) {
            $stats = $rawStats->get($siswa->id, collect());
            return [
                'siswa' => $siswa,
                'hadir' => $stats->where('status', 'Hadir')->sum('total'),
                'sakit' => $stats->where('status', 'Sakit')->sum('total'),
                'izin'  => $stats->where('status', 'Izin')->sum('total'),
                'alfa'  => $stats->where('status', 'Alfa')->sum('total'),
            ];
        });

        $title = 'Rekap Absensi Kelas ' . $kelas->nama_kelas
            . ' — Semester ' . $tahunAjaran->semester
            . ' ' . $tahunAjaran->tahun_ajaran;

        return view('pages.guru.rekap.show', compact('title', 'kelas', 'tahunAjaran', 'statsPerSiswa'));
    }

    public function exportExcel($id, Request $request)
    {
        $tahunAjaran = TahunAjaran::findOrFail($request->input('tahun_ajaran_id'));
        $kelas       = Kelas::with('siswa')->findOrFail($id);

        $tahun    = str_replace('/', '-', $tahunAjaran->tahun_ajaran);
        $filename = 'Rekap_' . $kelas->nama_kelas . '_Sem' . $tahunAjaran->semester . '_' . $tahun . '.xlsx';

        return Excel::download(new RekapSemesterExport($kelas, $tahunAjaran), $filename);
    }
}
