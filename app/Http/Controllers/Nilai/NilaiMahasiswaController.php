<?php

namespace App\Http\Controllers\Nilai;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Auth;

class NilaiMahasiswaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $mahasiswa = $user->mahasiswa;

        if ($user->hasRole('Super-Admin')) {
            $pendaftarans = Pendaftaran::whereHas('jadwal')
                ->with(['mahasiswa', 'periode'])
                ->get();
        } elseif ($mahasiswa) {
            $pendaftarans = Pendaftaran::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
                ->whereHas('jadwal')
                ->with(['mahasiswa', 'periode'])
                ->get();
        } else {
            $pendaftarans = collect();
        }

        $pendaftarans = $pendaftarans->map(function ($pendaftaran) {
            $pendaftaran->total_station = Jadwal::where('id_pendaftaran', $pendaftaran->id_pendaftaran)
                ->where('jenis_station', 'ujian')
                ->distinct()
                ->count('nomor_station');

            return $pendaftaran;
        });

        return view('internal.nilai-mahasiswa.index', compact('pendaftarans'));
    }

    public function show($id_pendaftaran)
    {
        $user = Auth::user();
        $mahasiswa = $user->mahasiswa;

        $pendaftaran = Pendaftaran::with(['mahasiswa.programStudi', 'periode'])
            ->findOrFail($id_pendaftaran);

        if (!$user->hasRole('Super-Admin') && (!$mahasiswa || $pendaftaran->id_mahasiswa !== $mahasiswa->id_mahasiswa)) {
            abort(403, 'Unauthorized action.');
        }

        $id_periode = $pendaftaran->id_periode;

        // Nilai Batas Lulus (borderline-group method), computed per station+sesi across
        // every student in this periode - same rule used on the admin Rekap Nilai page,
        // so "Lulus/Tidak Lulus" here always matches exactly.
        $allJadwals = Jadwal::whereIn('id_pendaftaran', function ($q) use ($id_periode) {
            $q->select('id_pendaftaran')->from('pendaftaran')->where('id_periode', $id_periode);
        })
            ->where('jenis_station', 'ujian')
            ->with('presensi.nilai')
            ->get();

        $borderlineByStationSesi = $allJadwals->filter(function ($jadwal) {
            $nilai = $jadwal->presensi->nilai ?? null;
            return $nilai && (int) $nilai->global_rating === 1;
        })->groupBy(fn($j) => $j->nomor_station . '|' . $j->id_sesi);

        $nblAverage = $borderlineByStationSesi->map(function ($rows) {
            return $rows->avg(fn($j) => $j->presensi->nilai->actual_mark);
        });

        $ratingLabels = [
            0 => 'Tidak Lulus',
            1 => 'Borderline',
            2 => 'Lulus',
            3 => 'Superior',
        ];

        $stations = Jadwal::where('id_pendaftaran', $id_pendaftaran)
            ->where('jenis_station', 'ujian')
            ->with(['sesi', 'soal', 'dosen', 'pengujiEksternal', 'presensi.nilai'])
            ->orderBy('nomor_station')
            ->get()
            ->map(function ($jadwal) use ($nblAverage, $ratingLabels) {
                $presensi = $jadwal->presensi;
                $isHadir = $presensi && $presensi->status_presensi === 'hadir';
                $nilai = $presensi->nilai ?? null;
                $forceZero = $presensi && !$isHadir;

                if ($forceZero) {
                    $actualMark = 0.0;
                    $ratingIndex = 0;
                } elseif ($nilai) {
                    $actualMark = (float) $nilai->actual_mark;
                    $ratingIndex = $nilai->global_rating !== null ? (int) $nilai->global_rating : null;
                } else {
                    $actualMark = null;
                    $ratingIndex = null;
                }

                $nbl = $nblAverage->get($jadwal->nomor_station . '|' . $jadwal->id_sesi);

                if ($actualMark === null || $nbl === null) {
                    $status = null;
                } elseif ($actualMark >= $nbl) {
                    $status = 'lulus';
                } else {
                    $status = 'tidak_lulus';
                }

                return [
                    'nomor_station' => $jadwal->nomor_station,
                    'soal' => $jadwal->soal,
                    'sesi' => $jadwal->sesi,
                    'penguji' => $jadwal->id_dosen
                        ? ($jadwal->dosen->nama_dosen ?? '-')
                        : ($jadwal->id_penguji_eksternal ? ($jadwal->pengujiEksternal->nama_penguji_eksternal ?? '-') : '-'),
                    'actual_mark' => $actualMark,
                    'rating_index' => $ratingIndex,
                    'rating_label' => $ratingIndex !== null ? ($ratingLabels[$ratingIndex] ?? '-') : null,
                    'status' => $status,
                ];
            });

        return view('internal.nilai-mahasiswa.show', compact('pendaftaran', 'stations'));
    }
}
