<?php

namespace App\Http\Controllers\Admin;

use App\Exports\RekapSemesterExport;
use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class RekapKehadiranController extends Controller
{
    public function kehadiran()
    {
        $kelas = Kelas::with(['waliKelas', 'siswa', 'tahunAjaran'])->get();
        $title = 'Semua Kelas';
        return view('pages.admin.kehadiran.index', compact('title', 'kelas'));
    }

    public function showKehadiran($id)
    {
        $kelas = Kelas::findOrFail($id);
        $title = 'Catatan Kehadiran Kelas ' . $kelas->nama_kelas;
        $absensi = Absensi::where('kelas_id', $id)
            ->select('tanggal')
            ->orderBy('tanggal', 'desc')
            ->distinct()
            ->paginate(10);

        return view('pages.admin.kehadiran.show', compact('title', 'kelas', 'absensi'));
    }

    public function detailKehadiran($id, $tanggal)
    {
        $kelas = Kelas::findOrFail($id);
        $title = 'Detail Kehadiran Kelas ' . $kelas->nama_kelas . ' Tanggal ' . Carbon::parse($tanggal)->translatedFormat('d F Y');
        $absensi = Absensi::where('kelas_id', $id)
            ->where('tanggal', $tanggal)
            ->with(['siswa'])
            ->get();

        return view('pages.admin.kehadiran.detail', compact('title', 'kelas', 'absensi'));
    }

    public function updateAbsensi(Request $request, $absensiId)
    {
        $absensi = Absensi::findOrFail($absensiId);

        $request->validate([
            'status'     => 'required|in:Hadir,Izin,Sakit,Alfa',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $absensi->update([
            'status'     => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->back()->with('success', 'Data absensi berhasil diperbarui.');
    }

    public function rekap()
    {
        $title       = 'Rekap Absensi';
        $kelas       = Kelas::with('tahunAjaran')->get();
        $tahunAjaran = TahunAjaran::orderBy('tanggal_mulai', 'desc')->get();

        return view('pages.admin.rekap.index', compact('title', 'kelas', 'tahunAjaran'));
    }

    public function showRekap($id, Request $request)
    {
        $tahunAjaran = TahunAjaran::findOrFail($request->input('tahun_ajaran_id'));
        $kelas       = Kelas::with('siswa')->findOrFail($id);

        $statsPerSiswa = $this->hitungStats($kelas, $tahunAjaran);

        $title = 'Rekap Absensi Kelas ' . $kelas->nama_kelas
            . ' — Semester ' . $tahunAjaran->semester
            . ' ' . $tahunAjaran->tahun_ajaran;

        return view('pages.admin.rekap.show', compact('title', 'kelas', 'tahunAjaran', 'statsPerSiswa'));
    }

    public function exportPDF($id, Request $request)
    {
        $tahunAjaran = TahunAjaran::findOrFail($request->input('tahun_ajaran_id'));
        $kelas       = Kelas::with('siswa')->findOrFail($id);

        $statsPerSiswa = $this->hitungStats($kelas, $tahunAjaran);

        $totalHadir = $statsPerSiswa->sum('hadir');
        $totalSakit = $statsPerSiswa->sum('sakit');
        $totalIzin  = $statsPerSiswa->sum('izin');
        $totalAlpa  = $statsPerSiswa->sum('alfa');

        $title = 'Rekap Absensi Kelas ' . $kelas->nama_kelas
            . ' — Semester ' . $tahunAjaran->semester
            . ' ' . $tahunAjaran->tahun_ajaran;

        $data = compact('title', 'kelas', 'tahunAjaran', 'statsPerSiswa', 'totalHadir', 'totalSakit', 'totalIzin', 'totalAlpa');

        $pdf = Pdf::loadView('export.rekap', $data);
        $pdf->setPaper('A4', 'landscape');

        $tahun    = str_replace('/', '-', $tahunAjaran->tahun_ajaran);
        $filename = 'Rekap_Absensi_' . $kelas->nama_kelas . '_Sem' . $tahunAjaran->semester . '_' . $tahun . '.pdf';
        return $pdf->download($filename);
    }

    public function exportExcel($id, Request $request)
    {
        $tahunAjaran = TahunAjaran::findOrFail($request->input('tahun_ajaran_id'));
        $kelas       = Kelas::with('siswa')->findOrFail($id);

        $tahun    = str_replace('/', '-', $tahunAjaran->tahun_ajaran);
        $filename = 'Rekap_' . $kelas->nama_kelas . '_Sem' . $tahunAjaran->semester . '_' . $tahun . '.xlsx';

        return Excel::download(new RekapSemesterExport($kelas, $tahunAjaran), $filename);
    }

    // Hitung statistik absensi per siswa dalam rentang tanggal semester
    private function hitungStats(Kelas $kelas, TahunAjaran $tahunAjaran)
    {
        $rawStats = Absensi::where('kelas_id', $kelas->id)
            ->whereBetween('tanggal', [$tahunAjaran->tanggal_mulai, $tahunAjaran->tanggal_selesai])
            ->selectRaw('siswa_id, status, COUNT(*) as total')
            ->groupBy('siswa_id', 'status')
            ->get()
            ->groupBy('siswa_id');

        return $kelas->siswa->map(function ($siswa) use ($rawStats) {
            $stats = $rawStats->get($siswa->id, collect());
            return [
                'siswa' => $siswa,
                'hadir' => $stats->where('status', 'Hadir')->sum('total'),
                'sakit' => $stats->where('status', 'Sakit')->sum('total'),
                'izin'  => $stats->where('status', 'Izin')->sum('total'),
                'alfa'  => $stats->where('status', 'Alfa')->sum('total'),
            ];
        });
    }
}
