@extends('layouts.admin')

@section('content')
    <h1 class="text-dark fw-bold mb-3">{{ $title }}</h1>

    @if ($hariLibur)
        <div class="alert alert-warning d-flex align-items-center gap-2 mb-3">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                width="24" height="24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
            </svg>

            <div>
                <strong>Hari Libur:</strong> {{ $hariLibur->keterangan }}
                — Absensi tidak dapat dilakukan hari ini.
            </div>
        </div>
    @else
        <div
            class="alert alert-light border d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 py-3 rounded-3">
            <div class="d-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" width="24" height="24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                </svg>
                <span class="text-secondary small">
                    Hari aktif &mdash; <strong class="text-dark">{{ now()->translatedFormat('l, d F Y') }}</strong>
                </span>
            </div>
            <div class="d-flex gap-3 small text-secondary">
                <span class="d-flex align-items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="text-primary" width="20" height="20">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    Masuk:
                    <strong>{{ $pengaturan?->jam_masuk ? \Carbon\Carbon::createFromTimeString($pengaturan->jam_masuk)->format('H:i') : '-' }}</strong>
                </span>
                <span class="d-flex align-items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="text-danger" width="20" height="20">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    Pulang:
                    <strong>{{ $pengaturan?->jam_pulang ? \Carbon\Carbon::createFromTimeString($pengaturan->jam_pulang)->format('H:i') : '-' }}</strong>
                </span>
            </div>
        </div>
    @endif

    {{-- ── Stat Cards (jumlah data master) ───────────────────────────────── --}}
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-lg-4 g-3">
        <div class="col">
            <a href="{{ route('kelas.index') }}" class="card card-dashboard">
                <div class="card-body">
                    <div class="d-flex gap-2">
                        <span class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" width="24" height="24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8.25 21v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21m0 0h4.5V3.545M12.75 21h7.5V10.75M2.25 21h1.5m18 0h-18M2.25 9l4.5-1.636M18.75 3l-1.5.545m0 6.205 3 1m1.5.5-1.5-.5M6.75 7.364V3h-3v18m3-13.636 10.5-3.819" />
                            </svg>
                        </span>
                        <div>
                            <p class="fw-semibold text-secondary mb-0">Jumlah Kelas</p>
                            <h4 class="fw-bold">{{ number_format($jumlahKelas) }} Kelas</h4>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('wali-kelas.index') }}" class="card card-dashboard">
                <div class="card-body">
                    <div class="d-flex gap-2">
                        <span class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" width="24" height="24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                            </svg>
                        </span>
                        <div>
                            <p class="fw-semibold text-secondary mb-0">Jumlah Wali Kelas</p>
                            <h4 class="fw-bold">{{ number_format($jumlahWaliKelas) }} Wali Kelas</h4>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('siswa.index') }}" class="card card-dashboard">
                <div class="card-body">
                    <div class="d-flex gap-2">
                        <span class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" width="24" height="24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                            </svg>
                        </span>
                        <div>
                            <p class="fw-semibold text-secondary mb-0">Jumlah Siswa</p>
                            <h4 class="fw-bold">{{ number_format($jumlahSiswa) }} Siswa</h4>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('siswa.index') }}" class="card card-dashboard">
                <div class="card-body">
                    <div class="d-flex gap-2">
                        <span class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" width="24" height="24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                            </svg>
                        </span>
                        <div>
                            <p class="fw-semibold text-secondary mb-0">Jumlah Admin</p>
                            <h4 class="fw-bold">{{ number_format($jumlahAdmin) }} Admin</h4>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- ── 1. Ringkasan Kehadiran Hari Ini ─────────────────────────────────── --}}
    <h6 class="text-secondary fw-semibold mt-4 mb-3 small text-uppercase" style="letter-spacing:1px">
        Kehadiran Hari Ini
    </h6>
    <div class="row row-cols-2 row-cols-lg-4 g-3">
        <div class="col">
            <div class="card border-0 ">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-secondary small mb-1">Hadir</p>
                            <h3 class="fw-bold text-success mb-0">{{ $totalHadir }}</h3>
                            <p class="text-muted small mb-0">{{ $pctHadir }}% dari total</p>
                        </div>
                        <span
                            class="text-success bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                            style="width:42px;height:42px">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" width="24" height="24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </span>
                    </div>
                    <div class="progress mt-2" style="height:4px">
                        <div class="progress-bar bg-success" style="width:{{ $pctHadir }}%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 ">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-secondary small mb-1">Izin</p>
                            <h3 class="fw-bold text-primary mb-0">{{ $totalIzin }}</h3>
                            <p class="text-muted small mb-0">
                                {{ $totalAbsen > 0 ? round(($totalIzin / $totalAbsen) * 100) : 0 }}% dari total
                            </p>
                        </div>
                        <span
                            class="text-primary bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                            style="width:42px;height:42px">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" width="24" height="24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6.75 2.994v2.25m10.5-2.25v2.25m-14.252 13.5V7.491a2.25 2.25 0 0 1 2.25-2.25h13.5a2.25 2.25 0 0 1 2.25 2.25v11.251m-18 0a2.25 2.25 0 0 0 2.25 2.25h13.5a2.25 2.25 0 0 0 2.25-2.25m-18 0v-7.5a2.25 2.25 0 0 1 2.25-2.25h13.5a2.25 2.25 0 0 1 2.25 2.25v7.5m-6.75-6h2.25m-9 2.25h4.5m.002-2.25h.005v.006H12v-.006Zm-.001 4.5h.006v.006h-.006v-.005Zm-2.25.001h.005v.006H9.75v-.006Zm-2.25 0h.005v.005h-.006v-.005Zm6.75-2.247h.005v.005h-.005v-.005Zm0 2.247h.006v.006h-.006v-.006Zm2.25-2.248h.006V15H16.5v-.005Z" />
                            </svg>
                        </span>
                    </div>
                    <div class="progress mt-2" style="height:4px">
                        <div class="progress-bar bg-primary"
                            style="width:{{ $totalAbsen > 0 ? round(($totalIzin / $totalAbsen) * 100) : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 ">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-secondary small mb-1">Sakit</p>
                            <h3 class="fw-bold text-warning mb-0">{{ $totalSakit }}</h3>
                            <p class="text-muted small mb-0">
                                {{ $totalAbsen > 0 ? round(($totalSakit / $totalAbsen) * 100) : 0 }}% dari total
                            </p>
                        </div>
                        <span
                            class="text-warning bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                            style="width:42px;height:42px">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" width="24" height="24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                            </svg>
                        </span>
                    </div>
                    <div class="progress mt-2" style="height:4px">
                        <div class="progress-bar bg-warning"
                            style="width:{{ $totalAbsen > 0 ? round(($totalSakit / $totalAbsen) * 100) : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 ">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-secondary small mb-1">Alfa</p>
                            <h3 class="fw-bold text-danger mb-0">{{ $totalAlfa }}</h3>
                            <p class="text-muted small mb-0">
                                {{ $totalAbsen > 0 ? round(($totalAlfa / $totalAbsen) * 100) : 0 }}% dari total
                            </p>
                        </div>
                        <span
                            class="text-danger bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                            style="width:42px;height:42px">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" width="24" height="24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </span>
                    </div>
                    <div class="progress mt-2" style="height:4px">
                        <div class="progress-bar bg-danger"
                            style="width:{{ $totalAbsen > 0 ? round(($totalAlfa / $totalAbsen) * 100) : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── 2. Grafik + 3. Siswa Sering Alfa ───────────────────────────────── --}}
    <div class="row g-3 mt-1">
        <div class="col-12 col-lg-8">
            <div class="card border-0  h-100">
                <div class="card-body">
                    <h6 class="fw-semibold mb-3">Kehadiran 7 Hari Terakhir</h6>
                    <canvas id="grafikKehadiran" height="110"></canvas>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card border-0  h-100">
                <div class="card-body">
                    <h6 class="fw-semibold mb-1">Sering Alfa Bulan Ini</h6>
                    <p class="text-muted small mb-3">{{ now()->translatedFormat('F Y') }}</p>
                    @forelse ($siswaSeringAlfa as $item)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <p class="mb-0 fw-semibold small">{{ $item->siswa->nama ?? '-' }}</p>
                                <p class="mb-0 text-muted" style="font-size:.75rem">
                                    {{ $item->siswa->kelas->nama_kelas ?? '-' }}
                                </p>
                            </div>
                            <span class="badge bg-danger rounded-pill">{{ $item->total_alfa }}x</span>
                        </div>
                        @if (!$loop->last)
                            <hr class="my-2">
                        @endif
                    @empty
                        <p class="text-muted small text-center py-3 mb-0">Tidak ada data alfa bulan ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- ── 4. Kelas Kehadiran Terendah + Tombol Scanner ────────────────────── --}}
    <div class="row g-3 mt-1">
        <div class="col-12 col-lg-8">
            <div class="card border-0  h-100">
                <div class="card-body">
                    <h6 class="fw-semibold mb-3">Kelas dengan Kehadiran Terendah Hari Ini</h6>
                    @if ($kelasList->isEmpty())
                        <p class="text-muted small text-center py-3 mb-0">Belum ada data absensi hari ini.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Kelas</th>
                                        <th class="text-center">Hadir</th>
                                        <th class="text-center">Total Siswa</th>
                                        <th>Persentase</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($kelasList as $k)
                                        <tr>
                                            <td class="fw-semibold">{{ $k['nama'] }}</td>
                                            <td class="text-center">{{ $k['hadir'] }}</td>
                                            <td class="text-center">{{ $k['total_siswa'] }}</td>
                                            <td style="min-width:140px">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="progress flex-fill" style="height:6px">
                                                        <div class="progress-bar
                                                            {{ $k['pct'] >= 80 ? 'bg-success' : ($k['pct'] >= 60 ? 'bg-warning' : 'bg-danger') }}"
                                                            style="width:{{ $k['pct'] }}%">
                                                        </div>
                                                    </div>
                                                    <span
                                                        class="small fw-semibold
                                                        {{ $k['pct'] >= 80 ? 'text-success' : ($k['pct'] >= 60 ? 'text-warning' : 'text-danger') }}">
                                                        {{ $k['pct'] }}%
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card border-0  h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center text-center gap-2 py-4">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center mb-2"
                        style="width:64px;height:64px">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="text-primary" width="28" height="28">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" />
                        </svg>
                    </div>
                    <h6 class="fw-bold mb-0">Halaman Scanner</h6>
                    <p class="text-muted small mb-3">Tampilkan di depan kelas atau sekolah sebagai layar presensi.</p>
                    <a href="{{ route('scanner') }}" target="_blank"
                        class="btn btn-primary d-flex align-items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" width="20" height="20">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                        </svg> Buka Scanner
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('addon-script')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        const grafik = @json($grafik);

        new Chart(document.getElementById('grafikKehadiran'), {
            type: 'bar',
            data: {
                labels: grafik.map(d => d.label),
                datasets: [{
                        label: 'Hadir',
                        data: grafik.map(d => d.hadir),
                        backgroundColor: 'rgba(25,135,84,0.8)',
                        borderRadius: 4,
                    },
                    {
                        label: 'Izin',
                        data: grafik.map(d => d.izin),
                        backgroundColor: 'rgba(13,110,253,0.7)',
                        borderRadius: 4,
                    },
                    {
                        label: 'Sakit',
                        data: grafik.map(d => d.sakit),
                        backgroundColor: 'rgba(255,193,7,0.8)',
                        borderRadius: 4,
                    },
                    {
                        label: 'Alfa',
                        data: grafik.map(d => d.alfa),
                        backgroundColor: 'rgba(220,53,69,0.8)',
                        borderRadius: 4,
                    },
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            padding: 16
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false
                    },
                },
                scales: {
                    x: {
                        stacked: false,
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        grid: {
                            color: '#f0f0f0'
                        }
                    },
                },
            }
        });
    </script>
@endpush
