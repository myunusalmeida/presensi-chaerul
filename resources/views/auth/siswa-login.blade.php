<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa | PRESENSI SEKOLAH</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

@php $sekolah = App\Models\Pengaturan::first(); @endphp

<body class="bg-body-tertiary">
    <div class="container-fluid p-0">
        <div class="row align-items-center g-0 min-vh-100">
            <div class="col-md-6 d-none d-md-block">
                <img src="{{ asset('images/login.jpg') }}" alt="Login page"
                    style="height: 100vh; width: 100%; object-fit: cover">
            </div>
            <div class="col-12 col-md-6">
                <div class="row justify-content-center">
                    <div class="col-10 col-lg-9 py-5">
                        @if ($sekolah?->logo)
                            <img src="{{ asset('storage/' . $sekolah->logo) }}" style="width: 80px; max-width: 100%"
                                alt="" class="d-block mb-2">
                        @endif
                        <h2 class="fw-bold mb-1">Portal Siswa</h2>
                        <p class="text-secondary mb-4">Masukkan NIS untuk melihat data kehadiran Anda</p>

                        <form action="{{ route('siswa.login') }}" method="post">
                            @csrf

                            <div class="mb-3">
                                <label for="nis" class="form-label">Nomor Induk Siswa (NIS)</label>
                                <input type="text" name="nis" id="nis"
                                    class="form-control @error('nis') is-invalid @enderror" value="{{ old('nis') }}"
                                    placeholder="Contoh: 12345" required autofocus>

                                @error('nis')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <button class="btn btn-primary justify-content-center w-100 py-2" type="submit"
                                id="btnLogin">
                                Masuk
                            </button>
                        </form>

                        <div class="mt-4 text-center">
                            <small class="text-secondary">
                                Bukan siswa?
                                <a href="{{ route('login') }}" class="text-primary text-decoration-none">Login sebagai
                                    Guru / Admin</a>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelector('form').addEventListener('submit', function() {
            const btn = document.getElementById('btnLogin');
            btn.disabled = true;
            btn.innerHTML =
                '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Memproses...';
        });
    </script>
</body>

</html>
