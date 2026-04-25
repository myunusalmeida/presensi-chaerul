@extends('layouts.admin')

@section('content')
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div>
            <h1 class="text-dark fw-bold mb-0">{{ $title }}</h1>
            <p class="text-secondary small mb-0">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
        <a href="{{ route('guru.dashboard') }}" class="btn btn-light border btn-sm">
            <i class="bx bx-arrow-back me-1"></i> Dashboard
        </a>
    </div>

    @if ($hariLibur)
        <div class="alert alert-warning d-flex align-items-center gap-2 mb-3">
            <i class="bx bx-calendar-x fs-5"></i>
            <div><strong>Hari Libur:</strong> {{ $hariLibur->keterangan }} — Absensi tidak dapat dilakukan hari ini.</div>
        </div>
    @endif

    <div class="row g-3">

        {{-- ── KIRI: Scanner ───────────────────────────────────────────────── --}}
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm" style="position: sticky; top: 80px;">
                <div class="card-body">

                    {{-- Header scanner --}}
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="text-secondary mb-0 small">Scanner Presensi</p>
                            <p class="fw-bold h5 mb-0" id="scanClock">00:00:00</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button"
                                class="btn btn-primary btn-sm active scan-toggle"
                                data-status="masuk">
                                <i class="bx bx-log-in-circle me-1"></i>Masuk
                            </button>
                            <button type="button"
                                class="btn btn-outline-danger btn-sm scan-toggle"
                                data-status="pulang">
                                <i class="bx bx-log-out-circle me-1"></i>Pulang
                            </button>
                        </div>
                    </div>

                    {{-- QR Preview --}}
                    <div id="qrPreview" style="width:100%; border-radius:8px; overflow:hidden;"></div>
                    <div id="cameraError" class="alert alert-light border text-center small mt-2 d-none">
                        <i class="bx bx-camera-off me-1"></i> Kamera tidak tersedia
                    </div>

                    {{-- Input scan --}}
                    <div class="input-group mt-3">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="bx bx-barcode text-primary"></i>
                        </span>
                        <input type="text" id="scanInput" class="form-control border-start-0"
                            placeholder="Scan / Ketik NIS..." autocomplete="off"
                            {{ $hariLibur ? 'disabled' : '' }}>
                        <button class="btn btn-primary" id="scanSubmit" type="button"
                            {{ $hariLibur ? 'disabled' : '' }}>
                            Scan
                        </button>
                    </div>

                    {{-- Notifikasi hasil scan --}}
                    <div id="scanResult" class="mt-3 d-none">
                        <div class="d-flex align-items-center gap-2 p-3 rounded-3 border" id="scanResultInner">
                            <span id="scanResultIcon" class="fs-4"></span>
                            <div>
                                <p class="fw-semibold mb-0" id="scanResultName"></p>
                                <p class="small mb-0 text-muted" id="scanResultDesc"></p>
                            </div>
                        </div>
                    </div>

                    {{-- Ringkasan --}}
                    <div class="row g-2 mt-2 text-center" id="summaryRow">
                        <div class="col-3">
                            <div class="bg-success bg-opacity-10 rounded-2 py-2">
                                <div class="fw-bold text-success" id="sumHadir">0</div>
                                <div class="text-muted" style="font-size:.7rem">Hadir</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="bg-primary bg-opacity-10 rounded-2 py-2">
                                <div class="fw-bold text-primary" id="sumIzin">0</div>
                                <div class="text-muted" style="font-size:.7rem">Izin</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="bg-warning bg-opacity-10 rounded-2 py-2">
                                <div class="fw-bold text-warning" id="sumSakit">0</div>
                                <div class="text-muted" style="font-size:.7rem">Sakit</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="bg-danger bg-opacity-10 rounded-2 py-2">
                                <div class="fw-bold text-danger" id="sumAlfa">0</div>
                                <div class="text-muted" style="font-size:.7rem">Alfa</div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- ── KANAN: Daftar Siswa ──────────────────────────────────────── --}}
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-semibold mb-0">Daftar Siswa</h6>
                        <span class="badge bg-secondary" id="belumAbsenBadge">— belum absen</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:40px">No</th>
                                    <th>Nama / NIS</th>
                                    <th class="text-center" style="width:90px">Masuk</th>
                                    <th class="text-center" style="width:90px">Pulang</th>
                                    <th class="text-center" style="width:100px">Status</th>
                                    <th style="width:60px"></th>
                                </tr>
                            </thead>
                            <tbody id="siswaTableBody">
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <span class="spinner-border spinner-border-sm me-2"></span>Memuat data...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ── Modal Edit Status ────────────────────────────────────────────── --}}
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <h6 class="modal-title fw-bold">Edit Status Kehadiran</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small mb-3" id="editModalNama"></p>
                    <input type="hidden" id="editSiswaId">
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-success edit-status-btn" data-status="Hadir">
                            <i class="bx bx-check-circle me-1"></i> Hadir
                        </button>
                        <button class="btn btn-outline-primary edit-status-btn" data-status="Izin">
                            <i class="bx bx-notepad me-1"></i> Izin
                        </button>
                        <button class="btn btn-outline-warning edit-status-btn" data-status="Sakit">
                            <i class="bx bx-plus-medical me-1"></i> Sakit
                        </button>
                        <button class="btn btn-outline-danger edit-status-btn" data-status="Alfa">
                            <i class="bx bx-x-circle me-1"></i> Alfa
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('addon-script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', async function () {
            const kelasId       = {{ $kelas->id }};
            const dataUrl       = "{{ route('absensi.data', $kelas->id) }}";
            const storeQrUrl    = "{{ route('absensi.storeQr') }}";
            const storeManualUrl= "{{ route('absensi.storeManual') }}";
            const csrfToken     = "{{ csrf_token() }}";
            const hariLibur     = {{ $hariLibur ? 'true' : 'false' }};

            // ── Clock ───────────────────────────────────────────────────────
            function updateClock() {
                document.getElementById('scanClock').textContent =
                    new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            }
            updateClock();
            setInterval(updateClock, 1000);

            // ── Status toggle ───────────────────────────────────────────────
            const toggleBtns = document.querySelectorAll('.scan-toggle');
            toggleBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    toggleBtns.forEach(b => {
                        b.classList.remove('active', 'btn-primary', 'btn-danger');
                        b.classList.add(b.dataset.status === 'masuk' ? 'btn-outline-primary' : 'btn-outline-danger');
                    });
                    this.classList.remove('btn-outline-primary', 'btn-outline-danger');
                    this.classList.add('active', this.dataset.status === 'masuk' ? 'btn-primary' : 'btn-danger');
                });
            });

            // ── Badge & status helpers ───────────────────────────────────────
            const statusConfig = {
                'Hadir':  { bg: 'bg-success',  text: 'text-success',  label: 'Hadir' },
                'Izin':   { bg: 'bg-primary',  text: 'text-primary',  label: 'Izin' },
                'Sakit':  { bg: 'bg-warning',  text: 'text-warning',  label: 'Sakit' },
                'Alfa':   { bg: 'bg-danger',   text: 'text-danger',   label: 'Alfa' },
            };

            function statusBadge(status) {
                if (!status) return '<span class="badge bg-light text-secondary border">Belum</span>';
                const cfg = statusConfig[status] || {};
                return `<span class="badge ${cfg.bg} bg-opacity-10 ${cfg.text} border border-${cfg.bg?.replace('bg-','')}">${cfg.label}</span>`;
            }

            // ── Render tabel ─────────────────────────────────────────────────
            let siswaData = [];

            function renderTable(data) {
                siswaData = data;
                const tbody = document.getElementById('siswaTableBody');
                let hadir = 0, izin = 0, sakit = 0, alfa = 0, belum = 0;

                tbody.innerHTML = data.map((s, i) => {
                    if (s.status === 'Hadir')      hadir++;
                    else if (s.status === 'Izin')  izin++;
                    else if (s.status === 'Sakit') sakit++;
                    else if (s.status === 'Alfa')  alfa++;
                    else                           belum++;

                    const rowClass = !s.status ? 'table-light' : '';
                    return `<tr class="${rowClass}" id="row-${s.id}">
                        <td class="text-muted">${i + 1}</td>
                        <td>
                            <div class="fw-semibold">${s.nama}</div>
                            <div class="text-muted small">${s.nis}</div>
                        </td>
                        <td class="text-center">
                            <span class="fw-semibold text-primary">${s.jam_masuk || '—'}</span>
                        </td>
                        <td class="text-center">
                            <span class="fw-semibold text-danger">${s.jam_pulang || '—'}</span>
                        </td>
                        <td class="text-center">${statusBadge(s.status)}</td>
                        <td class="text-center">
                            <button class="btn btn-light btn-sm border btn-edit"
                                data-id="${s.id}" data-nama="${s.nama}"
                                ${hariLibur ? 'disabled' : ''}>
                                <i class="bx bx-edit-alt"></i>
                            </button>
                        </td>
                    </tr>`;
                }).join('');

                document.getElementById('sumHadir').textContent  = hadir;
                document.getElementById('sumIzin').textContent   = izin;
                document.getElementById('sumSakit').textContent  = sakit;
                document.getElementById('sumAlfa').textContent   = alfa;
                document.getElementById('belumAbsenBadge').textContent = `${belum} belum absen`;

                // bind edit buttons
                document.querySelectorAll('.btn-edit').forEach(btn => {
                    btn.addEventListener('click', function () {
                        document.getElementById('editSiswaId').value = this.dataset.id;
                        document.getElementById('editModalNama').textContent = this.dataset.nama;
                        new bootstrap.Modal(document.getElementById('editModal')).show();
                    });
                });
            }

            async function loadData() {
                const res  = await fetch(dataUrl);
                const data = await res.json();
                renderTable(data);
            }

            loadData();

            // ── Notifikasi scan ─────────────────────────────────────────────
            const scanMessages = {
                'sudah absen':           { icon: '⚠️', desc: 'Siswa sudah absen hari ini',     cls: 'border-warning bg-warning bg-opacity-10' },
                'absen berhasil':        { icon: '✅', desc: 'Berhasil dicatat',                cls: 'border-success bg-success bg-opacity-10' },
                'tepat waktu':           { icon: '✅', desc: 'Hadir tepat waktu',               cls: 'border-success bg-success bg-opacity-10' },
                'terlambat':             { icon: '⚠️', desc: 'Hadir — terlambat',              cls: 'border-warning bg-warning bg-opacity-10' },
                'pulang':                { icon: '🏠', desc: 'Absen pulang dicatat',            cls: 'border-info bg-info bg-opacity-10' },
                'siswa tidak terdaftar': { icon: '❌', desc: 'Siswa tidak ditemukan di sistem', cls: 'border-danger bg-danger bg-opacity-10' },
            };

            function showScanResult(nisOrNama, message) {
                const cfg = scanMessages[message] || { icon: '❌', desc: 'Ada yang salah', cls: 'border-danger' };
                const el  = document.getElementById('scanResult');
                const inner = document.getElementById('scanResultInner');
                document.getElementById('scanResultIcon').textContent = cfg.icon;
                document.getElementById('scanResultName').textContent = nisOrNama;
                document.getElementById('scanResultDesc').textContent = cfg.desc;
                inner.className = `d-flex align-items-center gap-2 p-3 rounded-3 border ${cfg.cls}`;
                el.classList.remove('d-none');
                setTimeout(() => el.classList.add('d-none'), 4000);
            }

            // ── Handle scan ─────────────────────────────────────────────────
            let isProcessing = false;

            async function handleScan(value) {
                if (!value || isProcessing || hariLibur) return;
                isProcessing = true;

                try {
                    const res  = await fetch(storeQrUrl, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                        body: JSON.stringify({ siswa_id: value }),
                    });
                    const data = await res.json();
                    showScanResult(value, data.message);
                    await loadData();
                } catch (e) {
                    showScanResult(value, 'error');
                } finally {
                    isProcessing = false;
                    document.getElementById('scanInput').focus();
                }
            }

            // ── Input manual ─────────────────────────────────────────────────
            const scanInput  = document.getElementById('scanInput');
            const scanSubmit = document.getElementById('scanSubmit');

            if (!hariLibur) {
                scanInput.focus();

                // Kembalikan fokus ke input jika user klik area lain
                document.addEventListener('click', e => {
                    if (e.target !== scanSubmit && e.target !== scanInput &&
                        !e.target.closest('#editModal') && !e.target.closest('.btn-edit')) {
                        scanInput.focus();
                    }
                });

                scanInput.addEventListener('blur', () => setTimeout(() => scanInput.focus(), 300));
            }

            scanSubmit.addEventListener('click', function () {
                const val = scanInput.value.trim();
                if (!val) return;
                handleScan(val);
                scanInput.value = '';
            });

            scanInput.addEventListener('keydown', e => { if (e.key === 'Enter') scanSubmit.click(); });

            // ── QR Camera ───────────────────────────────────────────────────
            try {
                const cameras = await Html5Qrcode.getCameras();
                if (cameras.length > 0) {
                    const qr    = new Html5Qrcode('qrPreview');
                    const width = document.getElementById('qrPreview').offsetWidth;
                    await qr.start(
                        cameras[0].id,
                        { fps: 10, qrbox: { width: Math.min(width - 16, 220), height: Math.min(width - 16, 220) } },
                        decodedText => handleScan(decodedText),
                        () => {}
                    );
                }
            } catch (e) {
                document.getElementById('cameraError').classList.remove('d-none');
            }

            // ── Edit status (modal) ─────────────────────────────────────────
            document.querySelectorAll('.edit-status-btn').forEach(btn => {
                btn.addEventListener('click', async function () {
                    const siswaId = document.getElementById('editSiswaId').value;
                    const status  = this.dataset.status;

                    this.disabled = true;
                    this.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

                    try {
                        await fetch(storeManualUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                            body: JSON.stringify({ siswa_id: siswaId, status }),
                        });

                        bootstrap.Modal.getInstance(document.getElementById('editModal'))?.hide();
                        await loadData();
                    } finally {
                        this.disabled = false;
                        this.innerHTML = this.textContent.trim();
                        // restore button label
                        const labels = { Hadir:'<i class="bx bx-check-circle me-1"></i> Hadir', Izin:'<i class="bx bx-notepad me-1"></i> Izin', Sakit:'<i class="bx bx-plus-medical me-1"></i> Sakit', Alfa:'<i class="bx bx-x-circle me-1"></i> Alfa' };
                        this.innerHTML = labels[status] || status;
                        scanInput.focus();
                    }
                });
            });
        });
    </script>
@endpush
