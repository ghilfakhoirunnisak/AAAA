@extends('internal/layouts/template')
@section('page_title', 'NILAI UJIAN SAYA')

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="card border"
                    style="background-color: #f0f4fd !important; border-radius: 12px; border: 1px solid rgba(11, 87, 208, 0.15) !important; box-shadow: 0 4px 20px 0 rgba(11, 87, 208, 0.02);">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8 col-lg-8 mb-3 mb-md-0">
                                <h3 class="text-black font-w700 mb-2" style="font-size: 20px;">Nilai Ujian OSCE Saya</h3>
                                <p class="text-secondary mb-0"
                                    style="font-size: 13px; line-height: 1.6; font-weight: 400; color: #556080 !important; max-width: 650px;">
                                    Berikut adalah daftar periode ujian OSCE yang telah Anda ikuti.<br>
                                    Silakan klik tombol <strong>Detail</strong> untuk melihat rincian hasil nilai setiap
                                    station.
                                </p>
                            </div>
                            <div class="col-md-4 col-lg-4 text-end d-none d-md-block">
                                <i class="fa fa-graduation-cap text-primary" style="font-size: 80px; opacity: 0.15; color: #0b57d0 !important;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            @forelse ($pendaftarans as $item)
                <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
                    <div class="card h-100 shadow-none"
                        style="border: 1px solid #e2e8f0; border-radius: 14px;">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex align-items-center mb-3" style="gap: 14px;">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
                                    style="width: 50px; height: 50px; background-color: #dbeafe; color: #2563eb; font-size: 22px;">
                                    <i class="fa fa-graduation-cap"></i>
                                </div>
                                <div>
                                    <h5 class="text-black fw-bold mb-1" style="font-size: 15.5px;">
                                        {{ $item->periode->nama_periode ?? '-' }}</h5>
                                    <span class="text-muted" style="font-size: 12px;">Tahun Akademik
                                        {{ $item->periode->tahun_akademik ?? '-' }}</span>
                                </div>
                            </div>

                            @if (Auth::user()->hasRole('Super-Admin'))
                                <div class="mb-2" style="font-size: 12.5px;">
                                    <span class="text-muted">Mahasiswa:</span>
                                    <span class="text-black fw-semibold">{{ $item->mahasiswa->nama_mahasiswa ?? '-' }}</span>
                                    <span class="text-muted">({{ $item->mahasiswa->nim ?? '-' }})</span>
                                </div>
                            @endif

                            <div class="mb-4">
                                <span class="badge px-2 py-1"
                                    style="background-color: #f1f5f9; color: #334155; font-size: 11.5px; font-weight: 600;">
                                    <i class="fa fa-door-open me-1"></i>{{ $item->total_station }} Station Diikuti
                                </span>
                            </div>

                            <a href="{{ route('nilai-mahasiswa.show', $item->id_pendaftaran) }}"
                                class="btn btn-primary btn-sm mt-auto d-inline-flex align-items-center justify-content-center"
                                style="border-radius: 8px; font-weight: 600;">
                                <i class="fa fa-file-alt me-2"></i> Detail Nilai
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="fa fa-inbox text-muted mb-3" style="font-size: 48px; opacity: 0.4;"></i>
                            <p class="text-muted mb-0">Belum ada data nilai ujian OSCE untuk ditampilkan.</p>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
