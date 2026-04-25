<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class TahunAjaranController extends Controller
{
    public function index()
    {
        $tahun_ajaran = TahunAjaran::orderBy('tanggal_mulai', 'DESC')->get();
        $title = 'Data Tahun Ajaran';
        return view('pages.admin.tahun-ajaran.index', compact('tahun_ajaran', 'title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun_ajaran'   => 'required|string',
            'semester'       => 'required|in:Ganjil,Genap',
            'tanggal_mulai'  => 'required|date',
            'tanggal_selesai'=> 'required|date|after:tanggal_mulai',
        ], [
            'tahun_ajaran.required'    => 'Tahun Ajaran harus diisi',
            'semester.required'        => 'Semester harus dipilih',
            'tanggal_mulai.required'   => 'Tanggal Mulai harus diisi',
            'tanggal_selesai.required' => 'Tanggal Selesai harus diisi',
            'tanggal_selesai.after'    => 'Tanggal Selesai harus setelah Tanggal Mulai',
        ]);

        TahunAjaran::create($request->only(['tahun_ajaran', 'semester', 'tanggal_mulai', 'tanggal_selesai']));
        return redirect()->back()->with('success', 'Tahun Ajaran berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tahun_ajaran'   => 'required|string',
            'semester'       => 'required|in:Ganjil,Genap',
            'tanggal_mulai'  => 'required|date',
            'tanggal_selesai'=> 'required|date|after:tanggal_mulai',
        ], [
            'tahun_ajaran.required'    => 'Tahun Ajaran harus diisi',
            'semester.required'        => 'Semester harus dipilih',
            'tanggal_mulai.required'   => 'Tanggal Mulai harus diisi',
            'tanggal_selesai.required' => 'Tanggal Selesai harus diisi',
            'tanggal_selesai.after'    => 'Tanggal Selesai harus setelah Tanggal Mulai',
        ]);

        TahunAjaran::findOrFail($id)->update(
            $request->only(['tahun_ajaran', 'semester', 'tanggal_mulai', 'tanggal_selesai'])
        );
        return redirect()->back()->with('success', 'Tahun Ajaran berhasil diperbarui');
    }

    public function destroy($id)
    {
        TahunAjaran::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Tahun Ajaran berhasil dihapus');
    }
}
