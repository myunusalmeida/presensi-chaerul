@extends('layouts.admin')

@section('content')
    <h2 class="fw-bold mb-3">{{ $title }}</h2>
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="card border-0">
        <div class="card-body">
            <form action="{{ route('pengaturan.update') }}" enctype="multipart/form-data" method="post">
                @csrf
                {{-- Jaga agar fonnte_token tidak terhapus saat form info sekolah disimpan --}}
                <input type="hidden" name="fonnte_token" value="{{ $pengaturan->fonnte_token }}">

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="nama_sekolah" class="form-label">Nama Sekolah</label>
                        <input type="text" name="nama_sekolah" id="nama_sekolah"
                            value="{{ old('nama_sekolah', $pengaturan->nama_sekolah) }}"
                            class="form-control @error('nama_sekolah') is-invalid @enderror">
                        @error('nama_sekolah')
                            <span class="invalid-feedback" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="logo" class="form-label">Logo</label>
                        <input type="file" accept="image/*" name="logo" id="logo"
                            class="form-control @error('logo') is-invalid @enderror">
                        @error('logo')
                            <span class="invalid-feedback" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                        @if ($pengaturan->logo)
                            <div class="mt-2">
                                <p class="mb-1 fw-semibold">Logo saat ini:</p>
                                <img src="{{ asset('storage/' . $pengaturan->logo) }}" alt="Logo sekolah"
                                    class="img-fluid rounded" style="max-width: 150px;">
                            </div>
                        @endif
                    </div>
                    <div class="col-12">
                        <label for="alamat" class="form-label">Alamat Sekolah</label>
                        <input type="text" name="alamat" id="alamat" value="{{ old('alamat', $pengaturan->alamat) }}"
                            class="form-control @error('alamat') is-invalid @enderror">
                        @error('alamat')
                            <span class="invalid-feedback" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="jam_masuk" class="form-label">Jam Masuk</label>
                        <input type="time" name="jam_masuk" id="jam_masuk"
                            value="{{ old('jam_masuk', $pengaturan->jam_masuk) }}"
                            class="form-control @error('jam_masuk') is-invalid @enderror">
                        @error('jam_masuk')
                            <span class="invalid-feedback" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="jam_pulang" class="form-label">Jam Pulang</label>
                        <input type="time" name="jam_pulang" id="jam_pulang"
                            value="{{ old('jam_pulang', $pengaturan->jam_pulang) }}"
                            class="form-control @error('jam_pulang') is-invalid @enderror">
                        @error('jam_pulang')
                            <span class="invalid-feedback" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="kepala_sekolah" class="form-label">Kepala Sekolah</label>
                        <input type="text" name="kepala_sekolah" id="kepala_sekolah"
                            value="{{ old('kepala_sekolah', $pengaturan->kepala_sekolah) }}"
                            class="form-control @error('kepala_sekolah') is-invalid @enderror">
                        @error('kepala_sekolah')
                            <span class="invalid-feedback" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>
                <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    {{-- Fonnte / WhatsApp Notification --}}
    <div class="card border-0 mt-4">
        <div class="card-body">
            <div class="d-flex align-items-center gap-2 mb-1">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" width="22" height="22" class="text-success">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                </svg>
                <h5 class="fw-bold mb-0">Notifikasi WhatsApp (Fonnte)</h5>
            </div>
            <p class="text-muted small mb-4">
                Token ini digunakan untuk mengirim notifikasi WhatsApp otomatis ke orang tua siswa saat absensi masuk/pulang.
            </p>

            {{-- Info cara mendapatkan token --}}
            <div class="alert alert-light border mb-4">
                <p class="fw-semibold mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" width="18" height="18" class="me-1">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                    </svg>
                    Cara mendapatkan Fonnte Token:
                </p>
                <ol class="mb-0 small ps-3">
                    <li class="mb-1">Daftar atau login ke <strong>fonnte.com</strong></li>
                    <li class="mb-1">Hubungkan nomor WhatsApp Anda (scan QR Code di dashboard Fonnte)</li>
                    <li class="mb-1">Setelah terhubung, buka menu <strong>Device</strong> → klik nomor yang aktif</li>
                    <li>Salin <strong>Token</strong> yang tersedia, lalu paste di kolom di bawah ini</li>
                </ol>
            </div>

            {{-- Warning --}}
            <div class="alert alert-warning d-flex gap-2 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" width="20" height="20" class="flex-shrink-0 mt-1">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
                <div class="small">
                    <p class="fw-semibold mb-1">Perhatian sebelum menggunakan Fonnte:</p>
                    <ul class="mb-0 ps-3">
                        <li class="mb-1">Setiap pesan WhatsApp yang terkirim akan <strong>mengurangi kuota</strong> akun Fonnte Anda. Pastikan kuota mencukupi.</li>
                        <li class="mb-1">Nomor WhatsApp yang dihubungkan <strong>harus tetap aktif dan terhubung</strong> ke internet agar notifikasi terkirim.</li>
                        <li class="mb-1">Jangan bagikan token ini kepada siapapun — token bersifat <strong>rahasia</strong> dan dapat disalahgunakan untuk mengirim pesan massal.</li>
                        <li>Jika token dikosongkan, notifikasi WhatsApp akan <strong>dinonaktifkan</strong> tanpa mempengaruhi fungsi absensi lainnya.</li>
                    </ul>
                </div>
            </div>

            {{-- Input token --}}
            <form action="{{ route('pengaturan.update') }}" method="post">
                @csrf
                {{-- Pertahankan data info sekolah --}}
                <input type="hidden" name="nama_sekolah"   value="{{ $pengaturan->nama_sekolah }}">
                <input type="hidden" name="alamat"         value="{{ $pengaturan->alamat }}">
                <input type="hidden" name="jam_masuk"      value="{{ $pengaturan->jam_masuk }}">
                <input type="hidden" name="jam_pulang"     value="{{ $pengaturan->jam_pulang }}">
                <input type="hidden" name="kepala_sekolah" value="{{ $pengaturan->kepala_sekolah }}">
                <div class="mb-3">
                    <label for="fonnte_token" class="form-label fw-semibold">Fonnte Token</label>
                    <div class="input-group">
                        <input type="password" name="fonnte_token" id="fonnte_token"
                            value="{{ old('fonnte_token', $pengaturan->fonnte_token) }}"
                            class="form-control font-monospace @error('fonnte_token') is-invalid @enderror"
                            placeholder="Paste token Fonnte di sini...">
                        <button class="btn btn-outline-secondary" type="button" id="toggleToken"
                            style="border-radius: 0 10px 10px 0">
                            <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" width="18" height="18">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                        </button>
                    </div>
                    @if ($pengaturan->fonnte_token)
                        <p class="text-success small mt-1 mb-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" width="14" height="14" class="me-1">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                            Token sudah dikonfigurasi. Kosongkan untuk menonaktifkan notifikasi WhatsApp.
                        </p>
                    @else
                        <p class="text-muted small mt-1 mb-0">Notifikasi WhatsApp belum aktif. Isi token untuk mengaktifkan.</p>
                    @endif
                    @error('fonnte_token')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                <button class="btn btn-primary" type="submit">Simpan Token</button>
            </form>
        </div>
    </div>
@endsection

@push('addon-script')
<script>
    document.getElementById('toggleToken').addEventListener('click', function () {
        const input = document.getElementById('fonnte_token');
        const icon  = document.getElementById('eyeIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />`;
        } else {
            input.type = 'password';
            icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />`;
        }
    });
</script>
@endpush
