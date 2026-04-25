@extends('layouts.admin')

@section('content')
    <h2 class="fw-bold mb-1">Panduan & Fitur</h2>
    <p class="text-muted mb-4">Dokumentasi lengkap fitur dan cara penggunaan sistem presensi.</p>

    {{-- Nav tab --}}
    <ul class="nav nav-tabs mb-4" id="panduanTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="fitur-tab" data-bs-toggle="tab" data-bs-target="#fitur" type="button"
                role="tab">
                <i class="bx bx-list-check me-1"></i> Daftar Fitur
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="panduan-tab" data-bs-toggle="tab" data-bs-target="#panduan" type="button"
                role="tab">
                <i class="bx bx-book-open me-1"></i> Cara Penggunaan
            </button>
        </li>
    </ul>

    <div class="tab-content" id="panduanTabContent">
        {{-- ======================== TAB FITUR ======================== --}}
        <div class="tab-pane fade show active" id="fitur" role="tabpanel">
            <div class="row g-3">

                {{-- Autentikasi --}}
                <div class="col-12">
                    <div class="card border-0">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3"><i class="bx bx-lock-alt text-primary me-2"></i>Autentikasi</h5>
                            <ul class="list-unstyled mb-0">
                                @foreach (['Login dengan email & password', 'Role-based access: Admin dan Guru', 'Toggle show/hide password', 'Loading button saat form disubmit (global)'] as $f)
                                    <li class="mb-1"><i class="bx bx-check text-success me-1"></i>{{ $f }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Admin --}}
                <div class="col-md-6">
                    <div class="card border-0 h-100">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3"><i class="bx bx-shield text-primary me-2"></i>Admin</h5>
                            <p class="text-muted small fw-semibold mb-1">Dashboard</p>
                            <ul class="list-unstyled mb-3">
                                @foreach (['Statistik total siswa, guru, kelas, admin', 'Daftar absensi terbaru hari ini'] as $f)
                                    <li class="mb-1"><i class="bx bx-check text-success me-1"></i>{{ $f }}</li>
                                @endforeach
                            </ul>
                            <p class="text-muted small fw-semibold mb-1">Manajemen Data</p>
                            <ul class="list-unstyled mb-3">
                                @foreach (['CRUD Tahun Ajaran (Ganjil & Genap + rentang tanggal)', 'CRUD Hari Libur (otomatis skip Sabtu & Minggu)', 'CRUD Wali Kelas (guru)', 'CRUD Kelas (1 kelas per tahun ajaran)', 'CRUD Siswa (foto, NIS, data lengkap)', 'Import siswa massal via Excel', 'Export data siswa ke Excel (semua / per kelas)', 'Generate & download QR Code per siswa', 'Cetak Kartu Pelajar (PDF)'] as $f)
                                    <li class="mb-1"><i class="bx bx-check text-success me-1"></i>{{ $f }}</li>
                                @endforeach
                            </ul>
                            <p class="text-muted small fw-semibold mb-1">Laporan</p>
                            <ul class="list-unstyled mb-0">
                                @foreach (['Catatan kehadiran per kelas per tanggal', 'Rekap absensi per kelas per semester', 'Export rekap ke PDF & Excel'] as $f)
                                    <li class="mb-1"><i class="bx bx-check text-success me-1"></i>{{ $f }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Guru --}}
                <div class="col-md-6">
                    <div class="card border-0 h-100">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3"><i class="bx bx-user text-primary me-2"></i>Guru</h5>
                            <p class="text-muted small fw-semibold mb-1">Absensi</p>
                            <ul class="list-unstyled mb-3">
                                @foreach (['Scan QR Code via kamera (otomatis)', 'Input absensi manual per siswa', 'Status: Hadir, Sakit, Izin, Alfa', 'Keterangan otomatis: Tepat Waktu / Terlambat', 'Update jam pulang saat scan QR di jam pulang', 'Ubah status absensi yang sudah ada', 'Banner Hari Libur + tombol dinonaktifkan'] as $f)
                                    <li class="mb-1"><i class="bx bx-check text-success me-1"></i>{{ $f }}</li>
                                @endforeach
                            </ul>
                            <p class="text-muted small fw-semibold mb-1">Laporan</p>
                            <ul class="list-unstyled mb-0">
                                @foreach (['Catatan kehadiran kelas yang dipegang', 'Rekap absensi per semester', 'Export rekap ke Excel'] as $f)
                                    <li class="mb-1"><i class="bx bx-check text-success me-1"></i>{{ $f }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Sistem Otomatis & UI --}}
                <div class="col-md-6">
                    <div class="card border-0 h-100">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3"><i class="bx bx-bot text-primary me-2"></i>Sistem Otomatis</h5>
                            <ul class="list-unstyled mb-0">
                                @foreach (['Alpha otomatis jam 16:00 setiap hari kerja', 'Lewati Sabtu, Minggu, & hari libur otomatis', 'Alfa tetap bisa diubah oleh guru', 'Notifikasi WhatsApp ke orang tua saat siswa absen', 'Notifikasi beda untuk: Tepat Waktu, Terlambat, Pulang'] as $f)
                                    <li class="mb-1"><i class="bx bx-check text-success me-1"></i>{{ $f }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-0 h-100">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3"><i class="bx bx-palette text-primary me-2"></i>UI & Keamanan</h5>
                            <ul class="list-unstyled mb-0">
                                @foreach (['Responsive & mobile friendly', 'Sidebar sticky + drawer mobile', 'SweetAlert2 untuk hasil scan QR', 'Empty state di semua tabel', 'Guru hanya bisa akses kelas miliknya', 'Semua route dilindungi middleware role'] as $f)
                                    <li class="mb-1"><i class="bx bx-check text-success me-1"></i>{{ $f }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Stack --}}
                <div class="col-12">
                    <div class="card border-0">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3"><i class="bx bx-code-alt text-primary me-2"></i>Stack Teknologi</h5>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach (['Laravel 11', 'Bootstrap 5', 'Vite', 'MySQL', 'html5-qrcode', 'DomPDF', 'Maatwebsite Excel', 'SweetAlert2', 'Boxicons', 'WhatsApp API'] as $tech)
                                    <span
                                        class="badge rounded-pill bg-primary bg-opacity-10 text-primary px-3 py-2">{{ $tech }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- ======================== TAB PANDUAN ======================== --}}
        <div class="tab-pane fade" id="panduan" role="tabpanel">
            <div class="row g-3">

                {{-- Setup Awal --}}
                <div class="col-12">
                    <div class="card border-0">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">
                                <span class="badge bg-primary me-2">1</span>Setup Awal (Admin)
                            </h5>
                            <p class="text-muted small mb-3">Lakukan langkah ini secara berurutan sebelum sistem digunakan.
                            </p>
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <div class="border rounded p-3 h-100">
                                        <p class="fw-semibold mb-1"><i class="bx bx-cog text-primary me-1"></i>Pengaturan
                                        </p>
                                        <p class="text-muted small mb-0">Isi nama sekolah, alamat, upload logo, jam masuk &
                                            pulang, nama kepala sekolah.</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="border rounded p-3 h-100">
                                        <p class="fw-semibold mb-1"><i class="bx bx-calendar text-primary me-1"></i>Tahun
                                            Ajaran</p>
                                        <p class="text-muted small mb-0">Tambah tahun ajaran (contoh: 2025/2026) dengan
                                            semester Ganjil & Genap beserta tanggal mulai dan selesai.</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="border rounded p-3 h-100">
                                        <p class="fw-semibold mb-1"><i
                                                class="bx bxs-graduation text-primary me-1"></i>Wali Kelas</p>
                                        <p class="text-muted small mb-0">Tambah akun guru. Setiap guru otomatis punya akses
                                            login dengan email & password yang diinput.</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="border rounded p-3 h-100">
                                        <p class="fw-semibold mb-1"><i
                                                class="bx bxs-graduation text-primary me-1"></i>Kelas & Siswa</p>
                                        <p class="text-muted small mb-0">Buat kelas, assign wali kelas. Lalu tambah siswa
                                            satu per satu atau import massal via Excel.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Absensi --}}
                <div class="col-md-6">
                    <div class="card border-0 h-100">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">
                                <span class="badge bg-success me-2">2</span>Proses Absensi Harian (Guru)
                            </h5>
                            <ol class="ps-3 text-muted small mb-0">
                                <li class="mb-2">Login sebagai guru → buka halaman <strong>Absensi Kelas</strong> di
                                    sidebar.</li>
                                <li class="mb-2">Arahkan kamera ke QR Code siswa — status otomatis tercatat
                                    <strong>Hadir</strong>.</li>
                                <li class="mb-2">Jika siswa tidak bawa kartu / QR, gunakan dropdown <strong>Pilih
                                        Kehadiran</strong> untuk input manual.</li>
                                <li class="mb-2">Saat jam pulang, siswa scan QR lagi → sistem otomatis mencatat
                                    <strong>jam pulang</strong>.</li>
                                <li class="mb-2">Setiap absensi yang tercatat langsung mengirim <strong>notifikasi
                                        WhatsApp</strong> ke orang tua.</li>
                                <li class="mb-0">Jam <strong>16:00</strong>, siswa yang belum absen sama sekali otomatis
                                    dicatat <strong>Alfa</strong>.</li>
                            </ol>
                        </div>
                    </div>
                </div>

                {{-- QR & Kartu --}}
                <div class="col-md-6">
                    <div class="card border-0 h-100">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">
                                <span class="badge bg-warning text-dark me-2">3</span>QR Code & Kartu Pelajar
                            </h5>
                            <ol class="ps-3 text-muted small mb-0">
                                <li class="mb-2">Buka menu <strong>Siswa</strong> → klik tombol <strong>QR Code</strong>
                                    di baris siswa untuk download QR per siswa.</li>
                                <li class="mb-2">Klik <strong>Kartu Pelajar</strong> untuk download kartu pelajar dalam
                                    format PDF (berisi foto, NIS, QR Code).</li>
                                <li class="mb-0">QR Code berisi NIS siswa — pastikan NIS unik agar tidak bentrok saat
                                    scan.</li>
                            </ol>
                        </div>
                    </div>
                </div>

                {{-- Hari Libur --}}
                <div class="col-md-6">
                    <div class="card border-0 h-100">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">
                                <span class="badge bg-danger me-2">4</span>Hari Libur
                            </h5>
                            <ol class="ps-3 text-muted small mb-0">
                                <li class="mb-2">Buka menu <strong>Hari Libur</strong> → klik <strong>Tambah Hari
                                        Libur</strong>.</li>
                                <li class="mb-2">Isi tanggal dan keterangan (contoh: <em>Hari Raya Idul Fitri</em>).</li>
                                <li class="mb-2">Sistem akan otomatis melewati tanggal tersebut saat proses Alpha
                                    Otomatis berjalan.</li>
                                <li class="mb-0"><strong>Sabtu & Minggu</strong> tidak perlu diinput — sudah otomatis
                                    dilewati.</li>
                            </ol>
                        </div>
                    </div>
                </div>

                {{-- Rekap --}}
                <div class="col-md-6">
                    <div class="card border-0 h-100">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">
                                <span class="badge bg-info me-2">5</span>Rekap & Laporan
                            </h5>
                            <ol class="ps-3 text-muted small mb-0">
                                <li class="mb-2">Admin: buka <strong>Rekap</strong> di sidebar → pilih kelas → pilih
                                    semester → klik <strong>Lihat Rekap</strong>.</li>
                                <li class="mb-2">Rekap menampilkan total Hadir, Sakit, Izin, Alfa per siswa dalam satu
                                    semester.</li>
                                <li class="mb-2">Download rekap sebagai <strong>PDF</strong> (siap cetak) atau
                                    <strong>Excel</strong> (untuk diolah lebih lanjut).</li>
                                <li class="mb-0">Guru juga bisa melihat rekap & export Excel untuk kelas yang
                                    dipegangnya.</li>
                            </ol>
                        </div>
                    </div>
                </div>

                {{-- Import Siswa --}}
                <div class="col-md-6">
                    <div class="card border-0 h-100">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">
                                <span class="badge bg-secondary me-2">6</span>Import Siswa via Excel
                            </h5>
                            <ol class="ps-3 text-muted small mb-0">
                                <li class="mb-2">Buka menu <strong>Siswa</strong> → klik <strong>Import</strong>.</li>
                                <li class="mb-2">Download template Excel yang tersedia, isi data siswa sesuai format
                                    kolom.</li>
                                <li class="mb-2">Upload file Excel yang sudah diisi.</li>
                                <li class="mb-0">Siswa akan otomatis masuk ke sistem dan bisa langsung dibuatkan QR Code.
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                {{-- WhatsApp --}}
                <div class="col-md-6">
                    <div class="card border-0 h-100">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">
                                <span class="badge bg-success me-2">7</span>Notifikasi WhatsApp
                            </h5>
                            <ol class="ps-3 text-muted small mb-0">
                                <li class="mb-2">Pastikan variabel <code>WHATSAPP_API_URL</code> dan
                                    <code>WHATSAPP_TOKEN</code> sudah diisi di file <code>.env</code>.</li>
                                <li class="mb-2">Nomor HP orang tua siswa harus diisi dengan format:
                                    <strong>628xxxxxxxxxx</strong> (tanpa + dan spasi).</li>
                                <li class="mb-0">Notifikasi terkirim otomatis setiap kali siswa absen (masuk / pulang).
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                {{-- Akun Default --}}
                <div class="col-12">
                    <div class="card border-0 border-start border-4 border-warning">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3"><i class="bx bx-key text-warning me-2"></i>Akun Default (Setelah
                                Seeder)</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <p class="fw-semibold mb-1">Admin</p>
                                    <p class="text-muted small mb-0">Email: <code>admin@smp.sch.id</code></p>
                                    <p class="text-muted small mb-0">Password: <code>admin123</code></p>
                                </div>
                                <div class="col-md-6">
                                    <p class="fw-semibold mb-1">Guru (contoh)</p>
                                    <p class="text-muted small mb-0">Email: <code>budi.santoso@smp.sch.id</code></p>
                                    <p class="text-muted small mb-0">Password: <code>guru123</code></p>
                                </div>
                            </div>
                            <p class="text-danger small mt-3 mb-0">
                                <i class="bx bx-error-circle me-1"></i>
                                Ganti semua password default sebelum digunakan di production.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
@endsection
