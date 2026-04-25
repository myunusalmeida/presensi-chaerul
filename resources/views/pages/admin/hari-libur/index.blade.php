@extends('layouts.admin')

@section('content')
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 mb-3">
        <h2 class="fw-bold mb-0">{{ $title }}</h2>
        <a href="{{ route('admin.hari-libur.create') }}" class="btn btn-primary">
            <i class="bx bx-plus"></i> Tambah Hari Libur
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal</th>
                            <th>Hari</th>
                            <th>Keterangan</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($hariLibur as $item)
                            <tr class="align-middle">
                                <td>{{ $hariLibur->firstItem() + $loop->index }}</td>
                                <td>{{ $item->tanggal->translatedFormat('d F Y') }}</td>
                                <td>{{ $item->tanggal->translatedFormat('l') }}</td>
                                <td>{{ $item->keterangan }}</td>
                                <td>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <a href="{{ route('admin.hari-libur.edit', $item) }}" class="btn btn-sm btn-warning">
                                            <i class="bx bx-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.hari-libur.destroy', $item) }}" method="POST"
                                            onsubmit="return confirm('Hapus hari libur ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger" type="submit">
                                                <i class="bx bx-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada data hari libur.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $hariLibur->links() }}
            </div>
        </div>
    </div>
@endsection
