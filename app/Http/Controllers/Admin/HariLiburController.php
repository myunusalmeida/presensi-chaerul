<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HariLibur;
use Illuminate\Http\Request;

class HariLiburController extends Controller
{
    public function index()
    {
        $title     = 'Hari Libur';
        $hariLibur = HariLibur::orderBy('tanggal', 'desc')->paginate(15);
        return view('pages.admin.hari-libur.index', compact('title', 'hariLibur'));
    }

    public function create()
    {
        $title = 'Tambah Hari Libur';
        return view('pages.admin.hari-libur.create', compact('title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal'    => 'required|date|unique:hari_libur,tanggal',
            'keterangan' => 'required|string|max:255',
        ], [
            'tanggal.unique' => 'Tanggal ini sudah terdaftar sebagai hari libur.',
        ]);

        HariLibur::create($request->only('tanggal', 'keterangan'));

        return redirect()->route('admin.hari-libur.index')->with('success', 'Hari libur berhasil ditambahkan.');
    }

    public function edit(HariLibur $hariLibur)
    {
        $title = 'Edit Hari Libur';
        return view('pages.admin.hari-libur.edit', compact('title', 'hariLibur'));
    }

    public function update(Request $request, HariLibur $hariLibur)
    {
        $request->validate([
            'tanggal'    => 'required|date|unique:hari_libur,tanggal,' . $hariLibur->id,
            'keterangan' => 'required|string|max:255',
        ], [
            'tanggal.unique' => 'Tanggal ini sudah terdaftar sebagai hari libur.',
        ]);

        $hariLibur->update($request->only('tanggal', 'keterangan'));

        return redirect()->route('admin.hari-libur.index')->with('success', 'Hari libur berhasil diperbarui.');
    }

    public function destroy(HariLibur $hariLibur)
    {
        $hariLibur->delete();
        return redirect()->route('admin.hari-libur.index')->with('success', 'Hari libur berhasil dihapus.');
    }
}
