<?php

namespace App\Http\Controllers\Jadwal;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Periode;
use Illuminate\Support\Facades\Auth;

class JadwalPengujiController extends Controller
{
    /**
     * Restrict a jadwal query to the logged-in penguji's own assignments.
     * Super-Admin sees everything; a non-penguji user (no dosen record) sees nothing.
     */
    private function scopeToPenguji($query)
    {
        $user = Auth::user();
        if ($user->hasRole('Super-Admin')) {
            return $query;
        }

        $dosen = $user->dosen;
        if ($dosen) {
            $query->where('jenis_penguji', 'internal')->where('id_dosen', $dosen->id_dosen);
        } else {
            $query->whereRaw('1 = 0');
        }

        return $query;
    }

    public function index()
    {
        $periodeQuery = Periode::whereHas('jadwal', function ($q) {
            $q->where('jenis_station', 'ujian');
            $this->scopeToPenguji($q);
        });

        $periodes = $periodeQuery->orderBy('created_at', 'desc')->get()
            ->map(function ($periode) {
                $jadwalQuery = $this->scopeToPenguji(
                    Jadwal::whereIn('id_pendaftaran', function ($q) use ($periode) {
                        $q->select('id_pendaftaran')->from('pendaftaran')->where('id_periode', $periode->id_periode);
                    })->where('jenis_station', 'ujian')
                );

                $periode->total_station = (clone $jadwalQuery)->distinct()->count('nomor_station');
                $periode->total_mahasiswa = (clone $jadwalQuery)->distinct()->count('id_pendaftaran');

                return $periode;
            });

        return view('internal.jadwal-penguji.index', compact('periodes'));
    }

    public function show($id_periode)
    {
        $periode = Periode::with('programStudi')->findOrFail($id_periode);

        $jadwalQuery = $this->scopeToPenguji(
            Jadwal::whereIn('id_pendaftaran', function ($q) use ($id_periode) {
                $q->select('id_pendaftaran')->from('pendaftaran')->where('id_periode', $id_periode);
            })->where('jenis_station', 'ujian')
        );

        $jadwals = $jadwalQuery
            ->with(['sesi', 'soal', 'ruangan', 'pendaftaran.mahasiswa.programStudi'])
            ->get();

        // One card per station+tanggal+sesi occurrence, since the same station number
        // can recur across multiple exam dates/sessions.
        $stationGroup = $jadwals
            ->groupBy(function ($jadwal) {
                return $jadwal->tanggal_ujian . '|' . $jadwal->nomor_station . '|' . $jadwal->id_sesi;
            })
            ->map(function ($items) {
                $first = $items->first();

                return [
                    'nomor_station' => $first->nomor_station,
                    'tanggal_ujian' => $first->tanggal_ujian,
                    'sesi' => $first->sesi,
                    'soal' => $first->soal,
                    'ruangan' => $first->ruangan,
                    'jadwals' => $items->sortBy('putaran')->values(),
                ];
            })
            ->sortBy(function ($group) {
                return $group['tanggal_ujian'] . '_' . sprintf('%03d', $group['nomor_station']) . '_' . ($group['sesi']->waktu_mulai ?? '00:00:00');
            })
            ->values();

        return view('internal.jadwal-penguji.show', compact('periode', 'stationGroup'));
    }
}
