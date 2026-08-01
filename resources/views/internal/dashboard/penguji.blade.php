{{-- Dashboard stats for Penguji. --}}
<div class="row">
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card h-100 shadow-none" style="background-color: #eff6ff; border: 1px solid #bfdbfe; border-radius: 16px;">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3"
                    style="width: 54px; height: 54px; background-color: #dbeafe; color: #2563eb; font-size: 22px; flex-shrink: 0;">
                    <i class="fa fa-door-open"></i>
                </div>
                <div>
                    <span class="d-block text-black font-weight-bold" style="font-size: 24px; line-height: 1.1;">{{ $totalStation }}</span>
                    <span class="text-muted d-block" style="font-size: 12px;">Station Ditugaskan</span>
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
                    <span class="d-block text-black font-weight-bold" style="font-size: 24px; line-height: 1.1;">{{ $totalMahasiswaDiuji }}</span>
                    <span class="text-muted d-block" style="font-size: 12px;">Mahasiswa Diuji</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card h-100 shadow-none" style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 16px;">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3"
                    style="width: 54px; height: 54px; background-color: #dcfce7; color: #16a34a; font-size: 22px; flex-shrink: 0;">
                    <i class="fa fa-check-circle"></i>
                </div>
                <div>
                    <span class="d-block text-black font-weight-bold" style="font-size: 24px; line-height: 1.1;">{{ $selesaiDinilai }}</span>
                    <span class="text-muted d-block" style="font-size: 12px;">Selesai Dinilai</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card h-100 shadow-none" style="background-color: #fffbeb; border: 1px solid #fed7aa; border-radius: 16px;">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3"
                    style="width: 54px; height: 54px; background-color: #ffedd5; color: #ea580c; font-size: 22px; flex-shrink: 0;">
                    <i class="fa fa-hourglass-half"></i>
                </div>
                <div>
                    <span class="d-block text-black font-weight-bold" style="font-size: 24px; line-height: 1.1;">{{ $menungguDinilai }}</span>
                    <span class="text-muted d-block" style="font-size: 12px;">Menunggu Dinilai</span>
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
                        style="width: 46px; height: 46px; background-color: #dbeafe; color: #2563eb; font-size: 20px; flex-shrink: 0;">
                        <i class="fa fa-clipboard-list"></i>
                    </div>
                    <div>
                        <span class="d-block text-black font-weight-bold" style="font-size: 18px; line-height: 1.1;">Jadwal & Penilaian Ujian OSCE</span>
                        <span class="text-muted d-block" style="font-size: 12px;">Lihat jadwal station Anda dan lanjutkan penilaian mahasiswa.</span>
                    </div>
                </div>
                <div class="d-flex" style="gap: 8px;">
                    @can('jadwal-penguji.view')
                        <a href="{{ route('jadwal-penguji.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fa fa-calendar me-1"></i> Jadwal Saya
                        </a>
                    @endcan
                    @can('penilaian.view')
                        <a href="{{ route('penilaian.index') }}" class="btn btn-primary btn-sm">
                            <i class="fa fa-arrow-right me-1"></i> Mulai Menilai
                        </a>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>
