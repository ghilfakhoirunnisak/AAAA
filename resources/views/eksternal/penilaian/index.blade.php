@extends('eksternal.layout')

@section('page_title', 'Penilaian - E-OSCE UNUJA')

@section('styles')
    <style>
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
                    PENILAIAN
                </li>
            </ol>
        </nav>
    </div>

    <div class="alert border rounded-4 p-3 p-md-4 mb-4" style="background-color: #eef5ff; border-color: #0d6efd !important;">
        <div class="d-flex align-items-start gap-3">
            <div class="text-primary">
                <i class="bi bi-clipboard-check fs-4"></i>
            </div>
            <div>
                <h6 class="fw-bold text-dark mb-1">Penilaian Ujian OSCE</h6>
                <p class="text-secondary small mb-0">
                    Berikut adalah daftar periode ujian yang tersedia. Silakan pilih periode untuk mulai melakukan penilaian terhadap mahasiswa.
                </p>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-2 mb-4">
                <div class="bg-primary text-white d-flex align-items-center justify-content-center rounded-2"
                    style="width: 28px; height: 28px;">
                    <i class="bi bi-clipboard-data fs-6"></i>
                </div>
                <h6 class="fw-bold text-dark mb-0 fs-6">Daftar Periode Penilaian</h6>
            </div>

            <div class="table-responsive rounded-3 border border-light-subtle">
                <table class="table table-hover align-middle mb-0 table-custom">
                    <thead class="table-light text-secondary">
                        <tr>
                            <th class="ps-3 py-3 border-0">NO</th>
                            <th class="py-3 border-0">PERIODE UJIAN</th>
                            <th class="py-3 border-0">TAHUN AKADEMIK</th>
                            <th class="py-3 border-0">TOTAL STATION</th>
                            <th class="py-3 border-0">TOTAL MAHASISWA</th>
                            <th class="text-center py-3 border-0" style="width: 120px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse ($periodes as $item)
                            <tr>
                                <td class="ps-3 fw-medium text-muted">{{ $loop->iteration }}</td>
                                <td class="fw-semibold text-dark">{{ $item->nama_periode }}</td>
                                <td class="text-secondary">{{ $item->tahun_akademik }} ({{ ucfirst($item->semester) }})</td>
                                <td>
                                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill fw-medium">{{ $item->total_station }} Station</span>
                                </td>
                                <td>
                                    <span class="badge bg-info bg-opacity-10 text-info-emphasis px-3 py-1 rounded-pill fw-medium">{{ $item->total_mahasiswa }} Mahasiswa</span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('eksternal.penilaian.show', $item->id_periode) }}" class="btn btn-primary btn-sm rounded-3 px-3 d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Tidak ada jadwal ujian yang akan dinilai
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
