{{-- Dashboard stats for Dekan / Kaprodi. --}}
<div class="row">
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card h-100 shadow-none" style="background-color: #eff6ff; border: 1px solid #bfdbfe; border-radius: 16px;">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3"
                    style="width: 54px; height: 54px; background-color: #dbeafe; color: #2563eb; font-size: 22px; flex-shrink: 0;">
                    <i class="fa fa-user-graduate"></i>
                </div>
                <div>
                    <span class="d-block text-black font-weight-bold" style="font-size: 24px; line-height: 1.1;">{{ $totalMahasiswa }}</span>
                    <span class="text-muted d-block" style="font-size: 12px;">Total Mahasiswa</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card h-100 shadow-none" style="background-color: #faf5ff; border: 1px solid #e9d5ff; border-radius: 16px;">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3"
                    style="width: 54px; height: 54px; background-color: #f3e8ff; color: #8b5cf6; font-size: 22px; flex-shrink: 0;">
                    <i class="fa fa-chalkboard-teacher"></i>
                </div>
                <div>
                    <span class="d-block text-black font-weight-bold" style="font-size: 24px; line-height: 1.1;">{{ $totalDosen }}</span>
                    <span class="text-muted d-block" style="font-size: 12px;">Total Dosen</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card h-100 shadow-none" style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 16px;">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3"
                    style="width: 54px; height: 54px; background-color: #dcfce7; color: #16a34a; font-size: 22px; flex-shrink: 0;">
                    <i class="fa fa-graduation-cap"></i>
                </div>
                <div>
                    <span class="d-block text-black font-weight-bold" style="font-size: 18px; line-height: 1.1;">{{ $periodeAktif->nama_periode ?? 'Tidak Ada' }}</span>
                    <span class="text-muted d-block" style="font-size: 12px;">Periode Aktif &middot; {{ $periodeAktif->tahun_akademik ?? '-' }}</span>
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
                    <span class="d-block text-black font-weight-bold" style="font-size: 24px; line-height: 1.1;">{{ $pendaftaranMenunggu }}</span>
                    <span class="text-muted d-block" style="font-size: 12px;">Menunggu Verifikasi</span>
                </div>
            </div>
        </div>
    </div>
</div>

@php $totalRating = array_sum($ratingCounts); @endphp
<div class="row">
    <div class="col-lg-6 mb-3">
        <div class="card h-100" style="height: auto !important;">
            <div class="card-header">
                <h4 class="card-title">Progres Penilaian Ujian &middot; {{ $periodeAktif->nama_periode ?? 'Belum Ada Periode Aktif' }}</h4>
            </div>
            <div class="card-body p-4">
                @if ($totalUjian > 0)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted" style="font-size: 13px;">{{ $selesaiUjian }} dari {{ $totalUjian }} sesi ujian telah dinilai</span>
                        <span class="font-weight-bold" style="font-size: 15px; color: #16a34a;">{{ $persenSelesai }}%</span>
                    </div>
                    <div class="progress" style="height: 10px; border-radius: 10px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $persenSelesai }}%; border-radius: 10px;"
                            aria-valuenow="{{ $persenSelesai }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                @else
                    <p class="text-muted mb-0" style="font-size: 13px;">Belum ada jadwal ujian pada periode aktif.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-3">
        <div class="card h-100" style="height: auto !important;">
            <div class="card-header">
                <h4 class="card-title">Distribusi Global Rating &middot; {{ $periodeAktif->nama_periode ?? 'Belum Ada Periode Aktif' }}</h4>
            </div>
            <div class="card-body p-4">
                @if ($totalRating > 0)
                    <div id="ratingDistributionChart"></div>
                @else
                    <p class="text-muted mb-0" style="font-size: 13px;">Belum ada nilai yang diberikan pada periode aktif.</p>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($totalRating > 0)
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof ApexCharts === 'undefined') return;

            var chart = new ApexCharts(document.querySelector('#ratingDistributionChart'), {
                chart: { type: 'donut', height: 260 },
                series: [
                    {{ $ratingCounts[0] }},
                    {{ $ratingCounts[1] }},
                    {{ $ratingCounts[2] }},
                    {{ $ratingCounts[3] }}
                ],
                labels: ['Tidak Lulus', 'Borderline', 'Lulus', 'Superior'],
                colors: ['#dc2626', '#d97706', '#16a34a', '#7c3aed'],
                legend: { position: 'bottom', fontSize: '12.5px' },
                dataLabels: { style: { fontSize: '11px' } }
            });
            chart.render();
        });
    </script>
@endif
