@extends('layouts.admin')

@section('content')
    <div class="d-flex align-items-center gap-2 mb-3">
        <a href="{{ route('admin.hari-libur.index') }}" class="btn btn-light border btn-sm">
            <i class="bx bx-arrow-back"></i>
        </a>
        <h2 class="fw-bold mb-0">{{ $title }}</h2>
    </div>

    <div class="card border-0">
        <div class="card-body p-4" style="max-width: 480px;">
            <form action="{{ route('admin.hari-libur.update', $hariLibur) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="tanggal" class="form-label fw-semibold">Tanggal</label>
                    <input type="date" class="form-control @error('tanggal') is-invalid @enderror"
                        id="tanggal" name="tanggal" value="{{ old('tanggal', $hariLibur->tanggal->format('Y-m-d')) }}">
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="keterangan" class="form-label fw-semibold">Keterangan</label>
                    <input type="text" class="form-control @error('keterangan') is-invalid @enderror"
                        id="keterangan" name="keterangan" value="{{ old('keterangan', $hariLibur->keterangan) }}"
                        placeholder="contoh: Hari Raya Idul Fitri">
                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bx bx-save"></i> Perbarui
                </button>
            </form>
        </div>
    </div>
@endsection
