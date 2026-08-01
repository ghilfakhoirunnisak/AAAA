@php $first = $group->first(); @endphp

<!-- CARD PER STATION + SESI -->
<div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
    <!-- Header Station dengan Accent Left Bar -->
    <div class="p-3.5 p-md-4 bg-white border-bottom border-light">
        <div class="d-flex align-items-center gap-3">
            <div class="icon-box-md bg-primary bg-opacity-10 text-primary rounded-3 flex-shrink-0 d-flex align-items-center justify-content-center"
                style="width: 44px; height: 44px;">
                <i class="bi bi-stethoscope fs-5"></i>
            </div>
            <div class="flex-grow-1">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge bg-primary px-2.5 py-1 rounded-2 font-monospace fs-7">STATION {{ $first->nomor_station }}</span>
                    @if ($first->soal?->kategoriTema)
                        <span class="text-muted small">•</span>
                        <span class="text-secondary small fw-medium">{{ $first->soal->kategoriTema->nama_kategori_tema }}</span>
                    @endif
                </div>
                <h6 class="fw-bold text-dark mb-0 lh-base">
                    {{ $first->soal->judul_tema ?? 'Belum ada soal ditentukan' }}
                </h6>
            </div>
        </div>

        <!-- Badges Informasi Chip (Grid Responsive) -->
        <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top border-light-subtle">
            <div class="badge-info-item bg-body-tertiary text-dark border-0 px-3 py-1.5 rounded-3 small d-inline-flex align-items-center gap-2">
                <i class="bi bi-calendar-event text-primary"></i>
                <span>{{ \Carbon\Carbon::parse($first->tanggal_ujian)->translatedFormat('d F Y') }}</span>
            </div>
            <div class="badge-info-item bg-primary bg-opacity-10 text-primary px-3 py-1.5 rounded-3 small d-inline-flex align-items-center gap-2">
                <i class="bi bi-clock-history"></i>
                <span class="fw-semibold">{{ $first->sesi->nama_sesi ?? '-' }}</span>
                @if ($first->sesi)
                    ({{ \Carbon\Carbon::parse($first->sesi->waktu_mulai)->format('H:i') }} -
                    {{ \Carbon\Carbon::parse($first->sesi->waktu_selesai)->format('H:i') }})
                @endif
            </div>
            <div class="badge-info-item bg-info bg-opacity-10 text-info-emphasis px-3 py-1.5 rounded-3 small d-inline-flex align-items-center gap-2">
                <i class="bi bi-geo-alt"></i>
                <span>{{ $first->ruangan->nama_ruangan ?? '-' }}</span>
            </div>
            <div class="badge-info-item bg-warning bg-opacity-10 text-warning-emphasis px-3 py-1.5 rounded-3 small d-inline-flex align-items-center gap-2 ms-auto">
                <i class="bi bi-people-fill"></i>
                <span class="fw-semibold">Total: {{ $group->count() }} Mahasiswa</span>
            </div>
        </div>
    </div>

    <!-- Body Card: Tabel Mahasiswa -->
    <div class="card-body p-3.5 p-md-4 bg-white">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <span class="text-uppercase text-muted fw-bold fs-7 tracking-wider">Daftar Mahasiswa Diuji</span>
        </div>

        <!-- Tabel Modern Minimalis -->
        <div class="table-responsive rounded-3 border border-light-subtle">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.875rem;">
                <thead class="table-light text-secondary">
                    <tr>
                        <th style="width: 60px;" class="ps-3 py-2.5 border-0 font-monospace">NO</th>
                        <th class="py-2.5 border-0 font-monospace">NIM</th>
                        <th class="py-2.5 border-0">NAMA MAHASISWA</th>
                        <th class="py-2.5 border-0">PROGRAM STUDI</th>
                        <th class="text-center py-2.5 border-0" style="width: 120px;">STATUS</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @foreach ($group as $item)
                        @php $mahasiswa = $item->pendaftaran->mahasiswa ?? null; @endphp
                        <tr>
                            <td class="ps-3 fw-medium text-muted">{{ $loop->iteration }}</td>
                            <td><span class="badge bg-light text-dark font-monospace border px-2 py-1">{{ $mahasiswa->nim ?? '-' }}</span></td>
                            <td>
                                <div class="d-flex align-items-center gap-2.5 py-1">
                                    <img src="{{ $mahasiswa && $mahasiswa->foto ? asset('storage/' . $mahasiswa->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($mahasiswa->nama_mahasiswa ?? 'Mahasiswa') . '&background=0D8ABC&color=fff&bold=true' }}"
                                        alt="Avatar" class="rounded-circle shadow-sm" style="width: 32px; height: 32px;">
                                    <span class="fw-semibold text-dark">{{ $mahasiswa->nama_mahasiswa ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="text-secondary">{{ $mahasiswa->programStudi->nama_program_studi ?? '-' }}</td>
                            <td class="text-center">
                                @if ($item->status === 'selesai')
                                    <span class="badge bg-info-subtle text-info-emphasis px-3 py-1 rounded-pill fw-medium">Selesai</span>
                                @elseif ($item->status === 'terjadwal')
                                    <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill fw-medium">Terjadwal</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary px-3 py-1 rounded-pill fw-medium">Draft</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
