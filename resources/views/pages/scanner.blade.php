<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scanner Presensi | {{ $pengaturan->nama_sekolah ?? 'Presensi Sekolah' }}</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body class="bg-light">
    {{-- Topbar --}}
    <nav class="bg-white shadow-sm px-3 px-md-4 py-2 d-flex align-items-center justify-content-between sticky-top"
        style="z-index: 400;">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('admin.dashboard') }}"
                class="btn btn-light btn-sm border d-flex align-items-center gap-1">
                <i class="bx bx-arrow-back"></i>
                <span class="d-none d-sm-inline">Dashboard</span>
            </a>
            <div>
                <span class="fw-bold text-dark">Scanner Presensi</span>
                <span class="text-secondary small ms-2 d-none d-md-inline">—
                    {{ $pengaturan->nama_sekolah ?? 'Presensi Sekolah' }}</span>
            </div>
        </div>
        <div class="text-end">
            <div class="fw-bold text-dark h5 mb-0" id="mainClock">00:00:00</div>
            <div class="text-secondary small" id="mainDate"></div>
        </div>
    </nav>

    {{-- Content --}}
    <div class="container-fluid px-3 px-md-4 py-4">
        <div class="row g-3">

            {{-- Scanner --}}
            <div class="col-12 col-md-6 col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                            <p class="text-secondary mb-0">Scanner Presensi</p>
                            <div class="text-end text-secondary">
                                <p class="small mb-1">Waktu</p>
                                <p class="fw-semibold h5 mb-1" id="cardClock">00:00:00</p>
                                <p class="small mb-0" id="cardDate"></p>
                            </div>
                        </div>

                        <div class="text-center my-3">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white"
                                style="width: 72px; height: 72px;">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" width="28" height="28">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" />
                                </svg>
                            </div>
                            <p class="text-muted mt-2 mb-0">Scan kartu pada area di bawah</p>
                        </div>

                        <div id="scannerPreviewArea" style="width: 100%;"></div>

                        <div class="d-flex flex-column flex-sm-row gap-2 mt-3">
                            <button type="button" class="btn btn-primary flex-fill active scanner-status-toggle"
                                data-status="masuk">
                                Masuk
                            </button>
                            <button type="button" class="btn btn-outline-primary flex-fill scanner-status-toggle"
                                data-status="pulang">
                                Pulang
                            </button>
                        </div>

                        <div class="input-group mt-3">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="bx bx-scan text-primary"></i>
                            </span>
                            <input type="text" class="form-control border-start-0" id="manualNisInput"
                                placeholder="Scan Barcode / Ketik NIS..." autocomplete="off">
                            <button class="btn btn-primary" type="button" id="manualNisSubmit">Scan</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Realtime Activity --}}
            <div class="col-12 col-md-6 col-lg-7">
                <div class="card border-0 shadow-sm" style="max-height: 500px; overflow-y: auto;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Real-time Activity</h5>
                            <span class="badge bg-success">Live</span>
                        </div>
                        <div class="list-group list-group-flush" id="activityList">
                            @forelse ($recentAbsensi as $item)
                                @php
                                    $isPulang = !is_null($item->jam_pulang);
                                    $jam = $isPulang ? $item->jam_pulang : $item->jam_masuk;
                                @endphp
                                <div class="list-group-item px-0 border-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <p class="mb-1 fw-semibold">
                                                {{ $item->siswa->nama ?? 'Siswa tidak ditemukan' }}</p>
                                            <p class="text-muted small mb-0">
                                                {{ $item->siswa->nis ?? '-' }}
                                                @if ($item->siswa && $item->siswa->kelas)
                                                    · {{ $item->siswa->kelas->nama_kelas ?? '' }}
                                                @endif
                                            </p>
                                        </div>
                                        <div class="text-end">
                                            <span class="fw-semibold {{ $isPulang ? 'text-danger' : 'text-primary' }}">
                                                {{ $jam ? \Carbon\Carbon::createFromTimeString($jam)->format('H:i') : '-' }}
                                            </span>
                                            <br>
                                            <span
                                                class="badge {{ $isPulang ? 'bg-danger' : 'bg-primary' }} bg-opacity-10 {{ $isPulang ? 'text-danger' : 'text-primary' }} small">
                                                {{ $isPulang ? 'Pulang' : 'Masuk' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-center text-muted small mb-0">Belum ada aktivitas absensi hari ini.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', async function() {

            // ─── Clock ─────────────────────────────────────────────────────
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus',
                'September', 'Oktober', 'November', 'Desember'
            ];

            function updateClock() {
                const now = new Date();
                const time = now.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
                const date =
                    `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
                document.getElementById('mainClock').textContent = time;
                document.getElementById('cardClock').textContent = time;
                document.getElementById('mainDate').textContent = date;
                document.getElementById('cardDate').textContent = date;
            }
            updateClock();
            setInterval(updateClock, 1000);

            // ─── Status Toggle ──────────────────────────────────────────────
            const statusBtns = document.querySelectorAll('.scanner-status-toggle');
            statusBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    statusBtns.forEach(b => {
                        b.classList.remove('active', 'btn-primary');
                        b.classList.add('btn-outline-primary');
                    });
                    this.classList.add('active', 'btn-primary');
                    this.classList.remove('btn-outline-primary');
                });
            });

            // ─── Swal & messages ───────────────────────────────────────────
            const swalConfig = {
                timer: 1500,
                timerProgressBar: true,
                showConfirmButton: false
            };
            const messages = {
                'sudah absen': {
                    icon: 'warning',
                    title: 'Sudah Absen',
                    text: 'Siswa sudah absen hari ini'
                },
                'absen berhasil': {
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Siswa berhasil absen'
                },
                'tepat waktu': {
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Siswa berhasil absen'
                },
                'terlambat': {
                    icon: 'warning',
                    title: 'Terlambat',
                    text: 'Siswa terlambat absen'
                },
                'pulang': {
                    icon: 'info',
                    title: 'Sudah Pulang',
                    text: 'Absen pulang berhasil dicatat'
                },
                'siswa tidak terdaftar': {
                    icon: 'error',
                    title: 'Tidak Terdaftar',
                    text: 'Siswa tidak ditemukan di sistem'
                },
            };

            let isProcessing = false;

            // ─── Handle Scan ────────────────────────────────────────────────
            function handleScan(content) {
                if (!content || isProcessing) return;
                isProcessing = true;

                fetch("{{ route('absensi.storeQr') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            siswa_id: content
                        })
                    })
                    .then(r => r.json())
                    .then(data => {
                        const msg = messages[data.message] || {
                            icon: 'error',
                            title: 'Error',
                            text: 'Ada yang salah ketika melakukan absensi'
                        };
                        Swal.fire({
                            ...swalConfig,
                            ...msg
                        }).then(() => {
                            isProcessing = false;
                            refreshActivity();
                            manualInput.focus();
                        });
                    })
                    .catch(() => {
                        Swal.fire({
                            ...swalConfig,
                            icon: 'error',
                            title: 'Gagal',
                            text: 'Gagal mengirim data'
                        });
                        isProcessing = false;
                        manualInput.focus();
                    });
            }

            // ─── Manual Input ───────────────────────────────────────────────
            const manualInput = document.getElementById('manualNisInput');
            const manualSubmit = document.getElementById('manualNisSubmit');

            // Auto-focus ke input saat halaman dibuka
            manualInput.focus();

            // Selalu kembalikan fokus ke input, kecuali user klik tombol atau input sendiri
            document.addEventListener('click', function(e) {
                if (e.target !== manualSubmit && e.target !== manualInput) {
                    manualInput.focus();
                }
            });

            // Jika fokus hilang (misal klik area lain), kembalikan setelah 300ms
            manualInput.addEventListener('blur', function() {
                setTimeout(() => manualInput.focus(), 300);
            });

            manualSubmit.addEventListener('click', function() {
                const val = manualInput.value.trim();
                if (!val) {
                    manualInput.focus();
                    return;
                }
                handleScan(val);
                manualInput.value = '';
            });

            manualInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') manualSubmit.click();
            });

            // ─── QR Scanner ─────────────────────────────────────────────────
            try {
                const cameras = await Html5Qrcode.getCameras();
                if (cameras.length > 0) {
                    const html5QrCode = new Html5Qrcode('scannerPreviewArea');
                    const containerWidth = document.getElementById('scannerPreviewArea').offsetWidth;
                    const qrboxSize = Math.min(containerWidth - 24, 250);
                    await html5QrCode.start(
                        cameras[0].id, {
                            fps: 10,
                            qrbox: {
                                width: qrboxSize,
                                height: qrboxSize
                            }
                        },
                        (decodedText) => handleScan(decodedText),
                        () => {}
                    );
                }
            } catch (err) {
                console.warn('Kamera tidak tersedia:', err);
            }

            // ─── Auto Refresh Activity ──────────────────────────────────────
            function refreshActivity() {
                fetch("{{ route('scanner.activity') }}")
                    .then(r => r.json())
                    .then(data => {
                        const list = document.getElementById('activityList');

                        if (!data.length) {
                            list.innerHTML =
                                `<p class="text-center text-muted small mb-0">Belum ada aktivitas absensi hari ini.</p>`;
                            return;
                        }

                        list.innerHTML = data.map(item => {
                            const isPulang = item.type === 'pulang';
                            const color = isPulang ? 'danger' : 'primary';
                            const label = isPulang ? 'Pulang' : 'Masuk';
                            const kelas = item.kelas_nama ? ` · ${item.kelas_nama}` : '';
                            const jam = item.jam ? item.jam.substring(0, 5) : '-';
                            return `<div class="list-group-item px-0 border-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="mb-1 fw-semibold">${item.siswa_nama || 'Siswa tidak ditemukan'}</p>
                                        <p class="text-muted small mb-0">${item.siswa_nis || '-'}${kelas}</p>
                                    </div>
                                    <div class="text-end">
                                        <span class="fw-semibold text-${color}">${jam}</span><br>
                                        <span class="badge bg-${color} bg-opacity-10 text-${color} small">${label}</span>
                                    </div>
                                </div>
                            </div>`;
                        }).join('');
                    })
                    .catch(() => {});
            }

            setInterval(refreshActivity, 10000);
        });
    </script>
</body>

</html>
