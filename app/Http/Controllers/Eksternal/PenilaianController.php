<?php

namespace App\Http\Controllers\Eksternal;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Nilai;
use App\Models\Periode;
use App\Models\Rubrik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenilaianController extends Controller
{
    private const GLOBAL_RATING_MAP = [
        'tidak_lulus' => 0,
        'borderline' => 1,
        'lulus' => 2,
        'superior' => 3,
    ];

    private function jadwalQuery($idPengujiEksternal)
    {
        return Jadwal::where('jenis_penguji', 'eksternal')
            ->where('id_penguji_eksternal', $idPengujiEksternal)
            ->where('jenis_station', 'ujian');
    }

    public function index()
    {
        $idPengujiEksternal = Auth::guard('eksternal')->id();

        $periodes = Periode::whereHas('jadwal', function ($query) use ($idPengujiEksternal) {
            $query->where('jenis_penguji', 'eksternal')
                ->where('id_penguji_eksternal', $idPengujiEksternal)
                ->where('jenis_station', 'ujian');
        })
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($periode) use ($idPengujiEksternal) {
                $jadwalQuery = $this->jadwalQuery($idPengujiEksternal)
                    ->whereIn('id_pendaftaran', function ($q) use ($periode) {
                        $q->select('id_pendaftaran')->from('pendaftaran')->where('id_periode', $periode->id_periode);
                    });

                $periode->total_station = (clone $jadwalQuery)->distinct()->count('nomor_station');
                $periode->total_mahasiswa = (clone $jadwalQuery)->distinct()->count('id_pendaftaran');

                return $periode;
            });

        return view('eksternal.penilaian.index', compact('periodes'));
    }

    /**
     * Group a periode's jadwal into station+tanggal+sesi occurrences, each with its own
     * completion status and student list.
     */
    private function groupJadwalByOccurrence($id_periode, $idPengujiEksternal)
    {
        $jadwals = $this->jadwalQuery($idPengujiEksternal)
            ->whereIn('id_pendaftaran', function ($q) use ($id_periode) {
                $q->select('id_pendaftaran')->from('pendaftaran')->where('id_periode', $id_periode);
            })
            ->with(['ruangan', 'sesi', 'soal.kategoriTema', 'presensi.nilai', 'pendaftaran.mahasiswa.programStudi'])
            ->orderBy('tanggal_ujian')
            ->orderBy('nomor_station')
            ->orderBy('putaran')
            ->get();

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
            })
            ->sortBy(function ($g) {
                return $g['tanggal_ujian'] . '_' . sprintf('%03d', $g['nomor_station']) . '_' . ($g['sesi']->waktu_mulai ?? '00:00:00');
            })
            ->values();
    }

    public function show($id_periode)
    {
        $idPengujiEksternal = Auth::guard('eksternal')->id();
        $periode = Periode::findOrFail($id_periode);

        $stationGroup = $this->groupJadwalByOccurrence($id_periode, $idPengujiEksternal);

        return view('eksternal.penilaian.show', compact('periode', 'stationGroup'));
    }

    public function form(Request $request, $id_jadwal)
    {
        $idPengujiEksternal = Auth::guard('eksternal')->id();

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
        ])
            ->where('jenis_penguji', 'eksternal')
            ->where('id_penguji_eksternal', $idPengujiEksternal)
            ->findOrFail($id_jadwal);

        $existingNilai = $jadwal->presensi->nilai ?? null;
        $viewOnly = $request->boolean('view') || (bool) $existingNilai;

        $panelKey = $request->query('panel');
        $backUrl = route('eksternal.penilaian.show', $jadwal->pendaftaran->periode->id_periode);
        if ($panelKey) {
            $backUrl .= '?panel=' . $panelKey;
        }

        $storeUrl = route('eksternal.penilaian.nilai.store', $jadwal->id_jadwal);
        if ($panelKey) {
            $storeUrl .= '?panel=' . $panelKey;
        }

        return view('eksternal.penilaian.form', compact('jadwal', 'panelKey', 'backUrl', 'storeUrl', 'viewOnly'));
    }

    public function storeNilai(Request $request, $id_jadwal)
    {
        $idPengujiEksternal = Auth::guard('eksternal')->id();

        $jadwal = Jadwal::with(['pendaftaran.periode', 'presensi.nilai', 'soal.detailKompetensi'])
            ->where('jenis_penguji', 'eksternal')
            ->where('id_penguji_eksternal', $idPengujiEksternal)
            ->findOrFail($id_jadwal);

        $backUrl = route('eksternal.penilaian.show', $jadwal->pendaftaran->periode->id_periode);
        if ($request->query('panel')) {
            $backUrl .= '?panel=' . $request->query('panel');
        }

        if (!$jadwal->presensi || $jadwal->presensi->status_presensi !== 'hadir') {
            return redirect($backUrl)->with('error', 'Mahasiswa belum tercatat hadir, penilaian tidak dapat disimpan.');
        }

        if ($jadwal->presensi->nilai) {
            return redirect($backUrl)->with('error', 'Penilaian sudah diisi. Gunakan menu "Lihat Nilai" untuk melihat hasilnya.');
        }

        $rules = [
            'global_rating' => 'required|in:tidak_lulus,borderline,lulus,superior',
            'catatan' => 'nullable|string|max:500',
        ];
        foreach ($jadwal->soal->detailKompetensi as $dk) {
            $rules['skor.' . $dk->id_detail_kompetensi] = 'required|integer|between:0,3';
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($validated, $jadwal) {
            $total = 0;
            $rubrikRows = [];

            foreach ($jadwal->soal->detailKompetensi as $dk) {
                $skor = (int) $validated['skor'][$dk->id_detail_kompetensi];
                $nilaiKompetensi = $skor * $dk->bobot;
                $total += $nilaiKompetensi;

                $rubrikRows[$dk->id_detail_kompetensi] = [
                    'skor' => $skor,
                    'nilai_kompetensi' => $nilaiKompetensi,
                ];
            }

            $nilai = Nilai::create([
                'id_presensi' => $jadwal->presensi->id_presensi,
                'actual_mark' => $total,
                'global_rating' => self::GLOBAL_RATING_MAP[$validated['global_rating']],
                'catatan' => $validated['catatan'] ?? null,
                'locked_at' => now(),
            ]);

            foreach ($rubrikRows as $idDetailKompetensi => $data) {
                Rubrik::create([
                    'id_nilai' => $nilai->id_nilai,
                    'id_detail_kompetensi' => $idDetailKompetensi,
                    'skor' => $data['skor'],
                    'nilai_kompetensi' => $data['nilai_kompetensi'],
                ]);
            }
        });

        return redirect($backUrl)->with('success', 'Penilaian berhasil disimpan.');
    }
}
