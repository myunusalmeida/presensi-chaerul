@extends('layouts.admin')

@section('content')
    <h2 class="fw-bold mb-3">Rekap Absensi</h2>

    <div class="card border-0">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nama Kelas</th>
                            <th>Pilih Semester</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse (Auth::user()->waliKelas->kelas as $item)
                            <tr class="align-middle">
                                <td>{{ $item->nama_kelas }}</td>
                                <td>
                                    <form action="{{ route('rekap-absensi.show', $item->id) }}" method="get"
                                        class="d-flex gap-2 align-items-center">
                                        <select name="tahun_ajaran_id" class="form-select" style="min-width: 280px;"
                                            required>
                                            <option value="" disabled selected>-- Pilih Semester --</option>
                                            @foreach ($tahunAjaran as $ta)
                                                <option value="{{ $ta->id }}">{{ $ta->label }}</option>
                                            @endforeach
                                        </select>
                                        <button class="btn btn-primary" type="submit">Lihat Rekap</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Tidak ada kelas yang dipegang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
