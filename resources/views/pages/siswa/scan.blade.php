@extends('layouts.siswa')

@section('full-content')
    <div id="scan-root">

        {{-- ── Top bar ──────────────────────────────────────────────────────── --}}
        <div id="scan-topbar">
            <a href="{{ route('siswa.dashboard') }}" id="btn-back" aria-label="Kembali">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                    width="22" height="22">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
            </a>
            <div>
                <div class="scan-topbar-title">Scan QR Presensi</div>
                <div class="scan-topbar-sub">{{ Auth::guard('siswa')->user()->nama }}</div>
            </div>
        </div>

        {{-- ── Camera area ──────────────────────────────────────────────────── --}}
        <div id="camera-wrap">

            {{-- html5-qrcode renders here --}}
            <div id="qr-reader"></div>

            {{-- Scan frame overlay (corner brackets) --}}
            <div id="scan-frame" aria-hidden="true">
                <svg viewBox="0 0 100 100" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg" width="100%"
                    height="100%" style="position:absolute;inset:0;pointer-events:none;">
                    <defs>
                        <mask id="hole">
                            <rect width="100" height="100" fill="white" />
                            <rect x="18" y="18" width="64" height="64" rx="2" fill="black" />
                        </mask>
                    </defs>
                    <rect width="100" height="100" fill="rgba(0,0,0,0.45)" mask="url(#hole)" />
                </svg>

                {{-- Corner brackets --}}
                <svg class="corner-svg" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                    <path d="M50,10 L10,10 L10,50" fill="none" stroke="white" stroke-width="6" stroke-linecap="round" />
                    <path d="M150,10 L190,10 L190,50" fill="none" stroke="white" stroke-width="6"
                        stroke-linecap="round" />
                    <path d="M50,190 L10,190 L10,150" fill="none" stroke="white" stroke-width="6"
                        stroke-linecap="round" />
                    <path d="M150,190 L190,190 L190,150" fill="none" stroke="white" stroke-width="6"
                        stroke-linecap="round" />
                </svg>
            </div>

            {{-- Loading overlay (saat kamera belum siap) --}}
            <div id="init-overlay">
                <div class="spinner-border text-white" style="width:2.5rem;height:2.5rem;" role="status"></div>
                <p class="mt-3 mb-0" style="color:#cbd5e1;font-size:.9rem;">Membuka kamera...</p>
            </div>

            {{-- Result overlay (setelah scan) --}}
            <div id="result-overlay" style="display:none;">
                <div id="result-icon"></div>
                <div id="result-title"></div>
                <div id="result-detail"></div>
                <button id="btn-scan-again">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" width="18" height="18">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    Scan Lagi
                </button>
                <div id="auto-restart-label"></div>
            </div>

            {{-- Status label di bagian bawah kamera --}}
            <div id="scan-status">Arahkan ke QR di layar sekolah</div>

        </div>

    </div>

    <style>
        /* Reset body bg untuk halaman ini */
        body {
            background: #0f172a !important;
        }

        #scan-root {
            display: flex;
            flex-direction: column;
            height: 100dvh;
            height: 100vh;
            background: #0f172a;
            overflow: hidden;
        }

        /* ── Top bar ─────────────────────────────────────────────────── */
        #scan-topbar {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            background: #0f172a;
            flex-shrink: 0;
        }

        #btn-back {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 4px;
        }

        .scan-topbar-title {
            color: #f1f5f9;
            font-weight: 600;
            font-size: 1rem;
            line-height: 1.2;
        }

        .scan-topbar-sub {
            color: #64748b;
            font-size: 0.78rem;
        }

        /* ── Camera wrap ─────────────────────────────────────────────── */
        #camera-wrap {
            position: relative;
            flex: 1;
            overflow: hidden;
            background: #000;
        }

        /* html5-qrcode internals — fill the wrapper */
        #qr-reader {
            width: 100%;
            height: 100%;
        }

        #qr-reader>div:first-child {
            height: 100% !important;
            padding: 0 !important;
            border: none !important;
            background: transparent !important;
        }

        #qr-reader__scan_region {
            height: 100% !important;
            background: transparent !important;
        }

        #qr-reader video {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
        }

        /* Hide the library's default UI chrome */
        #qr-reader__dashboard,
        #qr-reader__header_message,
        #qr-reader__status_span,
        #qr-reader__camera_selection,
        #qr-reader__camera_permission_button {
            display: none !important;
        }

        /* ── Scan frame ──────────────────────────────────────────────── */
        #scan-frame {
            position: absolute;
            inset: 0;
            pointer-events: none;
        }

        .corner-svg {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -60%);
            width: min(64%, 260px);
            height: min(64%, 260px);
        }

        /* ── Overlays ────────────────────────────────────────────────── */
        #init-overlay,
        #result-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, 0.80);
        }

        /* ── Result content ──────────────────────────────────────────── */
        #result-icon {
            font-size: 4rem;
            margin-bottom: 8px;
        }

        #result-title {
            color: #f1f5f9;
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 8px;
            text-align: center;
        }

        #result-detail {
            color: #94a3b8;
            font-size: 0.95rem;
            text-align: center;
            padding: 0 32px;
            margin-bottom: 24px;
            line-height: 1.6;
        }

        #auto-restart-label {
            color: #475569;
            font-size: 0.8rem;
            margin-top: 12px;
        }

        #btn-scan-again {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 24px;
            background: #3b82f6;
            color: white;
            border: none;
            border-radius: 999px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
        }

        #btn-scan-again:hover {
            background: #2563eb;
        }

        /* ── Status label ────────────────────────────────────────────── */
        #scan-status {
            position: absolute;
            bottom: 24px;
            left: 0;
            right: 0;
            text-align: center;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.85rem;
            pointer-events: none;
            padding: 0 16px;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.8);
        }
    </style>
@endsection

@push('addon-script')
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        const PROCESS_URL = @json(route('siswa.scan.process'));
        const CSRF = @json(csrf_token());

        const initOverlay = document.getElementById('init-overlay');
        const resultOverlay = document.getElementById('result-overlay');
        const scanStatus = document.getElementById('scan-status');

        let qr = null;
        let isProcessing = false;
        let restartTimer = null;

        // ── Status helper ────────────────────────────────────────────────
        function setStatus(msg) {
            scanStatus.textContent = msg;
        }

        // ── Start scanner ────────────────────────────────────────────────
        async function startScanner() {
            clearTimeout(restartTimer);
            isProcessing = false;

            resultOverlay.style.display = 'none';
            initOverlay.style.display = 'flex';
            setStatus('Membuka kamera...');

            // Stop any existing scanner cleanly
            if (qr) {
                try {
                    await qr.stop();
                } catch {}
                qr = null;
            }

            qr = new Html5Qrcode('qr-reader', {
                verbose: false
            });

            const qrboxSize = Math.min(
                document.getElementById('camera-wrap').offsetWidth * 0.62,
                260
            );

            try {
                await qr.start({
                        facingMode: 'environment'
                    }, {
                        fps: 10,
                        qrbox: {
                            width: qrboxSize,
                            height: qrboxSize
                        }
                    },
                    onScanSuccess,
                    () => {} // suppress per-frame errors
                );
                initOverlay.style.display = 'none';
                setStatus('Arahkan ke QR di layar sekolah');

            } catch (errEnv) {
                // Fallback: enumerate cameras
                try {
                    const cameras = await Html5Qrcode.getCameras();
                    if (!cameras.length) throw new Error('no-cam');

                    const cam = cameras.at(-1); // last is usually back camera
                    await qr.start(
                        cam.id, {
                            fps: 10,
                            qrbox: {
                                width: qrboxSize,
                                height: qrboxSize
                            }
                        },
                        onScanSuccess,
                        () => {}
                    );
                    initOverlay.style.display = 'none';
                    setStatus('Arahkan ke QR di layar sekolah');

                } catch {
                    initOverlay.style.display = 'none';
                    setStatus('❌ Kamera tidak tersedia. Pastikan izin kamera sudah diberikan.');
                }
            }
        }

        // ── On scan ──────────────────────────────────────────────────────
        async function onScanSuccess(token) {
            if (isProcessing) return;
            isProcessing = true;

            setStatus('Memproses...');
            if (navigator.vibrate) navigator.vibrate(60);

            try {
                await qr.stop();
            } catch {}
            qr = null;

            try {
                const res = await fetch(PROCESS_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF
                    },
                    body: JSON.stringify({
                        token
                    }),
                });
                showResult(await res.json());
            } catch {
                showResult({
                    status: 'error',
                    message: 'Koneksi gagal. Coba lagi.'
                });
            }
        }

        // ── Result configs ───────────────────────────────────────────────
        const RESULTS = {
            'tepat waktu': {
                icon: '✅',
                title: 'Absen Berhasil',
                autoRestart: true
            },
            'terlambat': {
                icon: '⚠️',
                title: 'Absen (Terlambat)',
                autoRestart: true
            },
            'pulang': {
                icon: '👋',
                title: 'Absen Pulang Berhasil',
                autoRestart: false
            },
            'sudah absen': {
                icon: '🔁',
                title: 'Sudah Absen Hari Ini',
                autoRestart: false
            },
            'sudah absen pulang': {
                icon: '🔁',
                title: 'Sudah Absen Pulang',
                autoRestart: false
            },
        };

        function showResult(data) {
            const cfg = RESULTS[data.message] ?? {
                icon: '❌',
                title: 'Gagal',
                autoRestart: false
            };

            if (navigator.vibrate) {
                navigator.vibrate(data.status === 'success' ? [60, 40, 60] : 200);
            }

            document.getElementById('result-icon').textContent = cfg.icon;
            document.getElementById('result-title').textContent = cfg.title;

            let detail = '';
            if (data.nama) detail += `<strong style="color:#f1f5f9">${data.nama}</strong>`;
            if (data.kelas) detail += `<br>${data.kelas}`;
            if (data.jam) detail += `<br><span style="font-size:.85rem">${data.jam}</span>`;
            if (!detail) detail = data.message ?? '';
            document.getElementById('result-detail').innerHTML = detail;

            const autoLabel = document.getElementById('auto-restart-label');
            autoLabel.textContent = '';

            resultOverlay.style.display = 'flex';
            setStatus('');

            // Auto-restart hanya untuk absen masuk berhasil
            // if (cfg.autoRestart) {
            //     let secs = 3;
            //     autoLabel.textContent = `Kamera dibuka ulang dalam ${secs}...`;
            //     restartTimer = setInterval(() => {
            //         secs--;
            //         if (secs > 0) {
            //             autoLabel.textContent = `Kamera dibuka ulang dalam ${secs}...`;
            //         } else {
            //             clearInterval(restartTimer);
            //             startScanner();
            //         }
            //     }, 1000);
            // }
            // Auto-restart hanya untuk absen masuk berhasil
            if (cfg.autoRestart) {
                let secs = 3;
                // Ubah teksnya agar siswa tahu mereka akan dipindahkan
                autoLabel.textContent = `Kembali ke dashboard dalam ${secs}...`;
                restartTimer = setInterval(() => {
                    secs--;
                    if (secs > 0) {
                        autoLabel.textContent = `Kembali ke dashboard dalam ${secs}...`;
                    } else {
                        clearInterval(restartTimer);

                        // HAPUS/KOMENTARI: startScanner();

                        // TAMBAHKAN INI: Direct ke route dashboard siswa
                        window.location.href = "{{ route('siswa.dashboard') }}";
                    }
                }, 1000);
            }
        }

        document.getElementById('btn-scan-again').addEventListener('click', startScanner);

        // ── Init ─────────────────────────────────────────────────────────
        startScanner();
    </script>
@endpush
