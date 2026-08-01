@extends('internal/layouts/template')
@section('page_title', 'TAMBAH SOAL UJIAN OSCE')@section('styles')
<link href="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
<style>
    /* Capsule-style Segmented Control Tabs */
    .custom-tab-premium {
        border: 1px solid #e2e8f0 !important;
        background-color: #ffffff;
        padding: 4px;
        border-radius: 50px;
        gap: 4px;
        display: flex;
        align-items: stretch;
        width: 100%;
        flex-wrap: nowrap;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .custom-tab-premium::-webkit-scrollbar {
        display: none;
    }

    .custom-tab-premium .nav-item {
        flex: 1;
        min-width: 150px;
    }

    .custom-tab-premium .nav-link {
        width: 100%;
        height: 100%;
        border: none !important;
        border-radius: 50px !important;
        color: #64748b;
        font-weight: 600;
        padding: 10px 18px;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        background: transparent !important;
        font-size: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        white-space: nowrap;
        text-align: center;
    }

    .custom-tab-premium .nav-link:hover {
        color: #1e293b;
        background-color: rgba(15, 23, 42, 0.03) !important;
    }

    .custom-tab-premium .nav-link.active {
        color: #ffffff !important;
        background-color: #2563eb !important;
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.2);
    }

    /* Custom Hover Pivot Cards */
    .pivot-card {
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 16px;
        transition: all 0.25s ease;
        background-color: #ffffff;
        position: relative;
    }

    .pivot-card:hover {
        border-color: #cbd5e1;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }

    .pivot-card.selected {
        border-color: #2563eb;
        background-color: #eff6ff;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.05);
    }

    .pivot-fields {
        margin-top: 14px;
        padding-top: 14px;
        border-top: 1px dashed #cbd5e1;
    }

    .required::after {
        content: " *";
        color: #ef4444;
        font-weight: bold;
    }

    /* Tab Content Smooth Transitions */
    .tab-pane {
        opacity: 0;
        transform: translateY(8px);
        transition: all 0.3s ease-out;
    }

    .tab-pane.show.active {
        opacity: 1;
        transform: translateY(0);
    }

    /* Force validation icons to show inside input-groups */
    .input-group .form-control.is-invalid,
    .input-group .form-select.is-invalid {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e") !important;
        background-repeat: no-repeat !important;
        background-position: right calc(0.375em + 0.1875rem) center !important;
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem) !important;
        padding-right: calc(1.5em + 0.75rem) !important;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h4 class="card-title">Tambah Soal Ujian OSCE</h4>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Alert Errors if any -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Perhatian!</strong> Terdapat beberapa kesalahan pengisian form. Silakan cek kembali
                            setiap tab.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('soal.store') }}" method="POST" enctype="multipart/form-data"
                        class="needs-validation" novalidate>
                        @csrf

                        <!-- Tab Navigasi -->
                        <ul class="nav nav-tabs custom-tab-premium mb-4" id="soalTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="informasi-tab" data-bs-toggle="tab"
                                    data-bs-target="#informasi" type="button" role="tab" aria-controls="informasi"
                                    aria-selected="true">
                                    Informasi & Penulis
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="skenario-tab" data-bs-toggle="tab"
                                    data-bs-target="#skenario" type="button" role="tab" aria-controls="skenario"
                                    aria-selected="false">
                                    Skenario & Tugas
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="station-tab" data-bs-toggle="tab" data-bs-target="#station"
                                    type="button" role="tab" aria-controls="station" aria-selected="false">
                                    Station & Laboran
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="kompetensi-tab" data-bs-toggle="tab"
                                    data-bs-target="#kompetensi-pane" type="button" role="tab"
                                    aria-controls="kompetensi-pane" aria-selected="false">
                                    Kompetensi
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="alat-tab" data-bs-toggle="tab" data-bs-target="#alat-pane"
                                    type="button" role="tab" aria-controls="alat-pane" aria-selected="false">
                                    Alat
                                </button>
                            </li>
                        </ul>

                        <!-- Tab Content Wrapper -->
                        <div class="tab-content" id="soalTabContent">

                            <!-- Tab 1: Informasi & Penulis -->
                            <div class="tab-pane fade show active" id="informasi" role="tabpanel"
                                aria-labelledby="informasi-tab">
                                <div class="row">
                                    <!-- Periode Ujian OSCE -->
                                    <div class="col-md-12 mb-3 vertical-radius">
                                        <label for="id_periode" class="text-label form-label required">Periode Ujian
                                            OSCE</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon">
                                                <i class="fa fa-calendar text-primary"></i>
                                            </span>
                                            <select name="id_periode" id="id_periode"
                                                class="form-control br-style @error('id_periode') is-invalid @enderror"
                                                required>
                                                <option value="" disabled selected>Pilih Periode</option>
                                                @foreach ($periode as $p)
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

                                    <!-- Judul Tema Soal -->
                                    <div class="col-md-12 mb-3 vertical-radius">
                                        <label for="judul_tema" class="text-label form-label required">Judul Tema</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon">
                                                <i class="fa fa-book text-primary"></i>
                                            </span>
                                            <input type="text" name="judul_tema" id="judul_tema"
                                                class="form-control br-style @error('judul_tema') is-invalid @enderror"
                                                value="{{ old('judul_tema') }}" required>
                                            @error('judul_tema')
                                                <div class="invalid-feedback d-block">
                                                    {{ $message }}
                                                </div>
                                            @else
                                                <div class="invalid-feedback">
                                                    Judul tema soal wajib diisi.
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Waktu Ujian -->
                                    <div class="col-md-12 mb-3 vertical-radius">
                                        <label for="waktu_tema" class="text-label form-label required">Waktu Ujian
                                            (Menit)</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon">
                                                <i class="fa fa-hourglass-half text-primary"></i>
                                            </span>
                                            <input type="number" name="waktu_tema" id="waktu_tema"
                                                class="form-control br-style @error('waktu_tema') is-invalid @enderror"
                                                value="{{ old('waktu_tema') }}" min="1" required>
                                            @error('waktu_tema')
                                                <div class="invalid-feedback d-block">
                                                    {{ $message }}
                                                </div>
                                            @else
                                                <div class="invalid-feedback">
                                                    Waktu ujian wajib diisi.
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Tujuan Tema / Kompetensi yang Diuji -->
                                    <div class="col-md-12 mb-3 vertical-radius">
                                        <label for="tujuan_tema" class="text-label form-label required">Tujuan Tema</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon"> <i
                                                    class="fa fa-tasks text-primary"></i> </span>
                                            <textarea name="tujuan_tema" id="tujuan_tema"
                                                class="form-control br-style @error('tujuan_tema') is-invalid @enderror" rows="3" required>{{ old('tujuan_tema') }}</textarea>
                                            @error('tujuan_tema')
                                                <div class="invalid-feedback d-block">
                                                    {{ $message }}
                                                </div>
                                            @else
                                                <div class="invalid-feedback">
                                                    Tujuan tema wajib diisi.
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Kategori Tema -->
                                    <div class="col-md-12 mb-3 vertical-radius">
                                        <label for="id_kategori_tema" class="text-label form-label required">Kategori Tema</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon">
                                                <i class="fa fa-tag text-primary"></i>
                                            </span>
                                            <select name="id_kategori_tema" id="id_kategori_tema"
                                                class="form-control br-style @error('id_kategori_tema') is-invalid @enderror" required>
                                                <option value="" disabled selected>Pilih Kategori Tema</option>
                                                @foreach ($kategoriTema as $kt)
                                                    <option value="{{ $kt->id_kategori_tema }}"
                                                        {{ old('id_kategori_tema') == $kt->id_kategori_tema ? 'selected' : '' }}>
                                                        {{ $kt->nama_kategori_tema }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('id_kategori_tema')
                                                <div class="invalid-feedback d-block">
                                                    {{ $message }}
                                                </div>
                                            @else
                                                <div class="invalid-feedback">
                                                    Kategori tema wajib dipilih.
                                                </div>
                                            @enderror
                                        </div>
                                    </div>


                                    <!-- Penulis Soal -->
                                    <div class="col-md-12 mb-3 vertical-radius">
                                        <label for="penulis" class="text-label form-label">Penulis Soal</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon">
                                                <i class="fa fa-user text-primary"></i>
                                            </span>
                                            <input type="text" name="penulis" id="penulis"
                                                class="form-control br-style @error('penulis') is-invalid @enderror"
                                                value="{{ old('penulis') }}">
                                        </div>
                                        @error('penulis')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Referensi Literatur -->
                                    <div class="col-md-12 mb-3 vertical-radius">
                                        <label for="referensi" class="text-label form-label">Referensi</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon">
                                                <i class="fa fa-bookmark text-primary"></i>
                                            </span>
                                            <textarea name="referensi" id="referensi" class="form-control br-style @error('referensi') is-invalid @enderror"
                                                rows="4">{{ old('referensi') }}</textarea>
                                        </div>
                                        @error('referensi')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mt-4 d-flex justify-content-end">
                                    <button type="button" class="btn btn-primary btn-sm px-4 next-tab-btn"
                                        data-next="skenario-tab"
                                        style="background-color: #0b57d0; border-color: #0b57d0; font-weight: 600;">
                                        Selanjutnya
                                    </button>
                                </div>
                            </div>

                            <!-- Tab 2: Skenario & Tugas -->
                            <div class="tab-pane fade" id="skenario" role="tabpanel"
                                aria-labelledby="skenario-tab">
                                <div class="row">
                                    <!-- Skenario Klinik -->
                                    <div class="col-md-12 mb-3 vertical-radius">
                                        <label for="skenario_klinik" class="text-label form-label required">Skenario Klinik</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon">
                                                <i class="fa fa-stethoscope text-primary"></i>
                                            </span>
                                            <textarea name="skenario_klinik" id="skenario_klinik"
                                                class="form-control br-style @error('skenario_klinik') is-invalid @enderror" rows="4" required>{{ old('skenario_klinik') }}</textarea>
                                            @error('skenario_klinik')
                                                <div class="invalid-feedback d-block">
                                                    {{ $message }}
                                                </div>
                                            @else
                                                <div class="invalid-feedback">
                                                    Skenario klinik wajib diisi.
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Tugas Peserta -->
                                    <div class="col-md-12 mb-3 vertical-radius">
                                        <label for="tugas" class="text-label form-label required">Tugas Peserta</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon">
                                                <i class="fa fa-tasks text-primary"></i>
                                            </span>
                                            <textarea name="tugas" id="tugas" class="form-control br-style @error('tugas') is-invalid @enderror"
                                                rows="3" required>{{ old('tugas') }}</textarea>
                                            @error('tugas')
                                                <div class="invalid-feedback d-block">
                                                    {{ $message }}
                                                </div>
                                            @else
                                                <div class="invalid-feedback">
                                                    Tugas peserta wajib diisi.
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Instruksi Penguji -->
                                    <div class="col-md-12 mb-3 vertical-radius">
                                        <label for="instruksi_penguji" class="text-label form-label required">Instruksi Penguji</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon">
                                                <i class="fa fa-graduation-cap text-primary"></i>
                                            </span>
                                            <textarea name="instruksi_penguji" id="instruksi_penguji"
                                                class="form-control br-style @error('instruksi_penguji') is-invalid @enderror" rows="4" required>{{ old('instruksi_penguji') }}</textarea>
                                            @error('instruksi_penguji')
                                                <div class="invalid-feedback d-block">
                                                    {{ $message }}
                                                </div>
                                            @else
                                                <div class="invalid-feedback">
                                                    Instruksi penguji wajib diisi.
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Instruksi Klien Standar -->
                                    <div class="col-md-12 mb-3 vertical-radius">
                                        <label for="instruksi_klien_standar" class="text-label form-label">Instruksi Klien Standar</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon">
                                                <i class="fa fa-user text-primary"></i>
                                            </span>
                                            <textarea name="instruksi_klien_standar" id="instruksi_klien_standar"
                                                class="form-control br-style @error('instruksi_klien_standar') is-invalid @enderror" rows="3">{{ old('instruksi_klien_standar') }}</textarea>
                                            @error('instruksi_klien_standar')
                                                <div class="invalid-feedback d-block">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-4 d-flex justify-content-end gap-2">
                                    <button type="button" class="btn btn-light btn-sm px-4 prev-tab-btn"
                                        data-prev="informasi-tab"
                                        style="border: 1px solid #cbd5e1; font-weight: 600;">
                                        <i class="fa fa-arrow-left me-2"></i>Kembali
                                    </button>
                                    <button type="button" class="btn btn-primary btn-sm px-4 next-tab-btn"
                                        data-next="station-tab"
                                        style="background-color: #0b57d0; border-color: #0b57d0; font-weight: 600;">
                                        Selanjutnya
                                    </button>
                                </div>
                            </div>

                            <!-- Tab 3: Station & Laboran -->
                            <div class="tab-pane fade" id="station" role="tabpanel" aria-labelledby="station-tab">
                                <div class="row">
                                    <!-- Setting Station -->
                                    <div class="col-md-12 mb-3 vertical-radius">
                                        <label for="setting_station" class="text-label form-label required">Setting Station</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon">
                                                <i class="fa fa-map-marker text-primary"></i>
                                            </span>
                                            <textarea name="setting_station" id="setting_station"
                                                class="form-control br-style @error('setting_station') is-invalid @enderror" rows="3" required>{{ old('setting_station') }}</textarea>
                                            @error('setting_station')
                                                <div class="invalid-feedback d-block">
                                                    {{ $message }}
                                                </div>
                                            @else
                                                <div class="invalid-feedback">
                                                    Setting ruangan station wajib diisi.
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Gambar Tata Letak Station -->
                                    <div class="col-md-12 mb-3 vertical-radius">
                                        <label for="gambar_setting_station" class="text-label form-label">Gambar Tata Letak Station</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon">
                                                <i class="fa fa-image text-primary"></i>
                                            </span>
                                            <input type="file" name="gambar_setting_station"
                                                id="gambar_setting_station"
                                                class="form-control br-style @error('gambar_setting_station') is-invalid @enderror"
                                                accept="image/*">
                                            @error('gambar_setting_station')
                                                <div class="invalid-feedback d-block">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div id="gambar_preview_wrapper" class="mt-2" style="display: none;">
                                            <img id="gambar_preview" src="#" alt="Preview" class="img-thumbnail" style="max-height: 200px; border-radius: 8px;">
                                        </div>
                                        <p class="text-muted fs-11 mt-1">Maksimal file 2MB, format gambar (JPG/PNG).</p>
                                    </div>

                                    <!-- Ketersediaan Laboran -->
                                    <div class="col-md-12 mb-3 vertical-radius">
                                        <label for="status_laboran" class="text-label form-label required">Ketersediaan Laboran</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon">
                                                <i class="fa fa-users text-primary"></i>
                                            </span>
                                            <select name="status_laboran" id="status_laboran"
                                                class="form-control br-style @error('status_laboran') is-invalid @enderror" required>
                                                <option value="tidak_ada"
                                                    {{ old('status_laboran') == 'tidak_ada' ? 'selected' : '' }}>Tidak Ada
                                                </option>
                                                <option value="ada"
                                                    {{ old('status_laboran') == 'ada' ? 'selected' : '' }}>Ada</option>
                                            </select>
                                            @error('status_laboran')
                                                <div class="invalid-feedback d-block">
                                                    {{ $message }}
                                                </div>
                                            @else
                                                <div class="invalid-feedback">
                                                    Ketersediaan laboran wajib dipilih.
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Tugas Laboran -->
                                    <div class="col-md-12 mb-3 vertical-radius">
                                        <label for="tugas_laboran" class="text-label form-label">Tugas Laboran</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon">
                                                <i class="fa fa-briefcase text-primary"></i>
                                            </span>
                                            <textarea name="tugas_laboran" id="tugas_laboran"
                                                class="form-control br-style @error('tugas_laboran') is-invalid @enderror" rows="3">{{ old('tugas_laboran') }}</textarea>
                                            @error('tugas_laboran')
                                                <div class="invalid-feedback d-block">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-4 d-flex justify-content-end gap-2">
                                    <button type="button" class="btn btn-light btn-sm px-4 prev-tab-btn"
                                        data-prev="skenario-tab" style="border: 1px solid #cbd5e1; font-weight: 600;">
                                        <i class="fa fa-arrow-left me-2"></i>Kembali
                                    </button>
                                    <button type="button" class="btn btn-primary btn-sm px-4 next-tab-btn"
                                        data-next="kompetensi-tab"
                                        style="background-color: #0b57d0; border-color: #0b57d0; font-weight: 600;">
                                        Selanjutnya
                                    </button>
                                </div>
                            </div>

                            <!-- Tab 4: Kompetensi -->
                            <div class="tab-pane fade" id="kompetensi-pane" role="tabpanel"
                                aria-labelledby="kompetensi-tab">
                                <!-- Alert Keterangan Total Skor -->
                                <div class="alert alert-warning d-flex align-items-center mb-3 py-2 px-3" style="border-radius: 8px; font-size: 13px; color: #856404; background-color: #fff3cd; border: 1px solid #ffeeba;">
                                    <i class="fa fa-info-circle me-2" style="font-size: 16px;"></i>
                                    <span>Total skor maksimal dihitung dari total bobot dikali skor tertinggi 3, dan tidak boleh lebih dari 30.</span>
                                </div>

                                <!-- Search & Counter Header -->
                                <div class="row mb-3 align-items-center">
                                    <div class="col-md-7 col-sm-12">
                                        <div class="input-group">
                                            <span class="input-group-text search_icon bg-white" style="border-right: none;">
                                                <i class="fa fa-search text-muted"></i>
                                            </span>
                                            <input type="text" id="search_kompetensi" class="form-control" placeholder="Cari kompetensi tema..." style="border-left: none; font-size: 13px;">
                                        </div>
                                    </div>
                                    <div class="col-md-5 col-sm-12 text-md-end mt-2 mt-md-0">
                                        <div class="d-inline-block px-3 py-2 fw-bold text-primary" style="background-color: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; font-size: 14px;" id="total-skor-badge">
                                            Total Skor Maksimal: <span id="total-skor-maksimal">0</span> / 30
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card mb-4" style="border: 1px solid #cbd5e1; border-radius: 12px; overflow: hidden;">
                                    <div style="max-height: 250px; overflow-y: auto;">
                                        <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                                            <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                                                <tr>
                                                    <th class="text-center" style="width: 80px;">Pilih</th>
                                                    <th>Nama Kompetensi</th>
                                                    <th style="width: 120px;">Bobot</th>
                                                    <th class="text-center" style="width: 120px;">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody id="kompetensi-table-body">
                                                @foreach ($kompetensi as $k)
                                                    <tr class="kompetensi-row">
                                                        <td class="text-center">
                                                            <input type="hidden"
                                                                name="kompetensi[{{ $k->id_kompetensi }}][checked]"
                                                                id="comp_val_{{ $k->id_kompetensi }}" value="0">
                                                            <div class="form-check d-inline-block">
                                                                <input class="form-check-input comp-checkbox-select" type="checkbox"
                                                                    id="comp_check_{{ $k->id_kompetensi }}"
                                                                    data-id="{{ $k->id_kompetensi }}"
                                                                    onchange="toggleKompetensiFields({{ $k->id_kompetensi }})">
                                                            </div>
                                                        </td>
                                                        <td class="fw-bold text-black kompetensi-name">{{ $k->nama_kompetensi }}</td>
                                                        <td>
                                                            <input type="number"
                                                                name="kompetensi[{{ $k->id_kompetensi }}][bobot]"
                                                                id="comp_bobot_{{ $k->id_kompetensi }}"
                                                                class="form-control form-control-sm comp-bobot-input"
                                                                data-id="{{ $k->id_kompetensi }}"
                                                                min="0"
                                                                value="0" disabled required>
                                                        </td>
                                                        <td class="text-center">
                                                            <button type="button"
                                                                id="comp_btn_atur_{{ $k->id_kompetensi }}"
                                                                class="btn btn-danger btn-xs text-white btn-atur-skor"
                                                                style="background-color: #ef4444; border-color: #ef4444; font-size: 11px; padding: 4px 8px; border-radius: 6px; display: none;"
                                                                onclick="scrollToRubrik({{ $k->id_kompetensi }})">
                                                                Atur Skor
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Skor Rubrik Cards Container (shows below table) -->
                                <div id="skor-rubrik-container" class="row">
                                    @foreach ($kompetensi as $k)
                                        <div class="col-md-12 mb-3" id="comp_fields_{{ $k->id_kompetensi }}" style="display: none;">
                                            <div class="card shadow-sm" style="border: 1.5px solid #2563eb; border-radius: 12px; background-color: #f8fafc;">
                                                <div class="card-header bg-primary text-white d-flex align-middle py-2 px-3 justify-content-between align-items-center" style="border-top-left-radius: 10px; border-top-right-radius: 10px;">
                                                    <span class="fw-bold fs-14"><i class="fa fa-pencil-square-o me-2"></i>Rubrik Penilaian: {{ $k->nama_kompetensi }}</span>
                                                    <span class="badge bg-white text-primary">Skor 0 - 3</span>
                                                </div>
                                                <div class="card-body p-3">
                                                    <div class="row">
                                                        <div class="col-md-12 mb-3">
                                                            <label class="form-label text-black fw-bold required">Skor 0</label>
                                                            <textarea name="kompetensi[{{ $k->id_kompetensi }}][skor_0]"
                                                                id="comp_skor0_{{ $k->id_kompetensi }}"
                                                                class="form-control" rows="6" disabled required>{{ old('kompetensi.' . $k->id_kompetensi . '.skor_0') }}</textarea>
                                                        </div>
                                                        <div class="col-md-12 mb-3">
                                                            <label class="form-label text-black fw-bold required">Skor 1</label>
                                                            <textarea name="kompetensi[{{ $k->id_kompetensi }}][skor_1]"
                                                                id="comp_skor1_{{ $k->id_kompetensi }}"
                                                                class="form-control" rows="6" disabled required>{{ old('kompetensi.' . $k->id_kompetensi . '.skor_1') }}</textarea>
                                                        </div>
                                                        <div class="col-md-12 mb-3">
                                                            <label class="form-label text-black fw-bold required">Skor 2</label>
                                                            <textarea name="kompetensi[{{ $k->id_kompetensi }}][skor_2]"
                                                                id="comp_skor2_{{ $k->id_kompetensi }}"
                                                                class="form-control" rows="6" disabled required>{{ old('kompetensi.' . $k->id_kompetensi . '.skor_2') }}</textarea>
                                                        </div>
                                                        <div class="col-md-12 mb-3">
                                                            <label class="form-label text-black fw-bold required">Skor 3</label>
                                                            <textarea name="kompetensi[{{ $k->id_kompetensi }}][skor_3]"
                                                                id="comp_skor3_{{ $k->id_kompetensi }}"
                                                                class="form-control" rows="6" disabled required>{{ old('kompetensi.' . $k->id_kompetensi . '.skor_3') }}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="mt-4 d-flex justify-content-end gap-2">
                                    <button type="button" class="btn btn-light btn-sm px-4 prev-tab-btn"
                                        data-prev="station-tab" style="border: 1px solid #cbd5e1; font-weight: 600;">
                                        <i class="fa fa-arrow-left me-2"></i>Kembali
                                    </button>
                                    <button type="button" class="btn btn-primary btn-sm px-4 next-tab-btn"
                                        data-next="alat-tab"
                                        style="background-color: #0b57d0; border-color: #0b57d0; font-weight: 600;">
                                        Selanjutnya
                                    </button>
                                </div>
                            </div>

                            <!-- Tab 5: Alat -->
                            <div class="tab-pane fade" id="alat-pane" role="tabpanel" aria-labelledby="alat-tab">
                                <div class="mb-3">
                                    <h5 class="text-black fw-bold">Pilih & Tentukan Jumlah Kebutuhan Alat</h5>
                                    <p class="text-muted fs-12">Centang peralatan/bahan habis pakai yang diperlukan untuk station ini, tentukan jumlahnya pada tabel di bawah.</p>
                                </div>

                                <!-- Search Header for Alat -->
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <div class="input-group">
                                            <span class="input-group-text search_icon bg-white" style="border-right: none;">
                                                <i class="fa fa-search text-muted"></i>
                                            </span>
                                            <input type="text" id="search_alat" class="form-control" placeholder="Cari nama alat ujian..." style="border-left: none; font-size: 13px;">
                                        </div>
                                    </div>
                                </div>

                                <div class="card mb-4" style="border: 1px solid #cbd5e1; border-radius: 12px; overflow: hidden;">
                                    <div style="max-height: 250px; overflow-y: auto;">
                                        <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                                            <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                                                <tr>
                                                    <th class="text-center" style="width: 80px;">Pilih</th>
                                                    <th>Nama Alat</th>
                                                    <th style="width: 150px;">Satuan</th>
                                                    <th style="width: 150px;">Jumlah</th>
                                                </tr>
                                            </thead>
                                            <tbody id="alat-table-body">
                                                @foreach ($alat as $a)
                                                    <tr class="alat-row">
                                                        <td class="text-center">
                                                            <input type="hidden" name="alat[{{ $a->id_alat }}][checked]"
                                                                id="alat_val_{{ $a->id_alat }}" value="0">
                                                            <div class="form-check d-inline-block">
                                                                <input class="form-check-input alat-checkbox-select" type="checkbox"
                                                                    id="alat_check_{{ $a->id_alat }}"
                                                                    data-id="{{ $a->id_alat }}"
                                                                    onchange="toggleAlatFields({{ $a->id_alat }})">
                                                            </div>
                                                        </td>
                                                        <td class="fw-bold text-black alat-name">{{ $a->nama_alat }}</td>
                                                        <td class="text-muted">{{ $a->satuan ?? 'Pcs' }}</td>
                                                        <td>
                                                            <input type="number"
                                                                name="alat[{{ $a->id_alat }}][jumlah]"
                                                                id="alat_jumlah_{{ $a->id_alat }}"
                                                                class="form-control form-control-sm tool-jumlah-input"
                                                                min="0"
                                                                value="0" disabled required>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="mt-4 d-flex justify-content-end gap-2">
                                    <button type="button" class="btn btn-light btn-sm px-4 prev-tab-btn"
                                        data-prev="kompetensi-tab"
                                        style="border: 1px solid #cbd5e1; font-weight: 600;">
                                        <i class="fa fa-arrow-left me-2"></i>Kembali
                                    </button>
                                    <button type="submit" class="btn btn-primary btn-sm px-4"
                                        style="background-color: #0b57d0; border-color: #0b57d0; font-weight: 600;">
                                        <i class="fa fa-save me-2"></i>Simpan Soal
                                    </button>
                                    <a href="{{ request('id_periode') ? route('soal.index', ['id_periode' => request('id_periode')]) : route('soal.index') }}" class="btn btn-danger light btn-sm px-4"
                                        style="font-weight: 600;">
                                        Batal
                                    </a>
                                </div>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.js') }}"></script>
<script>

    function calculateTotalScore(skipId, potentialVal) {
        let total = 0;
        jQuery('.comp-checkbox-select').each(function() {
            const id = jQuery(this).data('id');
            if (this.checked) {
                let bobot = 0;
                if (id === skipId && potentialVal !== undefined) {
                    bobot = potentialVal;
                } else {
                    bobot = parseInt(jQuery('#comp_bobot_' + id).val()) || 0;
                }
                total += bobot * 3;
            }
        });
        return total;
    }

    function updateTotalScoreBadge() {
        const total = calculateTotalScore();
        jQuery('#total-skor-maksimal').text(total);
        if (total > 30) {
            jQuery('#total-skor-badge').removeClass('text-primary').addClass('text-danger').css({'background-color': '#fef2f2', 'border-color': '#fecaca'});
        } else {
            jQuery('#total-skor-badge').removeClass('text-danger').addClass('text-primary').css({'background-color': '#eff6ff', 'border-color': '#bfdbfe'});
        }
    }

    function scrollToRubrik(id) {
        const $target = jQuery('#comp_fields_' + id);
        if ($target.length) {
            jQuery('html, body').animate({
                scrollTop: $target.offset().top - 100
            }, 300);
        }
    }

    function toggleKompetensiFields(id) {
        var checkbox = document.getElementById('comp_check_' + id);
        var valInput = document.getElementById('comp_val_' + id);
        var bobotInput = document.getElementById('comp_bobot_' + id);
        var fieldsContainer = document.getElementById('comp_fields_' + id);
        var aturBtn = document.getElementById('comp_btn_atur_' + id);
        
        var skor0 = document.getElementById('comp_skor0_' + id);
        var skor1 = document.getElementById('comp_skor1_' + id);
        var skor2 = document.getElementById('comp_skor2_' + id);
        var skor3 = document.getElementById('comp_skor3_' + id);

        if (checkbox.checked) {
            const potentialTotal = calculateTotalScore(id, parseInt(bobotInput.value) || 0);
            if (potentialTotal > 30) {
                checkbox.checked = false;
                Swal.fire({
                    icon: 'warning',
                    title: 'Batas Skor Terlampaui',
                    text: 'Total skor maksimal tidak boleh melebihi 30!',
                    confirmButtonColor: '#2563eb'
                });
                return;
            }

            valInput.value = '1';
            bobotInput.disabled = false;
            fieldsContainer.style.display = 'block';
            if (aturBtn) aturBtn.style.display = 'inline-block';
            
            skor0.disabled = false;
            skor1.disabled = false;
            skor2.disabled = false;
            skor3.disabled = false;
        } else {
            valInput.value = '0';
            bobotInput.disabled = true;
            fieldsContainer.style.display = 'none';
            if (aturBtn) aturBtn.style.display = 'none';
            
            skor0.disabled = true;
            skor1.disabled = true;
            skor2.disabled = true;
            skor3.disabled = true;
        }
        updateTotalScoreBadge();
    }

    function toggleAlatFields(id) {
        var checkbox = document.getElementById('alat_check_' + id);
        var valInput = document.getElementById('alat_val_' + id);
        var jumlahInput = document.getElementById('alat_jumlah_' + id);

        if (checkbox.checked) {
            valInput.value = '1';
            jumlahInput.disabled = false;
        } else {
            valInput.value = '0';
            jumlahInput.disabled = true;
        }
    }

    // Form validation
    (function() {
        'use strict'
        var forms = document.querySelectorAll('.needs-validation')
        Array.prototype.slice.call(forms)
            .forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
    })();

    // Tab Navigation & Validation Interceptor using jQuery
    jQuery(document).ready(function($) {
        $('.custom-tab-premium button[data-bs-toggle="tab"]').on('show.bs.tab', function(e) {
            const $tabs = $('.custom-tab-premium button[data-bs-toggle="tab"]');
            const currentIndex = $tabs.index(e.relatedTarget);
            const targetIndex = $tabs.index(e.target);
            
            // Only validate when moving FORWARD
            if (targetIndex > currentIndex) {
                const $activePane = $('.tab-content .tab-pane.active');
                if ($activePane.length) {
                    const inputs = $activePane.find('input, select, textarea');
                    let isValid = true;
                    
                    inputs.each(function() {
                        if (!this.checkValidity()) {
                            $(this).addClass('is-invalid');
                            isValid = false;
                        } else {
                            $(this).removeClass('is-invalid');
                        }
                    });

                    if (!isValid) {
                        e.preventDefault(); // Stop the tab transition
                        
                        Swal.fire({
                            icon: 'warning',
                            title: 'Form Belum Lengkap',
                            text: 'Harap isi semua kolom wajib (ditandai dengan bintang merah *) sebelum berpindah tab!',
                            confirmButtonColor: '#2563eb'
                        });
                    }
                }
            }
        });

        // Tab Navigation Button Click Handlers
        $('.next-tab-btn').on('click', function() {
            const targetTabId = $(this).data('next');
            const $targetTabTrigger = $('#' + targetTabId);
            if ($targetTabTrigger.length) {
                const tab = new bootstrap.Tab($targetTabTrigger[0]);
                tab.show();
                // Scroll up slightly to center the view if tab changes successfully
                setTimeout(() => {
                    if ($targetTabTrigger.hasClass('active')) {
                        $('html, body').animate({
                            scrollTop: $('.card').offset().top - 20
                        }, 300);
                    }
                }, 150);
            }
        });

        $('.prev-tab-btn').on('click', function() {
            const targetTabId = $(this).data('prev');
            const $targetTabTrigger = $('#' + targetTabId);
            if ($targetTabTrigger.length) {
                const tab = new bootstrap.Tab($targetTabTrigger[0]);
                tab.show();
                // Scroll up slightly to center the view
                $('html, body').animate({
                    scrollTop: $('.card').offset().top - 20
                }, 300);
            }
        });

        // Image Preview Handler
        $('#gambar_setting_station').on('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#gambar_preview').attr('src', e.target.result);
                    $('#gambar_preview_wrapper').show();
                }
                reader.readAsDataURL(file);
            } else {
                $('#gambar_preview_wrapper').hide();
            }
        });

        // Trigger toggle on load for checked competencies
        $('.comp-checkbox-select').each(function() {
            if (this.checked) {
                const id = $(this).data('id');
                toggleKompetensiFields(id);
                // Initialize old val store
                const $bobot = $('#comp_bobot_' + id);
                $bobot.data('prev', parseInt($bobot.val()) || 0);
            }
        });

        // Trigger toggle on load for checked equipment
        $('.alat-checkbox-select').each(function() {
            if (this.checked) {
                const id = $(this).data('id');
                toggleAlatFields(id);
            }
        });

        updateTotalScoreBadge();

        // Bobot change validation handler
        $(document).on('change keyup', '.comp-bobot-input', function() {
            const id = $(this).data('id');
            const newVal = parseInt($(this).val()) || 0;
            const oldVal = $(this).data('prev') || 0;
            
            const potentialTotal = calculateTotalScore(id, newVal);
            if (potentialTotal > 30) {
                $(this).val(oldVal);
                Swal.fire({
                    icon: 'warning',
                    title: 'Batas Skor Terlampaui',
                    text: 'Total skor maksimal tidak boleh melebihi 30! (Mencoba input bobot yang menghasilkan total skor: ' + potentialTotal + ')',
                    confirmButtonColor: '#2563eb'
                });
            } else {
                $(this).data('prev', newVal);
            }
            updateTotalScoreBadge();
        });

        // Search Kompetensi handler
        $('#search_kompetensi').on('keyup', function() {
            const query = $(this).val().toLowerCase();
            $('#kompetensi-table-body .kompetensi-row').each(function() {
                const name = $(this).find('.kompetensi-name').text().toLowerCase();
                if (name.includes(query)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        // Search Alat handler
        $('#search_alat').on('keyup', function() {
            const query = $(this).val().toLowerCase();
            $('#alat-table-body .alat-row').each(function() {
                const name = $(this).find('.alat-name').text().toLowerCase();
                if (name.includes(query)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        // Auto-clear initial zero on focus for numeric inputs to avoid prefixing (e.g. typing 4 changes 0 to 4 directly)
        $(document).on('focus', 'input[type="number"]', function() {
            if ($(this).val() === '0') {
                $(this).val('');
            }
        });

        $(document).on('blur', 'input[type="number"]', function() {
            if ($(this).val() === '') {
                $(this).val('0');
            }
        });

        // Clear dynamic validation borders on user input
        $('input, select, textarea').on('input change', function() {
            if (this.checkValidity()) {
                $(this).removeClass('is-invalid');
            }
        });
    });
</script>
@endsection
