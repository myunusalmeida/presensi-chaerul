@extends('layouts.admin')

@section('content')
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 mb-3">
        <h2 class="text-dark fw-bold">Tahun Ajaran</h2>
        <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bx bx-plus"></i> Tambah Tahun Ajaran
        </button>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tahun Ajaran</th>
                            <th>Semester</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tahun_ajaran as $item)
                            <tr class="align-middle">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->tahun_ajaran }}</td>
                                <td>{{ $item->semester }}</td>
                                <td>{{ $item->tanggal_mulai ? $item->tanggal_mulai->translatedFormat('d F Y') : '-' }}</td>
                                <td>{{ $item->tanggal_selesai ? $item->tanggal_selesai->translatedFormat('d F Y') : '-' }}</td>
                                <td>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <button class="btn btn-warning btn-sm" type="button" data-bs-toggle="modal"
                                            data-bs-target="#editModal{{ $item->id }}">
                                            <i class="bx bx-edit"></i> Edit
                                        </button>
                                        <form action="{{ route('tahun-ajaran.destroy', $item->id) }}" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" type="submit"
                                                onclick="return confirm('Apakah kamu yakin ingin menghapus data ini?')">
                                                <i class="bx bx-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            {{-- Modal Edit --}}
                            <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Tahun Ajaran</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('tahun-ajaran.update', $item->id) }}" method="post">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Tahun Ajaran</label>
                                                    <input type="text" name="tahun_ajaran" class="form-control"
                                                        value="{{ old('tahun_ajaran', $item->tahun_ajaran) }}"
                                                        placeholder="contoh: 2024-2025">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Semester</label>
                                                    <select name="semester" class="form-select">
                                                        <option value="" disabled>-- Pilih Semester --</option>
                                                        <option value="Ganjil" @selected(old('semester', $item->semester) == 'Ganjil')>Ganjil</option>
                                                        <option value="Genap" @selected(old('semester', $item->semester) == 'Genap')>Genap</option>
                                                    </select>
                                                </div>
                                                <div class="row g-3">
                                                    <div class="col-6">
                                                        <label class="form-label">Tanggal Mulai</label>
                                                        <input type="date" name="tanggal_mulai" class="form-control"
                                                            value="{{ old('tanggal_mulai', $item->tanggal_mulai?->format('Y-m-d')) }}">
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label">Tanggal Selesai</label>
                                                        <input type="date" name="tanggal_selesai" class="form-control"
                                                            value="{{ old('tanggal_selesai', $item->tanggal_selesai?->format('Y-m-d')) }}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="bx bx-save"></i> Simpan Perubahan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Tidak ada data tahun ajaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal Tambah --}}
    <div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Tahun Ajaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('tahun-ajaran.store') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Tahun Ajaran</label>
                            <input type="text" name="tahun_ajaran" class="form-control"
                                value="{{ old('tahun_ajaran') }}" placeholder="contoh: 2024-2025">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Semester</label>
                            <select name="semester" class="form-select">
                                <option value="" disabled selected>-- Pilih Semester --</option>
                                <option value="Ganjil" @selected(old('semester') == 'Ganjil')>Ganjil</option>
                                <option value="Genap" @selected(old('semester') == 'Genap')>Genap</option>
                            </select>
                        </div>
                        <div class="row g-3">
                            <div class="col-6">
                                <label class="form-label">Tanggal Mulai</label>
                                <input type="date" name="tanggal_mulai" class="form-control"
                                    value="{{ old('tanggal_mulai') }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Tanggal Selesai</label>
                                <input type="date" name="tanggal_selesai" class="form-control"
                                    value="{{ old('tanggal_selesai') }}">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Simpan Baru
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
