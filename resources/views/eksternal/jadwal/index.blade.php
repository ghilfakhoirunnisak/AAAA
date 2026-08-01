@extends('eksternal.layout')

@section('page_title', 'Jadwal Ujian - E-OSCE UNUJA')

@section('styles')
    <style>
        /* Styling Badge Warna Soft */
        .badge-soft-primary {
            background-color: #eef5ff;
            color: #0d6efd;
        }

        .badge-soft-success {
            background-color: #e6f4ea;
            color: #1e7e34;
        }

        .badge-soft-info {
            background-color: #e0f2fe;
            color: #0369a1;
        }

        .badge-soft-warning {
            background-color: #fef3c7;
            color: #b45309;
        }

        /* Badge Info Item yang Lebih Ringkas */
        .badge-info-item {
            font-size: 0.8rem;
            padding: 0.4rem 0.75rem;
            border-radius: 6px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* Box Icon Header (Lebih Kecil) */
        .icon-box-md {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        /* Tabel Custom */
        .table-custom th {
            font-weight: 600;
            color: #6c757d;
            font-size: 0.8rem;
            text-transform: uppercase;
            border-bottom-width: 1px;
        }

        .table-custom td {
            vertical-align: middle;
            font-size: 0.875rem;
        }

        .avatar-sm {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            object-fit: cover;
        }

        .fs-7 {
            font-size: 0.75rem !important;
        }

        .tracking-wider {
            letter-spacing: 0.05em;
        }
    </style>
@endsection

@section('content')
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ url('eksternal') }}" class="text-decoration-none text-muted small">
                        Dashboard
                    </a>
                </li>
                <li class="breadcrumb-item active text-primary fw-semibold small" aria-current="page">
                    JADWAL UJIAN
                </li>
            </ol>
        </nav>
    </div>

    <!-- Alert Informasi & Deskripsi Jadwal + Tombol Riwayat -->
    <div class="alert border rounded-4 p-3 p-md-4 mb-4" style="background-color: #fffde7; border-color: #fde047 !important;">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <!-- Informasi & Deskripsi -->
            <div class="d-flex align-items-start gap-3">
                <div class="text-primary">
                    <i class="bi bi-info-circle-fill fs-4"></i>
                </div>
                <div>
                    <h6 class="fw-bold text-dark mb-1">Jadwal Pengujian OSCE Anda</h6>
                    <p class="text-secondary small mb-0">
                        Berikut adalah daftar station dan mahasiswa yang ditugaskan kepada Anda. Silakan periksa detail
                        sesi, ruangan, serta daftar peserta sebelum memulai proses penilaian.
                    </p>
                </div>
            </div>

            <!-- Tombol Riwayat Jadwal -->
            <div class="flex-shrink-0 text-end">
                <a href="{{ route('eksternal.jadwal.riwayat') }}"
                    class="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2 d-inline-flex align-items-center gap-2">
                    <i class="bi bi-clock-history"></i>
                    <span class="fw-medium">Riwayat Jadwal</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Section Subtitle Header -->
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="d-flex align-items-center gap-2">
            <div class="p-1.5 bg-primary text-white rounded-2 d-flex align-items-center justify-content-center"
                style="width: 28px; height: 28px;">
                <i class="bi bi-calendar-week fs-6"></i>
            </div>
            <h6 class="fw-bold text-dark mb-0 fs-6">Jadwal Pengujian Saya</h6>
        </div>
        <span class="badge bg-light text-secondary border fw-normal px-2.5 py-1.5 rounded-pill small">
            <i class="bi bi-layers me-1 text-primary"></i> {{ $periodes->sum('total_station') }} Station Ditugaskan
        </span>
    </div>

    @forelse ($periodes as $periode)
        <!-- HEADER PER PERIODE -->
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-calendar-range text-primary fs-5"></i>
                <div>
                    <h6 class="fw-bold text-dark mb-0 fs-6">{{ $periode['nama_periode'] }}</h6>
                    <p class="text-secondary small mb-0">
                        {{ $periode['tahun_akademik'] }} ({{ ucfirst($periode['semester']) }})
                    </p>
                </div>
            </div>
            <span class="badge bg-light text-secondary border fw-normal px-2.5 py-1.5 rounded-pill small">
                <i class="bi bi-layers me-1 text-primary"></i> {{ $periode['total_station'] }} Station
            </span>
        </div>

        @foreach ($periode['groups'] as $group)
            @include('eksternal.jadwal.partials.station-card', ['group' => $group])
        @endforeach
    @empty
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-5 text-center">
                <i class="bi bi-calendar-x text-muted" style="font-size: 2.5rem;"></i>
                <p class="text-muted mt-3 mb-1 fw-medium">Tidak ada jadwal ujian yang belum dinilai</p>
                <p class="text-muted small mb-0">
                    Semua jadwal telah selesai dinilai. Lihat melalui menu
                    <a href="{{ route('eksternal.jadwal.riwayat') }}" class="text-decoration-none fw-semibold">Riwayat Jadwal</a>.
                </p>
            </div>
        </div>
    @endforelse
@endsection
