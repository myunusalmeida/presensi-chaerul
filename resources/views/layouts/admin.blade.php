<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }} | Presensi Sekolah</title>

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body class="bg-light" id="appBody">
    {{-- Mobile topbar --}}
    <nav class="d-flex d-md-none align-items-center justify-content-between px-3 py-2 bg-white shadow-sm sticky-top"
        style="z-index: 400;">
        @if (!empty($pengaturanApp?->logo))
            <a href="#" class="text-decoration-none">
                <img src="{{ asset('storage/' . $pengaturanApp->logo) }}"
                    alt="{{ $pengaturanApp->nama_sekolah ?? 'Presensi' }}"
                    style="height: 32px; width: auto; object-fit: contain;">
            </a>
        @else
            <a href="#" class="text-dark text-decoration-none fw-bold">
                {{ $pengaturanApp->nama_sekolah ?? 'Presensi' }}
            </a>
        @endif
        <button class="btn btn-light p-2" type="button" onclick="toggleSidebar()" aria-label="Buka menu"
            style="z-index: 999">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" width="20" height="20">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>
    </nav>

    {{-- Backdrop overlay --}}
    <div id="sidebarBackdrop" onclick="toggleSidebar()"
        style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.45); z-index:450;"></div>

    <div class="sidebar bg-white py-1 py-md-4 px-md-3 px-1" id="sidebarWrapper">
        @include('components.sidebar')
    </div>

    <div id="contentCol">
        <main>
            <section class="py-4 py-md-5 px-2 px-md-3">
                @yield('content')
            </section>
        </main>
    </div>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <script>
        // ── Sidebar collapse (desktop) ────────────────────────────────────────
        function toggleCollapse() {
            var body = document.getElementById('appBody');
            var collapsed = body.classList.toggle('sidebar-collapsed');
            localStorage.setItem('sidebarCollapsed', collapsed ? '1' : '0');
        }

        // Apply state dari localStorage sebelum paint
        (function() {
            if (localStorage.getItem('sidebarCollapsed') === '1') {
                document.getElementById('appBody').classList.add('sidebar-collapsed');
            }
            // hapus kelas init supaya body terlihat
            document.documentElement.classList.remove('sidebar-collapsed-init');
        })();

        // ── Sidebar mobile ────────────────────────────────────────────────────
        function toggleSidebar() {
            var sidebar = document.getElementById('sidebarWrapper');
            var backdrop = document.getElementById('sidebarBackdrop');
            var isOpen = sidebar.classList.toggle('sidebar-mobile-open');
            backdrop.style.display = isOpen ? 'block' : 'none';
            document.body.style.overflow = isOpen ? 'hidden' : '';
        }

        // Loading state on every form submit (global)
        document.addEventListener('submit', function(e) {
            const btn = e.target.querySelector('[type="submit"]');
            if (!btn) return;
            btn.disabled = true;
            btn.innerHTML =
                '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Memproses...';
        });
    </script>

    {{-- Sticky WhatsApp button (developer contact) --}}
    <a href="https://wa.me/6285161363585?text={{ rawurlencode('Halo kak, informasi source code absensi nya dong') }}" target="_blank" rel="noopener noreferrer"
        title="Hubungi Developer"
        style="position:fixed; bottom:24px; right:24px; z-index:9999;
               width:52px; height:52px; border-radius:50%;
               background:#25D366; color:#fff;
               display:flex; align-items:center; justify-content:center;
               box-shadow:0 4px 16px rgba(0,0,0,0.2);
               transition:transform .2s ease, box-shadow .2s ease;
               text-decoration:none;"
        onmouseover="this.style.transform='scale(1.1)';this.style.boxShadow='0 6px 20px rgba(0,0,0,0.28)'"
        onmouseout="this.style.transform='scale(1)';this.style.boxShadow='0 4px 16px rgba(0,0,0,0.2)'">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
            <path d="M12 0C5.373 0 0 5.373 0 12c0 2.123.558 4.114 1.528 5.836L.057 23.625a.75.75 0 0 0 .921.912l5.909-1.696A11.954 11.954 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22.5A10.454 10.454 0 0 1 6.49 20.94l-.41-.244-4.259 1.223 1.11-4.164-.267-.43A10.458 10.458 0 0 1 1.5 12C1.5 6.21 6.21 1.5 12 1.5S22.5 6.21 22.5 12 17.79 22.5 12 22.5z"/>
        </svg>
    </a>

    @stack('addon-script')
</body>

</html>
