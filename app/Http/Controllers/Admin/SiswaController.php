<?php

namespace App\Http\Controllers\Admin;

use App\Exports\SiswaExport;
use App\Http\Controllers\Controller;
use App\Imports\SiswaImport;
use App\Models\Kelas;
use App\Models\Pengaturan;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $siswaQuery = Siswa::orderBy('nama');

        if ($search) {
            $siswaQuery->where(function ($query) use ($search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        $siswa = $siswaQuery->paginate(50)->withQueryString();
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $title = 'Data Siswa';

        return view('pages.admin.siswa.index', compact('siswa', 'kelas', 'title'));
    }

    public function filterKelas($idKelas)
    {
        $selectedKelas = Kelas::findOrFail($idKelas);
        $siswa = Siswa::orderBy('nama')
            ->where('kelas_id', $idKelas)
            ->paginate(10);
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $title = 'Data Siswa Kelas '.$selectedKelas->nama_kelas;

        return view('pages.admin.siswa.index', compact('siswa', 'kelas', 'title', 'selectedKelas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Tambah Siswa';
        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('pages.admin.siswa.create', compact('title', 'kelas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|unique:siswa,nis',
            'nama' => 'required',
            'kelas_id' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
            'nama_orang_tua' => 'required',
            'no_hp' => 'required',
            'foto' => 'nullable|image|max:2048',
        ], [
            'nis.required' => 'NIS harus diisi',
            'nis.unique' => 'NIS sudah terdaftar',
            'nama.required' => 'Nama Lengkap harus diisi',
            'kelas_id.required' => 'Kelas harus diisi',
            'tempat_lahir.required' => 'Tempat Lahir harus diisi',
            'tanggal_lahir.required' => 'Tanggal Lahir harus diisi',
            'jenis_kelamin' => 'Jenis Kelamin harus diisi',
            'alamat.required' => 'Alamat harus diisi',
            'nama_orang_tua.required' => 'Nama Orang Tua harus diisi',
            'no_hp.required' => 'No HP harus diisi',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('siswa/foto', 'public');
        }

        Siswa::create($validated);

        return redirect()->route('siswa.filter', $request->kelas_id)
            ->with('success', 'Data Siswa berhasil ditambahkan');
    }

    public function showImportForm()
    {
        $title = 'Import Data Siswa';

        return view('pages.admin.siswa.import', compact('title'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        try {
            Excel::import(new SiswaImport, $request->file('file'));

            return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diimport');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();

            $errorMessages = [];
            foreach ($failures as $failure) {
                $errorMessages[] = "Baris {$failure->row()}: {$failure->errors()[0]}";
            }

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan validasi:')
                ->with('errorMessages', $errorMessages);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: '.$e->getMessage());
        }
    }

    public function export($kelasId = null)
    {
        $kelas = $kelasId ? Kelas::findOrFail($kelasId) : null;
        $filename = $kelas
            ? 'data-siswa-kelas-'.$kelas->nama_kelas.'.xlsx'
            : 'data-siswa-semua-kelas.xlsx';

        return Excel::download(new SiswaExport($kelasId), $filename);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $title = 'Detail Siswa';
        $siswa = Siswa::findOrFail($id);
        $qrCode = QrCode::size(200)->generate($siswa->nis);

        return view('pages.admin.siswa.show', compact('title', 'siswa', 'qrCode'));
    }

    public function qrCodedownload($id)
    {
        $siswa = Siswa::findOrFail($id);
        $qrCodeContent = QrCode::format('png')->size(300)->size(300)
            ->margin(2)
            ->backgroundColor(255, 255, 255)
            ->color(0, 0, 0)
            ->generate($siswa->nis);
        $fileName = 'qr-code-'.$siswa->nama.'-'.$siswa->nis.'.png';

        return response($qrCodeContent)
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="'.$fileName.'"');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $title = 'Edit Siswa';
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $siswa = Siswa::findOrFail($id);

        return view('pages.admin.siswa.edit', compact('title', 'kelas', 'siswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nis' => 'required|unique:siswa,nis,'.$id,
            'nama' => 'required',
            'kelas_id' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
            'nama_orang_tua' => 'required',
            'no_hp' => 'required',
            'foto' => 'nullable|image|max:2048',
        ], [
            'nis.required' => 'NIS harus diisi',
            'nis.unique' => 'NIS sudah terdaftar',
            'nama.required' => 'Nama Lengkap harus diisi',
            'kelas_id.required' => 'Kelas harus diisi',
            'tempat_lahir.required' => 'Tempat Lahir harus diisi',
            'tanggal_lahir.required' => 'Tanggal Lahir harus diisi',
            'jenis_kelamin' => 'Jenis Kelamin harus diisi',
            'alamat.required' => 'Alamat harus diisi',
            'nama_orang_tua.required' => 'Nama Orang Tua harus diisi',
            'no_hp.required' => 'No HP harus diisi',
        ]);

        $siswa = Siswa::findOrFail($id);

        if ($request->hasFile('foto')) {
            if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
            }

            $validated['foto'] = $request->file('foto')->store('siswa/foto', 'public');
        }

        $siswa->update($validated);

        return redirect()->route('siswa.filter', $request->kelas_id)
            ->with('success', 'Data Siswa berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $kelasId = $siswa->kelas_id;
        $siswa->delete();

        return redirect()->route('siswa.filter', $kelasId)
            ->with('success', 'Data Siswa berhasil dihapus');
    }

    public function kartuPelajarDownload($id)
    {
        $siswa = Siswa::with('kelas')->findOrFail($id);
        $pengaturan = Pengaturan::first();

        $logoBase64 = $this->loadImageAsBase64FromStorage($pengaturan?->logo, [
            public_path('images/logo.png'),
            public_path('images/login.png'),
        ]);

        $fotoBase64 = $siswa->foto && Storage::disk('public')->exists($siswa->foto)
            ? base64_encode(file_get_contents(storage_path('app/public/'.ltrim($siswa->foto, '/'))))
            : null;

        $qrCodeBase64 = base64_encode(QrCode::format('png')
            ->size(150)
            ->margin(1)
            ->backgroundColor(255, 255, 255)
            ->color(0, 0, 0)
            ->generate($siswa->nis));

        $data = [
            'siswa' => $siswa,
            'qrCode' => $qrCodeBase64,
            'pengaturan' => $pengaturan,
            'logo' => $logoBase64,
            'foto' => $fotoBase64,
        ];

        $pdf = Pdf::loadView('kartu-pelajar', $data);
        $pdf->setPaper([0, 0, 242.64, 153.07]); // 85.6mm × 54mm (ID card landscape)
        $fileName = 'kartu-pelajar-'.$siswa->nis.'.pdf';

        return $pdf->download($fileName);
    }

    private function loadImageAsBase64FromStorage(?string $storagePath, array $fallbackPaths = []): string
    {
        if ($storagePath && Storage::disk('public')->exists($storagePath)) {
            return base64_encode(file_get_contents(storage_path('app/public/'.ltrim($storagePath, '/'))));
        }

        foreach ($fallbackPaths as $path) {
            if (file_exists($path)) {
                return base64_encode(file_get_contents($path));
            }
        }

        return '';
    }
}
