<?php

namespace App\Http\Controllers\Nilai;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Periode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenilaianController extends Controller
{
    /**
     * Restrict a jadwal query to the logged-in penguji's own assignments.
     * Super-Admin and non-Penguji roles see everything (no-op).
     */
    private function scopeToPenguji($query)
    {
        $user = Auth::user();
        $dosen = $user->dosen;
        if (!$user->hasRole('Super-Admin') && $user->hasRole('Penguji') && $dosen) {
            $query->where('jenis_penguji', 'internal')->where('id_dosen', $dosen->id_dosen);
        }

        return $query;
    }

    /**
     * Group a periode's jadwal into station+tanggal+sesi occurrences, each with its own
     * completion status and student list. Shared by show() and riwayatShow().
     */
    private function groupJadwalByOccurrence($id_periode)
    {
        $query = Jadwal::whereIn('id_pendaftaran', function ($query) use ($id_periode) {
            $query->select('id_pendaftaran')
                ->from('pendaftaran')
                ->where('id_periode', $id_periode);
        })
            ->where('jenis_station', 'ujian')
            ->with(['ruangan', 'sesi', 'soal', 'presensi.nilai', 'pendaftaran.mahasiswa.programStudi']);

        $this->scopeToPenguji($query);

        $jadwals = $query->get();

        return $jadwals
            ->groupBy(function ($jadwal) {
                return $jadwal->tanggal_ujian . '|' . $jadwal->nomor_station . '|' . $jadwal->id_sesi;
            })
            ->map(function ($items, $key) {
                $first = $items->first();
                $total = $items->count();
                $done = $items->filter(function ($jadwal) {
                    $presensi = $jadwal->presensi;
                    return $presensi && ($presensi->status_presensi !== 'hadir' || $presensi->nilai);
                })->count();

                return [
                    'panel_key' => md5($key),
                    'nomor_station' => $first->nomor_station,
                    'tanggal_ujian' => $first->tanggal_ujian,
                    'sesi' => $first->sesi,
                    'soal' => $first->soal,
                    'mahasiswa_count' => $items->unique('id_pendaftaran')->count(),
                    'ruangans' => $items->pluck('ruangan.nama_ruangan')->filter()->unique()->values(),
                    'status_penilaian' => ($total > 0 && $done >= $total) ? 'selesai' : 'menunggu',
                    'jadwals' => $items->values(),
                ];
            });
    }

    private function sortOccurrences($groups)
    {
        return $groups
            ->sortBy(function ($g) {
                return $g['tanggal_ujian'] . '_' . sprintf('%03d', $g['nomor_station']) . '_' . ($g['sesi']->waktu_mulai ?? '00:00:00');
            })
            ->values();
    }

    public function index()
    {
        $user = Auth::user();
        $isPenguji = !$user->hasRole('Super-Admin') && $user->hasRole('Penguji');

        $periodeQuery = Periode::whereHas('jadwal', function ($q) {
            $q->where('jenis_station', 'ujian');
            $this->scopeToPenguji($q);
        });

        // A penguji with no jadwal assigned at all sees an empty index, not everyone else's periods
        if ($isPenguji && !$user->dosen) {
            $periodes = collect();
        } else {
            $periodes = $periodeQuery->orderBy('created_at', 'desc')->get()
                ->map(function ($periode) {
                    $jadwalQuery = $this->scopeToPenguji(
                        Jadwal::whereIn('id_pendaftaran', function ($q) use ($periode) {
                            $q->select('id_pendaftaran')->from('pendaftaran')->where('id_periode', $periode->id_periode);
                        })->where('jenis_station', 'ujian')
                    );

                    $total = (clone $jadwalQuery)->count();
                    $done = (clone $jadwalQuery)->whereHas('presensi', function ($q) {
                        $q->where('status_presensi', '!=', 'hadir')->orWhereHas('nilai');
                    })->count();

                    $periode->status_penilaian = ($total > 0 && $done >= $total) ? 'selesai' : 'menunggu';
                    $periode->total_station = (clone $jadwalQuery)->distinct()->count('nomor_station');
                    $periode->total_mahasiswa = (clone $jadwalQuery)->distinct()->count('id_pendaftaran');

                    return $periode;
                })
                // Completed periods move to the riwayat page; index only shows what still needs grading
                ->filter(fn($p) => $p->status_penilaian === 'menunggu')
                ->values();
        }

        return view('internal.penilaian.index', compact('periodes'));
    }

    public function riwayat()
    {
        $user = Auth::user();
        $isPenguji = !$user->hasRole('Super-Admin') && $user->hasRole('Penguji');

        $periodeQuery = Periode::whereHas('jadwal', function ($q) {
            $q->where('jenis_station', 'ujian');
            $this->scopeToPenguji($q);
        });

        if ($isPenguji && !$user->dosen) {
            $periodes = collect();
        } else {
            // A periode belongs in the riwayat list as soon as it has at least one fully
            // graded station+tanggal+sesi occurrence — even if the rest is still pending.
            $periodes = $periodeQuery->orderBy('created_at', 'desc')->get()
                ->filter(function ($periode) {
                    return $this->groupJadwalByOccurrence($periode->id_periode)
                        ->contains(fn($g) => $g['status_penilaian'] === 'selesai');
                })
                ->values();
        }

        return view('internal.penilaian.riwayat', compact('periodes'));
    }

    public function show($id_periode)
    {
        $periode = Periode::findOrFail($id_periode);

        $stationGroup = $this->sortOccurrences(
            $this->groupJadwalByOccurrence($id_periode)
                ->filter(fn($g) => $g['status_penilaian'] === 'menunggu')
        );

        // Nothing left to grade for this periode (from this user's scope) - send them back
        // to the index instead of a dead-end empty list.
        if ($stationGroup->isEmpty()) {
            return redirect()->route('penilaian.index')
                ->with('success', 'Semua station pada periode "' . $periode->nama_periode . '" sudah selesai dinilai.');
        }

        return view('internal.penilaian.show', compact('periode', 'stationGroup'));
    }

    public function riwayatShow($id_periode)
    {
        $periode = Periode::findOrFail($id_periode);

        $stationGroup = $this->sortOccurrences(
            $this->groupJadwalByOccurrence($id_periode)
                ->filter(fn($g) => $g['status_penilaian'] === 'selesai')
        );

        return view('internal.penilaian.riwayat-show', compact('periode', 'stationGroup'));
    }

    public function form(Request $request, $id_jadwal)
    {
        $jadwal = Jadwal::with([
            'pendaftaran.mahasiswa.programStudi',
            'pendaftaran.periode.programStudi',
            'sesi',
            'soal.periode.programStudi',
            'soal.kategoriTema',
            'soal.alat',
            'soal.detailKompetensi.kompetensi',
            'presensi.nilai.rubrik',
            'presensi.nilai.history.changedBy',
        ])->findOrFail($id_jadwal);

        $panelKey = $request->query('panel');
        $sourceMode = $request->query('from') === 'riwayat' ? 'riwayat' : 'show';

        $routeName = $sourceMode === 'riwayat' ? 'penilaian.riwayat.show' : 'penilaian.show';
        $backUrl = route($routeName, $jadwal->pendaftaran->periode->id_periode);
        if ($panelKey) {
            $backUrl .= '?panel=' . $panelKey;
        }

        return view('internal.penilaian.form', compact('jadwal', 'panelKey', 'backUrl', 'sourceMode'));
    }
}
