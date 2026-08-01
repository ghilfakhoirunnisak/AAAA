{{-- Shared pendaftaran detail markup (identitas mahasiswa, berkas, timeline).
     Included by pendaftaran/show.blade.php and peserta/detail.blade.php.
     Expects: $pendaftaran. --}}
<div class="container-fluid">
    <div class="row align-items-start">
        <div class="col-xl-8 col-lg-7 mb-3">
            <div class="card border-0 shadow-sm p-4 mb-3" style="border-radius: 16px; background-color: #ffffff;">

                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div>
                        <h5 class="text-black font-weight-bold text-uppercase mb-1"
                            style="font-size: 15px; letter-spacing: 0.5px;">Informasi Pendaftaran</h5>
                        <p class="text-muted d-block mb-0" style="font-size: 12px;">Diajukan: @tglIndo($pendaftaran->created_at)
                            {{ $pendaftaran->created_at->format('H:i') }} WIB</p>
                    </div>

                    @if ($pendaftaran->status_pendaftaran == 'disetujui')
                        <span
                            class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded-pill fw-medium">
                            <i class="bi bi-check-circle-fill me-1"></i> Diverifikasi
                        </span>
                    @elseif($pendaftaran->status_pendaftaran == 'ditolak')
                        <span
                            class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1 rounded-pill fw-medium">
                            <i class="bi bi-x-circle-fill me-1"></i> Ditolak
                        </span>
                    @elseif($pendaftaran->status_pendaftaran == 'dibatalkan')
                        <span
                            class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1 rounded-pill fw-medium">
                            <i class="bi bi-dash-circle-fill me-1"></i> Dibatalkan
                        </span>
                    @else
                        <span
                            class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1 rounded-pill fw-medium">
                            <i class="bi bi-clock-history me-1"></i> Menunggu Verifikasi
                        </span>
                    @endif
                </div>

                <div class="p-3 border mb-4 bg-white" style="border-radius: 12px; border-color: #e2e8f0 !important;">
                    <div class="d-flex align-items-start mb-3">
                        <div class="d-inline-flex align-items-center justify-content-center bg-light text-primary rounded me-3"
                            style="width: 40px; height: 40px; background-color: #f5f3ff !important; color: #8b5cf6 !important; font-size: 16px; flex-shrink: 0;">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <div>
                            <span class="text-muted d-block mb-1"
                                style="font-size: 11px; line-height: 1;">Periode</span>
                            <span class="text-black"
                                style="font-size: 13.5px; font-weight: 500; line-height: 1.2;">{{ $pendaftaran->periode->nama_periode ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-3">
                        <div class="d-inline-flex align-items-center justify-content-center bg-light text-primary rounded me-3"
                            style="width: 40px; height: 40px; background-color: #f5f3ff !important; color: #8b5cf6 !important; font-size: 16px; flex-shrink: 0;">
                            <i class="fa fa-graduation-cap"></i>
                        </div>
                        <div>
                            <span class="text-muted d-block mb-1" style="font-size: 11px; line-height: 1;">Tahun
                                Akademik</span>
                            <span class="text-black"
                                style="font-size: 13.5px; font-weight: 500; line-height: 1.2;">{{ $pendaftaran->periode->tahun_akademik ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-0">
                        <div class="d-inline-flex align-items-center justify-content-center bg-light text-primary rounded me-3"
                            style="width: 40px; height: 40px; background-color: #f5f3ff !important; color: #8b5cf6 !important; font-size: 16px; flex-shrink: 0;">
                            <i class="fa fa-edit"></i>
                        </div>
                        <div>
                            <span class="text-muted d-block mb-1" style="font-size: 11px; line-height: 1;">Catatan
                                Verifikasi</span>
                            <span class="text-black"
                                style="font-size: 13px; font-weight: 400; line-height: 1.3; color: #000000 !important;">
                                {{ $pendaftaran->catatan_verifikasi ?? 'Belum ada catatan verifikasi dari petugas.' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="text-black font-weight-bold text-uppercase mb-0"
                        style="font-size: 15px; letter-spacing: 0.5px;">Berkas Pendaftaran</h5>
                </div>

                <div class="mb-3">
                    @forelse($pendaftaran->berkasPendaftaran as $berkas)
                        <div class="berkas-row d-flex align-items-center justify-content-between p-3 border rounded mb-2 bg-white"
                            style="border-color: #e2e8f0 !important; border-radius: 10px;">
                            <div class="d-flex align-items-center">
                                <div class="d-inline-flex align-items-center justify-content-center rounded me-3"
                                    style="width: 36px; height: 36px; background-color: #eff6ff; border: 1px solid #dbeafe; color: #2563eb; font-size: 14px;">
                                    <i class="fa fa-file"></i>
                                </div>
                                <div>
                                    <span class="text-black d-block"
                                        style="font-size: 13px; font-weight: 500;">{{ $berkas->syarat->nama_syarat ?? 'Berkas Persyaratan' }}</span>
                                    <span class="text-muted fs-11">{{ basename($berkas->file) }}</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <a href="{{ asset('storage/' . $berkas->file) }}" target="_blank"
                                    class="btn-preview-purple">
                                    <i class="fa fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">Tidak ada berkas yang diunggah.</div>
                    @endforelse
                </div>

                @if ($pendaftaran->status_pendaftaran == 'menunggu')
                    <div class="d-flex justify-content-end mt-4">
                        @can('pendaftaran.delete')
                            <form id="cancelForm" action="{{ route('pendaftaran.destroy', $pendaftaran->id_pendaftaran) }}"
                                method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm shadow-none btn-cancel-pendaftaran"
                                    style="border-radius: 8px; font-weight: 600; padding: 8px 16px; font-size: 12px;">
                                    <i class="fa fa-close"></i> Batalkan Pendaftaran
                                </button>
                            </form>
                        @endcan
                    </div>
                @endif

            </div>
        </div>

        <div class="col-xl-4 col-lg-5 mb-3 align-self-start">
            <div class="card border-0 shadow-sm p-4 mb-3" style="border-radius: 16px; background-color: #ffffff;">

                <div class="d-flex align-items-center justify-content-between mb-3">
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
                            style="width: 110px; height: 110px; object-fit: cover;"
                            onerror="this.src='{{ asset('assets3/images/no-profile.jpg') }}'" alt="Foto Mahasiswa">
                    @endif
                </div>

                <div class="d-flex align-items-center py-2">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3"
                        style="width: 32px; height: 32px; background-color: #f8fafc; color: #8b5cf6; font-size: 13px; flex-shrink: 0;">
                        <i class="fa fa-user"></i>
                    </div>
                    <div>
                        <span class="text-muted d-block mb-0.5" style="font-size: 11px; line-height: 1;">Nama
                            Lengkap</span>
                        <span class="text-black"
                            style="font-size: 13px; font-weight: 500;">{{ $pendaftaran->mahasiswa->nama_mahasiswa ?? '-' }}</span>
                    </div>
                </div>

                <div class="d-flex align-items-center py-2">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3"
                        style="width: 32px; height: 32px; background-color: #f8fafc; color: #8b5cf6; font-size: 13px; flex-shrink: 0;">
                        <i class="fa fa-id-card"></i>
                    </div>
                    <div>
                        <span class="text-muted d-block mb-0.5" style="font-size: 11px; line-height: 1;">NIM</span>
                        <span class="text-black"
                            style="font-size: 13px; font-weight: 500;">{{ $pendaftaran->mahasiswa->nim ?? '-' }}</span>
                    </div>
                </div>

                <div class="d-flex align-items-center py-2">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3"
                        style="width: 32px; height: 32px; background-color: #f8fafc; color: #8b5cf6; font-size: 13px; flex-shrink: 0;">
                        <i class="fa fa-graduation-cap"></i>
                    </div>
                    <div>
                        <span class="text-muted d-block mb-0.5" style="font-size: 11px; line-height: 1;">Program
                            Studi</span>
                        <span class="text-black"
                            style="font-size: 13px; font-weight: 500;">{{ $pendaftaran->mahasiswa->programStudi->nama_program_studi ?? '-' }}</span>
                    </div>
                </div>

                <div class="d-flex align-items-center py-2">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3"
                        style="width: 32px; height: 32px; background-color: #f8fafc; color: #8b5cf6; font-size: 13px; flex-shrink: 0;">
                        <i class="fa fa-phone"></i>
                    </div>
                    <div>
                        <span class="text-muted d-block mb-0.5" style="font-size: 11px; line-height: 1;">No. HP /
                            WhatsApp</span>
                        <span class="text-black"
                            style="font-size: 13px; font-weight: 500;">{{ $pendaftaran->mahasiswa->no_hp ?? '-' }}</span>
                    </div>
                </div>

                <div class="d-flex align-items-center py-2">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3"
                        style="width: 32px; height: 32px; background-color: #f8fafc; color: #8b5cf6; font-size: 13px; flex-shrink: 0;">
                        <i class="fa fa-envelope"></i>
                    </div>
                    <div>
                        <span class="text-muted d-block mb-0.5" style="font-size: 11px; line-height: 1;">Email</span>
                        <span class="text-black"
                            style="font-size: 13px; font-weight: 500;">{{ $pendaftaran->mahasiswa->email ?? '-' }}</span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Timeline Pendaftaran Section -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; background-color: #ffffff;">
                <div class="card-header border-0 pb-0">
                    <h4 class="card-title text-black font-weight-bold text-uppercase mb-0"
                        style="font-size: 15px; letter-spacing: 0.5px;">Timeline Pendaftaran</h4>
                </div>
                <div class="card-body">
                    <div class="widget-timeline">
                        <ul class="timeline">
                            <li>
                                <div class="timeline-badge primary"></div>
                                <div class="timeline-panel text-muted">
                                    <span>@tglIndo($pendaftaran->created_at) {{ $pendaftaran->created_at->format('H:i') }} WIB</span>
                                    <h6 class="mb-1 text-black font-w600">Pendaftaran Dibuat</h6>
                                    <p class="mb-0">Pendaftaran berhasil dibuat oleh mahasiswa.</p>
                                </div>
                            </li>
                            <li>
                                @if ($pendaftaran->verified_at)
                                    <div class="timeline-badge success"></div>
                                    <div class="timeline-panel text-muted">
                                        <span>@tglIndo($pendaftaran->verified_at)
                                            {{ \Carbon\Carbon::parse($pendaftaran->verified_at)->format('H:i') }}
                                            WIB</span>
                                        <h6 class="mb-1 text-black font-w600">Berkas Diverifikasi</h6>
                                        <p class="mb-0">Seluruh berkas pendaftaran telah diverifikasi oleh petugas
                                            verifikator.</p>
                                    </div>
                                @else
                                    <div class="timeline-badge dark"></div>
                                    <div class="timeline-panel text-muted">
                                        <span>Menunggu</span>
                                        <h6 class="mb-1 text-black font-w600">Berkas Diverifikasi</h6>
                                        <p class="mb-0">Berkas pendaftaran sedang dalam proses antrean verifikasi.
                                        </p>
                                    </div>
                                @endif
                            </li>
                            <li>
                                @if ($pendaftaran->status_pendaftaran == 'disetujui')
                                    <div class="timeline-badge success"></div>
                                    <div class="timeline-panel text-muted">
                                        <span>@tglIndo($pendaftaran->verified_at)
                                            {{ \Carbon\Carbon::parse($pendaftaran->verified_at)->format('H:i') }}
                                            WIB</span>
                                        <h6 class="mb-1 text-black font-w600">Pendaftaran Disetujui</h6>
                                        <p class="mb-0">Pernyataan status pendaftaran Anda disetujui untuk mengikuti
                                            OSCE.</p>
                                    </div>
                                @elseif($pendaftaran->status_pendaftaran == 'ditolak')
                                    <div class="timeline-badge danger"></div>
                                    <div class="timeline-panel text-muted">
                                        <span>@tglIndo($pendaftaran->verified_at)
                                            {{ \Carbon\Carbon::parse($pendaftaran->verified_at)->format('H:i') }}
                                            WIB</span>
                                        <h6 class="mb-1 text-black font-w600">Pendaftaran Ditolak</h6>
                                        <p class="mb-0">Pendaftaran Anda ditolak. Silakan cek catatan verifikasi.</p>
                                    </div>
                                @elseif($pendaftaran->status_pendaftaran == 'dibatalkan')
                                    <div class="timeline-badge dark"></div>
                                    <div class="timeline-panel text-muted">
                                        <span>@tglIndo($pendaftaran->updated_at) {{ $pendaftaran->updated_at->format('H:i') }}
                                            WIB</span>
                                        <h6 class="mb-1 text-black font-w600">Pendaftaran Dibatalkan</h6>
                                        <p class="mb-0">Pendaftaran telah dibatalkan secara mandiri oleh mahasiswa.
                                        </p>
                                    </div>
                                @else
                                    <div class="timeline-badge dark"></div>
                                    <div class="timeline-panel text-muted">
                                        <span>Menunggu</span>
                                        <h6 class="mb-1 text-black font-w600">Status Pendaftaran</h6>
                                        <p class="mb-0">Menunggu keputusan persetujuan administrasi.</p>
                                    </div>
                                @endif
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
