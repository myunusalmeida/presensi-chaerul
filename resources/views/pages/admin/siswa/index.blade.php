@extends('layouts.admin')

@section('content')
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 mb-3">
        <h2 class="text-dark fw-bold">{{ $title }}</h2>

        <div class="d-flex gap-2 flex-wrap justify-content-end">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importModal">
                Import Excel
            </button>
            <div class="dropdown">
                <button class="btn btn-light border dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    Filter Kelas
                </button>
                <ul class="dropdown-menu">
                    @foreach ($kelas as $itemKelas)
                        <li>
                            <a href="{{ route('siswa.filter', $itemKelas->id) }}" class="dropdown-item">
                                {{ $itemKelas->nama_kelas }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <a href="{{ route('siswa.create') }}" class="btn btn-primary">
                <i class="bx bx-plus"></i> Tambah Siswa
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('siswa.index') }}" method="GET" class="mb-4 d-flex flex-column flex-sm-row gap-2">
        <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama atau NIS"
            value="{{ request('search') }}">
        <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">Cari</button>
            <a href="{{ route('siswa.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="card border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kelas</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Jenis Kelamin</th>
                            <th>Nama Wali</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($siswa as $item)
                            <tr class="align-middle">
                                <td>{{ $loop->iteration + $siswa->firstItem() - 1 }}</td>
                                <td>{{ $item->kelas->nama_kelas }}</td>
                                <td>{{ $item->nis }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->jenis_kelamin }}</td>
                                <td>{{ $item->nama_orang_tua }}</td>
                                <td>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <a href="{{ route('siswa.show', $item->id) }}" class="btn btn-success btn-sm">
                                            <i class="bx bx-file-find"></i> Detail
                                        </a>
                                        <a href="{{ route('siswa.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                            <i class="bx bx-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('siswa.destroy', $item->id) }}" method="post">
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
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Tidak ada data siswa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $siswa->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    <div class="modal fade" id="importModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Import Data Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('siswa.import') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="file">File Excel</label>
                            <input type="file" name="file" id="file" class="form-control" accept=".xlsx, .xls"
                                required>
                            <div class="form-text">Format file: .xlsx, .xls</div>
                        </div>
                        <div class="alert alert-info">
                            <p class="mb-0 fw-semibold">Catatan</p>
                            <ul class="mb-0">
                                <li>Pastikan format excel sesuai dengan template</li>
                                <li>Kolom wajib diisi: NIS, Nama, Kelas, Tempat Lahir, Tanggal Lahir, Jenis Kelamin, Alamat,
                                    Nama Orang Tua, Nomor HP</li>
                                <li>Nama kelas harus sesuai dengan yang ada di sistem</li>
                            </ul>
                        </div>
                        <a download href="{{ asset('contoh-format-import-siswa.xlsx') }}"
                            class="btn btn-outline-primary text-center">
                            <i class="bx bx-download"></i> Download Template Excel
                        </a>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-primary" type="submit">Import</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
