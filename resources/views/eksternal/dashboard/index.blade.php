@extends('eksternal.layout')

@section('page_title', 'Dashboard - E-OSCE UNUJA')

@section('styles')
    <style>
        .stat-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            position: relative;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: -30px;
            right: -30px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            bottom: -45px;
            right: 25px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
        }

        .stat-card .icon-wrap {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            background: rgba(255, 255, 255, 0.18);
            color: #fff;
            flex-shrink: 0;
        }

        .stat-card .stat-value {
            font-size: 1.75rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.5px;
            line-height: 1.1;
        }

        .stat-card .stat-label {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
        }

        .stat-card .stat-trend {
            font-size: 0.72rem;
            color: rgba(255, 255, 255, 0.9);
            background: rgba(255, 255, 255, 0.15);
            padding: 2px 8px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .bg-gradient-blue {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        }

        .bg-gradient-green {
            background: linear-gradient(135deg, #198754 0%, #0f5132 100%);
        }

        .bg-gradient-indigo {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        }

        .bg-gradient-orange {
            background: linear-gradient(135deg, #fd7e14 0%, #d85c0b 100%);
        }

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

        .fs-7 {
            font-size: 0.75rem !important;
        }

        .list-group-flush .list-group-item:last-child {
            border-bottom: none;
        }

        .progress-custom {
            height: 8px;
            border-radius: 20px;
            background-color: #e9ecef;
        }

        .progress-custom .progress-bar {
            border-radius: 20px;
        }
    </style>
@endsection

@section('content')
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item active text-primary fw-semibold small" aria-current="page">
                    BERANDA
                </li>
            </ol>
        </nav>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold text-dark mb-1">Selamat Datang, {{ $penguji->nama_penguji_eksternal ?? 'Penguji Eksternal' }}!</h4>
            <p class="text-muted small mb-0">
                Berikut ringkasan aktivitas penilaian OSCE Anda.
            </p>
        </div>
        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-3 py-2 rounded-pill small fw-medium">
            <i class="bi bi-calendar3 me-1"></i> {{ now()->translatedFormat('l, d F Y') }}
        </span>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card stat-card bg-gradient-blue shadow-sm">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-wrap">
                            <i class="bi bi-calendar2-week-fill"></i>
                        </div>
                        <div>
                            <div class="stat-value">{{ $totalJadwal }}</div>
                            <div class="stat-label">Jadwal Ditugaskan</div>
                            <div class="mt-2"><span class="stat-trend"><i class="bi bi-columns-gap"></i> {{ $totalStation }} station</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card stat-card bg-gradient-green shadow-sm">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-wrap">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div>
                            <div class="stat-value">{{ $totalMahasiswa }}</div>
                            <div class="stat-label">Mahasiswa Diuji</div>
                            <div class="mt-2"><span class="stat-trend"><i class="bi bi-check-circle"></i> total peserta</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card stat-card bg-gradient-indigo shadow-sm">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-wrap">
                            <i class="bi bi-clipboard2-data-fill"></i>
                        </div>
                        <div>
                            <div class="stat-value">{{ $totalDinilai }}</div>
                            <div class="stat-label">Penilaian Selesai</div>
                            <div class="mt-2">
                                <span class="stat-trend">
                                    <i class="bi bi-check2-all"></i>
                                    {{ $totalMahasiswa > 0 ? round(($totalDinilai / $totalMahasiswa) * 100) : 0 }}% selesai
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card stat-card bg-gradient-orange shadow-sm">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-wrap">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <div>
                            <div class="stat-value">{{ $totalBelumDinilai }}</div>
                            <div class="stat-label">Belum Dinilai</div>
                            <div class="mt-2"><span class="stat-trend"><i class="bi bi-clock"></i> segmen tersisa</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="icon-box-md bg-primary bg-opacity-10 text-primary">
                                <i class="bi bi-calendar2-week"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-0">Jadwal Ujian Terdekat</h6>
                        </div>
                        <a href="{{ url('eksternal/jadwal') }}"
                            class="btn btn-sm btn-outline-primary rounded-3 px-3 text-decoration-none">
                            Lihat Semua
                        </a>
                    </div>

                    @forelse ($jadwalTerdekat as $item)
                        @php $first = $item['first']; @endphp
                        <div class="list-group list-group-flush">
                            <div class="list-group-item px-0 py-3 {{ $loop->last ? 'border-0' : 'border-0 border-bottom' }}">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="text-center bg-primary bg-opacity-10 rounded-3 px-3 py-2 flex-shrink-0">
                                        <div class="fw-bold text-primary fs-6 lh-1">{{ \Carbon\Carbon::parse($first->tanggal_ujian)->format('d') }}</div>
                                        <div class="text-primary small fw-semibold lh-1 mt-1">{{ strtoupper(\Carbon\Carbon::parse($first->tanggal_ujian)->translatedFormat('M')) }}</div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold text-dark small">
                                            Station {{ $first->nomor_station }} - {{ $first->soal->kategoriTema->nama_kategori_tema ?? 'Praktik Keperawatan' }}
                                        </div>
                                        <div class="text-muted small">
                                            {{ $first->soal->judul_tema ?? '-' }} &bull; {{ $first->sesi->nama_sesi ?? '-' }}
                                            @if ($first->sesi)
                                                ({{ \Carbon\Carbon::parse($first->sesi->waktu_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($first->sesi->waktu_selesai)->format('H:i') }})
                                            @endif
                                        </div>
                                        <div class="text-muted small mt-1">
                                            <i class="bi bi-geo-alt me-1"></i> {{ $first->ruangan->nama_ruangan ?? '-' }}
                                            &nbsp;•&nbsp; <i class="bi bi-people me-1"></i> {{ $item['total_mahasiswa'] }} mahasiswa
                                        </div>
                                    </div>
                                    @if ($item['selesai'])
                                        <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill small flex-shrink-0">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning-emphasis px-3 py-1 rounded-pill small flex-shrink-0">
                                            Segera
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="bi bi-calendar-x text-muted" style="font-size: 2.5rem;"></i>
                            <p class="text-muted mt-3 mb-0 fw-medium">Belum ada jadwal ujian yang ditugaskan kepada Anda.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="icon-box-md bg-success bg-opacity-10 text-success">
                            <i class="bi bi-clipboard2-check"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-0">Progres Penilaian</h6>
                    </div>

                    @forelse ($progres as $item)
                        @php $first = $item['first']; @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small fw-semibold text-dark">Station {{ $first->nomor_station }} - {{ $first->soal->judul_tema ?? '-' }}</span>
                                <span class="small fw-bold {{ $item['persen'] === 100 ? 'text-success' : 'text-primary' }}">{{ $item['total_dinilai'] }}/{{ $item['total_mahasiswa'] }}</span>
                            </div>
                            <div class="progress progress-custom">
                                <div class="progress-bar {{ $item['persen'] === 100 ? 'bg-success' : ($item['persen'] > 0 ? 'bg-info' : '') }}"
                                    style="width: {{ $item['persen'] }}%"></div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="bi bi-clipboard-x text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted small mt-2 mb-0 fw-medium">Belum ada penilaian untuk ditampilkan.</p>
                        </div>
                    @endforelse

                    @if ($progres->isNotEmpty())
                        <div class="alert bg-body-tertiary border-0 rounded-3 p-3 mb-0">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-lightbulb-fill text-warning"></i>
                                <span class="small text-secondary">
                                    Total keseluruhan progres penilaian Anda sebesar <strong class="text-dark">{{ $totalMahasiswa > 0 ? round(($totalDinilai / $totalMahasiswa) * 100) : 0 }}%</strong>.
                                </span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="icon-box-md bg-warning bg-opacity-10 text-warning-emphasis">
                            <i class="bi bi-megaphone-fill"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-0">Pengumuman</h6>
                    </div>
                    <div class="d-flex gap-2 align-items-start mb-3">
                        <i class="bi bi-check-circle-fill text-success mt-1"></i>
                        <span class="small text-secondary">
                            <strong class="text-dark">31 Juli 2026</strong> &mdash; Mohon hadir 15 menit sebelum sesi
                            dimulai di ruangan yang telah ditentukan.
                        </span>
                    </div>
                    <div class="d-flex gap-2 align-items-start mb-3">
                        <i class="bi bi-exclamation-triangle-fill text-warning mt-1"></i>
                        <span class="small text-secondary">
                            <strong class="text-dark">28 Juli 2026</strong> &mdash; Penilaian harus diselesaikan sebelum
                            berakhirnya sesi ujian berlangsung.
                        </span>
                    </div>
                    <div class="d-flex gap-2 align-items-start">
                        <i class="bi bi-info-circle-fill text-primary mt-1"></i>
                        <span class="small text-secondary">
                            <strong class="text-dark">25 Juli 2026</strong> &mdash; Pastikan data profil Anda telah
                            lengkap sebelum hari pelaksanaan ujian.
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
