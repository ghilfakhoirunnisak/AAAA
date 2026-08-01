@extends('internal/layouts/template')
@section('page_title', 'DATA PRESENSI')

@section('styles')
    <style>
        .tab-outside-pill {
            display: inline-flex;
            background-color: #f1f5f9;
            padding: 6px;
            border-radius: 14px;
            gap: 4px;
        }

        .tab-outside-pill .nav-link {
            border: none !important;
            border-radius: 10px !important;
            color: #64748b !important;
            font-weight: 600;
            font-size: 13.5px;
            padding: 10px 22px !important;
            background: transparent !important;
            transition: all 0.2s ease;
        }

        .tab-outside-pill .nav-link:hover:not(.active) {
            color: #0b57d0 !important;
        }

        .tab-outside-pill .nav-link.active {
            background-color: #0b57d0 !important;
            color: #fff !important;
        }

        .presensi-group-row td {
            background-color: #f8fafc !important;
            font-weight: 700;
            font-size: 12.5px;
            padding: 10px 14px !important;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success py-2 small">
                <i class="fa fa-check-circle me-1"></i> {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger py-2 small">
                <i class="fa fa-exclamation-circle me-1"></i> {{ session('error') }}
            </div>
        @endif

        @if ($stationGroup->isEmpty())
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body text-center py-5 text-muted">
                            Tidak ada data station untuk periode ini.
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="row mb-3">
                <div class="col-12">
                    <ul class="nav tab-outside-pill" id="stationTabs" role="tablist">
                        @foreach ($stationGroup as $stationNo => $sections)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $loop->first ? 'active' : '' }}"
                                    id="station-tab-{{ $stationNo }}" data-bs-toggle="pill"
                                    data-bs-target="#station-content-{{ $stationNo }}" type="button" role="tab"
                                    aria-controls="station-content-{{ $stationNo }}"
                                    aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                    Station {{ $stationNo }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="card-body text-center py-4">
                                <h4 class="text-black fw-bold mb-1">
                                    DAFTAR KEHADIRAN PESERTA UJIAN OSCE
                                    {{ strtoupper($periode->programStudi->nama_program_studi ?? '') }}
                                </h4>
                                <div class="text-muted small fw-semibold">
                                    TAHUN AKADEMIK {{ $periode->tahun_akademik }} (SEMESTER
                                    {{ strtoupper($periode->semester) }})
                                </div>
                            </div>
                            <div class="tab-content" id="stationTabContent">
                                @foreach ($stationGroup as $stationNo => $sections)
                                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                        id="station-content-{{ $stationNo }}" role="tabpanel"
                                        aria-labelledby="station-tab-{{ $stationNo }}">
                                        <div class="table-responsive">
                                            <table class="table table-bordered text-black mb-0">
                                                <thead class="bg-light">
                                                    <tr>
                                                        <th class="text-black fw-bold bg-light">No</th>
                                                        <th class="text-black fw-bold bg-light">Nama Mahasiswa</th>
                                                        <th class="text-black fw-bold bg-light">Status Kehadiran</th>
                                                        @canany(['presensi.edit', 'presensi.detail'])
                                                            <th class="text-black fw-bold bg-light">Aksi</th>
                                                        @endcanany
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($sections as $section)
                                                        <tr class="presensi-group-row">
                                                            <td colspan="4" class="text-center">
                                                                Tanggal :
                                                                {{ \Carbon\Carbon::parse($section['tanggal_ujian'])->translatedFormat('d F Y') }}
                                                                <br>
                                                                {{ $section['sesi']->nama_sesi ?? 'Sesi belum ditentukan' }}
                                                                @if (isset($section['sesi']->waktu_mulai))
                                                                    ({{ substr($section['sesi']->waktu_mulai, 0, 5) }} -
                                                                    {{ substr($section['sesi']->waktu_selesai, 0, 5) }}
                                                                    WIB)
                                                                @endif
                                                                <br>
                                                                Soal: {{ $section['soal']->judul_tema ?? '-' }}
                                                            </td>
                                                        </tr>
                                                        @foreach ($section['jadwals'] as $item)
                                                            @php
                                                                $mhs = $item->pendaftaran->mahasiswa ?? null;
                                                                $statusPresensi =
                                                                    $item->presensi->status_presensi ?? null;
                                                            @endphp
                                                            <tr>
                                                                <td class="align-middle">{{ $loop->iteration }}</td>
                                                                <td class="align-middle fw-bold nama-col">
                                                                    {{ $mhs->nama_mahasiswa ?? '-' }}
                                                                    @if ($mhs?->nim)
                                                                        <br><small class="text-muted">NIM.
                                                                            {{ $mhs->nim }}</small>
                                                                    @endif
                                                                </td>
                                                                <td class="align-middle">
                                                                    @if ($statusPresensi === 'hadir')
                                                                        <span
                                                                            class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Hadir</span>
                                                                    @elseif ($statusPresensi === 'izin')
                                                                        <span
                                                                            class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">Izin</span>
                                                                    @elseif ($statusPresensi === 'tanpa_keterangan')
                                                                        <span
                                                                            class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill">Tanpa
                                                                            Keterangan</span>
                                                                    @else
                                                                        <span
                                                                            class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill">Belum
                                                                            Presensi</span>
                                                                    @endif
                                                                </td>
                                                                <td class="align-middle text-center">
                                                                    @can('presensi.edit')
                                                                        <button type="button"
                                                                            class="btn btn-success btn-sm px-3 me-1 btn-presensi-edit rounded-2 fw-semibold"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#presensiEditModal"
                                                                            data-id-jadwal="{{ $item->id_jadwal }}"
                                                                            data-nama-mahasiswa="{{ $mhs->nama_mahasiswa ?? '-' }}"
                                                                            data-status-presensi="{{ $statusPresensi }}">
                                                                            <i class="fa fa-pencil me-1"></i>Edit
                                                                        </button>
                                                                    @endcan
                                                                    @can('presensi.detail')
                                                                        <button type="button"
                                                                            class="btn btn-info btn-sm px-3 btn-presensi-detail rounded-2 fw-semibold"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#presensiDetailModal"
                                                                            data-nama-mahasiswa="{{ $mhs->nama_mahasiswa ?? '-' }}"
                                                                            data-nim="{{ $mhs->nim ?? '-' }}"
                                                                            data-prodi="{{ $mhs->programStudi->nama_program_studi ?? '-' }}"
                                                                            data-station="Station {{ $stationNo }}"
                                                                            data-tanggal="{{ \Carbon\Carbon::parse($section['tanggal_ujian'])->translatedFormat('d F Y') }}"
                                                                            data-sesi="{{ $section['sesi']->nama_sesi ?? '-' }}"
                                                                            data-soal="{{ $section['soal']->judul_tema ?? '-' }}"
                                                                            data-status-presensi="{{ $statusPresensi ? ucfirst(str_replace('_', ' ', $statusPresensi)) : 'Belum Presensi' }}">
                                                                            <i class="fa fa-eye me-1"></i>Detail
                                                                        </button>
                                                                    @endcan
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Modal: Edit Presensi -->
    <div class="modal fade" id="presensiEditModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-3">
                <form id="presensiEditForm" method="POST" action="">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title text-black fw-bold">Edit Presensi Mahasiswa</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-black small">Nama Mahasiswa</label>
                            <input type="text" class="form-control bg-light" id="presensiEditMahasiswaName" readonly>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-bold text-black small">Status Kehadiran</label>
                            <div class="d-flex flex-column gap-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status_presensi"
                                        id="editStatusHadir" value="hadir">
                                    <label class="form-check-label" for="editStatusHadir">Hadir</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status_presensi"
                                        id="editStatusIzin" value="izin">
                                    <label class="form-check-label" for="editStatusIzin">Izin</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status_presensi"
                                        id="editStatusTanpaKeterangan" value="tanpa_keterangan">
                                    <label class="form-check-label" for="editStatusTanpaKeterangan">Tanpa Keterangan</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm shadow-sm">
                            <i class="fa fa-save me-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Detail Presensi (read-only) -->
    <div class="modal fade" id="presensiDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-3">
                <div class="modal-header">
                    <h5 class="modal-title text-black fw-bold">Detail Presensi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <div class="text-muted small">Nama Mahasiswa</div>
                        <div class="text-black fw-bold" id="detailNamaMahasiswa"></div>
                    </div>
                    <div class="mb-2">
                        <div class="text-muted small">NIM</div>
                        <div class="text-black fw-bold" id="detailNim"></div>
                    </div>
                    <div class="mb-2">
                        <div class="text-muted small">Program Studi</div>
                        <div class="text-black fw-bold" id="detailProdi"></div>
                    </div>
                    <div class="mb-2">
                        <div class="text-muted small">Station</div>
                        <div class="text-black fw-bold" id="detailStation"></div>
                    </div>
                    <div class="mb-2">
                        <div class="text-muted small">Tanggal &amp; Sesi</div>
                        <div class="text-black fw-bold" id="detailTanggalSesi"></div>
                    </div>
                    <div class="mb-2">
                        <div class="text-muted small">Soal</div>
                        <div class="text-black fw-bold" id="detailSoal"></div>
                    </div>
                    <div class="mb-0">
                        <div class="text-muted small">Status Kehadiran</div>
                        <div class="text-black fw-bold" id="detailStatusPresensi"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        jQuery(document).ready(function() {
            jQuery(document).on('click', '.btn-presensi-edit', function() {
                const idJadwal = jQuery(this).data('id-jadwal');
                const namaMahasiswa = jQuery(this).data('nama-mahasiswa');
                const statusPresensi = jQuery(this).data('status-presensi');

                const action = '{{ url('/penilaian/jadwal') }}/' + idJadwal + '/presensi?from=presensi';
                jQuery('#presensiEditForm').attr('action', action);
                jQuery('#presensiEditMahasiswaName').val(namaMahasiswa);

                jQuery('#presensiEditForm input[name="status_presensi"]').prop('checked', false);
                if (statusPresensi) {
                    jQuery('#presensiEditForm input[name="status_presensi"][value="' + statusPresensi +
                        '"]').prop('checked', true);
                }
            });

            jQuery(document).on('click', '.btn-presensi-detail', function() {
                const data = jQuery(this).data();
                jQuery('#detailNamaMahasiswa').text(data.namaMahasiswa || '-');
                jQuery('#detailNim').text(data.nim || '-');
                jQuery('#detailProdi').text(data.prodi || '-');
                jQuery('#detailStation').text(data.station || '-');
                jQuery('#detailTanggalSesi').text((data.tanggal || '-') + ' - ' + (data.sesi || '-'));
                jQuery('#detailSoal').text(data.soal || '-');
                jQuery('#detailStatusPresensi').text(data.statusPresensi || '-');
            });
        });
    </script>
@endsection
