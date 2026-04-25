@extends('layouts.admin')

@section('content')
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 mb-3">
        <div>
            <h2 class="text-dark fw-bold mb-0">{{ $kelas->nama_kelas }}</h2>
            <p class="text-muted mb-0 small">
                Semester {{ $tahunAjaran->semester }} — {{ $tahunAjaran->tahun_ajaran }}
                &nbsp;·&nbsp;
                {{ $tahunAjaran->tanggal_mulai?->translatedFormat('d M Y') }} s/d {{ $tahunAjaran->tanggal_selesai?->translatedFormat('d M Y') }}
            </p>
        </div>
        <div class="d-flex gap-1 flex-wrap">
            <a href="{{ route('admin.rekap-absensi.export', ['id' => $kelas->id, 'tahun_ajaran_id' => $tahunAjaran->id]) }}"
                class="btn btn-danger">
                <i class='bx bxs-file-pdf'></i> Export PDF
            </a>
            <a href="{{ route('admin.rekap-absensi.export-excel', ['id' => $kelas->id, 'tahun_ajaran_id' => $tahunAjaran->id]) }}"
                class="btn btn-success">
                <i class='bx bxs-file-export'></i> Export Excel
            </a>
            <a href="{{ route('admin.rekap-absensi.index') }}" class="btn btn-light border">
                <i class="bx bx-arrow-back"></i> Kembali
            </a>
        </div>
    </div>

    <div class="card border-0">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Jenis Kelamin</th>
                            <th>Total Hadir</th>
                            <th>Total Sakit</th>
                            <th>Total Izin</th>
                            <th>Total Alfa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($statsPerSiswa as $index => $row)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $row['siswa']->nis }}</td>
                                <td>{{ $row['siswa']->nama }}</td>
                                <td>{{ $row['siswa']->jenis_kelamin }}</td>
                                <td>{{ $row['hadir'] }}</td>
                                <td>{{ $row['sakit'] }}</td>
                                <td>{{ $row['izin'] }}</td>
                                <td>{{ $row['alfa'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Tidak ada data absensi pada semester ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <th colspan="4">Total</th>
                            <th>{{ $statsPerSiswa->sum('hadir') }}</th>
                            <th>{{ $statsPerSiswa->sum('sakit') }}</th>
                            <th>{{ $statsPerSiswa->sum('izin') }}</th>
                            <th>{{ $statsPerSiswa->sum('alfa') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
