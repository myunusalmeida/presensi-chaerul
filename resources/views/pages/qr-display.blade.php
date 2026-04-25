<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Presensi | {{ $pengaturanApp->nama_sekolah ?? 'Presensi Sekolah' }}</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
        body {
            background: #0f172a;
            color: #fff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-family: sans-serif;
            user-select: none;
        }

        #qr-canvas canvas,
        #qr-canvas img {
            border-radius: 16px;
        }

        .countdown-ring {
            position: relative;
            width: 64px;
            height: 64px;
        }

        .countdown-ring svg {
            transform: rotate(-90deg);
        }

        .countdown-ring .track {
            fill: none;
            stroke: #334155;
            stroke-width: 5;
        }

        .countdown-ring .progress {
            fill: none;
            stroke: #38bdf8;
            stroke-width: 5;
            stroke-linecap: round;
            transition: stroke-dashoffset 1s linear;
        }

        .countdown-num {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 700;
            color: #38bdf8;
        }

        #qr-canvas {
            transition: opacity 0.3s ease;
        }

        #qr-canvas.refreshing {
            opacity: 0.2;
        }
    </style>
</head>

<body>
    {{-- Header --}}
    <div class="text-center mb-4">
        @if ($pengaturanApp?->logo)
            <img src="{{ asset('storage/' . $pengaturanApp->logo) }}" alt="Logo"
                style="height: 52px; width: auto; object-fit: contain; filter: brightness(0) invert(1);"
                class="mb-3 d-block mx-auto">
        @endif
        <h2 class="fw-bold mb-1" style="font-size: clamp(1.2rem, 3vw, 2rem); letter-spacing: .5px;">
            {{ $pengaturanApp->nama_sekolah ?? 'Presensi Sekolah' }}
        </h2>
        <p class="mb-0" style="color:#94a3b8; font-size: 1rem;">Scan QR ini dengan HP Anda untuk absen</p>
    </div>

    {{-- QR Code --}}
    <div class="d-flex flex-column align-items-center gap-3">
        <div id="qr-canvas" class="bg-white rounded-3 p-3 shadow-lg"></div>

        {{-- Countdown --}}
        <div class="d-flex align-items-center gap-3 mt-2">
            <div class="countdown-ring">
                <svg viewBox="0 0 64 64" width="64" height="64">
                    <circle class="track" cx="32" cy="32" r="27" />
                    <circle class="progress" id="ring-progress" cx="32" cy="32" r="27"
                        stroke-dasharray="169.6" stroke-dashoffset="0" />
                </svg>
                <div class="countdown-num" id="countdown-num">30</div>
            </div>
            <div style="color:#94a3b8; font-size: 0.9rem;">
                QR berganti otomatis<br>setiap 30 detik
            </div>
        </div>
    </div>

    {{-- Clock --}}
    <div class="mt-5 text-center" style="color:#64748b;">
        <div id="clock" style="font-size: 2.5rem; font-weight:700; letter-spacing:2px; color:#e2e8f0;"></div>
        <div id="date" style="font-size:1rem; margin-top:4px;"></div>
    </div>

    {{-- Back link --}}
    <a href="{{ url()->previous() }}" class="mt-4"
        style="color:#475569; font-size:0.85rem; text-decoration:none;">
        ← Kembali
    </a>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        const CIRCUMFERENCE = 2 * Math.PI * 27; // 169.6
        const tokenUrl = @json(route('qr-display.token'));

        let qrInstance = null;
        let lastToken = null;

        // ── QR ───────────────────────────────────────────────────────────
        function buildQr(token) {
            const container = document.getElementById('qr-canvas');
            container.classList.add('refreshing');

            setTimeout(() => {
                container.innerHTML = '';
                qrInstance = new QRCode(container, {
                    text: token,
                    width: Math.min(window.innerWidth * 0.55, 320),
                    height: Math.min(window.innerWidth * 0.55, 320),
                    colorDark: '#0f172a',
                    colorLight: '#ffffff',
                    correctLevel: QRCode.CorrectLevel.M,
                });
                lastToken = token;
                container.classList.remove('refreshing');
            }, 250);
        }

        // ── Countdown ring ───────────────────────────────────────────────
        function updateRing(seconds) {
            const remaining = Math.max(0, seconds);
            const offset = CIRCUMFERENCE * (1 - remaining / 30);
            document.getElementById('ring-progress').style.strokeDashoffset = offset;
            document.getElementById('countdown-num').textContent = remaining;
        }

        // ── Fetch & sync ─────────────────────────────────────────────────
        async function syncToken() {
            try {
                const res = await fetch(tokenUrl);
                const data = await res.json();

                if (data.token !== lastToken) {
                    buildQr(data.token);
                }
                updateRing(data.seconds_remaining);
            } catch (e) {}
        }

        // ── Clock ────────────────────────────────────────────────────────
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
            'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        function updateClock() {
            const now = new Date();
            document.getElementById('clock').textContent = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            document.getElementById('date').textContent =
                `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
        }

        // ── Init ─────────────────────────────────────────────────────────
        syncToken();
        setInterval(syncToken, 1000);
        updateClock();
        setInterval(updateClock, 1000);
    </script>
</body>

</html>
