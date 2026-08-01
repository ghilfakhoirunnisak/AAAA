@extends('internal/layouts/template')
@section('page_title', 'TAMBAH PLOTTING JADWAL')

@section('styles')
    <link href="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
    <style>
        .custom-tab-premium {
            border-bottom: 2px solid #f1f5f9;
        }

        .custom-tab-premium .nav-link {
            border: none;
            border-bottom: 3px solid transparent;
            color: #64748b;
            font-weight: 600;
            padding: 12px 20px;
            transition: all 0.3s ease;
            background: transparent !important;
        }

        .custom-tab-premium .nav-link.active {
            border-bottom: 3px solid #3b82f6;
            color: #3b82f6 !important;
        }

        .required::after {
            content: " *";
            color: #ef4444;
        }

        .card,
        .card-body,
        .dataTables_wrapper,
        .table-responsive,
        table.dataTable {
            overflow: visible !important;
        }

        .input-group .form-control.is-invalid {
            border-color: #ef4444 !important;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5' stroke-width='1'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4v3.2h-.4zm0 4.2h.4v.4h-.4z'/%3e%3c/svg%3e") !important;
            background-repeat: no-repeat !important;
            background-position: right calc(0.375em + 0.1875rem) center !important;
            background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem) !important;
        }

        .station-row-card .input-group-text {
            border-right: none !important;
            background-color: #f8fafc !important;
            border-color: #cbd5e1 !important;
            color: #64748b !important;
            border-top-left-radius: 8px !important;
            border-bottom-left-radius: 8px !important;
        }

        .station-row-card .input-group select.form-control {
            border-left: none !important;
            border-color: #cbd5e1 !important;
            border-top-right-radius: 8px !important;
            border-bottom-right-radius: 8px !important;
            height: auto !important;
            padding: 6px 12px !important;
            font-size: 13px !important;
            appearance: auto !important;
        }

        .station-field-block {
            margin-bottom: 24px;
        }

        .station-field-block:last-child {
            margin-bottom: 0;
        }

        .station-field-head {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 10px;
        }

        .station-field-icon {
            width: 36px;
            height: 36px;
            min-width: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 14px;
            flex-shrink: 0;
        }

        .station-field-title {
            font-weight: 700;
            font-size: 14px;
            color: #0f172a;
            line-height: 1.3;
        }

        .station-field-desc {
            font-size: 12px;
            color: #94a3b8;
            line-height: 1.3;
            margin-top: 1px;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header">
                        <h4 class="card-title text-black fw-bold">Tambah Plotting Jadwal Ujian</h4>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('jadwal.store') }}" method="POST" class="needs-validation" novalidate>
                            @csrf

                            <!-- Tab Navs -->
                            <ul class="nav nav-tabs custom-tab-premium mb-4" id="jadwalTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="informasi-tab" data-bs-toggle="tab"
                                        data-bs-target="#informasi-pane" type="button" role="tab"
                                        aria-controls="informasi-pane" aria-selected="true">
                                        Informasi Ujian
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="plotting-tab" data-bs-toggle="tab"
                                        data-bs-target="#plotting-pane" type="button" role="tab"
                                        aria-controls="plotting-pane" aria-selected="false">
                                        Plotting Station
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="rotasi-tab" data-bs-toggle="tab"
                                        data-bs-target="#rotasi-pane" type="button" role="tab"
                                        aria-controls="rotasi-pane" aria-selected="false">
                                        Rotasi Mahasiswa
                                    </button>
                                </li>
                            </ul>

                            <!-- Tab Content Wrapper -->
                            <div class="tab-content" id="jadwalTabContent">

                                <!-- TAB 1: Informasi Ujian -->
                                <div class="tab-pane fade show active" id="informasi-pane" role="tabpanel"
                                    aria-labelledby="informasi-tab">
                                    <!-- Periode Ujian (Pre-filled / Auto-selected) -->
                                    @if ($selectedPeriode)
                                        <div class="mb-3 vertical-radius">
                                            <label class="text-label form-label required" for="periode_display">Periode
                                                Ujian</label>
                                            <div class="input-group">
                                                <span class="input-group-text search_icon"> <i
                                                        class="fa fa-calendar text-primary"></i> </span>
                                                <input type="text" class="form-control br-style" id="periode_display"
                                                    value="{{ $selectedPeriode->nama_periode }}" readonly>
                                                <input type="hidden" name="id_periode"
                                                    value="{{ $selectedPeriode->id_periode }}">
                                            </div>
                                        </div>
                                    @else
                                        <div class="mb-3 vertical-radius">
                                            <label class="text-label form-label required" for="id_periode">Periode
                                                Ujian</label>
                                            <div class="input-group">
                                                <span class="input-group-text search_icon"> <i
                                                        class="fa fa-calendar text-primary"></i> </span>
                                                <select
                                                    class="form-control br-style @error('id_periode') is-invalid @enderror"
                                                    id="id_periode" name="id_periode" required>
                                                    <option value="" disabled selected>Pilih Periode Ujian</option>
                                                    @foreach ($periodes as $p)
                                                        <option value="{{ $p->id_periode }}"
                                                            {{ (old('id_periode') ?? request('id_periode')) == $p->id_periode ? 'selected' : '' }}>
                                                            {{ $p->nama_periode }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('id_periode')
                                                    <div class="invalid-feedback d-block">
                                                        {{ $message }}
                                                    </div>
                                                @else
                                                    <div class="invalid-feedback">
                                                        Periode ujian wajib dipilih.
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Tanggal Ujian -->
                                    <div class="mb-3 vertical-radius">
                                        <label class="text-label form-label required" for="tanggal_ujian">Tanggal
                                            Ujian</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon"> <i
                                                    class="fa fa-calendar text-primary"></i> </span>
                                            <input type="date"
                                                class="form-control br-style @error('tanggal_ujian') is-invalid @enderror"
                                                id="tanggal_ujian" name="tanggal_ujian" value="{{ old('tanggal_ujian') }}"
                                                required>
                                            @error('tanggal_ujian')
                                                <div class="invalid-feedback d-block">
                                                    {{ $message }}
                                                </div>
                                            @else
                                                <div class="invalid-feedback">
                                                    Tanggal ujian wajib diisi.
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Sesi Ujian -->
                                    <div class="mb-3 vertical-radius">
                                        <label class="text-label form-label required" for="id_sesi">Sesi Ujian</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon"> <i
                                                    class="fa fa-clock-o text-primary"></i> </span>
                                            <select class="form-control br-style @error('id_sesi') is-invalid @enderror"
                                                id="id_sesi" name="id_sesi" required>
                                                <option value="" disabled selected>Pilih Sesi Ujian</option>
                                                @foreach ($sesis as $sesi)
                                                    <option value="{{ $sesi->id_sesi }}"
                                                        {{ old('id_sesi') == $sesi->id_sesi ? 'selected' : '' }}>
                                                        {{ $sesi->nama_sesi }} ({{ substr($sesi->waktu_mulai, 0, 5) }} -
                                                        {{ substr($sesi->waktu_selesai, 0, 5) }} WIB)
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('id_sesi')
                                                <div class="invalid-feedback d-block">
                                                    {{ $message }}
                                                </div>
                                            @else
                                                <div class="invalid-feedback">
                                                    Sesi ujian wajib dipilih.
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Status -->
                                    <div class="mb-4 vertical-radius">
                                        <label class="text-label form-label required" for="status">Status</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon"> <i
                                                    class="fa fa-info-circle text-primary"></i> </span>
                                            <select class="form-control br-style @error('status') is-invalid @enderror"
                                                id="status" name="status" required>
                                                <option value="draft" {{ (old('status') ?? 'terjadwal') == 'draft' ? 'selected' : '' }}>
                                                    Draft</option>
                                                <option value="terjadwal"
                                                    {{ (old('status') ?? 'terjadwal') == 'terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                                                <option value="selesai"
                                                    {{ (old('status') ?? 'terjadwal') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                            </select>
                                            @error('status')
                                                <div class="invalid-feedback d-block">
                                                    {{ $message }}
                                                </div>
                                            @else
                                                <div class="invalid-feedback">
                                                    Status wajib dipilih.
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mt-4 d-flex justify-content-end gap-2">
                                        <a href="{{ $selectedPeriode ? route('jadwal.show', $selectedPeriode->id_periode) : route('jadwal.index') }}"
                                            class="btn btn-light btn-sm px-4 text-black"
                                            style="border: 1px solid #cbd5e1; font-weight: 600;">
                                            Batal
                                        </a>
                                        <button type="button" class="btn btn-primary btn-sm px-4 next-tab-btn"
                                            data-next="plotting-tab"
                                            style="background-color: #0b57d0; border-color: #0b57d0; font-weight: 600;">
                                            Selanjutnya
                                        </button>
                                    </div>
                                </div>

                                <!-- TAB 2: Plotting Station -->
                                <div class="tab-pane fade" id="plotting-pane" role="tabpanel"
                                    aria-labelledby="plotting-tab">
                                    <!-- Plotting Ruangan per Station Section -->
                                    <div class="mb-5">
                                        <div class="d-flex justify-content-between align-items-center mb-4">
                                            <h4 class="h5 font-weight-bold text-black mb-0">Plotting Ruangan per Station
                                            </h4>
                                            <button type="button"
                                                class="btn btn-primary btn-sm shadow-sm add-station-btn"
                                                style="background-color: #4f46e5; border-color: #4f46e5; font-weight: 600; border-radius: 8px;">
                                                <i class="fa fa-plus me-2"></i>Tambah Station
                                            </button>
                                        </div>

                                        <!-- Cards Container -->
                                        <div id="station-plotting-container">
                                            <!-- Card Row 1 -->
                                            <div class="card mb-4 border-0 shadow-sm station-row-card"
                                                style="border: 1px solid #e2e8f0 !important; border-radius: 12px; background-color: #ffffff;">
                                                <div class="card-body p-4">
                                                    <!-- Card Header Area inside Body -->
                                                    <div class="d-flex justify-content-between align-items-center mb-4 pb-3"
                                                        style="border-bottom: 1px solid #f1f5f9;">
                                                        <div class="d-flex align-items-center">
                                                            <!-- Squared Number Badge -->
                                                            <div class="d-flex align-items-center justify-content-center font-weight-bold text-primary me-3"
                                                                style="width: 36px; height: 36px; background-color: #eef2ff; border-radius: 8px; font-size: 15px;">
                                                                <span class="row-number">1</span>
                                                            </div>
                                                            <!-- Station Title and Status -->
                                                            <h5 class="station-name-text font-weight-bold text-black mb-0 me-2"
                                                                style="font-size: 16px;">Station 1</h5>
                                                            <span class="badge badge-success px-2.5 py-1"
                                                                style="background-color: #ecfdf5; color: #065f46; border-radius: 9999px; font-size: 11px; font-weight: 600;">Aktif</span>
                                                            <input type="hidden" name="stations[1][station_name]"
                                                                class="station-name-val" value="Station 1">
                                                        </div>
                                                        <div>
                                                            <!-- Delete Button with text "Hapus" -->
                                                            <button type="button"
                                                                class="btn btn-outline-danger btn-sm px-3 remove-row-btn"
                                                                style="border-radius: 8px; font-weight: 600;">
                                                                <i class="fa fa-trash me-2"></i>Hapus
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <!-- Vertical Input Form Fields inside Card -->
                                                    <div class="row">
                                                        <div class="col-xl-8 col-lg-10 col-12">
                                                            <!-- Ruangan -->
                                                            <div class="mb-3 vertical-radius">
                                                                <label class="text-label form-label required" for="stations[1][id_ruangan]">Ruangan</label>
                                                                <div class="input-group">
                                                                    <span class="input-group-text search_icon">
                                                                        <i class="fa fa-building text-primary"></i>
                                                                    </span>
                                                                    <select class="form-control br-style" name="stations[1][id_ruangan]" required>
                                                                        <option value="" disabled selected>Pilih Ruangan</option>
                                                                        @foreach ($ruangans as $ruangan)
                                                                            <option value="{{ $ruangan->id_ruangan }}">
                                                                                {{ $ruangan->nama_ruangan }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <!-- Jenis Penguji -->
                                                            <div class="mb-3 vertical-radius">
                                                                <label class="text-label form-label required" for="stations[1][jenis_penguji]">Jenis Penguji</label>
                                                                <div class="input-group">
                                                                    <span class="input-group-text search_icon">
                                                                        <i class="fa fa-users text-primary"></i>
                                                                    </span>
                                                                    <select class="form-control br-style select-jenis-penguji" name="stations[1][jenis_penguji]" required>
                                                                        <option value="internal" selected>Internal</option>
                                                                        <option value="eksternal">Eksternal</option>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <!-- Dosen Penguji -->
                                                            <div class="mb-3 vertical-radius">
                                                                <label class="text-label form-label required">Dosen Penguji</label>
                                                                <!-- Internal Dosen Table -->
                                                                <div class="dosen-radio-wrapper dosen-radio-internal">
                                                                    <div class="table-responsive"
                                                                        style="max-height: 220px !important; overflow-y: auto !important; overflow-x: auto !important; display: block !important; border: 1px solid #cbd5e1; border-radius: 8px;">
                                                                        <table
                                                                            class="table table-sm table-hover mb-0 text-black">
                                                                            <thead class="bg-light sticky-top"
                                                                                style="top: 0; z-index: 1;">
                                                                                <tr>
                                                                                    <th class="text-center"
                                                                                        style="width: 50px; font-size: 12px; background-color: #f8fafc;">
                                                                                        Pilih</th>
                                                                                    <th
                                                                                        style="font-size: 12px; background-color: #f8fafc;">
                                                                                        Nama Penguji</th>
                                                                                    <th
                                                                                        style="font-size: 12px; background-color: #f8fafc;">
                                                                                        No. Telepon</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                @forelse ($dosens as $dosen)
                                                                                    <tr style="cursor: pointer;">
                                                                                        <td
                                                                                            class="text-center align-middle">
                                                                                            <input type="radio"
                                                                                                class="radio-dosen-internal"
                                                                                                name="stations[1][id_dosen]"
                                                                                                value="{{ $dosen->id_dosen }}"
                                                                                                data-nidn="{{ $dosen->nidn }}"
                                                                                                data-nama="{{ $dosen->nama_dosen }}"
                                                                                                data-email="{{ $dosen->email }}"
                                                                                                data-nohp="{{ $dosen->no_hp }}"
                                                                                                required
                                                                                                style="width: 16px; height: 16px; cursor: pointer;">
                                                                                        </td>
                                                                                        <td class="align-middle">
                                                                                            {{ $dosen->nama_dosen }}
                                                                                        </td>
                                                                                        <td class="align-middle">
                                                                                            {{ $dosen->no_hp ?? '-' }}
                                                                                        </td>
                                                                                    </tr>
                                                                                @empty
                                                                                    <tr>
                                                                                        <td colspan="3"
                                                                                            class="text-center text-muted py-3">
                                                                                            Tidak ada dosen dengan role
                                                                                            Penguji.</td>
                                                                                    </tr>
                                                                                @endforelse
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>

                                                                <!-- External Penguji Table -->
                                                                <div
                                                                    class="dosen-radio-wrapper dosen-radio-eksternal d-none">
                                                                    <div class="table-responsive"
                                                                        style="max-height: 220px !important; overflow-y: auto !important; overflow-x: auto !important; display: block !important; border: 1px solid #cbd5e1; border-radius: 8px;">
                                                                        <table
                                                                            class="table table-sm table-hover mb-0 text-black">
                                                                            <thead class="bg-light sticky-top"
                                                                                style="top: 0; z-index: 1;">
                                                                                <tr>
                                                                                    <th class="text-center"
                                                                                        style="width: 50px; font-size: 12px; background-color: #f8fafc;">
                                                                                        Pilih</th>
                                                                                    <th
                                                                                        style="font-size: 12px; background-color: #f8fafc;">
                                                                                        Nama Penguji</th>
                                                                                    <th
                                                                                        style="font-size: 12px; background-color: #f8fafc;">
                                                                                        No. Telepon</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                @forelse ($pengujiEksternals as $pe)
                                                                                    <tr style="cursor: pointer;">
                                                                                        <td
                                                                                            class="text-center align-middle">
                                                                                            <input type="radio"
                                                                                                class="radio-dosen-eksternal"
                                                                                                name="stations[1][id_penguji_eksternal]"
                                                                                                value="{{ $pe->id_penguji_eksternal }}"
                                                                                                data-instansi="{{ $pe->instansi }}"
                                                                                                data-nama="{{ $pe->nama_penguji_eksternal }}"
                                                                                                data-email="{{ $pe->email }}"
                                                                                                data-nohp="{{ $pe->no_hp }}"
                                                                                                disabled
                                                                                                style="width: 16px; height: 16px; cursor: pointer;">
                                                                                        </td>
                                                                                        <td class="align-middle">
                                                                                            {{ $pe->nama_penguji_eksternal }}
                                                                                        </td>
                                                                                        <td class="align-middle">
                                                                                            {{ $pe->no_hp ?? '-' }}
                                                                                        </td>
                                                                                    </tr>
                                                                                @empty
                                                                                    <tr>
                                                                                        <td colspan="3"
                                                                                            class="text-center text-muted py-3">
                                                                                            Tidak ada penguji eksternal.
                                                                                        </td>
                                                                                    </tr>
                                                                                @endforelse
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>


                                                            </div>

                                                            <!-- Soal Ujian -->
                                                            <div class="mb-3 vertical-radius">
                                                                <label class="text-label form-label required" for="stations[1][id_soal]">Soal Ujian</label>
                                                                <div class="input-group">
                                                                    <span class="input-group-text search_icon">
                                                                        <i class="fa fa-file-text-o text-primary"></i>
                                                                    </span>
                                                                    <select class="form-control br-style" name="stations[1][id_soal]" required>
                                                                        <option value="" disabled selected>Pilih Soal Ujian</option>
                                                                        @foreach ($soals as $soal)
                                                                            <option value="{{ $soal->id_soal }}">
                                                                                {{ $soal->judul_tema }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <!-- Jenis Ujian -->
                                                            <div class="mb-3 vertical-radius">
                                                                <label class="text-label form-label required" for="stations[1][jenis_station]">Jenis Ujian</label>
                                                                <div class="input-group">
                                                                    <span class="input-group-text search_icon">
                                                                        <i class="fa fa-tag text-primary"></i>
                                                                    </span>
                                                                    <select class="form-control br-style" name="stations[1][jenis_station]" required>
                                                                        <option value="ujian" selected>Ujian</option>
                                                                        <option value="istirahat">Istirahat</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Centered dashed button under the cards -->
                                        <div class="mt-3">
                                            <button type="button" class="btn w-100 py-3 add-station-btn"
                                                style="background-color: #f5f3ff; border: 2px dashed #8b5cf6; border-radius: 12px; color: #7c3aed; font-weight: 700; transition: all 0.2s ease;">
                                                <i class="fa fa-plus me-2"></i>Tambah Plotting Station
                                            </button>
                                        </div>
                                    </div>

                                    <div class="mt-4 d-flex justify-content-end gap-2">
                                        <button type="button" class="btn btn-light btn-sm px-4 prev-tab-btn text-black"
                                            data-prev="informasi-tab"
                                            style="border: 1px solid #cbd5e1; font-weight: 600;">
                                            Kembali
                                        </button>
                                        <button type="button" class="btn btn-primary btn-sm px-4 next-tab-btn"
                                            data-next="rotasi-tab"
                                            style="background-color: #0b57d0; border-color: #0b57d0; font-weight: 600;">
                                            Selanjutnya
                                        </button>
                                    </div>
                                </div>

                                <!-- TAB 3: Rotasi Mahasiswa -->
                                <div class="tab-pane fade" id="rotasi-pane" role="tabpanel"
                                    aria-labelledby="rotasi-tab">
                                    <!-- Student Table Section with Checkbox and Search -->
                                    <div class="mb-5">
                                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                                            <div>
                                                <h4 class="h5 font-weight-bold text-black mb-1">Daftar Mahasiswa</h4>
                                                <p class="text-muted mb-0" style="font-size: 13px;">Pilih mahasiswa yang
                                                    akan dijadwalkan.</p>
                                            </div>
                                            <div style="width: 280px;" class="mt-2 mt-md-0">
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"
                                                        style="border-right: none; border-top-left-radius: 8px; border-bottom-left-radius: 8px; border-color: #cbd5e1;"><i
                                                            class="fa fa-search text-muted"></i></span>
                                                    <input type="text" id="search-student" class="form-control"
                                                        placeholder="Cari nama atau NIM..."
                                                        style="border-left: none; border-top-right-radius: 8px; border-bottom-right-radius: 8px; border-color: #cbd5e1; font-size: 13px; height: 38px; padding: 6px 12px;">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="table-responsive"
                                            style="max-height: 250px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 12px; background: #ffffff;">
                                            <table class="table text-black mb-0">
                                                <thead class="bg-light sticky-top"
                                                    style="position: sticky; top: 0; z-index: 1;">
                                                    <tr>
                                                        <th class="text-center align-middle"
                                                            style="width: 60px; background-color: #f8fafc; border-bottom: 2px solid #cbd5e1;">
                                                            <input type="checkbox" id="select-all-students"
                                                                style="width: 16px; height: 16px; cursor: pointer;">
                                                        </th>
                                                        <th class="align-middle"
                                                            style="width: 80px; font-weight: 600; font-size: 13px; color: #475569; background-color: #f8fafc; border-bottom: 2px solid #cbd5e1;">
                                                            No.</th>
                                                        <th class="align-middle"
                                                            style="font-weight: 600; font-size: 13px; color: #475569; background-color: #f8fafc; border-bottom: 2px solid #cbd5e1;">
                                                            NIM</th>
                                                        <th class="align-middle"
                                                            style="font-weight: 600; font-size: 13px; color: #475569; background-color: #f8fafc; border-bottom: 2px solid #cbd5e1;">
                                                            Nama Mahasiswa</th>
                                                        <th class="align-middle"
                                                            style="font-weight: 600; font-size: 13px; color: #475569; background-color: #f8fafc; border-bottom: 2px solid #cbd5e1;">
                                                            Program Studi</th>
                                                        <th class="align-middle"
                                                            style="font-weight: 600; font-size: 13px; color: #475569; background-color: #f8fafc; border-bottom: 2px solid #cbd5e1;">
                                                            Status Pendaftaran</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="student-table-body">
                                                    @forelse($students as $index => $student)
                                                        <tr>
                                                            <td class="text-center align-middle">
                                                                <input type="checkbox" name="selected_students[]"
                                                                    value="{{ $student->id_pendaftaran }}"
                                                                    class="student-checkbox"
                                                                    style="width: 16px; height: 16px; cursor: pointer;">
                                                            </td>
                                                            <td class="align-middle">{{ $index + 1 }}</td>
                                                            <td class="align-middle font-weight-bold">
                                                                {{ $student->mahasiswa->nim }}</td>
                                                            <td class="align-middle">
                                                                {{ $student->mahasiswa->nama_mahasiswa }}</td>
                                                            <td class="align-middle">
                                                                {{ $student->mahasiswa->programStudi->nama_program_studi ?? '-' }}
                                                            </td>
                                                            <td class="align-middle">
                                                                @if (strtolower($student->status_pendaftaran) == 'disetujui')
                                                                    <span class="badge px-3 py-1.5"
                                                                        style="background-color: #ecfdf5; color: #065f46; border-radius: 9999px; font-size: 11.5px; font-weight: 600;">Disetujui</span>
                                                                @else
                                                                    <span class="badge px-3 py-1.5"
                                                                        style="background-color: #fffbeb; color: #92400e; border-radius: 9999px; font-size: 11.5px; font-weight: 600;">{{ $student->status_pendaftaran }}</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="6" class="text-center text-muted py-4">Tidak
                                                                ada mahasiswa terdaftar untuk periode ini.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- Urutan/Denah Mahasiswa di Ruangan Section -->
                                    <div class="mb-5 mt-5 border-top pt-5">
                                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                                            <div>
                                                <h4 class="h5 font-weight-bold text-black mb-1">Daftar Mahasiswa</h4>
                                                <p class="text-muted mb-0" style="font-size: 13px;">Pilih mahasiswa untuk
                                                    setiap station.</p>
                                            </div>
                                        </div>

                                        <div class="table-responsive"
                                            style="border: 1px solid #e2e8f0; border-radius: 12px; background: #ffffff;">
                                            <table class="table text-black mb-0" id="rotation-table">
                                                <thead class="bg-light">
                                                    <tr id="rotation-table-header">
                                                        <th
                                                            style="width: 60px; font-weight: 600; font-size: 13px; color: #475569; background-color: #f8fafc; border-bottom: 2px solid #cbd5e1;">
                                                            No.</th>
                                                        <th
                                                            style="width: 140px; font-weight: 600; font-size: 13px; color: #475569; background-color: #f8fafc; border-bottom: 2px solid #cbd5e1;">
                                                            NIM</th>
                                                        <th
                                                            style="width: 220px; font-weight: 600; font-size: 13px; color: #475569; background-color: #f8fafc; border-bottom: 2px solid #cbd5e1;">
                                                            Nama Mahasiswa</th>
                                                        <!-- Dynamic Station headers will go here -->
                                                        <th style="width: 100px; font-weight: 600; font-size: 13px; color: #475569; background-color: #f8fafc; border-bottom: 2px solid #cbd5e1;"
                                                            class="text-center">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="rotation-table-body">
                                                    <tr class="empty-rotation-row">
                                                        <td colspan="4" class="text-center text-muted py-4">Pilih
                                                            mahasiswa pada tabel di atas untuk mulai mengatur urutan rotasi.
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Keterangan -->
                                        <div class="mt-4 p-3 bg-light rounded-lg text-black"
                                            style="border-radius: 12px; font-size: 13px; border: 1px solid #e2e8f0;">
                                            <h6 class="font-weight-bold mb-2">Keterangan:</h6>
                                            <ul class="mb-0 ps-3">
                                                <li class="mb-1">Setiap mahasiswa wajib ditempatkan pada station yang
                                                    tersedia (sesuai urutan).</li>
                                                <li>Pastikan penempatan tidak berbenturan dengan jadwal penguji dan
                                                    ketersediaan ruangan.</li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="mt-4 d-flex justify-content-end gap-2">
                                        <button type="button" class="btn btn-light btn-sm px-4 prev-tab-btn text-black"
                                            data-prev="plotting-tab" style="border: 1px solid #cbd5e1; font-weight: 600;">
                                            Kembali
                                        </button>
                                        <button type="submit" class="btn btn-primary btn-sm px-4"
                                            style="background-color: #0b57d0; border-color: #0b57d0; font-weight: 600;">
                                            <i class="fa fa-save me-2"></i>Simpan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cardsContainer = document.getElementById('station-plotting-container');
            const addButtons = document.querySelectorAll('.add-station-btn');
            let rowCount = 1;

            function updateRowNumbers() {
                const cards = cardsContainer.querySelectorAll('.station-row-card');
                cards.forEach((card, index) => {
                    const num = index + 1;
                    card.querySelector('.row-number').innerText = num;
                    card.querySelector('.station-name-val').value = 'Station ' + num;
                    card.querySelector('.station-name-text').innerText = 'Station ' + num;
                });
                rowCount = cards.length;
            }



            addButtons.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    rowCount++;

                    const newCard = document.createElement('div');
                    newCard.className = 'card mb-4 border-0 shadow-sm station-row-card';
                    newCard.style.cssText =
                        'border: 1px solid #e2e8f0 !important; border-radius: 12px; background-color: #ffffff;';
                    newCard.innerHTML = `
                        <div class="card-body p-4">
                            <!-- Card Header Area inside Body -->
                            <div class="d-flex justify-content-between align-items-center mb-4 pb-3" style="border-bottom: 1px solid #f1f5f9;">
                                <div class="d-flex align-items-center">
                                    <!-- Squared Number Badge -->
                                    <div class="d-flex align-items-center justify-content-center font-weight-bold text-primary me-3" style="width: 36px; height: 36px; background-color: #eef2ff; border-radius: 8px; font-size: 15px;">
                                        <span class="row-number">${rowCount}</span>
                                    </div>
                                    <!-- Station Title and Status -->
                                    <h5 class="station-name-text font-weight-bold text-black mb-0 me-2" style="font-size: 16px;">Station ${rowCount}</h5>
                                    <span class="badge badge-success px-2.5 py-1" style="background-color: #ecfdf5; color: #065f46; border-radius: 9999px; font-size: 11px; font-weight: 600;">Aktif</span>
                                    <input type="hidden" name="stations[${rowCount}][station_name]" class="station-name-val" value="Station ${rowCount}">
                                </div>
                                <div>
                                    <!-- Delete Button with text "Hapus" -->
                                    <button type="button" class="btn btn-outline-danger btn-sm px-3 remove-row-btn" style="border-radius: 8px; font-weight: 600;">
                                        <i class="fa fa-trash me-2"></i>Hapus
                                    </button>
                                </div>
                            </div>

                            <!-- Vertical Input Form Fields inside Card -->
                            <div class="row">
                                <div class="col-xl-8 col-lg-10 col-12">
                                    <!-- Ruangan -->
                                    <div class="mb-3 vertical-radius">
                                        <label class="text-label form-label required" for="stations[${rowCount}][id_ruangan]">Ruangan</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon"> <i class="fa fa-building text-primary"></i> </span>
                                            <select class="form-control br-style" name="stations[${rowCount}][id_ruangan]" required>
                                                <option value="" disabled selected>Pilih Ruangan</option>
                                                @foreach ($ruangans as $ruangan)
                                                    <option value="{{ $ruangan->id_ruangan }}">{{ $ruangan->nama_ruangan }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Jenis Penguji -->
                                    <div class="mb-3 vertical-radius">
                                        <label class="text-label form-label required" for="stations[${rowCount}][jenis_penguji]">Jenis Penguji</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon"> <i class="fa fa-users text-primary"></i> </span>
                                            <select class="form-control br-style select-jenis-penguji" name="stations[${rowCount}][jenis_penguji]" required>
                                                <option value="internal" selected>Internal</option>
                                                <option value="eksternal">Eksternal</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Dosen Penguji -->
                                    <div class="mb-3 vertical-radius">
                                        <label class="text-label form-label required">Dosen Penguji</label>
                                        <!-- Internal Dosen Table -->
                                        <div class="dosen-radio-wrapper dosen-radio-internal">
                                            <div class="table-responsive" style="max-height: 220px !important; overflow-y: auto !important; overflow-x: auto !important; display: block !important; border: 1px solid #cbd5e1; border-radius: 8px;">
                                                <table class="table table-sm table-hover mb-0 text-black">
                                                    <thead class="bg-light sticky-top" style="top: 0; z-index: 1;">
                                                        <tr>
                                                            <th class="text-center" style="width: 50px; font-size: 12px; background-color: #f8fafc;">Pilih</th>
                                                            <th style="font-size: 12px; background-color: #f8fafc;">Nama Penguji</th>
                                                            <th style="font-size: 12px; background-color: #f8fafc;">No. Telepon</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse ($dosens as $dosen)
                                                            <tr style="cursor: pointer;">
                                                                <td class="text-center align-middle">
                                                                    <input type="radio" class="radio-dosen-internal" name="stations[${rowCount}][id_dosen]" value="{{ $dosen->id_dosen }}" data-nidn="{{ $dosen->nidn }}" data-nama="{{ $dosen->nama_dosen }}" data-email="{{ $dosen->email }}" data-nohp="{{ $dosen->no_hp }}" required style="width: 16px; height: 16px; cursor: pointer;">
                                                                </td>
                                                                <td class="align-middle">{{ $dosen->nama_dosen }}</td>
                                                                <td class="align-middle">{{ $dosen->no_hp ?? '-' }}</td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="3" class="text-center text-muted py-3">Tidak ada dosen dengan role Penguji.</td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <!-- External Penguji Table -->
                                        <div class="dosen-radio-wrapper dosen-radio-eksternal d-none">
                                            <div class="table-responsive" style="max-height: 220px !important; overflow-y: auto !important; overflow-x: auto !important; display: block !important; border: 1px solid #cbd5e1; border-radius: 8px;">
                                                <table class="table table-sm table-hover mb-0 text-black">
                                                    <thead class="bg-light sticky-top" style="top: 0; z-index: 1;">
                                                        <tr>
                                                            <th class="text-center" style="width: 50px; font-size: 12px; background-color: #f8fafc;">Pilih</th>
                                                            <th style="font-size: 12px; background-color: #f8fafc;">Nama Penguji</th>
                                                            <th style="font-size: 12px; background-color: #f8fafc;">No. Telepon</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse ($pengujiEksternals as $pe)
                                                            <tr style="cursor: pointer;">
                                                                <td class="text-center align-middle">
                                                                    <input type="radio" class="radio-dosen-eksternal" name="stations[${rowCount}][id_penguji_eksternal]" value="{{ $pe->id_penguji_eksternal }}" data-instansi="{{ $pe->instansi }}" data-nama="{{ $pe->nama_penguji_eksternal }}" data-email="{{ $pe->email }}" data-nohp="{{ $pe->no_hp }}" disabled style="width: 16px; height: 16px; cursor: pointer;">
                                                                </td>
                                                                <td class="align-middle">{{ $pe->nama_penguji_eksternal }}</td>
                                                                <td class="align-middle">{{ $pe->no_hp ?? '-' }}</td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="3" class="text-center text-muted py-3">Tidak ada penguji eksternal.</td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Soal Ujian -->
                                    <div class="mb-3 vertical-radius">
                                        <label class="text-label form-label required" for="stations[${rowCount}][id_soal]">Soal Ujian</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon"> <i class="fa fa-file-text-o text-primary"></i> </span>
                                            <select class="form-control br-style" name="stations[${rowCount}][id_soal]" required>
                                                <option value="" disabled selected>Pilih Soal Ujian</option>
                                                @foreach ($soals as $soal)
                                                    <option value="{{ $soal->id_soal }}">{{ $soal->judul_tema }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Jenis Ujian -->
                                    <div class="mb-3 vertical-radius">
                                        <label class="text-label form-label required" for="stations[${rowCount}][jenis_station]">Jenis Ujian</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon"> <i class="fa fa-tag text-primary"></i> </span>
                                            <select class="form-control br-style" name="stations[${rowCount}][jenis_station]" required>
                                                <option value="ujian" selected>Ujian</option>
                                                <option value="istirahat">Istirahat</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;

                    cardsContainer.appendChild(newCard);
                    updateRowNumbers();
                    if (jQuery.fn.selectpicker) {
                        jQuery(newCard).find('select').selectpicker();
                    }
                });
            });

            cardsContainer.addEventListener('click', function(e) {
                if (e.target.closest('.remove-row-btn')) {
                    const card = e.target.closest('.station-row-card');
                    if (cardsContainer.querySelectorAll('.station-row-card').length > 1) {
                        card.remove();
                        updateRowNumbers();
                    } else {
                        alert('Minimal harus ada 1 station!');
                    }
                }
            });

            // Search student logic
            const searchInput = document.getElementById('search-student');
            const studentTableBody = document.getElementById('student-table-body');
            const selectAllCheckbox = document.getElementById('select-all-students');

            if (searchInput) {
                searchInput.addEventListener('keyup', function() {
                    const query = this.value.toLowerCase();
                    const rows = studentTableBody.querySelectorAll('tr');

                    rows.forEach(row => {
                        const nim = row.cells[2] ? row.cells[2].innerText.toLowerCase() : '';
                        const name = row.cells[3] ? row.cells[3].innerText.toLowerCase() : '';

                        if (nim.includes(query) || name.includes(query)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }

            // Select all checkbox logic
            if (selectAllCheckbox) {
                selectAllCheckbox.addEventListener('change', function() {
                    const checkboxes = studentTableBody.querySelectorAll('.student-checkbox');
                    checkboxes.forEach(cb => {
                        const row = cb.closest('tr');
                        if (row && row.style.display !== 'none') {
                            cb.checked = this.checked;
                        }
                    });
                    syncRotationTable();
                });
            }

            // Rotation table sync logic
            const rotationTableBody = document.getElementById('rotation-table-body');
            const rotationTableHeader = document.getElementById('rotation-table-header');

            function syncRotationTable() {
                const checkedCheckboxes = document.querySelectorAll('.student-checkbox:checked');
                const stationCards = document.querySelectorAll('.station-row-card');
                const stationCount = stationCards.length;

                // 1. Rebuild Table Header Station columns
                const existingHeaders = rotationTableHeader.querySelectorAll('.station-header');
                existingHeaders.forEach(el => el.remove());

                const aksiHeader = rotationTableHeader.lastElementChild;
                for (let i = 1; i <= stationCount; i++) {
                    const th = document.createElement('th');
                    th.className = 'station-header';
                    th.dataset.station = i;
                    th.style.cssText =
                        'font-weight: 600; font-size: 13px; color: #475569; background-color: #f8fafc; border-bottom: 2px solid #cbd5e1;';
                    th.innerText = 'Station ' + i;
                    rotationTableHeader.insertBefore(th, aksiHeader);
                }

                // Update colSpan for empty row if no students
                const emptyRow = rotationTableBody.querySelector('.empty-rotation-row');
                if (checkedCheckboxes.length === 0) {
                    if (!emptyRow) {
                        rotationTableBody.innerHTML = `
                            <tr class="empty-rotation-row">
                                <td colspan="${4 + stationCount}" class="text-center text-muted py-4">Pilih mahasiswa pada tabel di atas untuk mulai mengatur urutan rotasi.</td>
                            </tr>
                        `;
                    } else {
                        emptyRow.querySelector('td').colSpan = 4 + stationCount;
                    }
                    return;
                }

                // Clear previous empty row
                if (emptyRow) {
                    emptyRow.remove();
                }

                // 2. Build rows for each checked student
                const currentRows = rotationTableBody.querySelectorAll('tr:not(.empty-rotation-row)');
                const currentDataMap = {};
                currentRows.forEach(row => {
                    const studentId = row.dataset.studentId;
                    currentDataMap[studentId] = {};
                    row.querySelectorAll('select.rotation-select').forEach(sel => {
                        currentDataMap[studentId][sel.dataset.station] = sel.value;
                    });
                });

                rotationTableBody.innerHTML = '';

                checkedCheckboxes.forEach((cb, index) => {
                    const studentId = cb.value;
                    const row = cb.closest('tr');
                    const nim = row.cells[2].innerText;
                    const name = row.cells[3].innerText;

                    const tr = document.createElement('tr');
                    tr.dataset.studentId = studentId;

                    let stationCols = '';
                    for (let s = 1; s <= stationCount; s++) {
                        const prevValue = (currentDataMap[studentId] && currentDataMap[studentId][s]) ?
                            currentDataMap[studentId][s] :
                            (((index + s - 1) % stationCount) + 1);

                        let options = '';
                        for (let val = 1; val <= stationCount; val++) {
                            options +=
                                `<option value="${val}" ${prevValue == val ? 'selected' : ''}>${val}</option>`;
                        }

                        stationCols += `
                            <td class="align-middle">
                                <select class="form-control rotation-select" name="rotations[${studentId}][${s}]" data-station="${s}" style="width: 80px; height: 38px; border-radius: 8px; border-color: #cbd5e1; padding: 6px 12px; font-size: 13px; appearance: auto;">
                                    ${options}
                                </select>
                            </td>
                        `;
                    }

                    tr.innerHTML = `
                        <td class="align-middle text-center">${index + 1}</td>
                        <td class="align-middle font-weight-bold">${nim}</td>
                        <td class="align-middle">${name}</td>
                        ${stationCols}
                        <td class="align-middle text-center">
                            <button type="button" class="btn btn-xs p-2 text-primary" style="background-color: #f5f3ff; border-radius: 50%; border: none; width: 32px; height: 32px;">
                                <i class="fa fa-pencil" style="font-size: 14px;"></i>
                            </button>
                        </td>
                    `;

                    rotationTableBody.appendChild(tr);
                });
            }

            // Bind checkbox changes
            studentTableBody.addEventListener('change', function(e) {
                if (e.target.classList.contains('student-checkbox')) {
                    syncRotationTable();
                }
            });

            // Bind station cards changes
            addButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    setTimeout(syncRotationTable, 100);
                });
            });

            cardsContainer.addEventListener('click', function(e) {
                if (e.target.closest('.remove-row-btn')) {
                    setTimeout(syncRotationTable, 100);
                }
            });

            // Tab Navigation Button Click Handlers
            jQuery('.next-tab-btn').on('click', function() {
                const $activePane = jQuery('.tab-content .tab-pane.active');
                let isValid = true;

                if ($activePane.length) {
                    const inputs = $activePane.find('input, select, textarea');
                    inputs.each(function() {
                        if (!this.checkValidity()) {
                            jQuery(this).addClass('is-invalid');
                            isValid = false;
                        } else {
                            jQuery(this).removeClass('is-invalid');
                        }
                    });
                }

                if (!isValid) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Form Belum Lengkap',
                        text: 'Harap isi semua kolom wajib sebelum berpindah tab!',
                        confirmButtonColor: '#2563eb'
                    });
                    return;
                }

                const targetTabId = jQuery(this).data('next');
                const $targetTabTrigger = jQuery('#' + targetTabId);
                if ($targetTabTrigger.length) {
                    const tab = new bootstrap.Tab($targetTabTrigger[0]);
                    tab.show();
                    setTimeout(() => {
                        jQuery('html, body').animate({
                            scrollTop: jQuery('.card').offset().top - 20
                        }, 300);
                    }, 150);
                }
            });

            jQuery('.prev-tab-btn').on('click', function() {
                const targetTabId = jQuery(this).data('prev');
                const $targetTabTrigger = jQuery('#' + targetTabId);
                if ($targetTabTrigger.length) {
                    const tab = new bootstrap.Tab($targetTabTrigger[0]);
                    tab.show();
                    jQuery('html, body').animate({
                        scrollTop: jQuery('.card').offset().top - 20
                    }, 300);
                }
            });

            // Tab header click transition validation handler
            jQuery('#jadwalTab button[data-bs-toggle="tab"]').on('show.bs.tab', function(e) {
                const $tabs = jQuery('#jadwalTab button[data-bs-toggle="tab"]');
                const currentIndex = $tabs.index(e.relatedTarget);
                const targetIndex = $tabs.index(e.target);

                if (targetIndex > currentIndex) {
                    const $activePane = jQuery('.tab-content .tab-pane.active');
                    if ($activePane.length) {
                        const inputs = $activePane.find('input, select, textarea');
                        let isValid = true;

                        inputs.each(function() {
                            if (!this.checkValidity()) {
                                jQuery(this).addClass('is-invalid');
                                isValid = false;
                            } else {
                                jQuery(this).removeClass('is-invalid');
                            }
                        });

                        if (!isValid) {
                            e.preventDefault();
                            Swal.fire({
                                icon: 'warning',
                                title: 'Form Belum Lengkap',
                                text: 'Harap isi semua kolom wajib sebelum berpindah tab!',
                                confirmButtonColor: '#2563eb'
                            });
                        }
                    }
                }
            });

            // Clear invalid styling on input edit
            jQuery(document).on('input change', 'input, select, textarea', function() {
                if (this.checkValidity()) {
                    jQuery(this).removeClass('is-invalid');
                }
            });
            // Click anywhere on an examiner row to select its radio button
            jQuery(document).on('click', '.dosen-radio-wrapper tbody tr', function(e) {
                if (jQuery(e.target).is('input')) {
                    return;
                }
                const $radio = jQuery(this).find('input[type="radio"]');
                if ($radio.length && !$radio.prop('disabled')) {
                    $radio.prop('checked', true);
                    // Dispatch native change event so capturing phase listener catches it
                    const changeEvent = document.createEvent('HTMLEvents');
                    changeEvent.initEvent('change', true, true);
                    $radio[0].dispatchEvent(changeEvent);
                }
            });

            // 1. CAPTURING PHASE EVENT LISTENER NATIVE JS (Prevents event.stopPropagation() blocking from libraries)
            document.addEventListener('change', function(event) {
                const target = event.target;
                if (!target) return;

                // --- SELECT VALIDATIONS ---
                if (target.tagName === 'SELECT') {
                    const name = target.getAttribute('name');
                    if (!name) return;

                    // A. Ruangan Duplicate Validation
                    if (name.indexOf('[id_ruangan]') > -1) {
                        const currentValue = target.value;
                        if (!currentValue) return;

                        let isDuplicate = false;
                        const allSelects = document.querySelectorAll('.station-row-card select');
                        allSelects.forEach(select => {
                            const otherName = select.getAttribute('name');
                            if (select !== target && otherName && otherName.indexOf('[id_ruangan]') > -1) {
                                if (select.value === currentValue) {
                                    isDuplicate = true;
                                }
                            }
                        });

                        if (isDuplicate) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Ruangan Duplikat',
                                text: 'Ruangan ini sudah dipilih di station lain untuk sesi ini!',
                                confirmButtonColor: '#2563eb'
                            });
                            target.value = '';
                            if (window.jQuery && jQuery(target).data('selectpicker')) {
                                jQuery(target).selectpicker('refresh');
                            }
                        }
                    }

                    // B. Soal Duplicate Validation
                    if (name.indexOf('[id_soal]') > -1) {
                        const currentValue = target.value;
                        if (!currentValue) return;

                        let isDuplicate = false;
                        const allSelects = document.querySelectorAll('.station-row-card select');
                        allSelects.forEach(select => {
                            const otherName = select.getAttribute('name');
                            if (select !== target && otherName && otherName.indexOf('[id_soal]') > -1) {
                                if (select.value === currentValue) {
                                    isDuplicate = true;
                                }
                            }
                        });

                        if (isDuplicate) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Soal Duplikat',
                                text: 'Soal ujian ini sudah dipilih di station lain untuk sesi ini!',
                                confirmButtonColor: '#2563eb'
                            });
                            target.value = '';
                            if (window.jQuery && jQuery(target).data('selectpicker')) {
                                jQuery(target).selectpicker('refresh');
                            }
                        }
                    }

                    // C. Jenis Station Change Handler (istirahat)
                    if (name.indexOf('[jenis_station]') > -1) {
                        const cardBody = target.closest('.card-body');
                        const val = target.value;

                        const dosenSection = cardBody.querySelector('.dosen-radio-wrapper');
                        const soalSelect = cardBody.querySelector('select[name$="[id_soal]"]');
                        const jenisPengujiSelect = cardBody.querySelector('select.select-jenis-penguji');

                        const soalContainer = soalSelect ? soalSelect.closest('.vertical-radius') : null;
                        const dosenContainer = dosenSection ? dosenSection.closest('.vertical-radius') : null;

                        if (val === 'istirahat') {
                            cardBody.querySelectorAll('.dosen-radio-wrapper input[type="radio"]').forEach(radio => {
                                radio.disabled = true;
                                radio.required = false;
                                radio.checked = false;
                            });
                            if (jenisPengujiSelect) {
                                jenisPengujiSelect.disabled = true;
                                jenisPengujiSelect.required = false;
                            }
                            if (soalSelect) {
                                soalSelect.value = '';
                                soalSelect.disabled = true;
                                soalSelect.required = false;
                                if (window.jQuery && jQuery(soalSelect).data('selectpicker')) {
                                    jQuery(soalSelect).selectpicker('refresh');
                                }
                            }
                            if (soalContainer) soalContainer.classList.add('d-none');
                            if (dosenContainer) dosenContainer.classList.add('d-none');
                        } else {
                            if (jenisPengujiSelect) {
                                jenisPengujiSelect.disabled = false;
                                jenisPengujiSelect.required = true;
                            }
                            if (soalSelect) {
                                soalSelect.disabled = false;
                                soalSelect.required = true;
                                if (window.jQuery && jQuery(soalSelect).data('selectpicker')) {
                                    jQuery(soalSelect).selectpicker('refresh');
                                }
                            }
                            if (soalContainer) soalContainer.classList.remove('d-none');
                            if (dosenContainer) dosenContainer.classList.remove('d-none');

                            if (jenisPengujiSelect) {
                                const changeEvent = document.createEvent('HTMLEvents');
                                changeEvent.initEvent('change', true, true);
                                jenisPengujiSelect.dispatchEvent(changeEvent);
                            }
                        }
                    }

                    // D. Jenis Penguji Change Handler
                    if (target.classList.contains('select-jenis-penguji')) {
                        const cardBody = target.closest('.card-body');
                        const val = target.value;

                        const internalWrap = cardBody.querySelector('.dosen-radio-internal');
                        const externalWrap = cardBody.querySelector('.dosen-radio-eksternal');
                        const jenisStationSelect = cardBody.querySelector('select[name$="[jenis_station]"]');

                        if (jenisStationSelect && jenisStationSelect.value === 'istirahat') {
                            return;
                        }

                        if (val === 'internal') {
                            if (internalWrap) {
                                internalWrap.classList.remove('d-none');
                                internalWrap.querySelectorAll('input[type="radio"]').forEach(radio => {
                                    radio.disabled = false;
                                    radio.required = true;
                                });
                            }
                            if (externalWrap) {
                                externalWrap.classList.add('d-none');
                                externalWrap.querySelectorAll('input[type="radio"]').forEach(radio => {
                                    radio.disabled = true;
                                    radio.required = false;
                                    radio.checked = false;
                                });
                            }
                        } else {
                            if (externalWrap) {
                                externalWrap.classList.remove('d-none');
                                externalWrap.querySelectorAll('input[type="radio"]').forEach(radio => {
                                    radio.disabled = false;
                                    radio.required = true;
                                });
                            }
                            if (internalWrap) {
                                internalWrap.classList.add('d-none');
                                internalWrap.querySelectorAll('input[type="radio"]').forEach(radio => {
                                    radio.disabled = true;
                                    radio.required = false;
                                    radio.checked = false;
                                });
                            }
                        }
                    }
                }

                // --- RADIO VALIDATIONS ---
                if (target.tagName === 'INPUT' && target.type === 'radio') {
                    const name = target.getAttribute('name');
                    if (name && (target.classList.contains('radio-dosen-internal') || target.classList.contains('radio-dosen-eksternal'))) {
                        if (!target.checked) return;

                        const currentValue = target.value;
                        const isInternal = target.classList.contains('radio-dosen-internal');
                        const radioClass = isInternal ? 'radio-dosen-internal' : 'radio-dosen-eksternal';
                        const typeName = isInternal ? 'Dosen penguji internal' : 'Penguji eksternal';

                        let isDuplicate = false;
                        const checkedRadios = document.querySelectorAll('input[type="radio"].' + radioClass + ':checked');
                        checkedRadios.forEach(radio => {
                            if (radio !== target && radio.value === currentValue) {
                                isDuplicate = true;
                            }
                        });

                        if (isDuplicate) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Penguji Duplikat',
                                text: typeName + ' ini sudah ditugaskan di station lain untuk sesi ini!',
                                confirmButtonColor: '#2563eb'
                            });
                            target.checked = false;
                        }
                    }
                }
            }, true); // useCapture = true (Capturing phase!)

            // Auto reload page when period selection changes
            jQuery('#id_periode').on('change', function() {
                const val = jQuery(this).val();
                if (val) {
                    window.location.href = "{{ route('jadwal.create') }}?id_periode=" + val;
                }
            });

            // Initial trigger
            document.querySelectorAll('.station-row-card select[name$="[jenis_station]"]').forEach(select => {
                const event = document.createEvent('HTMLEvents');
                event.initEvent('change', true, true);
                select.dispatchEvent(event);
            });
            syncRotationTable();
        });
    </script>
@endsection
