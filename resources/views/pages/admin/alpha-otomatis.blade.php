@extends('layouts.admin')

@section('content')
    <h2 class="font-bold mb-3">{{ $title }}</h2>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('warning'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            {{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card border-0">
                <div class="card-body p-4">
                    <h5 class="mb-1">Isi Alpha Manual</h5>
                    <p class="text-muted small mb-4">
                        Pilih tanggal, lalu klik tombol di bawah. Semua siswa yang belum tercatat absensinya
                        pada tanggal tersebut akan otomatis dicatat sebagai <strong>Alfa</strong>.
                        Siswa yang sudah absen (Hadir/Izin/Sakit/Alfa) tidak akan terpengaruh.
                    </p>

                    <form action="{{ route('admin.alpha-otomatis.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="tanggal" class="form-label fw-semibold">Tanggal</label>
                            <input type="date" class="form-control @error('tanggal') is-invalid @enderror"
                                id="tanggal" name="tanggal"
                                value="{{ old('tanggal', today()->toDateString()) }}"
                                max="{{ today()->toDateString() }}">
                            @error('tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Akhir pekan akan dilewati secara otomatis.</div>
                        </div>

                        <button type="submit" class="btn btn-danger">
                            <i class="bx bx-check-circle me-1"></i> Isi Alpha Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 h-100">
                <div class="card-body p-4">
                    <h5 class="mb-3">Catatan</h5>
                    <ul class="list-unstyled text-muted small">
                        <li class="mb-2">
                            <i class="bx bx-time-five me-1 text-primary"></i>
                            <strong>Otomatis:</strong> Scheduler berjalan setiap hari pukul <strong>16:00</strong>
                            untuk mengisi Alfa hari itu secara otomatis.
                        </li>
                        <li class="mb-2">
                            <i class="bx bx-calendar-x me-1 text-warning"></i>
                            <strong>Akhir pekan:</strong> Sabtu dan Minggu dilewati, tidak ada proses absensi.
                        </li>
                        <li class="mb-2">
                            <i class="bx bx-shield-check me-1 text-success"></i>
                            <strong>Aman diulang:</strong> Siswa yang sudah absen tidak akan ditimpa.
                        </li>
                        <li class="mb-2">
                            <i class="bx bx-info-circle me-1 text-info"></i>
                            <strong>Tahun ajaran:</strong> Hanya siswa dalam tahun ajaran yang aktif pada
                            tanggal yang dipilih yang akan diproses.
                        </li>
                    </ul>

                    <hr>
                    <p class="text-muted small mb-1">Untuk menjalankan via terminal:</p>
                    <code class="d-block bg-light rounded p-2 small">
                        php artisan absensi:isi-alpha<br>
                        php artisan absensi:isi-alpha --tanggal=2026-03-28
                    </code>
                </div>
            </div>
        </div>
    </div>
@endsection
