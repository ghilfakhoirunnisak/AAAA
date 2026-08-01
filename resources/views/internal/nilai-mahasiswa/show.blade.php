@extends('internal/layouts/template')
@section('page_title', 'DETAIL NILAI UJIAN')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12">
                <nav style="font-size: 12.5px;">
                    <a href="{{ route('nilai-mahasiswa.index') }}" class="text-muted text-decoration-none">Nilai Ujian
                        Saya</a>
                    <span class="text-muted mx-1">&gt;</span>
                    <span class="text-black fw-bold">Detail Nilai</span>
                </nav>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card border-0"
                    style="border-radius: 16px; background-color: #f0f4fd; border: 1px solid rgba(11, 87, 208, 0.15) !important;">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center flex-wrap" style="gap: 16px;">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
                                style="width: 56px; height: 56px; background-color: #dbeafe; color: #2563eb; font-size: 24px;">
                                <i class="fa fa-graduation-cap"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h4 class="text-black fw-bold mb-1" style="font-size: 17px;">
                                    {{ $pendaftaran->mahasiswa->nama_mahasiswa ?? '-' }}</h4>
                                <div class="text-muted" style="font-size: 12.5px;">
                                    NIM {{ $pendaftaran->mahasiswa->nim ?? '-' }} &middot;
                                    {{ $pendaftaran->mahasiswa->programStudi->nama_program_studi ?? '-' }}
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="text-black fw-semibold" style="font-size: 13.5px;">
                                    {{ $pendaftaran->periode->nama_periode ?? '-' }}</div>
                                <div class="text-muted" style="font-size: 12px;">Tahun Akademik
                                    {{ $pendaftaran->periode->tahun_akademik ?? '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Hasil Nilai Ujian OSCE</h4>
                    </div>
                    <div class="card-body">
                        @if ($stations->isEmpty())
                            <div class="text-center py-5 text-muted">
                                <i class="fa fa-inbox mb-3 d-block" style="font-size: 40px; opacity: 0.4;"></i>
                                Belum ada station ujian yang terjadwal untuk periode ini.
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="font-size: 13px; color: #475569; background-color: #f8fafc;">Station</th>
                                            <th style="font-size: 13px; color: #475569; background-color: #f8fafc;">Soal Ujian</th>
                                            <th class="text-center" style="font-size: 13px; color: #475569; background-color: #f8fafc;">Actual Mark</th>
                                            <th class="text-center" style="font-size: 13px; color: #475569; background-color: #f8fafc;">Global Rating</th>
                                            <th style="font-size: 13px; color: #475569; background-color: #f8fafc;">Penguji</th>
                                            <th class="text-center" style="font-size: 13px; color: #475569; background-color: #f8fafc;">Status Kelulusan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($stations as $station)
                                            <tr>
                                                <td class="text-center fw-bold text-black">Station
                                                    {{ $station['nomor_station'] }}</td>
                                                <td>{{ $station['soal']->judul_tema ?? '-' }}</td>
                                                <td class="text-center">
                                                    {{ $station['actual_mark'] !== null ? number_format($station['actual_mark'], 2) : '-' }}
                                                </td>
                                                <td class="text-center">
                                                    {{ $station['rating_index'] !== null ? $station['rating_index'] . ' (' . $station['rating_label'] . ')' : '-' }}
                                                </td>
                                                <td>{{ $station['penguji'] }}</td>
                                                <td class="text-center">
                                                    @if ($station['status'] === 'lulus')
                                                        <span class="badge px-2 py-1"
                                                            style="background-color: #dcfce7; color: #15803d; font-size: 11.5px; font-weight: 600;">Lulus</span>
                                                    @elseif ($station['status'] === 'tidak_lulus')
                                                        <span class="badge px-2 py-1"
                                                            style="background-color: #fee2e2; color: #dc2626; font-size: 11.5px; font-weight: 600;">Tidak
                                                            Lulus</span>
                                                    @else
                                                        <span class="badge px-2 py-1"
                                                            style="background-color: #f1f5f9; color: #64748b; font-size: 11.5px; font-weight: 600;">Belum
                                                            Dinilai</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
