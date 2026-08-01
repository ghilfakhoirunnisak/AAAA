{{-- Dashboard stats for TU. --}}
<div class="row">
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card h-100 shadow-none" style="background-color: #fffbeb; border: 1px solid #fed7aa; border-radius: 16px;">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3"
                    style="width: 54px; height: 54px; background-color: #ffedd5; color: #ea580c; font-size: 22px; flex-shrink: 0;">
                    <i class="fa fa-hourglass-half"></i>
                </div>
                <div>
                    <span class="d-block text-black font-weight-bold" style="font-size: 24px; line-height: 1.1;">{{ $pendaftaranMenunggu }}</span>
                    <span class="text-muted d-block" style="font-size: 12px;">Menunggu Verifikasi</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card h-100 shadow-none" style="background-color: #eff6ff; border: 1px solid #bfdbfe; border-radius: 16px;">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3"
                    style="width: 54px; height: 54px; background-color: #dbeafe; color: #2563eb; font-size: 22px; flex-shrink: 0;">
                    <i class="fa fa-calendar"></i>
                </div>
                <div>
                    <span class="d-block text-black font-weight-bold" style="font-size: 24px; line-height: 1.1;">{{ $pendaftaranHariIni }}</span>
                    <span class="text-muted d-block" style="font-size: 12px;">Pendaftaran Hari Ini</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card h-100 shadow-none" style="background-color: #faf5ff; border: 1px solid #e9d5ff; border-radius: 16px;">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3"
                    style="width: 54px; height: 54px; background-color: #f3e8ff; color: #8b5cf6; font-size: 22px; flex-shrink: 0;">
                    <i class="fa fa-user-graduate"></i>
                </div>
                <div>
                    <span class="d-block text-black font-weight-bold" style="font-size: 24px; line-height: 1.1;">{{ $totalMahasiswa }}</span>
                    <span class="text-muted d-block" style="font-size: 12px;">Total Mahasiswa</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card h-100 shadow-none" style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 16px;">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3"
                    style="width: 54px; height: 54px; background-color: #dcfce7; color: #16a34a; font-size: 22px; flex-shrink: 0;">
                    <i class="fa fa-graduation-cap"></i>
                </div>
                <div>
                    <span class="d-block text-black font-weight-bold" style="font-size: 18px; line-height: 1.1;">{{ $periodeAktif->nama_periode ?? 'Tidak Ada' }}</span>
                    <span class="text-muted d-block" style="font-size: 12px;">Periode Aktif &middot; {{ $periodeAktif->tahun_akademik ?? '-' }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body p-4 d-flex align-items-center justify-content-between flex-wrap" style="gap: 12px;">
                <div class="d-flex align-items-center">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3"
                        style="width: 46px; height: 46px; background-color: #fee2e2; color: #dc2626; font-size: 20px; flex-shrink: 0;">
                        <i class="fa fa-file-signature"></i>
                    </div>
                    <div>
                        <span class="d-block text-black font-weight-bold" style="font-size: 18px; line-height: 1.1;">Verifikasi Pendaftaran Mahasiswa</span>
                        <span class="text-muted d-block" style="font-size: 12px;">Periksa dan tindak lanjuti berkas pendaftaran yang masuk.</span>
                    </div>
                </div>
                @can('verifikasi.view')
                    <a href="{{ route('verifikasi.index') }}" class="btn btn-primary btn-sm">
                        <i class="fa fa-arrow-right me-1"></i> Buka Verifikasi
                    </a>
                @endcan
            </div>
        </div>
    </div>
</div>
