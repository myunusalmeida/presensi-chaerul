<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AlphaOtomatisController extends Controller
{
    public function index()
    {
        $title = 'Alpha Otomatis';
        return view('pages.admin.alpha-otomatis', compact('title'));
    }

    public function store(Request $request)
    {
        $request->validate(['tanggal' => 'required|date']);

        $tanggal = Carbon::parse($request->tanggal);

        if ($tanggal->isWeekend()) {
            return back()->with('warning', "Tanggal {$tanggal->translatedFormat('d F Y')} adalah akhir pekan. Tidak ada proses absensi.");
        }

        $tahunAjaran = TahunAjaran::where('tanggal_mulai', '<=', $tanggal->toDateString())
            ->where('tanggal_selesai', '>=', $tanggal->toDateString())
            ->first();

        if (!$tahunAjaran) {
            return back()->with('warning', "Tidak ada tahun ajaran aktif untuk tanggal {$tanggal->translatedFormat('d F Y')}.");
        }

        $kelas = Kelas::where('tahun_ajaran_id', $tahunAjaran->id)->with('siswa')->get();

        $totalDibuat = 0;

        foreach ($kelas as $k) {
            $sudahAbsen = Absensi::where('kelas_id', $k->id)
                ->whereDate('tanggal', $tanggal)
                ->pluck('siswa_id')
                ->toArray();

            foreach ($k->siswa->whereNotIn('id', $sudahAbsen) as $siswa) {
                Absensi::create([
                    'kelas_id'   => $k->id,
                    'siswa_id'   => $siswa->id,
                    'tanggal'    => $tanggal->toDateString(),
                    'status'     => 'Alfa',
                    'keterangan' => 'Otomatis',
                ]);
                $totalDibuat++;
            }
        }

        if ($totalDibuat === 0) {
            return back()->with('info', "Semua siswa sudah tercatat absensinya pada tanggal {$tanggal->translatedFormat('d F Y')}.");
        }

        return back()->with('success', "{$totalDibuat} siswa berhasil dicatat Alfa pada tanggal {$tanggal->translatedFormat('d F Y')}.");
    }
}
