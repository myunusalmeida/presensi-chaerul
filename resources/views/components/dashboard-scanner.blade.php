@props([
    'pengaturan' => null,
    'recentAbsensi' => null,
])

<div class="row g-3 mt-4">
    <div class="col-12 col-md-6 col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div>
                        <p class="text-secondary mb-1">Scanner Presensi</p>
                    </div>
                    <div class="text-end text-secondary">
                        <p class="small mb-1">Waktu</p>
                        <p class="fw-semibold h5 mb-1" id="dashboard-clock">00:00:00</p>
                        <p class="small mb-0">{{ now()->format('l, d F Y') }}</p>
                    </div>
                </div>

                <div class="text-center my-3">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white"
                        style="width: 72px; height: 72px;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" width="28" height="28">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" />
                        </svg>
                    </div>
                    <p class="text-muted mt-2 mb-0">Scan kartu pada area di bawah</p>
                </div>

                <div id="dashboardScannerPreview" style="width: 100%;"></div>

                <div class="d-flex flex-column flex-sm-row gap-2 mt-3">
                    <button type="button" class="btn btn-primary flex-fill active dashboard-status-toggle"
                        data-status="masuk">
                        Masuk
                    </button>
                    <button type="button" class="btn btn-outline-primary flex-fill dashboard-status-toggle"
                        data-status="pulang">
                        Pulang
                    </button>
                </div>

                <form class="mt-3" id="dashboardManualForm">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="bx bx-scan text-primary"></i>
                        </span>
                        <input type="text" class="form-control border-start-0" id="manualScanInput"
                            placeholder="Scan Barcode / Ketik NIS..." autocomplete="off">
                        <button class="btn btn-primary" type="button" id="manualScanSubmit">Scan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Real-time Activity</h5>
                    <span class="badge bg-success">Live</span>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($recentAbsensi ?? collect() as $item)
                        @php
                            $attendanceTime = $item->jam_masuk ?? $item->jam_pulang;
                            if (!$attendanceTime && $item->created_at) {
                                $attendanceTime = $item->created_at->format('H:i');
                            }
                        @endphp
                        <div class="list-group-item px-0 border-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="mb-1 fw-semibold">
                                        {{ optional($item->siswa)->nama ?? 'Siswa tidak ditemukan' }}
                                    </p>
                                    <p class="text-muted small mb-0">
                                        {{ optional($item->siswa)->nis ?? '-' }} · {{ $item->status ?? '-' }}
                                    </p>
                                </div>
                                <span class="text-primary fw-semibold">
                                    {{ $attendanceTime ?? '' }}
                                </span>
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

@push('addon-script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', async function() {
            const clockElement = document.getElementById('dashboard-clock');
            const manualInput = document.getElementById('manualScanInput');
            const manualSubmit = document.getElementById('manualScanSubmit');
            const statusToggles = document.querySelectorAll('.dashboard-status-toggle');

            // Clock
            function updateClock() {
                if (!clockElement) return;
                const now = new Date();
                clockElement.textContent = now.toLocaleTimeString([], {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
            }
            updateClock();
            setInterval(updateClock, 1000);

            // Status toggle
            statusToggles.forEach((toggle) => {
                toggle.addEventListener('click', function() {
                    statusToggles.forEach((item) => {
                        item.classList.remove('active', 'btn-primary');
                        item.classList.add('btn-outline-primary');
                    });
                    this.classList.add('active', 'btn-primary');
                    this.classList.remove('btn-outline-primary');
                });
            });

            // Swal config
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
                    text: 'Siswa sudah pulang'
                },
                'siswa tidak terdaftar': {
                    icon: 'error',
                    title: 'Tidak Terdaftar',
                    text: 'Siswa tidak terdaftar'
                },
            };

            let isProcessing = false;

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
                    .then(response => response.json())
                    .then(data => {
                        const msg = messages[data.message] || {
                            icon: 'error',
                            title: 'Error',
                            text: 'Ada yang salah ketika melakukan absensi'
                        };
                        Swal.fire({
                            ...swalConfig,
                            ...msg
                        }).then(() => location.reload());
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        isProcessing = false;
                    });
            }

            // Manual input
            if (manualSubmit) {
                manualSubmit.addEventListener('click', function() {
                    const value = manualInput.value.trim();
                    if (!value) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Peringatan',
                            text: 'Masukkan NIS atau hasil scan'
                        });
                        manualInput.focus();
                        return;
                    }
                    handleScan(value);
                });
            }

            // Enter key pada input manual
            if (manualInput) {
                manualInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') manualSubmit.click();
                });
            }

            // HTML5 QR Scanner �� ganti <video> jadi <div> di HTML
            try {
                const cameras = await Html5Qrcode.getCameras();
                if (cameras.length > 0) {
                    const html5QrCode = new Html5Qrcode('dashboardScannerPreview');
                    const containerWidth = document.getElementById('dashboardScannerPreview').offsetWidth;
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
                        (errorMessage) => {
                            /* diabaikan */
                        }
                    );
                }
            } catch (err) {
                console.warn('Kamera tidak tersedia:', err);
            }
        });
    </script>
@endpush
