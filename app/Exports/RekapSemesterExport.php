<?php

namespace App\Exports;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapSemesterExport implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected Kelas $kelas,
        protected TahunAjaran $tahunAjaran
    ) {}

    public function collection()
    {
        $rawStats = Absensi::where('kelas_id', $this->kelas->id)
            ->whereBetween('tanggal', [$this->tahunAjaran->tanggal_mulai, $this->tahunAjaran->tanggal_selesai])
            ->selectRaw('siswa_id, status, COUNT(*) as total')
            ->groupBy('siswa_id', 'status')
            ->get()
            ->groupBy('siswa_id');

        $rows = $this->kelas->siswa->map(function ($siswa) use ($rawStats) {
            $stats = $rawStats->get($siswa->id, collect());
            return [
                'nis'           => $siswa->nis,
                'nama'          => $siswa->nama,
                'jenis_kelamin' => $siswa->jenis_kelamin,
                'hadir'         => $stats->where('status', 'Hadir')->sum('total'),
                'sakit'         => $stats->where('status', 'Sakit')->sum('total'),
                'izin'          => $stats->where('status', 'Izin')->sum('total'),
                'alfa'          => $stats->where('status', 'Alfa')->sum('total'),
            ];
        });

        $rows->push([
            'nis'           => '',
            'nama'          => 'TOTAL',
            'jenis_kelamin' => '',
            'hadir'         => $rows->sum('hadir'),
            'sakit'         => $rows->sum('sakit'),
            'izin'          => $rows->sum('izin'),
            'alfa'          => $rows->sum('alfa'),
        ]);

        return $rows;
    }

    public function headings(): array
    {
        return ['NIS', 'Nama Siswa', 'Jenis Kelamin', 'Total Hadir', 'Total Sakit', 'Total Izin', 'Total Alfa'];
    }

    public function title(): string
    {
        return 'Sem' . $this->tahunAjaran->semester . ' ' . $this->tahunAjaran->tahun_ajaran;
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $this->kelas->siswa->count() + 2; // baris header + baris total
        return [
            1        => ['font' => ['bold' => true]],
            $lastRow => ['font' => ['bold' => true]],
        ];
    }
}
