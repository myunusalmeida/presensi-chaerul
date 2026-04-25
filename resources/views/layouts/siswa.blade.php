<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Portal Siswa' }} | Presensi Sekolah</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-white bg-white shadow-sm sticky-top">
        <div class="container">
            @if ($pengaturanApp?->logo)
                <a class="navbar-brand" href="{{ route('siswa.dashboard') }}">
                    <img src="{{ asset('storage/' . $pengaturanApp->logo) }}"
                        alt="{{ $pengaturanApp->nama_sekolah ?? 'Presensi' }}"
                        style="height: 32px; width: auto; object-fit: contain;">
                </a>
            @else
                <a class="navbar-brand fw-bold" href="{{ route('siswa.dashboard') }}">
                    {{ $pengaturanApp->nama_sekolah ?? 'Presensi Sekolah' }}
                </a>
            @endif

            <div class="d-flex align-items-center gap-2">
                <span class="d-none d-sm-inline text-secondary small">
                    {{ Auth::guard('siswa')->user()->nama }}
                </span>
                <a href="{{ route('siswa.scan') }}" class="btn btn-primary btn-sm">
                    <i class="bx bx-qr-scan me-1"></i> Scan QR
                </a>
                <form action="{{ route('siswa.logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm">
                        <i class="bx bx-log-out me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    @hasSection('full-content')
        @yield('full-content')
    @else
        <div class="container py-4">
            @yield('content')
        </div>
    @endif

    @stack('addon-script')
</body>

</html>
