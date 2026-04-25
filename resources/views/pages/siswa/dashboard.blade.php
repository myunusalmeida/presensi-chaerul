@extends('layouts.siswa')

@section('content')
    {{-- Header profil --}}
    <div class="row mb-4">
        <div class="col">
            <h5 class="fw-bold mb-0">Halo, {{ $siswa->nama }}</h5>
            <p class="text-secondary mb-0 small">
                {{ $siswa->kelas->nama_kelas ?? '-' }} &middot; NIS: {{ $siswa->nis }}
                &middot; {{ now()->translatedFormat('l, d F Y') }}
            </p>
        </div>
    </div>

    {{-- Status hari ini --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    @php
                        $statusHariIni = $absensiHariIni?->status;
                        $statusConfig  = match ($statusHariIni) {
                            'Hadir'  => ['bg-success',  'bx-check-circle',  'Hadir'],
                            'Izin'   => ['bg-info',     'bx-info-circle',   'Izin'],
                            'Sakit'  => ['bg-warning',  'bx-plus-medical',  'Sakit'],
                            'Alfa'   => ['bg-danger',   'bx-x-circle',      'Alfa'],
                            default  => ['bg-secondary','bx-time-five',     'Belum Absen'],
                        };
                    @endphp
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 {{ $statusConfig[0] }} bg-opacity-10"
                        style="width: 56px; height: 56px;">
                        <i class="bx {{ $statusConfig[1] }} fs-3 text-{{ str_replace('bg-', '', $statusConfig[0]) }}"></i>
                    </div>
                    <div>
                        <p class="mb-0 text-secondary small">Status Kehadiran Hari Ini</p>
                        <h5 class="fw-bold mb-0">{{ $statusConfig[2] }}</h5>
                        @if ($absensiHariIni?->jam_masuk)
                            <small class="text-secondary">
                                Masuk: {{ substr($absensiHariIni->jam_masuk, 0, 5) }}
                                @if ($absensiHariIni->jam_pulang)
                                    &middot; Pulang: {{ substr($absensiHariIni->jam_pulang, 0, 5) }}
                                @endif
                            </small>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Rekap bulan ini --}}
    <div class="row g-3 mb-4">
        @php
            $rekapItems = [
                ['label' => 'Hadir',  'value' => $rekap->get('Hadir', 0),  'color' => 'success'],
                ['label' => 'Izin',   'value' => $rekap->get('Izin', 0),   'color' => 'info'],
                ['label' => 'Sakit',  'value' => $rekap->get('Sakit', 0),  'color' => 'warning'],
                ['label' => 'Alfa',   'value' => $rekap->get('Alfa', 0),   'color' => 'danger'],
            ];
        @endphp
        @foreach ($rekapItems as $item)
            <div class="col-6 col-sm-3">
                <div class="card border-0 shadow-sm text-center py-3">
                    <div class="fs-2 fw-bold text-{{ $item['color'] }}">{{ $item['value'] }}</div>
                    <div class="text-secondary small">{{ $item['label'] }}</div>
                    <div class="text-secondary" style="font-size: 11px;">bulan ini</div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Riwayat absensi --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <h6 class="fw-semibold mb-0">Riwayat Kehadiran</h6>
        </div>
        <div class="card-body p-0">
            @forelse ($riwayat as $absensi)
                @php
                    $badge = match ($absensi->status) {
                        'Hadir'  => 'success',
                        'Izin'   => 'info',
                        'Sakit'  => 'warning',
                        'Alfa'   => 'danger',
                        default  => 'secondary',
                    };
                @endphp
                <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom">
                    <div>
                        <div class="fw-medium" style="font-size: 14px;">
                            {{ \Carbon\Carbon::parse($absensi->tanggal)->translatedFormat('l, d M Y') }}
                        </div>
                        @if ($absensi->keterangan)
                            <small class="text-secondary">{{ $absensi->keterangan }}</small>
                        @endif
                    </div>
                    <div class="text-end">
                        <span class="badge bg-{{ $badge }}-subtle text-{{ $badge }} rounded-pill px-3">
                            {{ $absensi->status }}
                        </span>
                        @if ($absensi->jam_masuk)
                            <div style="font-size: 11px;" class="text-secondary mt-1">
                                {{ substr($absensi->jam_masuk, 0, 5) }}
                                @if ($absensi->jam_pulang)
                                    – {{ substr($absensi->jam_pulang, 0, 5) }}
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center text-secondary py-4">
                    <i class="bx bx-calendar-x fs-1 d-block mb-2"></i>
                    Belum ada data kehadiran
                </div>
            @endforelse
        </div>
    </div>
@endsection
