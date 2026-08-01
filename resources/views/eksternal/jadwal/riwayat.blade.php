@extends('eksternal.layout')

@section('page_title', 'Riwayat Jadwal - E-OSCE UNUJA')

@section('styles')
    <style>
        .badge-info-item {
            font-size: 0.8rem;
            padding: 0.4rem 0.75rem;
            border-radius: 6px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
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
                <li class="breadcrumb-item">
                    <a href="{{ route('eksternal.jadwal') }}" class="text-decoration-none text-muted small">
                        Jadwal Ujian
                    </a>
                </li>
                <li class="breadcrumb-item active text-primary fw-semibold small" aria-current="page">
                    RIWAYAT
                </li>
            </ol>
        </nav>
    </div>

    <!-- Alert Informasi + Tombol Kembali -->
    <div class="alert border rounded-4 p-3 p-md-4 mb-4" style="background-color: #eef5ff; border-color: #0d6efd33 !important;">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div class="d-flex align-items-start gap-3">
                <div class="text-primary">
                    <i class="bi bi-clock-history fs-4"></i>
                </div>
                <div>
                    <h6 class="fw-bold text-dark mb-1">Riwayat Jadwal Pengujian</h6>
                    <p class="text-secondary small mb-0">
                        Berikut adalah periode ujian yang telah selesai dinilai. Klik tombol
                        <span class="fw-semibold">Detail</span> untuk melihat kembali daftar station dan mahasiswa.
                    </p>
                </div>
            </div>

            <div class="flex-shrink-0 text-end">
                <a href="{{ route('eksternal.jadwal') }}"
                    class="btn btn-outline-primary btn-sm rounded-3 px-3 py-2 d-inline-flex align-items-center gap-2">
                    <i class="bi bi-calendar-week"></i>
                    <span class="fw-medium">Jadwal Aktif</span>
                </a>
            </div>
        </div>
    </div>

    <!-- TABLE VIEW -->
    <div id="tableView">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="d-flex align-items-center gap-2">
                <div class="p-1.5 bg-primary text-white rounded-2 d-flex align-items-center justify-content-center"
                    style="width: 28px; height: 28px;">
                    <i class="bi bi-check2-circle fs-6"></i>
                </div>
                <h6 class="fw-bold text-dark mb-0 fs-6">Periode Selesai Dinilai</h6>
            </div>
            <span class="badge bg-light text-secondary border fw-normal px-2.5 py-1.5 rounded-pill small">
                <i class="bi bi-layers me-1 text-primary"></i> {{ $periodes->count() }} Periode
            </span>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-3.5 p-md-4">
                <div class="table-responsive rounded-3 border border-light-subtle">
                    <table class="table table-hover align-middle mb-0 table-custom">
                        <thead class="table-light text-secondary">
                            <tr>
                                <th class="ps-3 py-3 border-0" style="width: 60px;">NO</th>
                                <th class="py-3 border-0">PERIODE UJIAN</th>
                                <th class="py-3 border-0">TAHUN AKADEMIK</th>
                                <th class="py-3 border-0" style="width: 200px;">STATUS PELAKSANAAN</th>
                                <th class="text-center py-3 border-0" style="width: 120px;">DETAIL</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @forelse ($periodes as $periode)
                                <tr>
                                    <td class="ps-3 fw-medium text-muted">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2.5 py-1">
                                            <div class="bg-primary bg-opacity-10 text-primary rounded-2 d-flex align-items-center justify-content-center flex-shrink-0"
                                                style="width: 34px; height: 34px;">
                                                <i class="bi bi-calendar-check fs-6"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark">{{ $periode['nama_periode'] }}</div>
                                                <div class="text-muted" style="font-size: 0.75rem;">
                                                    {{ $periode['total_station'] }} Station • {{ $periode['total_jadwal'] }} Mahasiswa Diuji
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-secondary">
                                        {{ $periode['tahun_akademik'] }} ({{ ucfirst($periode['semester']) }})
                                    </td>
                                    <td>
                                        <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill fw-medium">
                                            <i class="bi bi-check-circle-fill me-1"></i> Selesai
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                            class="btn btn-outline-primary btn-sm rounded-3 px-3 d-inline-flex align-items-center gap-1 btn-detail-periode"
                                            data-panel="riwayat-{{ $periode['id_periode'] }}">
                                            <i class="bi bi-eye"></i> Detail
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-5">
                                        <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                        <p class="mt-2 mb-0 fw-medium">Belum ada periode ujian yang selesai dinilai.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- PERIODE PANELS -->
    @foreach ($periodes as $periode)
        <div class="periode-panel d-none" data-panel="riwayat-{{ $periode['id_periode'] }}">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
                <div>
                    <h5 class="fw-bold text-dark mb-1">{{ $periode['nama_periode'] }}</h5>
                    <p class="text-secondary small mb-0">
                        {{ $periode['tahun_akademik'] }} ({{ ucfirst($periode['semester']) }})
                    </p>
                </div>
                <button type="button"
                    class="btn btn-outline-secondary btn-sm rounded-3 px-3 d-inline-flex align-items-center gap-2 btn-back-to-table">
                    <i class="bi bi-arrow-left"></i> Kembali
                </button>
            </div>

            @foreach ($periode['groups'] as $group)
                @include('eksternal.jadwal.partials.station-card', ['group' => $group])
            @endforeach
        </div>
    @endforeach
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const $tableView = document.getElementById('tableView');
            const $panels = document.querySelectorAll('.periode-panel');

            function showPanel(panelKey) {
                const $target = document.querySelector('.periode-panel[data-panel="' + panelKey + '"]');
                if (!$target) return;
                $tableView.classList.add('d-none');
                $panels.forEach(p => p.classList.add('d-none'));
                $target.classList.remove('d-none');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            function showTable() {
                $panels.forEach(p => p.classList.add('d-none'));
                $tableView.classList.remove('d-none');
            }

            document.querySelectorAll('.btn-detail-periode').forEach(btn => {
                btn.addEventListener('click', function() {
                    showPanel(this.dataset.panel);
                });
            });

            document.querySelectorAll('.btn-back-to-table').forEach(btn => {
                btn.addEventListener('click', showTable);
            });
        });
    </script>
@endsection
