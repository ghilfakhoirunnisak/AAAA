@extends('internal/layouts/template')
@section('page_title', 'JADWAL PENGUJI')

@section('styles')
    <style>
        .station-card-penguji {
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: box-shadow 0.2s, transform 0.2s;
        }

        .station-card-penguji:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
        }

        .station-card-penguji-header {
            background: linear-gradient(135deg, #1e88e5, #0b57d0);
            padding: 18px 20px;
            color: #fff;
        }

        .mahasiswa-no-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background-color: #eef2ff;
            color: #4f46e5;
            font-weight: 700;
            font-size: 11px;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h4 class="text-black fw-bold mb-0">{{ $periode->nama_periode }}</h4>
                    <span class="text-muted" style="font-size: 12.5px;">
                        {{ $periode->tahun_akademik }} (Semester {{ ucfirst($periode->semester) }})
                    </span>
                </div>
                <a href="{{ route('jadwal-penguji.index') }}" class="btn btn-light btn-sm px-3 text-black"
                    style="border: 1px solid #cbd5e1; font-weight: 600;">
                    <i class="fa fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>

        @if ($stationGroup->isEmpty())
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center py-5 text-muted">
                            Tidak ada station yang ditugaskan kepada Anda untuk periode ini.
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="row">
                @foreach ($stationGroup as $group)
                    <div class="col-12 mb-4">
                        <div class="station-card-penguji">
                            <div class="station-card-penguji-header">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge px-3 py-2 font-weight-bold"
                                        style="border-radius: 20px; font-size: 11px; background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.2);">
                                        STATION {{ $group['nomor_station'] }}
                                    </span>
                                    <span class="badge px-3 py-2 font-weight-bold"
                                        style="border-radius: 20px; font-size: 11px; background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.18);">
                                        {{ $group['jadwals']->count() }} Mahasiswa
                                    </span>
                                </div>
                                <h6 class="font-weight-bold text-white mb-2" style="font-size: 14px; line-height: 1.4;">
                                    {{ $group['soal']->judul_tema ?? '-' }}
                                </h6>
                                <div class="d-flex flex-wrap" style="gap: 8px; font-size: 11px;">
                                    <span class="d-inline-flex align-items-center text-white-50">
                                        <i class="fa fa-calendar me-1"></i>
                                        {{ \Carbon\Carbon::parse($group['tanggal_ujian'])->translatedFormat('d M Y') }}
                                    </span>
                                    <span class="d-inline-flex align-items-center text-white-50">
                                        <i class="fa fa-clock me-1"></i>
                                        {{ $group['sesi']->nama_sesi ?? '-' }}
                                        @if (isset($group['sesi']->waktu_mulai))
                                            ({{ substr($group['sesi']->waktu_mulai, 0, 5) }} - {{ substr($group['sesi']->waktu_selesai, 0, 5) }})
                                        @endif
                                    </span>
                                    @if ($group['ruangan'])
                                        <span class="d-inline-flex align-items-center text-white-50">
                                            <i class="fa fa-map-marker me-1"></i>{{ $group['ruangan']->nama_ruangan ?? '-' }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="p-3">
                                <div class="text-uppercase text-muted font-weight-bold mb-2"
                                    style="font-size: 10.5px; letter-spacing: 0.4px;">
                                    <i class="fa fa-users me-1"></i>Daftar Mahasiswa
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered text-black mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="font-weight-bold" style="font-size: 13px; color: #475569; background-color: #f8fafc;">
                                                    Putaran</th>
                                                <th class="font-weight-bold" style="font-size: 13px; color: #475569; background-color: #f8fafc;">
                                                    NIM</th>
                                                <th class="font-weight-bold" style="font-size: 13px; color: #475569; background-color: #f8fafc;">
                                                    Nama Mahasiswa</th>
                                                <th class="font-weight-bold" style="font-size: 13px; color: #475569; background-color: #f8fafc;">
                                                    Program Studi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($group['jadwals'] as $item)
                                                @php $mhs = $item->pendaftaran->mahasiswa ?? null; @endphp
                                                <tr>
                                                    <td class="align-middle">
                                                        <span class="mahasiswa-no-badge">{{ $item->putaran }}</span>
                                                    </td>
                                                    <td class="align-middle">{{ $mhs->nim ?? '-' }}</td>
                                                    <td class="align-middle font-weight-bold">{{ $mhs->nama_mahasiswa ?? '-' }}</td>
                                                    <td class="align-middle">{{ $mhs->programStudi->nama_program_studi ?? '-' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
