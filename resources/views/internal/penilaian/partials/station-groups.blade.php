@if (session('success'))
    <div class="alert alert-success py-2" style="font-size: 0.85rem;">
        <i class="fa fa-check-circle me-1"></i> {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger py-2" style="font-size: 0.85rem;">
        <i class="fa fa-exclamation-circle me-1"></i> {{ session('error') }}
    </div>
@endif

<!-- CARDS VIEW -->
<div id="cardsView">
    @if ($stationGroup->isEmpty())
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center text-muted py-5">
                        {{ $emptyMessage ?? 'Tidak ada data station untuk periode ini.' }}
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            @foreach ($stationGroup as $info)
                <div class="col-xl-4 col-md-6 col-12 mb-4">
                    <div class="card shadow-sm border-0 overflow-hidden"
                        style="border-radius: 16px; background: #ffffff; box-shadow: 0 4px 15px rgba(0,0,0,0.05) !important;">
                        <div class="p-3 text-white position-relative"
                            style="background: linear-gradient(135deg, #1e88e5, #0b57d0); min-height: 140px; display: flex; flex-direction: column; justify-content: space-between;">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="rounded-3 d-flex align-items-center justify-content-center"
                                    style="width: 40px; height: 40px; background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.2);">
                                    <i class="fa fa-map-marker text-white" style="font-size: 16px;"></i>
                                </div>
                                <span class="badge px-3 py-2 text-white font-weight-bold"
                                    style="border-radius: 20px; font-size: 11px; background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.18);">
                                    {{ $info['mahasiswa_count'] }} Mahasiswa
                                </span>
                            </div>
                            <div class="mt-3">
                                <h3 class="font-weight-bold text-white mb-1"
                                    style="font-size: 18px; letter-spacing: -0.3px;">
                                    Station {{ $info['nomor_station'] }}
                                </h3>
                                <p class="text-uppercase mb-0 text-white-50 font-weight-bold"
                                    style="font-size: 10px; letter-spacing: 0.5px;">
                                    {{ $info['ruangans']->implode(', ') ?: 'Ruangan belum ditentukan' }}
                                </p>
                            </div>
                        </div>

                        <div class="p-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="rounded d-inline-flex align-items-center justify-content-center me-2"
                                    style="width: 24px; height: 24px; background-color: #fee2e2; border-radius: 6px;">
                                    <i class="fa fa-calendar-alt text-danger" style="font-size: 11px;"></i>
                                </span>
                                <span class="text-muted" style="font-size: 11.5px;">
                                    @if ($info['tanggal_ujian'])
                                        {{ \Carbon\Carbon::parse($info['tanggal_ujian'])->translatedFormat('d M Y') }}
                                    @else
                                        Tanggal belum ditentukan
                                    @endif
                                </span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <span class="rounded d-inline-flex align-items-center justify-content-center me-2"
                                    style="width: 24px; height: 24px; background-color: #dbeafe; border-radius: 6px;">
                                    <i class="fa fa-clock" style="color: #1d4ed8; font-size: 11px;"></i>
                                </span>
                                <span class="text-muted" style="font-size: 11.5px;">
                                    {{ $info['sesi']->nama_sesi ?? 'Sesi belum ditentukan' }}
                                    @if (isset($info['sesi']->waktu_mulai))
                                        ({{ substr($info['sesi']->waktu_mulai, 0, 5) }} -
                                        {{ substr($info['sesi']->waktu_selesai, 0, 5) }} WIB)
                                    @endif
                                </span>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <span class="rounded d-inline-flex align-items-center justify-content-center me-2"
                                    style="width: 24px; height: 24px; background-color: #fffbeb; border-radius: 6px;">
                                    <i class="fa fa-hourglass-half" style="color: #d97706; font-size: 11px;"></i>
                                </span>
                                @if ($info['status_penilaian'] === 'selesai')
                                    <span class="badge px-2 py-1"
                                        style="background-color: #ecfdf5; color: #065f46; border-radius: 9999px; font-size: 11px; font-weight: 600;">
                                        Selesai
                                    </span>
                                @else
                                    <span class="badge px-2 py-1"
                                        style="background-color: #fffbeb; color: #92400e; border-radius: 9999px; font-size: 11px; font-weight: 600;">
                                        Menunggu Penilaian
                                    </span>
                                @endif
                            </div>
                            <div class="border-top my-3" style="border-top: 1px dashed #e2e8f0 !important;"></div>
                            <button type="button"
                                class="btn btn-primary w-100 py-2 d-flex align-items-center justify-content-center btn-nilai-ujian"
                                data-panel="{{ $info['panel_key'] }}"
                                style="background-color: #0b57d0; border-color: #0b57d0; border-radius: 8px; font-weight: 600; gap: 8px;">
                                <i class="fa fa-pencil-square-o"></i>
                                {{ $info['status_penilaian'] === 'selesai' ? 'Lihat Penilaian' : 'Nilai Ujian' }}
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- MAHASISWA PANELS -->
@foreach ($stationGroup as $info)
    <div class="mahasiswa-panel d-none" data-panel="{{ $info['panel_key'] }}">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center flex-wrap">
                <h4 class="text-black fw-bold mb-1">Station {{ $info['nomor_station'] }} -
                    {{ $periode->nama_periode }}</h4>
                <button type="button" class="btn btn-light btn-sm px-3 text-black btn-back-to-cards"
                    style="border: 1px solid #cbd5e1; font-weight: 600;">
                    <i class="fa fa-arrow-left me-2"></i>Kembali
                </button>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0" style="border-radius: 12px;">
                    <div class="card-header bg-white" style="border-radius: 12px 12px 0 0;">
                        <div class="d-flex flex-wrap" style="gap: 16px;">
                            <div class="d-flex align-items-center"
                                style="flex: 1 1 0; gap: 12px; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 16px; min-width: 190px;">
                                <div class="d-flex align-items-center justify-content-center rounded-circle"
                                    style="width: 40px; height: 40px; background-color: #ede9fe; flex-shrink: 0;">
                                    <i class="fa fa-calendar" style="color: #7c3aed; font-size: 16px;"></i>
                                </div>
                                <div style="min-width: 0;">
                                    <div class="text-muted" style="font-size: 12px;">Tanggal</div>
                                    <div class="text-black font-weight-bold" style="font-size: 15px; line-height: 1.2;">
                                        {{ \Carbon\Carbon::parse($info['tanggal_ujian'])->translatedFormat('d F Y') }}
                                    </div>
                                    <div class="text-muted" style="font-size: 11px;">
                                        {{ \Carbon\Carbon::parse($info['tanggal_ujian'])->translatedFormat('l') }}
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center"
                                style="flex: 1 1 0; gap: 12px; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 16px; min-width: 190px;">
                                <div class="d-flex align-items-center justify-content-center rounded-circle"
                                    style="width: 40px; height: 40px; background-color: #dbeafe; flex-shrink: 0;">
                                    <i class="fa fa-clock" style="color: #1d4ed8; font-size: 16px;"></i>
                                </div>
                                <div style="min-width: 0;">
                                    <div class="text-muted" style="font-size: 12px;">Sesi</div>
                                    <div class="text-black font-weight-bold"
                                        style="font-size: 15px; line-height: 1.2;">
                                        {{ $info['sesi']->nama_sesi ?? '-' }}
                                    </div>
                                    @if (isset($info['sesi']->waktu_mulai))
                                        <div class="text-muted" style="font-size: 11px;">
                                            {{ substr($info['sesi']->waktu_mulai, 0, 5) }} -
                                            {{ substr($info['sesi']->waktu_selesai, 0, 5) }} WIB
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="d-flex align-items-center"
                                style="flex: 1.4 1 0; gap: 12px; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 16px; min-width: 240px;">
                                <div class="d-flex align-items-center justify-content-center rounded-circle"
                                    style="width: 40px; height: 40px; background-color: #fef3c7; flex-shrink: 0;">
                                    <i class="fa fa-file-lines" style="color: #d97706; font-size: 16px;"></i>
                                </div>
                                <div style="min-width: 0;">
                                    <div class="text-muted" style="font-size: 12px;">Soal Ujian</div>
                                    <div class="text-black font-weight-bold"
                                        style="font-size: 15px; line-height: 1.3; white-space: normal; word-break: break-word;">
                                        {{ $info['soal']->judul_tema ?? '-' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-end mb-3">
                            <div style="width: 260px;">
                                <div class="input-group">
                                    <span class="input-group-text bg-light"
                                        style="border-right: none; border-top-left-radius: 8px; border-bottom-left-radius: 8px; border-color: #cbd5e1;"><i
                                            class="fa fa-search text-muted"></i></span>
                                    <input type="text" class="form-control search-mahasiswa-input"
                                        placeholder="Cari nama / NIM..."
                                        style="border-left: none; border-top-right-radius: 8px; border-bottom-right-radius: 8px; border-color: #cbd5e1; font-size: 13px; height: 38px; padding: 6px 12px;">
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered text-black mb-0 mahasiswa-table">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="font-size: 13px; color: #475569; background-color: #f8fafc;">No.
                                        </th>
                                        <th
                                            style="width: 70px; font-size: 13px; color: #475569; background-color: #f8fafc;">
                                            Foto</th>
                                        <th style="font-size: 13px; color: #475569; background-color: #f8fafc;">NIM
                                        </th>
                                        <th style="font-size: 13px; color: #475569; background-color: #f8fafc;">Nama
                                            Mahasiswa</th>
                                        <th style="font-size: 13px; color: #475569; background-color: #f8fafc;">Program
                                            Studi</th>
                                        <th style="font-size: 13px; color: #475569; background-color: #f8fafc;">Status
                                            Kehadiran</th>
                                        <th class="text-center"
                                            style="font-size: 13px; color: #475569; background-color: #f8fafc;">Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($info['jadwals'] as $item)
                                        @php
                                            $mhs = $item->pendaftaran->mahasiswa ?? null;
                                            $statusPresensi = $item->presensi->status_presensi ?? null;
                                            $isHadir = $statusPresensi === 'hadir';
                                            $nilaiRecord = $item->presensi->nilai ?? null;
                                            $isNilaiLocked = $nilaiRecord ? $nilaiRecord->isLocked() : false;
                                            $canUnlock = !auth()->user()->hasRole('Penguji');
                                        @endphp
                                        <tr>
                                            <td class="align-middle">{{ $loop->iteration }}</td>
                                            <td class="align-middle">
                                                <img src="{{ $mhs && $mhs->foto ? asset('storage/' . $mhs->foto) : asset('assets3/images/no-img-avatar.png') }}"
                                                    class="rounded-circle"
                                                    style="width: 36px; height: 36px; object-fit: cover;"
                                                    alt="Foto Mahasiswa">
                                            </td>
                                            <td class="align-middle font-weight-bold nim-col">{{ $mhs->nim ?? '-' }}
                                            </td>
                                            <td class="align-middle nama-col">{{ $mhs->nama_mahasiswa ?? '-' }}</td>
                                            <td class="align-middle">
                                                {{ $mhs->programStudi->nama_program_studi ?? '-' }}</td>
                                            <td class="align-middle">
                                                @if ($statusPresensi === 'hadir')
                                                    <span class="badge px-3 py-1.5"
                                                        style="background-color: #ecfdf5; color: #065f46; border-radius: 9999px; font-size: 11.5px; font-weight: 600;">
                                                        Hadir
                                                    </span>
                                                @elseif ($statusPresensi === 'izin')
                                                    <span class="badge px-3 py-1.5"
                                                        style="background-color: #eff6ff; color: #1d4ed8; border-radius: 9999px; font-size: 11.5px; font-weight: 600;">
                                                        Izin
                                                    </span>
                                                @elseif ($statusPresensi === 'tanpa_keterangan')
                                                    <span class="badge px-3 py-1.5"
                                                        style="background-color: #fef2f2; color: #b91c1c; border-radius: 9999px; font-size: 11.5px; font-weight: 600;">
                                                        Tanpa Keterangan
                                                    </span>
                                                @else
                                                    <span class="badge px-3 py-1.5"
                                                        style="background-color: #fffbeb; color: #92400e; border-radius: 9999px; font-size: 11.5px; font-weight: 600;">
                                                        Belum Presensi
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="align-middle text-center">
                                                <button type="button"
                                                    class="btn btn-success btn-sm px-3 me-1 btn-presensi"
                                                    data-bs-toggle="modal" data-bs-target="#presensiModal"
                                                    data-id-jadwal="{{ $item->id_jadwal }}"
                                                    data-nama-mahasiswa="{{ $mhs->nama_mahasiswa ?? '-' }}"
                                                    data-status-presensi="{{ $statusPresensi }}"
                                                    data-panel-key="{{ $info['panel_key'] }}"
                                                    data-source-mode="{{ $sourceMode ?? 'show' }}"
                                                    style="border-radius: 8px; font-weight: 600;">
                                                    <i class="fa fa-check-square-o me-1"></i>Presensi
                                                </button>
                                                @if ($isHadir && $isNilaiLocked)
                                                    <a href="{{ route('penilaian.form', $item->id_jadwal) }}?panel={{ $info['panel_key'] }}&from={{ $sourceMode ?? 'show' }}"
                                                        class="btn btn-info btn-sm px-3 me-1 text-white"
                                                        style="border-radius: 8px; font-weight: 600;"
                                                        title="Penilaian sudah dikunci, klik untuk melihat hasilnya">
                                                        <i class="fa fa-eye me-1"></i>Lihat Nilai
                                                    </a>
                                                    @if ($canUnlock)
                                                        @can('penilaian.unlock')
                                                            <form method="POST"
                                                                action="{{ route('penilaian.nilai.unlock', $item->id_jadwal) }}?panel={{ $info['panel_key'] }}&from={{ $sourceMode ?? 'show' }}"
                                                                class="d-inline">
                                                                @csrf
                                                                <button type="submit" class="btn btn-warning btn-sm px-3"
                                                                    style="border-radius: 8px; font-weight: 600;"
                                                                    onclick="return confirm('Buka penilaian ini untuk diedit selama 1 jam?');">
                                                                    <i class="fa fa-unlock me-1"></i>Buka Penilaian
                                                                </button>
                                                            </form>
                                                        @endcan
                                                    @endif
                                                @elseif ($isHadir)
                                                    @can('penilaian.create')
                                                        <a href="{{ route('penilaian.form', $item->id_jadwal) }}?panel={{ $info['panel_key'] }}&from={{ $sourceMode ?? 'show' }}"
                                                            class="btn btn-primary btn-sm px-3"
                                                            style="border-radius: 8px; font-weight: 600;">
                                                            <i class="fa fa-pencil me-1"></i>Nilai
                                                        </a>
                                                    @endcan
                                                @elseif ($statusPresensi)
                                                    <span class="btn btn-danger btn-sm px-3"
                                                        style="border-radius: 8px; font-weight: 600; cursor: not-allowed; pointer-events: none;"
                                                        title="Mahasiswa tidak hadir, nilai otomatis 0">
                                                        <i class="fa fa-pencil me-1"></i>Nilai
                                                    </span>
                                                @else
                                                    <span class="btn btn-danger btn-sm px-3"
                                                        style="border-radius: 8px; font-weight: 600; cursor: not-allowed; pointer-events: none;"
                                                        title="Lakukan presensi terlebih dahulu">
                                                        <i class="fa fa-pencil me-1"></i>Nilai
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3 p-3 d-flex align-items-start"
                            style="background-color: #f5f3ff; border-radius: 10px; font-size: 12.5px; color: #6d28d9;">
                            <i class="fa fa-info-circle me-2 mt-1"></i>
                            <span>Pastikan kehadiran mahasiswa sebelum memulai penilaian. Klik tombol
                                "Nilai" untuk melakukan penilaian.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach

<!-- Modal: Presensi Mahasiswa (shared, populated via JS on Presensi click) -->
<div class="modal fade" id="presensiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 12px;">
            <form id="presensiForm" method="POST" action="">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title text-black font-weight-bold">Presensi Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold text-black" style="font-size: 13px;">Nama
                            Mahasiswa</label>
                        <input type="text" class="form-control" id="presensiMahasiswaName" readonly
                            style="background-color: #f8fafc;">
                    </div>
                    <div class="mb-2">
                        <label class="form-label font-weight-bold text-black" style="font-size: 13px;">Status
                            Kehadiran</label>
                        <div class="d-flex flex-column" style="gap: 8px;">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status_presensi"
                                    id="statusHadir" value="hadir">
                                <label class="form-check-label" for="statusHadir">Hadir</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status_presensi"
                                    id="statusIzin" value="izin">
                                <label class="form-check-label" for="statusIzin">Izin</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status_presensi"
                                    id="statusTanpaKeterangan" value="tanpa_keterangan">
                                <label class="form-check-label" for="statusTanpaKeterangan">Tanpa
                                    Keterangan</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm shadow-sm"
                        style="background-color: #0b57d0; border-color: #0b57d0;">
                        <i class="fa fa-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
