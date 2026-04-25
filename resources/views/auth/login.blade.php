<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login | PRESENSI SEKOLAH</title>

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

@php
    $sekolah = App\Models\Pengaturan::first();
@endphp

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
                        @if ($sekolah->logo)
                            <img src="{{ asset('storage/' . $sekolah->logo) }}" style="width: 80px; max-width: 100%"
                                alt="" class="d-block mb-2">
                        @endif
                        <h2 class="fw-bold mb-2">Selamat Datang Kembali</h2>
                        <p class="mb-4">Silahkan login untuk melanjutkan</p>

                        <form action="{{ route('login') }}" method="post">
                            @csrf

                            <div class="mb-3">
                                <label for="email">Alamat Email</label>
                                <input type="email" name="email" id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', 'admin@smp.sch.id') }}" placeholder="Masukkan Alamat Email"
                                    required autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="password">Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password" value="admin123"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Masukkan Password" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword"
                                        tabindex="-1" aria-label="Tampilkan/sembunyikan password">
                                        <i class="bx bx-show" id="toggleIcon"></i>
                                    </button>
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <button class="btn btn-primary justify-content-center w-100" type="submit" id="btnLogin">
                                Log In
                            </button>
                        </form>
                        <div class="mt-4 text-center">
                            <small class="text-secondary">
                                Bukan guru atau operator?
                                <a href="{{ route('siswa.dashboard') }}" class="text-primary text-decoration-none">
                                    Login sebagai Siswa
                                </a>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle show/hide password
        document.getElementById('togglePassword').addEventListener('click', function() {
            const input = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bx-show', 'bx-hide');
            } else {
                input.type = 'password';
                icon.classList.replace('bx-hide', 'bx-show');
            }
        });

        // Loading state on submit
        document.querySelector('form').addEventListener('submit', function() {
            const btn = document.getElementById('btnLogin');
            btn.disabled = true;
            btn.innerHTML =
                '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Memproses...';
        });
    </script>
</body>

</html>
