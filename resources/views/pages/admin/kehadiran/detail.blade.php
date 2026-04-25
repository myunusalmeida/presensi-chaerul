@extends('layouts.admin')

@section('content')
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 mb-3">
        <h2 class="text-dark fw-bold mb-0">{{ $title }}</h2>
        <a href="{{ route('admin.kehadiran.show', $kelas->id) }}" class="btn btn-light border">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" width="16" height="16" class="me-1">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="row g-2 mb-3">
        @php
            $counts = [
                'Hadir' => ['color' => 'success', 'icon' => 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                'Izin'  => ['color' => 'info',    'icon' => 'M11.25 11.25l.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z'],
                'Sakit' => ['color' => 'warning', 'icon' => 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z'],
                'Alfa'  => ['color' => 'danger',  'icon' => 'M9.75 9.75l4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
            ];
        @endphp
        @foreach ($counts as $status => $cfg)
            <div class="col-6 col-md-3">
                <div class="card border-0 h-100">
                    <div class="card-body py-3 d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg-{{ $cfg['color'] }} bg-opacity-10"
                            style="width:42px;height:42px;flex-shrink:0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" width="20" height="20" class="text-{{ $cfg['color'] }}">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $cfg['icon'] }}" />
                            </svg>
                        </div>
                        <div>
                            <div class="fw-bold fs-5">{{ $absensi->where('status', $status)->count() }}</div>
                            <div class="text-muted small">{{ $status }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card border-0">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Jenis Kelamin</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($absensi as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->siswa->nis }}</td>
                                <td>{{ $item->siswa->nama }}</td>
                                <td>{{ $item->siswa->jenis_kelamin }}</td>
                                <td>
                                    @php
                                        $badge = match($item->status) {
                                            'Hadir' => 'success',
                                            'Sakit' => 'warning',
                                            'Izin'  => 'info',
                                            default => 'danger',
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $badge }}">{{ $item->status }}</span>
                                </td>
                                <td>{{ $item->keterangan ?? '-' }}</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary"
                                        onclick="openEditModal({{ $item->id }}, '{{ $item->status }}', '{{ addslashes($item->keterangan) }}')">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" width="14" height="14">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                                        </svg>
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal Edit --}}
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Edit Absensi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body pt-3">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status Kehadiran</label>
                            <div class="d-flex gap-2 flex-wrap">
                                @foreach (['Hadir' => 'success', 'Izin' => 'info', 'Sakit' => 'warning', 'Alfa' => 'danger'] as $s => $c)
                                    <div class="form-check d-none">
                                        <input class="form-check-input" type="radio" name="status"
                                            id="status{{ $s }}" value="{{ $s }}">
                                    </div>
                                @endforeach
                                <button type="button" class="btn btn-sm status-btn btn-outline-success" data-value="Hadir">Hadir</button>
                                <button type="button" class="btn btn-sm status-btn btn-outline-info"    data-value="Izin">Izin</button>
                                <button type="button" class="btn btn-sm status-btn btn-outline-warning" data-value="Sakit">Sakit</button>
                                <button type="button" class="btn btn-sm status-btn btn-outline-danger"  data-value="Alfa">Alfa</button>
                            </div>
                        </div>
                        <div class="mb-1">
                            <label for="keterangan" class="form-label fw-semibold">Keterangan <span class="text-muted fw-normal">(opsional)</span></label>
                            <input type="text" name="keterangan" id="keterangan" class="form-control"
                                placeholder="Contoh: Izin ke dokter, sakit demam...">
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('addon-script')
<script>
    function openEditModal(id, status, keterangan) {
        const form = document.getElementById('editForm');
        form.action = `/admin/kehadiran/absensi/${id}`;

        // Set keterangan
        document.getElementById('keterangan').value = keterangan;

        // Set radio hidden
        const radio = document.getElementById('status' + status);
        if (radio) radio.checked = true;

        // Highlight tombol status aktif
        document.querySelectorAll('.status-btn').forEach(btn => {
            btn.classList.remove('active');
            if (btn.dataset.value === status) btn.classList.add('active');
        });

        new bootstrap.Modal(document.getElementById('editModal')).show();
    }

    // Klik tombol status → set radio + highlight
    document.querySelectorAll('.status-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.status-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const radio = document.getElementById('status' + this.dataset.value);
            if (radio) radio.checked = true;
        });
    });
</script>
@endpush
