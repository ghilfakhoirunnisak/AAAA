@extends('internal/layouts/template')
@section('page_title', 'DETAIL JADWAL MAHASISWA')

@section('content')
    <div class="container-fluid">
        <div class="row align-items-start">
            <!-- Left Panel: Schedules Details -->
            <div class="col-xl-8 col-lg-7 mb-3">
                <div class="card border-0 shadow-sm p-4 mb-3" style="border-radius: 16px; background-color: #ffffff;">
                    <div class="d-flex align-items-start justify-content-between mb-3 border-bottom pb-3">
                        <div>
                            <h5 class="text-black font-weight-bold text-uppercase mb-1"
                                style="font-size: 15px; letter-spacing: 0.5px;">Rincian Jadwal Ujian OSCE</h5>
                            <p class="text-muted d-block mb-0" style="font-size: 12px;">Periode Ujian: {{ $pendaftaran->periode->nama_periode ?? '-' }}</p>
                        </div>
                    </div>

                    <!-- Card Header labels -->
                    <div class="row px-4 py-2 mb-2 font-weight-bold text-black border-bottom d-none d-md-flex" style="font-size: 12px; letter-spacing: 0.5px; opacity: 0.8;">
                        <div class="col-md-3">Stasi / Station</div>
                        <div class="col-md-2">Putaran</div>
                        <div class="col-md-1">Sesi</div>
                        <div class="col-md-2">Waktu</div>
                        <div class="col-md-2">Ruangan</div>
                        <div class="col-md-2">Tanggal</div>
                    </div>

                    @php
                        $borderColors = ['#8b5cf6', '#3b82f6', '#10b981', '#f59e0b', '#ec4899'];
                        $bgColors = ['#f5f3ff', '#eff6ff', '#ecfdf5', '#fffbeb', '#fdf2f8'];
                        $textColors = ['#7c3aed', '#2563eb', '#059669', '#d97706', '#db2777'];
                    @endphp

                    @forelse($jadwals as $item)
                        <div class="card mb-3 border-0 shadow-sm overflow-hidden" 
                             style="border-radius: 12px; border-left: 4px solid {{ $borderColors[$loop->index % 5] }} !important; background-color: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="card-body py-3 px-4">
                                <div class="row align-items-center">
                                    <!-- Col 1: Stasi / Station -->
                                    <div class="col-md-3 d-flex align-items-center mb-2 mb-md-0">
                                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3" 
                                             style="width: 44px; height: 44px; background-color: {{ $bgColors[$loop->index % 5] }}; color: {{ $textColors[$loop->index % 5] }}; font-size: 18px; flex-shrink: 0;">
                                            <i class="fa fa-stethoscope"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-black font-weight-bold mb-0" style="font-size: 14px;">Station {{ $item->nomor_station }}</h6>
                                            <small class="text-muted">Stasi {{ $item->nomor_station }}</small>
                                        </div>
                                    </div>
                                    
                                    <!-- Col 2: Putaran -->
                                    <div class="col-md-2 mb-2 mb-md-0">
                                        <span class="badge badge-sm border-0" 
                                              style="font-size: 11px; padding: 5px 12px; border-radius: 8px; font-weight: 600; background-color: #f5f3ff; color: #7c3aed;">
                                            Putaran {{ $item->putaran }}
                                        </span>
                                    </div>
                                    
                                    <!-- Col 3: Sesi -->
                                    <div class="col-md-1 mb-2 mb-md-0 text-black font-weight-semibold" style="font-size: 13px;">
                                        {{ $item->sesi->nama_sesi ?? '-' }}
                                    </div>
                                    
                                    <!-- Col 4: Waktu -->
                                    <div class="col-md-2 mb-2 mb-md-0 d-flex align-items-center text-muted" style="font-size: 13px;">
                                        <i class="fa fa-clock-o me-2" style="font-size: 14px; color: #4b5563;"></i>
                                        <span>
                                            @if(isset($item->sesi->waktu_mulai))
                                                {{ substr($item->sesi->waktu_mulai, 0, 5) }} - {{ substr($item->sesi->waktu_selesai, 0, 5) }} WIB
                                            @else
                                                -
                                            @endif
                                        </span>
                                    </div>
                                    
                                    <!-- Col 5: Ruangan -->
                                    <div class="col-md-2 mb-2 mb-md-0 d-flex align-items-center" style="font-size: 13px;">
                                        <i class="fa fa-file-text-o me-2 text-primary" style="font-size: 14px; opacity: 0.8;"></i>
                                        <span class="font-weight-semibold text-primary">
                                            {{ $item->ruangan->nama_ruangan ?? '-' }}
                                        </span>
                                    </div>
                                    
                                    <!-- Col 6: Tanggal -->
                                    <div class="col-md-2 d-flex align-items-center text-muted" style="font-size: 13px;">
                                        <i class="fa fa-calendar me-2" style="font-size: 14px; color: #4b5563;"></i>
                                        <span>@tglIndo($item->tanggal_ujian)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">Jadwal Anda belum di-plotting oleh panitia.</div>
                    @endforelse

                    <!-- Alert info at bottom -->
                    <div class="alert py-3 px-4 mt-4 border-0 d-flex align-items-center" style="border-radius: 12px; background-color: #f5f3ff; color: #5b21b6; font-size: 12px;">
                        <i class="fa fa-info-circle me-3" style="font-size: 18px; color: #7c3aed;"></i>
                        <span class="font-weight-semibold">Datang 15 menit sebelum jadwal pada setiap stasi untuk kelancaran ujian.</span>
                    </div>
                </div>
            </div>

            <!-- Right Panel: Student Identity -->
            <div class="col-xl-4 col-lg-5 mb-3 align-self-start">
                <div class="card border-0 shadow-sm p-4 mb-3" style="border-radius: 16px; background-color: #ffffff;">
                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-3">
                        <h5 class="text-black font-weight-bold text-uppercase mb-0"
                            style="font-size: 15px; letter-spacing: 0.5px;">Identitas Mahasiswa</h5>
                    </div>

                    <div class="d-inline-flex align-items-center justify-content-center rounded p-3 w-100 mb-3"
                        style="background: linear-gradient(135deg, #f0f4fd 0%, #dbeafe 100%); border-radius: 12px;">
                        @if ($pendaftaran->mahasiswa && $pendaftaran->mahasiswa->foto)
                            <img src="{{ asset('storage/' . $pendaftaran->mahasiswa->foto) }}"
                                class="rounded-circle border border-white border-3"
                                style="width: 110px; height: 110px; object-fit: cover;" alt="Foto Mahasiswa">
                        @else
                            <img src="{{ asset('assets3/images/profile/profile.png') }}"
                                class="rounded-circle border border-white border-3"
                                style="width: 110px; height: 110px; object-fit: cover;" alt="Foto Default">
                        @endif
                    </div>

                    <div class="identity-details">
                        <div class="mb-3">
                            <span class="text-muted d-block mb-0.5" style="font-size: 11px;">Nomor Induk Mahasiswa (NIM)</span>
                            <span class="text-black font-weight-semibold" style="font-size: 14px;">{{ $pendaftaran->mahasiswa->nim ?? '-' }}</span>
                        </div>
                        <div class="mb-3">
                            <span class="text-muted d-block mb-0.5" style="font-size: 11px;">Nama Lengkap</span>
                            <span class="text-black font-weight-semibold" style="font-size: 14px;">{{ $pendaftaran->mahasiswa->nama_mahasiswa ?? '-' }}</span>
                        </div>
                        <div class="mb-3">
                            <span class="text-muted d-block mb-0.5" style="font-size: 11px;">Program Studi</span>
                            <span class="text-black font-weight-semibold" style="font-size: 14px;">{{ $pendaftaran->mahasiswa->programStudi->nama_program_studi ?? '-' }}</span>
                        </div>
                        <div class="mb-0">
                            <span class="text-muted d-block mb-0.5" style="font-size: 11px;">Status Verifikasi Berkas</span>
                            <span class="badge badge-sm border-0"
                                style="font-size: 10px; padding: 4px 8px; border-radius: 8px; font-weight: 600; background-color: #d1fae5; color: #065f46;">
                                <i class="fa fa-check-circle me-1"></i> Disetujui / Diverifikasi
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .identity-details span {
            line-height: 1.3;
        }
    </style>
@endsection
