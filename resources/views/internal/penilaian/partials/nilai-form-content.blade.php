{{-- Shared identitas + rubrik-form + riwayat markup for a single jadwal's penilaian.
     Included by penilaian/form.blade.php (grading workflow) and nilai/detail.blade.php (rekap view).
     Expects: $jadwal, $backUrl, optional $panelKey, optional $sourceMode, optional $viewOnly, optional $storeUrl. --}}
<div class="row mb-3">
    <div class="col-12">
        <a href="{{ $backUrl }}" class="btn btn-light btn-sm px-3 text-black"
            style="border: 1px solid #cbd5e1; font-weight: 600;">
            <i class="fa fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

@if (session('error'))
    <div class="alert alert-danger py-2" style="font-size: 0.85rem;">
        <i class="fa fa-exclamation-circle me-1"></i> {{ session('error') }}
    </div>
@endif

@php
    $mhs = $jadwal->pendaftaran->mahasiswa ?? null;
    $existingNilai = $jadwal->presensi->nilai ?? null;
    $existingRubrikMap = $existingNilai ? $existingNilai->rubrik->keyBy('id_detail_kompetensi') : collect();
    $globalRatingLabels = [0 => 'tidak_lulus', 1 => 'borderline', 2 => 'lulus', 3 => 'superior'];
    $globalRatingText = [0 => 'Tidak Lulus', 1 => 'Borderline', 2 => 'Lulus', 3 => 'Superior'];
    $existingGlobalRating = $existingNilai ? ($globalRatingLabels[$existingNilai->global_rating] ?? null) : null;
    $isLocked = $existingNilai ? $existingNilai->isLocked() : false;
    $viewOnly = $viewOnly ?? false;
    $isReadOnly = $viewOnly || $isLocked;
    $storeUrl = $storeUrl ?? null;
@endphp

<div class="row">
    <div class="col-12">
        <!-- Card 1: Identitas Mahasiswa -->
        <div class="card shadow-sm border-0 mb-4 penilaian-card">
            <div class="card-header">
                <h4 class="card-title text-black fw-bold">Identitas Mahasiswa</h4>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-6 d-flex align-items-center mb-3 mb-md-0" style="gap: 16px;">
                        <img src="{{ $mhs && $mhs->foto ? asset('storage/' . $mhs->foto) : asset('assets3/images/no-img-avatar.png') }}"
                            class="rounded" style="width: 110px; height: 130px; object-fit: cover; flex-shrink: 0;"
                            alt="Foto Mahasiswa">
                        <div>
                            <div class="text-black font-weight-bold" style="font-size: 16px;">
                                {{ $mhs->nama_mahasiswa ?? '-' }}
                            </div>
                            <div class="text-muted" style="font-size: 12px;">NIM</div>
                            <div class="text-black font-weight-bold mb-1" style="font-size: 13px;">
                                {{ $mhs->nim ?? '-' }}</div>
                            <div class="text-muted" style="font-size: 12px;">Program Studi</div>
                            <div class="text-black font-weight-bold mb-1" style="font-size: 13px;">
                                {{ $mhs->programStudi->nama_program_studi ?? '-' }}</div>
                            <div class="text-muted" style="font-size: 12px;">Jenjang</div>
                            <div class="text-black font-weight-bold" style="font-size: 13px;">
                                {{ $mhs->programStudi->jenjang ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-3" style="gap: 12px;">
                            <div class="d-flex align-items-center justify-content-center rounded-circle"
                                style="width: 36px; height: 36px; background-color: #dbeafe; flex-shrink: 0;">
                                <i class="fa fa-phone" style="color: #1d4ed8; font-size: 14px;"></i>
                            </div>
                            <div>
                                <div class="text-muted" style="font-size: 12px;">No. HP</div>
                                <div class="text-black font-weight-bold" style="font-size: 13px;">
                                    {{ $mhs->no_hp ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center" style="gap: 12px;">
                            <div class="d-flex align-items-center justify-content-center rounded-circle"
                                style="width: 36px; height: 36px; background-color: #ede9fe; flex-shrink: 0;">
                                <i class="fa fa-envelope" style="color: #7c3aed; font-size: 14px;"></i>
                            </div>
                            <div>
                                <div class="text-muted" style="font-size: 12px;">Email</div>
                                <div class="text-black font-weight-bold" style="font-size: 13px;">
                                    {{ $mhs->email ?? '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Form Penilaian (Rubrik + Global Performance) -->
        <div class="card shadow-sm border-0 penilaian-card">
            <div class="card-header">
                <h4 class="card-title text-black fw-bold">Form Penilaian</h4>
            </div>
            <div class="card-body">
                @if ($isLocked && !$viewOnly)
                    <div class="alert alert-warning d-flex align-items-center mb-4" style="font-size: 13px;">
                        <i class="fa fa-lock me-2"></i>
                        Penilaian ini sudah dikunci dan tidak dapat diedit. Minta admin membuka penilaian
                        terlebih dahulu jika perlu diubah.
                    </div>
                @endif
                @if ($viewOnly)
                    <div class="alert alert-info d-flex align-items-center mb-4" style="font-size: 13px;">
                        <i class="fa fa-eye me-2"></i>
                        Anda sedang melihat hasil penilaian (mode hanya-baca). Data tidak dapat diubah.
                    </div>
                @endif
                <form method="POST"
                    action="{{ $storeUrl ?? (route('penilaian.nilai.store', $jadwal->id_jadwal) . (($panelKey ?? null) ? '?panel=' . $panelKey . '&from=' . ($sourceMode ?? 'show') : '?from=' . ($sourceMode ?? 'show'))) }}">
                    @csrf
                <!-- I. Rubrik Penilaian -->
                <div class="mb-4">
                    <div class="p-3 text-center position-relative" style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                        <button type="button" class="btn btn-outline-primary btn-sm position-absolute"
                            style="top: 12px; right: 12px; border-radius: 8px; font-weight: 600;"
                            data-bs-toggle="offcanvas" data-bs-target="#soalDetailOffcanvas"
                            aria-controls="soalDetailOffcanvas">
                            <i class="fa fa-file-alt me-1"></i>Lihat Detail Soal
                        </button>
                        <h5 class="text-black font-weight-bold mb-1 text-uppercase" style="font-size: 15px; letter-spacing: 0.5px;">
                            Penilaian OSCE {{ $jadwal->pendaftaran->periode->programStudi->nama_program_studi ?? '-' }}
                        </h5>
                        <p class="text-black font-weight-bold mb-0 text-uppercase" style="font-size: 13px;">
                            Station {{ $jadwal->nomor_station }} : {{ $jadwal->soal->judul_tema ?? '-' }}
                        </p>
                    </div>
                    <div class="px-3 pt-3 pb-2 d-flex align-items-center" style="gap: 8px;">
                        <i class="fa fa-grip text-muted" style="font-size: 12px;"></i>
                        <span class="text-black font-weight-bold" style="font-size: 13px;">Rubrik</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0 rubrik-table" style="font-size: 12px;">
                            <thead class="bg-light text-center">
                                <tr>
                                    <th rowspan="2" class="align-middle" style="min-width: 200px;">KOMPETENSI
                                    </th>
                                    <th colspan="4">SKOR (S)</th>
                                    <th rowspan="2" class="align-middle" style="width: 70px;">BOBOT (B)</th>
                                    <th rowspan="2" class="align-middle" style="width: 90px;">NILAI (S X B)
                                    </th>
                                </tr>
                                <tr>
                                    <th style="width: 130px;">0</th>
                                    <th style="width: 130px;">1</th>
                                    <th style="width: 130px;">2</th>
                                    <th style="width: 130px;">3</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($jadwal->soal->detailKompetensi ?? [] as $dk)
                                    <tr>
                                        <td class="font-weight-bold align-middle"
                                            style="white-space: normal; word-break: break-word;">
                                            {{ $loop->iteration }}. {{ $dk->kompetensi->nama_kompetensi ?? '-' }}
                                        </td>
                                        @php
                                            $existingRubrik = $existingRubrikMap->get($dk->id_detail_kompetensi);
                                        @endphp
                                        @foreach ([0, 1, 2, 3] as $skorVal)
                                            <td class="skor-cell {{ $existingRubrik && (int) $existingRubrik->skor === $skorVal ? 'selected' : '' }}"
                                                data-row="{{ $dk->id_detail_kompetensi }}"
                                                style="cursor: {{ $isReadOnly ? 'not-allowed' : 'pointer' }};">
                                                <div class="text-center mb-2">
                                                    <input type="radio" class="skor-radio"
                                                        name="skor[{{ $dk->id_detail_kompetensi }}]"
                                                        value="{{ $skorVal }}"
                                                        data-bobot="{{ $dk->bobot }}"
                                                        data-row="{{ $dk->id_detail_kompetensi }}"
                                                        {{ $existingRubrik && (int) $existingRubrik->skor === $skorVal ? 'checked' : '' }}
                                                        {{ $isReadOnly ? 'disabled' : '' }}
                                                        style="width: 16px; height: 16px; cursor: {{ $isReadOnly ? 'not-allowed' : 'pointer' }};">
                                                </div>
                                                <div style="white-space: pre-line;">{{ $dk->{'skor_' . $skorVal} }}</div>
                                            </td>
                                        @endforeach
                                        <td class="text-center align-middle font-weight-bold">
                                            {{ $dk->bobot }}</td>
                                        <td class="text-center align-middle font-weight-bold nilai-col"
                                            data-row="{{ $dk->id_detail_kompetensi }}">
                                            {{ $existingRubrik->nilai_kompetensi ?? 0 }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">Belum ada rubrik
                                            kompetensi untuk soal ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if (($jadwal->soal->detailKompetensi ?? collect())->isNotEmpty())
                                <tfoot>
                                    <tr>
                                        <th colspan="6" class="text-end">Total Nilai</th>
                                        <th class="text-center" id="totalNilai">
                                            {{ $existingNilai->actual_mark ?? 0 }}</th>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>

                <!-- II. Global Performance -->
                <div class="mb-2">
                    <h5 class="text-black font-weight-bold mb-1" style="font-size: 14px;">II. Global
                        Performance</h5>
                    <p class="text-muted mb-3" style="font-size: 12px;">Berikan tanda (&#10003;) pada kolom yang
                        disediakan sesuai penilaian Anda secara umum terhadap kemampuan peserta ujian.</p>

                    <div class="d-flex flex-wrap global-performance-group mb-4"
                        style="border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden;">
                        @foreach (['tidak_lulus' => 'Tidak Lulus', 'borderline' => 'Borderline', 'lulus' => 'Lulus', 'superior' => 'Superior'] as $val => $label)
                            <label class="global-performance-option d-flex align-items-center justify-content-center flex-fill {{ $existingGlobalRating === $val ? 'active' : '' }}"
                                style="gap: 8px; padding: 14px 10px; cursor: {{ $isReadOnly ? 'not-allowed' : 'pointer' }}; border-right: 1px solid #e2e8f0; margin-bottom: 0;">
                                <input type="radio" name="global_rating" value="{{ $val }}"
                                    class="global-performance-radio" style="width: 16px; height: 16px;"
                                    {{ $existingGlobalRating === $val ? 'checked' : '' }}
                                    {{ $isReadOnly ? 'disabled' : '' }}>
                                <span class="font-weight-bold text-black" style="font-size: 13px;">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <label class="form-label font-weight-bold text-black" style="font-size: 13px;">
                                <i class="fa fa-file-lines me-1"></i> Catatan Umum (Opsional)
                            </label>
                            <textarea name="catatan" id="catatanUmum" class="form-control" rows="3" maxlength="500"
                                placeholder="Tuliskan catatan umum mengenai performa mahasiswa..."
                                {{ $isReadOnly ? 'disabled' : '' }}>{{ $existingNilai->catatan ?? '' }}</textarea>
                            <div class="text-muted text-end mt-1" style="font-size: 11px;">
                                <span id="catatanCount">{{ strlen($existingNilai->catatan ?? '') }}</span> / 500
                                karakter
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end" style="gap: 8px;">
                    <a href="{{ $backUrl }}" class="btn btn-light btn-sm px-4 text-black"
                        style="border: 1px solid #cbd5e1; font-weight: 600;">
                        Batal
                    </a>
                    @unless ($isReadOnly)
                        <button type="submit" class="btn btn-primary btn-sm px-4"
                            style="background-color: #0b57d0; border-color: #0b57d0; font-weight: 600;">
                            <i class="fa fa-save me-2"></i>Simpan
                        </button>
                    @endunless
                </div>
                </form>
            </div>
        </div>

        @if ($existingNilai && $existingNilai->history->isNotEmpty())
            <!-- Card 3: Riwayat Penilaian -->
            <div class="card shadow-sm border-0 mt-4 penilaian-card">
                <div class="card-header">
                    <h4 class="card-title text-black fw-bold">Riwayat Penilaian</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table text-black mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th style="font-size: 13px; color: #475569; background-color: #f8fafc;">
                                        Waktu Diubah</th>
                                    <th style="font-size: 13px; color: #475569; background-color: #f8fafc;">
                                        Diubah Oleh</th>
                                    <th style="font-size: 13px; color: #475569; background-color: #f8fafc;">
                                        Total Nilai</th>
                                    <th style="font-size: 13px; color: #475569; background-color: #f8fafc;">
                                        Global Rating</th>
                                    <th style="font-size: 13px; color: #475569; background-color: #f8fafc;">
                                        Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($existingNilai->history as $h)
                                    <tr>
                                        <td class="align-middle">
                                            {{ $h->archived_at->translatedFormat('d M Y, H:i') }}</td>
                                        <td class="align-middle">{{ $h->changedBy->name ?? '-' }}</td>
                                        <td class="align-middle font-weight-bold">{{ $h->actual_mark }}</td>
                                        <td class="align-middle">
                                            {{ $globalRatingText[$h->global_rating] ?? '-' }}</td>
                                        <td class="align-middle">{{ $h->catatan ?: '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Off-canvas: Detail Soal (same data as soal/show.blade.php, minus the rubrik table) -->
@php $soal = $jadwal->soal; @endphp
<div class="offcanvas offcanvas-end" tabindex="-1" id="soalDetailOffcanvas" aria-labelledby="soalDetailOffcanvasLabel"
    style="width: 640px;">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title fw-bold text-black" id="soalDetailOffcanvasLabel">Detail Soal Ujian</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        @if ($soal)
            <table class="soal-doc-table" style="width: 100%; border-collapse: collapse; font-size: 13px; color: #1e293b;">
                <tbody>
                    <tr>
                        <td style="width: 28px; text-align: center; font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">1</td>
                        <td style="width: 170px; font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">Nomor station</td>
                        <td style="border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">{{ $jadwal->nomor_station }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">2</td>
                        <td style="font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">Judul station</td>
                        <td style="border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">{{ $soal->judul_tema }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">3</td>
                        <td style="font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">Waktu yang dibutuhkan</td>
                        <td style="border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">{{ $soal->waktu_tema }} menit</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">4</td>
                        <td style="font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">Tujuan station</td>
                        <td style="border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">{{ $soal->tujuan_tema }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">5</td>
                        <td style="font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">Kompetensi</td>
                        <td style="border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">
                            @if (($soal->detailKompetensi ?? collect())->isEmpty())
                                -
                            @else
                                <ol style="list-style-type: decimal; padding-left: 20px; margin-bottom: 0;">
                                    @foreach ($soal->detailKompetensi as $dk)
                                        <li>{{ $dk->kompetensi->nama_kompetensi ?? '-' }}</li>
                                    @endforeach
                                </ol>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">6</td>
                        <td style="font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">Kategori</td>
                        <td style="border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">{{ $soal->kategoriTema->nama_kategori_tema ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">7</td>
                        <td style="font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">Instruksi untuk peserta ujian</td>
                        <td style="border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">
                            <span style="font-weight: 700; text-decoration: underline; text-transform: uppercase; display: block; margin-bottom: 6px;">Skenario Klinik:</span>
                            <div style="white-space: pre-line; line-height: 1.6; margin-bottom: 10px;">{{ $soal->skenario_klinik }}</div>
                            <span style="font-weight: 700; text-decoration: underline; text-transform: uppercase; display: block; margin-bottom: 6px;">Tugas:</span>
                            <div style="white-space: pre-line; line-height: 1.6; margin-bottom: 0;">{{ $soal->tugas }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">8</td>
                        <td style="font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">Instruksi untuk penguji</td>
                        <td style="border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">
                            <span style="font-weight: 700; text-decoration: underline; text-transform: uppercase; display: block; margin-bottom: 6px;">Skenario Klinik:</span>
                            <div style="white-space: pre-line; line-height: 1.6; margin-bottom: 10px;">{{ $soal->skenario_klinik }}</div>
                            <span style="font-weight: 700; text-decoration: underline; text-transform: uppercase; display: block; margin-bottom: 6px;">Tugas:</span>
                            <div style="white-space: pre-line; line-height: 1.6; margin-bottom: 10px;">{{ $soal->tugas }}</div>
                            <span style="font-weight: 700; text-decoration: underline; text-transform: uppercase; display: block; margin-bottom: 6px;">Instruksi Penguji:</span>
                            <div style="white-space: pre-line; line-height: 1.6; margin-bottom: 0;">{{ $soal->instruksi_penguji }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">9</td>
                        <td style="font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">Instruksi untuk klien standar</td>
                        <td style="border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">
                            @if ($soal->instruksi_klien_standar)
                                <div style="white-space: pre-line; line-height: 1.6; margin-bottom: 0;">{{ $soal->instruksi_klien_standar }}</div>
                            @else
                                Tidak ada KS
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">10</td>
                        <td style="font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">Setting station</td>
                        <td style="border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">
                            <div style="white-space: pre-line; line-height: 1.6; margin-bottom: 8px;">{{ $soal->setting_station }}</div>
                            @if ($soal->gambar_setting_station)
                                <img src="{{ asset('storage/' . $soal->gambar_setting_station) }}" alt="Setting Station"
                                    style="max-width: 100%; border: 1px solid #cbd5e1; border-radius: 6px;">
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">11</td>
                        <td style="font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">Peralatan yang dibutuhkan</td>
                        <td style="border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">
                            @if (($soal->alat ?? collect())->isEmpty())
                                Tidak memerlukan peralatan khusus.
                            @else
                                @foreach ($soal->alat as $a)
                                    <div style="display: flex; align-items: baseline; flex-wrap: wrap; gap: 6px; margin-bottom: 4px;">
                                        <span>-</span>
                                        <span style="flex: 0 0 180px;">{{ $a->nama_alat }}</span>
                                        <span style="flex: 1 1 150px;">: {{ $a->pivot->jumlah }} buah</span>
                                    </div>
                                @endforeach
                            @endif

                            <span style="font-weight: 700; text-decoration: underline; text-transform: uppercase; display: block; margin-top: 10px; margin-bottom: 6px;">Laboran:</span>
                            <div style="margin-bottom: 8px;">{{ $soal->status_laboran === 'ada' ? 'Ada' : 'Tidak ada' }}</div>

                            @if ($soal->status_laboran === 'ada' && $soal->tugas_laboran)
                                <span style="font-weight: 700; text-decoration: underline; text-transform: uppercase; display: block; margin-bottom: 6px;">Tugas Laboran:</span>
                                <div style="white-space: pre-line; line-height: 1.6; margin-bottom: 0;">{{ $soal->tugas_laboran }}</div>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">12</td>
                        <td style="font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">Penulis</td>
                        <td style="border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">{{ $soal->penulis ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">13</td>
                        <td style="font-weight: 700; border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">Referensi</td>
                        <td style="border: 1px solid #94a3b8; padding: 8px 12px; vertical-align: top;">{{ $soal->referensi ?: '-' }}</td>
                    </tr>
                </tbody>
            </table>
        @else
            <p class="text-muted mb-0">Data soal tidak ditemukan.</p>
        @endif
    </div>
</div>
