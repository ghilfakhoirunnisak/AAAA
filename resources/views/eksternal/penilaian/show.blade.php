@extends('eksternal.layout')

@section('page_title', 'Detail Penilaian - E-OSCE UNUJA')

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
                    <a href="{{ route('eksternal.penilaian') }}" class="text-decoration-none text-muted small">
                        Penilaian
                    </a>
                </li>
                <li class="breadcrumb-item active text-primary fw-semibold small" aria-current="page">
                    DETAIL
                </li>
            </ol>
        </nav>
    </div>

    @if (session('success'))
        <div class="alert alert-success py-2 small">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger py-2 small">
            <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
        </div>
    @endif

    <!-- CARDS VIEW -->
    <div id="cardsView">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h5 class="fw-bold text-dark mb-1">{{ $periode->nama_periode }}</h5>
                <p class="text-secondary small mb-0">
                    {{ $periode->tahun_akademik }} ({{ ucfirst($periode->semester) }})
                </p>
            </div>
            <a href="{{ route('eksternal.penilaian') }}"
                class="btn btn-outline-secondary btn-sm rounded-3 px-3 d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        @forelse ($stationGroup as $info)
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="p-3.5 p-md-4 bg-white border-bottom border-light">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box-md bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center"
                            style="width: 44px; height: 44px;">
                            <i class="bi bi-stethoscope fs-5"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="badge bg-primary px-2.5 py-1 rounded-2 font-monospace fs-7">STATION {{ $info['nomor_station'] }}</span>
                                @if ($info['soal']?->kategoriTema)
                                    <span class="text-muted small">•</span>
                                    <span class="text-secondary small fw-medium">{{ $info['soal']->kategoriTema->nama_kategori_tema }}</span>
                                @endif
                            </div>
                            <h6 class="fw-bold text-dark mb-0 lh-base">
                                {{ $info['soal']->judul_tema ?? 'Belum ada soal ditentukan' }}
                            </h6>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top border-light-subtle">
                        <div class="badge-info-item bg-body-tertiary text-dark border-0 small d-inline-flex align-items-center gap-2">
                            <i class="bi bi-calendar-event text-primary"></i>
                            <span>{{ \Carbon\Carbon::parse($info['tanggal_ujian'])->translatedFormat('d F Y') }}</span>
                        </div>
                        <div class="badge-info-item bg-primary bg-opacity-10 text-primary small d-inline-flex align-items-center gap-2">
                            <i class="bi bi-clock-history"></i>
                            <span class="fw-semibold">{{ $info['sesi']->nama_sesi ?? '-' }}</span>
                            @if ($info['sesi'])
                                ({{ substr($info['sesi']->waktu_mulai, 0, 5) }} - {{ substr($info['sesi']->waktu_selesai, 0, 5) }})
                            @endif
                        </div>
                        <div class="badge-info-item bg-info bg-opacity-10 text-info-emphasis small d-inline-flex align-items-center gap-2">
                            <i class="bi bi-geo-alt"></i>
                            <span>{{ $info['ruangans']->implode(', ') ?: 'Ruang belum ditentukan' }}</span>
                        </div>
                        <div class="badge-info-item bg-warning bg-opacity-10 text-warning-emphasis small d-inline-flex align-items-center gap-2 ms-auto">
                            <i class="bi bi-people-fill"></i>
                            <span class="fw-semibold">Total: {{ $info['mahasiswa_count'] }} Mahasiswa</span>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-3 pt-3 border-top border-light-subtle">
                        <div>
                            @if ($info['status_penilaian'] === 'selesai')
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1.5 rounded-pill small">
                                    <i class="bi bi-check-circle-fill me-1"></i> Selesai Dinilai
                                </span>
                            @else
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-1.5 rounded-pill small">
                                    <i class="bi bi-hourglass-split me-1"></i> Menunggu Penilaian
                                </span>
                            @endif
                        </div>
                        <button type="button"
                            class="btn {{ $info['status_penilaian'] === 'selesai' ? 'btn-outline-secondary' : 'btn-primary' }} btn-sm rounded-3 px-4 py-2 d-inline-flex align-items-center gap-2 btn-mulai-penilaian"
                            data-panel="{{ $info['panel_key'] }}">
                            <i class="bi {{ $info['status_penilaian'] === 'selesai' ? 'bi-eye' : 'bi-pencil-square' }}"></i>
                            {{ $info['status_penilaian'] === 'selesai' ? 'Lihat Penilaian' : 'Mulai Penilaian' }}
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-5 text-center text-muted">
                    <i class="bi bi-clipboard-x" style="font-size: 2.5rem;"></i>
                    <p class="mt-3 mb-0 fw-medium">Tidak ada jadwal ujian yang akan dinilai pada periode ini.</p>
                </div>
            </div>
        @endforelse
    </div>

    <!-- MAHASISWA PANELS -->
    @foreach ($stationGroup as $info)
        <div class="mahasiswa-panel d-none" data-panel="{{ $info['panel_key'] }}">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
                <div>
                    <h5 class="fw-bold text-dark mb-1">Station {{ $info['nomor_station'] }} - {{ $periode->nama_periode }}</h5>
                    <p class="text-secondary small mb-0">{{ $info['soal']->judul_tema ?? '-' }}</p>
                </div>
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-3 px-3 d-inline-flex align-items-center gap-2 btn-back-to-cards">
                    <i class="bi bi-arrow-left"></i> Kembali
                </button>
            </div>

            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center gap-3 border rounded-3 p-3 h-100">
                                        <div class="icon-box-md bg-primary bg-opacity-10 text-primary">
                                            <i class="bi bi-calendar-event"></i>
                                        </div>
                                        <div>
                                            <div class="text-muted small">Tanggal</div>
                                            <div class="fw-bold text-dark small">
                                                {{ \Carbon\Carbon::parse($info['tanggal_ujian'])->translatedFormat('d F Y') }}
                                            </div>
                                            <div class="text-muted" style="font-size: 0.75rem;">
                                                {{ \Carbon\Carbon::parse($info['tanggal_ujian'])->translatedFormat('l') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center gap-3 border rounded-3 p-3 h-100">
                                        <div class="icon-box-md bg-info bg-opacity-10 text-info-emphasis">
                                            <i class="bi bi-clock-history"></i>
                                        </div>
                                        <div>
                                            <div class="text-muted small">Sesi</div>
                                            <div class="fw-bold text-dark small">{{ $info['sesi']->nama_sesi ?? '-' }}</div>
                                            @if ($info['sesi'])
                                                <div class="text-muted" style="font-size: 0.75rem;">
                                                    {{ substr($info['sesi']->waktu_mulai, 0, 5) }} - {{ substr($info['sesi']->waktu_selesai, 0, 5) }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center gap-3 border rounded-3 p-3 h-100">
                                        <div class="icon-box-md bg-warning bg-opacity-10 text-warning-emphasis">
                                            <i class="bi bi-door-open"></i>
                                        </div>
                                        <div>
                                            <div class="text-muted small">Ruangan</div>
                                            <div class="fw-bold text-dark small">{{ $info['ruangans']->implode(', ') ?: '-' }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end mb-3">
                                <div style="width: 260px;">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted" style="border-top-left-radius: 8px; border-bottom-left-radius: 8px;">
                                            <i class="bi bi-search"></i>
                                        </span>
                                        <input type="text" class="form-control search-mahasiswa-input"
                                            placeholder="Cari nama / NIM..." style="border-top-right-radius: 8px; border-bottom-right-radius: 8px; font-size: 13px;">
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive rounded-3 border border-light-subtle">
                                <table class="table table-hover align-middle mb-0 table-custom mahasiswa-table">
                                    <thead class="table-light text-secondary">
                                        <tr>
                                            <th class="ps-3 py-3 border-0" style="width: 60px;">NO</th>
                                            <th class="py-3 border-0">NIM</th>
                                            <th class="py-3 border-0">NAMA MAHASISWA</th>
                                            <th class="py-3 border-0">PROGRAM STUDI</th>
                                            <th class="py-3 border-0">STATUS KEHADIRAN</th>
                                            <th class="text-center py-3 border-0" style="width: 240px;">AKSI</th>
                                        </tr>
                                    </thead>
                                    <tbody class="border-top-0">
                                        @foreach ($info['jadwals'] as $item)
                                            @php
                                                $mhs = $item->pendaftaran->mahasiswa ?? null;
                                                $statusPresensi = $item->presensi->status_presensi ?? null;
                                                $isHadir = $statusPresensi === 'hadir';
                                                $nilaiRecord = $item->presensi->nilai ?? null;
                                            @endphp
                                            <tr>
                                                <td class="ps-3 fw-medium text-muted">{{ $item->putaran }}</td>
                                                <td>
                                                    <span class="badge bg-light text-dark font-monospace border px-2 py-1 nim-col">{{ $mhs->nim ?? '-' }}</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2.5 py-1">
                                                        <img src="{{ $mhs && $mhs->foto ? asset('storage/' . $mhs->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($mhs->nama_mahasiswa ?? 'Mahasiswa') . '&background=0D8ABC&color=fff&bold=true' }}"
                                                            alt="Avatar" class="rounded-circle shadow-sm" style="width: 32px; height: 32px; object-fit: cover;">
                                                        <span class="fw-semibold text-dark nama-col">{{ $mhs->nama_mahasiswa ?? '-' }}</span>
                                                    </div>
                                                </td>
                                                <td class="text-secondary">{{ $mhs->programStudi->nama_program_studi ?? '-' }}</td>
                                                <td>
                                                    @if ($statusPresensi === 'hadir')
                                                        <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill fw-medium">Hadir</span>
                                                    @elseif ($statusPresensi === 'izin')
                                                        <span class="badge bg-primary-subtle text-primary px-3 py-1 rounded-pill fw-medium">Izin</span>
                                                    @elseif ($statusPresensi === 'tanpa_keterangan')
                                                        <span class="badge bg-danger-subtle text-danger px-3 py-1 rounded-pill fw-medium">Tanpa Keterangan</span>
                                                    @else
                                                        <span class="badge bg-warning-subtle text-warning-emphasis px-3 py-1 rounded-pill fw-medium">Belum Presensi</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <div class="d-flex justify-content-center align-items-center gap-2 flex-nowrap">
                                                        <button type="button"
                                                            class="btn btn-outline-primary btn-sm rounded-3 px-3 d-inline-flex align-items-center gap-1 btn-presensi-mahasiswa"
                                                            data-url="{{ route('eksternal.penilaian.presensi.store', $item->id_jadwal) }}?from=eksternal&panel={{ $info['panel_key'] }}"
                                                            data-nama="{{ $mhs->nama_mahasiswa ?? '-' }}"
                                                            data-nim="{{ $mhs->nim ?? '-' }}"
                                                            data-putaran="{{ $item->putaran }}"
                                                            data-prodi="{{ $mhs->programStudi->nama_program_studi ?? '-' }}"
                                                            data-station="{{ $info['nomor_station'] }}"
                                                            data-status="{{ $statusPresensi }}">
                                                            <i class="bi bi-person-check"></i> Presensi
                                                        </button>
                                                        @if ($nilaiRecord)
                                                            <a href="{{ route('eksternal.penilaian.form', $item->id_jadwal) }}?panel={{ $info['panel_key'] }}&view=1"
                                                                class="btn btn-outline-info btn-sm rounded-3 px-3 d-inline-flex align-items-center gap-1 flex-shrink-0">
                                                                <i class="bi bi-eye"></i> Lihat Nilai
                                                            </a>
                                                        @elseif ($isHadir)
                                                            <a href="{{ route('eksternal.penilaian.form', $item->id_jadwal) }}?panel={{ $info['panel_key'] }}"
                                                                class="btn btn-primary btn-sm rounded-3 px-3 d-inline-flex align-items-center gap-1 flex-shrink-0">
                                                                <i class="bi bi-pencil-square"></i> Nilai
                                                            </a>
                                                        @else
                                                            <button type="button"
                                                                class="btn btn-secondary btn-sm rounded-3 px-3 d-inline-flex align-items-center gap-1 flex-shrink-0"
                                                                disabled title="{{ $statusPresensi ? 'Mahasiswa tidak hadir' : 'Lakukan presensi terlebih dahulu' }}">
                                                                <i class="bi bi-pencil-square"></i> Nilai
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-3 p-3 rounded-3 d-flex align-items-start gap-2" style="background-color: #eef5ff; font-size: 12.5px; color: #0d6efd;">
                                <i class="bi bi-info-circle-fill mt-1"></i>
                                <span>Lakukan presensi mahasiswa terlebih dahulu melalui tombol
                                    "Presensi" sebelum memulai penilaian.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <!-- PRESENSI MODAL -->
    <div class="modal fade" id="presensiModal" tabindex="-1" aria-labelledby="presensiModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <form id="presensiForm" method="POST" action="">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <div class="d-flex align-items-center gap-2">
                            <div class="icon-box-md bg-primary bg-opacity-10 text-primary">
                                <i class="bi bi-person-check"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-dark mb-0" id="presensiModalLabel">Presensi Mahasiswa</h5>
                                <div class="text-muted small">Station <span id="modalStation" class="fw-semibold">-</span></div>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="rounded-3 bg-body-tertiary p-3 mb-3">
                            <div class="row g-2">
                                <div class="col-12">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="text-muted small" style="width: 70px;">Mahasiswa</span>
                                        <span class="fw-semibold text-dark small" id="modalNama">-</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="text-muted small" style="width: 70px;">NIM</span>
                                        <span class="fw-semibold text-dark small font-monospace" id="modalNim">-</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="text-muted small" style="width: 70px;">Putaran</span>
                                        <span class="fw-semibold text-dark small" id="modalPutaran">-</span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="text-muted small" style="width: 70px;">Prodi</span>
                                        <span class="text-secondary small" id="modalProdi">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <label class="form-label fw-semibold text-dark small mb-2">Status Kehadiran</label>
                        <div class="d-flex flex-column gap-2">
                            <label class="d-flex align-items-center gap-2 border rounded-3 px-3 py-2 cursor-pointer status-option">
                                <input class="form-check-input m-0" type="radio" name="status_presensi" value="hadir" checked>
                                <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill fw-medium">Hadir</span>
                                <span class="text-muted small">Mahasiswa hadir mengikuti ujian</span>
                            </label>
                            <label class="d-flex align-items-center gap-2 border rounded-3 px-3 py-2 cursor-pointer status-option">
                                <input class="form-check-input m-0" type="radio" name="status_presensi" value="izin">
                                <span class="badge bg-primary-subtle text-primary px-3 py-1 rounded-pill fw-medium">Izin</span>
                                <span class="text-muted small">Mahasiswa izin tidak mengikuti ujian</span>
                            </label>
                            <label class="d-flex align-items-center gap-2 border rounded-3 px-3 py-2 cursor-pointer status-option">
                                <input class="form-check-input m-0" type="radio" name="status_presensi" value="tanpa_keterangan">
                                <span class="badge bg-danger-subtle text-danger px-3 py-1 rounded-pill fw-medium">Tanpa Keterangan</span>
                                <span class="text-muted small">Mahasiswa tidak hadir tanpa keterangan</span>
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm rounded-3 px-4 d-inline-flex align-items-center gap-1">
                            <i class="bi bi-check-lg"></i> Simpan Presensi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const $cardsView = document.getElementById('cardsView');
            const $panels = document.querySelectorAll('.mahasiswa-panel');

            function showPanel(panelKey) {
                const $target = document.querySelector('.mahasiswa-panel[data-panel="' + panelKey + '"]');
                if (!$target) return;
                $cardsView.classList.add('d-none');
                $panels.forEach(p => p.classList.add('d-none'));
                $target.classList.remove('d-none');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            function showCards() {
                $panels.forEach(p => p.classList.add('d-none'));
                $cardsView.classList.remove('d-none');
            }

            document.querySelectorAll('.btn-mulai-penilaian').forEach(btn => {
                btn.addEventListener('click', function() {
                    showPanel(this.dataset.panel);
                });
            });

            document.querySelectorAll('.btn-back-to-cards').forEach(btn => {
                btn.addEventListener('click', showCards);
            });

            const urlParams = new URLSearchParams(window.location.search);
            const panelFromUrl = urlParams.get('panel');
            if (panelFromUrl) {
                showPanel(panelFromUrl);
            }

            document.querySelectorAll('.search-mahasiswa-input').forEach(input => {
                input.addEventListener('keyup', function() {
                    const query = this.value.toLowerCase();
                    const $table = this.closest('.mahasiswa-panel').querySelector('.mahasiswa-table');
                    $table.querySelectorAll('tbody tr').forEach(tr => {
                        const nim = tr.querySelector('.nim-col').textContent.toLowerCase();
                        const nama = tr.querySelector('.nama-col').textContent.toLowerCase();
                        tr.style.display = (nim.includes(query) || nama.includes(query)) ? '' : 'none';
                    });
                });
            });

            const presensiModalEl = document.getElementById('presensiModal');
            const presensiModal = presensiModalEl ? new bootstrap.Modal(presensiModalEl) : null;

            document.querySelectorAll('.btn-presensi-mahasiswa').forEach(btn => {
                btn.addEventListener('click', function() {
                    if (!presensiModal) return;
                    document.getElementById('presensiForm').action = this.dataset.url;
                    document.getElementById('modalNama').textContent = this.dataset.nama;
                    document.getElementById('modalNim').textContent = this.dataset.nim;
                    document.getElementById('modalPutaran').textContent = this.dataset.putaran;
                    document.getElementById('modalProdi').textContent = this.dataset.prodi;
                    document.getElementById('modalStation').textContent = this.dataset.station;
                    const status = this.dataset.status;
                    presensiModalEl.querySelectorAll('input[name="status_presensi"]').forEach(radio => {
                        radio.checked = (radio.value === status);
                    });
                    presensiModal.show();
                });
            });
        });
    </script>
@endsection
