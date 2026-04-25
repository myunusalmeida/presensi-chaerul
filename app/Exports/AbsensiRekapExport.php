<?php

namespace App\Exports;

use App\Models\Kelas;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AbsensiRekapExport implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    protected $kelas;
    protected $bulan;
    protected $tahun;

    public function __construct(Kelas $kelas, $bulan, $tahun)
    {
        $this->kelas = $kelas;
        $this->bulan = $bulan;
        $this->tahun = $tahun;
    }

    public function collection()
    {
        $data = [];

        foreach ($this->kelas->siswa as $siswa) {
            $data[] = [
                'nis' => $siswa->nis,
                'nama' => $siswa->nama,
                'jenis_kelamin' => $siswa->jenis_kelamin,
                'hadir' => $siswa->absensi()
                    ->whereMonth('tanggal', $this->bulan)
                    ->whereYear('tanggal', $this->tahun)
                    ->where('status', 'Hadir')
                    ->count(),
                'sakit' => $siswa->absensi()
                    ->whereMonth('tanggal', $this->bulan)
                    ->whereYear('tanggal', $this->tahun)
                    ->where('status', 'Sakit')
                    ->count(),
                'izin' => $siswa->absensi()
                    ->whereMonth('tanggal', $this->bulan)
                    ->whereYear('tanggal', $this->tahun)
                    ->where('status', 'Izin')
                    ->count(),
                'alpha' => $siswa->absensi()
                    ->whereMonth('tanggal', $this->bulan)
                    ->whereYear('tanggal', $this->tahun)
                    ->where('status', 'Alfa')
                    ->count(),
            ];
        }

        // Add totals row
        $totals = [
            'nis' => '',
            'nama' => '',
            'jenis_kelamin' => 'Total',
            'hadir' => collect($data)->sum('hadir'),
            'sakit' => collect($data)->sum('sakit'),
            'izin' => collect($data)->sum('izin'),
            'alpha' => collect($data)->sum('alpha'),
        ];

        $data[] = $totals;

        return collect($data);
    }

    public function headings(): array
    {
        return [
            'NIS',
            'Nama Siswa',
            'Jenis Kelamin',
            'Total Hadir',
            'Total Sakit',
            'Total Izin',
            'Total Alpha',
        ];
    }

    public function title(): string
    {
        return 'Rekap Absensi ' . $this->kelas->nama_kelas;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text
            1 => ['font' => ['bold' => true]],
            // Style the totals row
            count($this->kelas->siswa) + 2 => ['font' => ['bold' => true]],
        ];
    }
}
