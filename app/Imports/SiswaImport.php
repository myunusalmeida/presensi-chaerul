<?php

namespace App\Imports;

use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Validator;

class SiswaImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Validasi data
            Validator::make($row->toArray(), [
                'nis' => 'required|unique:siswa,nis',
                'nama' => 'required',
                'kelas' => 'required',
                'tempat_lahir' => 'required',
                'tanggal_lahir' => 'required',
                'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
                'alamat' => 'required',
                'nama_orang_tua' => 'required',
                'no_hp' => 'required',
            ], [
                // Message bahasa indonesia
                'nis.required' => 'NIS harus diisi',
                'nis.unique' => 'NIS sudah terdaftar',
                'nama.required' => 'Nama Lengkap harus diisi',
                'kelas.required' => 'Kelas harus diisi',
                'tempat_lahir.required' => 'Tempat Lahir harus diisi',
                'tanggal_lahir.required' => 'Tanggal Lahir harus diisi',
            ])->validate();

            // Cari kelas berdasarkan nama
            $kelas = Kelas::where('nama_kelas', $row['kelas'])->first();

            if (!$kelas) {
                throw new \Exception("Kelas {$row['kelas']} tidak ditemukan");
            }

            // Buat siswa baru
            Siswa::create([
                'nis' => $row['nis'],
                'nama' => $row['nama'],
                'kelas_id' => $kelas->id,
                'tempat_lahir' => $row['tempat_lahir'],
                'tanggal_lahir' => $row['tanggal_lahir'],
                'jenis_kelamin' => $row['jenis_kelamin'],
                'alamat' => $row['alamat'],
                'nama_orang_tua' => $row['nama_orang_tua'],
                'no_hp' => $row['no_hp'],
            ]);
        }
    }
}
