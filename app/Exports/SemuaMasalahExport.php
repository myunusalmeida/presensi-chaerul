<?php

namespace App\Exports;

use App\Models\Kelas;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SemuaMasalahExport implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    protected $bulan;
    protected $tahun;

    public function __construct($bulan, $tahun)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
    }

    public function collection()
    {
        $kelas = Kelas::with(['siswa' => function ($query) {
            $query->with(['absensi' => function ($q) {
                $q->whereMonth('tanggal', $this->bulan)
                    ->whereYear('tanggal', $this->tahun);
            }]);
        }])->get();

        $data = collect();

        foreach ($kelas as $k) {
            $siswaBermasalah = $k->siswa->filter(function ($item) {
                $alpha = $item->absensi->where('status', 'Alfa')->count();
                $sakit = $item->absensi->where('status', 'Sakit')->count();
                $izin = $item->absensi->where('status', 'Izin')->count();

                return $alpha >= 3 || $sakit >= 5 || $izin >= 3;
            })->map(function ($item) use ($k) {
                $hadir = $item->absensi->where('status', 'Hadir')->count();
                $sakit = $item->absensi->where('status', 'Sakit')->count();
                $izin = $item->absensi->where('status', 'Izin')->count();
                $alpha = $item->absensi->where('status', 'Alfa')->count();

                $masalah = [];
                if ($alpha >= 3) $masalah[] = 'Alpha (' . $alpha . ')';
                if ($sakit >= 5) $masalah[] = 'Sakit (' . $sakit . ')';
                if ($izin >= 3) $masalah[] = 'Izin (' . $izin . ')';

                return [
                    'kelas' => $k->nama_kelas,
                    'nis' => $item->nis,
                    'nama' => $item->nama,
                    'jenis_kelamin' => $item->jenis_kelamin,
                    'hadir' => $hadir,
                    'sakit' => $sakit,
                    'izin' => $izin,
                    'alpha' => $alpha,
                    'masalah' => implode(', ', $masalah),
                ];
            });

            $data = $data->merge($siswaBermasalah);
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'Kelas',
            'NIS',
            'Nama Siswa',
            'Jenis Kelamin',
            'Hadir',
            'Sakit',
            'Izin',
            'Alpha',
            'Keterangan Masalah',
        ];
    }

    public function title(): string
    {
        return 'Semua Siswa Bermasalah';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
