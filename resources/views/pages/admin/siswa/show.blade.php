@extends('layouts.admin')

@section('content')
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 mb-4">
        <h2 class="fw-bold mb-0">{{ $title }}</h2>
        <div class="d-flex gap-1 flex-wrap">
            <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn btn-warning btn-sm">
                <i class="bx bx-edit"></i> Edit
            </a>
            <a href="{{ route('siswa.index') }}" class="btn btn-light border">
                <i class="bx bx-arrow-back"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-8">
            <div class="card border-0">
                <div class="card-body">
                    <h5 class="mb-4 fw-semibold">Informasi Siswa</h5>
                    @if ($siswa->foto)
                        <div class="mb-4 text-center">
                            <img src="{{ asset('storage/' . $siswa->foto) }}" alt="Foto {{ $siswa->nama }}"
                                class="img-fluid rounded" style="max-height: 200px; object-fit: cover;">
                        </div>
                    @endif
                    <div class="mb-3">
                        <p class="mb-0 text-secondary">Kelas</p>
                        <p class="mb-0 fw-medium">Kelas {{ $siswa->kelas->nama_kelas }}</p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-0 text-secondary">NIS</p>
                        <p class="mb-0 fw-medium">{{ $siswa->nis }}</p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-0 text-secondary">Nama Lengkap</p>
                        <p class="mb-0 fw-medium">{{ $siswa->nama }}</p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-0 text-secondary">Jenis Kelamin</p>
                        <p class="mb-0 fw-medium">{{ $siswa->jenis_kelamin }}</p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-0 text-secondary">Tanggal Lahir</p>
                        <p class="mb-0 fw-medium">{{ $siswa->tanggal_lahir }}</p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-0 text-secondary">Tempat Lahir</p>
                        <p class="mb-0 fw-medium">{{ $siswa->tempat_lahir }}</p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-0 text-secondary">Alamat</p>
                        <p class="mb-0 fw-medium">{{ $siswa->alamat }}</p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-0 text-secondary">Nama Orang Tua</p>
                        <p class="mb-0 fw-medium">{{ $siswa->nama_orang_tua }}</p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-0 text-secondary">No HP Orang Tua</p>
                        <p class="mb-0 fw-medium">{{ $siswa->no_hp }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0">
                <div class="card-body">
                    <h5 class="mb-4 fw-semibold">QR Code Siswa</h5>
                    <div class="d-flex justify-content-center mb-5">
                        {!! $qrCode !!}
                    </div>
                    <a href="{{ route('siswa.qr-code.download', $siswa->id) }}"
                        class="btn btn-primary mx-auto w-100 d-flex justify-content-center mb-2" style="width: max-content">
                        <i class="bx bx-download"></i> Download
                    </a>
                    <a href="{{ route('siswa.kartu-pelajar.download', $siswa->id) }}"
                        class="btn btn-success mx-auto w-100 d-flex justify-content-center align-items-center gap-1" style="width: max-content">
                        <i class="bx bx-user-pin"></i> Download Kartu Pelajar
                        <span class="badge bg-warning text-dark ms-1" style="font-size: 10px;">Preview</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
