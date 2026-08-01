<?php

namespace App\Http\Controllers\Nilai;

use App\Exports\Nilai\NilaiPerStationExport;
use App\Exports\Nilai\RekapNilaiExport;
use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\NilaiHistory;
use App\Models\Periode;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class RekapNilaiController extends Controller
{
    public function index()
    {
        $periodes = Periode::orderBy('created_at', 'desc')->get()
            ->map(function ($periode) {
                $jadwalQuery = Jadwal::whereIn('id_pendaftaran', function ($q) use ($periode) {
                    $q->select('id_pendaftaran')->from('pendaftaran')->where('id_periode', $periode->id_periode);
                })->where('jenis_station', 'ujian');

                $periode->total_station = (clone $jadwalQuery)->distinct()->count('nomor_station');
                $periode->total_mahasiswa = (clone $jadwalQuery)->distinct()->count('id_pendaftaran');

                return $periode;
            });

        $totalPeriode = $periodes->count();
        $totalStationKeseluruhan = $periodes->sum('total_station');
        $totalMahasiswaDinilai = $periodes->sum('total_mahasiswa');

        return view('internal.nilai.index', compact('periodes', 'totalPeriode', 'totalStationKeseluruhan', 'totalMahasiswaDinilai'));
    }

    /**
     * Shared computation behind the Rekap Nilai page and both Excel exports, so the
     * exported data always matches exactly what's shown on screen.
     */
    private function computeGroupings($id_periode)
    {
        // Include every station type (ujian + istirahat) so break slots still get their own
        // tab, but stats/status below are computed from real exam stations only.
        $jadwals = Jadwal::whereIn('id_pendaftaran', function ($q) use ($id_periode) {
            $q->select('id_pendaftaran')->from('pendaftaran')->where('id_periode', $id_periode);
        })
            ->with(['sesi', 'soal', 'dosen', 'pengujiEksternal', 'presensi.nilai', 'pendaftaran.mahasiswa'])
            ->get();

        $ujianJadwals = $jadwals->where('jenis_station', 'ujian');

        $totalMahasiswa = $ujianJadwals->pluck('id_pendaftaran')->unique()->count();
        $totalStation = $ujianJadwals->pluck('nomor_station')->unique()->count();
        $tanggalUjian = $jadwals->pluck('tanggal_ujian')->unique()->sort()->values();

        $totalUjian = $ujianJadwals->count();
        $doneUjian = $ujianJadwals->filter(function ($jadwal) {
            $presensi = $jadwal->presensi;
            return $presensi && ($presensi->status_presensi !== 'hadir' || $presensi->nilai);
        })->count();
        $statusPenilaian = ($totalUjian > 0 && $doneUjian >= $totalUjian) ? 'selesai' : 'belum_selesai';

        // Tab per station number; inside each tab, rows are sectioned by tanggal+sesi
        // since the same station number can recur across multiple exam dates/sessions.
        $stationGroup = $jadwals
            ->groupBy('nomor_station')
            ->sortKeys()
            ->map(function ($items) {
                return $items
                    ->groupBy(function ($jadwal) {
                        return $jadwal->tanggal_ujian . '|' . $jadwal->id_sesi;
                    })
                    ->map(function ($groupItems) {
                        $first = $groupItems->first();

                        return [
                            'tanggal_ujian' => $first->tanggal_ujian,
                            'sesi' => $first->sesi,
                            'soal' => $first->soal,
                            'jenis_station' => $first->jenis_station,
                            'jadwals' => $groupItems->sortBy('putaran')->values(),
                        ];
                    })
                    ->sortBy(function ($section) {
                        return $section['tanggal_ujian'] . '_' . ($section['sesi']->waktu_mulai ?? '00:00:00');
                    })
                    ->values();
            });

        // Nilai Batas Lulus (borderline-group method), computed per station+sesi (dates pooled
        // together): average actual_mark among rows whose global_rating is 1 (Borderline).
        $borderlineRows = $ujianJadwals->filter(function ($jadwal) {
            $nilai = $jadwal->presensi->nilai ?? null;
            return $nilai && (int) $nilai->global_rating === 1;
        });

        $borderlineByStationSesi = $borderlineRows->groupBy(function ($jadwal) {
            return $jadwal->nomor_station . '|' . $jadwal->id_sesi;
        });

        $nblAverage = $borderlineByStationSesi->map(function ($rows) {
            return $rows->avg(function ($jadwal) {
                return $jadwal->presensi->nilai->actual_mark;
            });
        });

        // Left "Rekap NBL" card: grouped by sesi, listing every real exam station's NBL
        // (still shown, as null/"-", even when that station has no borderline-rated student yet).
        $nblGroup = $ujianJadwals
            ->groupBy('id_sesi')
            ->map(function ($items) use ($nblAverage, $borderlineByStationSesi) {
                $first = $items->first();
                $stations = $items->pluck('nomor_station')->unique()->sort()->values()
                    ->map(function ($stationNo) use ($first, $nblAverage, $borderlineByStationSesi) {
                        $key = $stationNo . '|' . $first->id_sesi;

                        return [
                            'nomor_station' => $stationNo,
                            'nbl' => $nblAverage->get($key),
                            'jumlah_borderline' => $borderlineByStationSesi->get($key)?->count() ?? 0,
                        ];
                    });

                return [
                    'sesi' => $first->sesi,
                    'stations' => $stations,
                ];
            })
            ->sortBy(function ($group) {
                return $group['sesi']->waktu_mulai ?? '00:00:00';
            })
            ->values();

        // Right "Data Rekap" card: same station/tanggal/sesi sectioning as the main tab,
        // but restricted to real exam stations only (break slots have no kelulusan concept).
        $rekapStationGroup = $stationGroup
            ->map(function ($sections) {
                return $sections->filter(fn($section) => $section['jenis_station'] === 'ujian')->values();
            })
            ->filter(fn($sections) => $sections->isNotEmpty());

        return compact(
            'jadwals',
            'ujianJadwals',
            'totalMahasiswa',
            'totalStation',
            'tanggalUjian',
            'statusPenilaian',
            'stationGroup',
            'nblAverage',
            'nblGroup',
            'rekapStationGroup'
        );
    }

    /**
     * Log of previous nilai values (every time a locked nilai gets unlocked and re-graded,
     * the old value is archived here), scoped to this periode for the "History Nilai" tab.
     */
    private function computeNilaiHistory($id_periode)
    {
        $globalRatingText = [0 => 'Tidak Lulus', 1 => 'Borderline', 2 => 'Lulus', 3 => 'Superior'];

        return NilaiHistory::whereHas('nilai.presensi.jadwal.pendaftaran', function ($q) use ($id_periode) {
            $q->where('id_periode', $id_periode);
        })
            ->with(['changedBy', 'nilai.presensi.jadwal.pendaftaran.mahasiswa'])
            ->orderBy('archived_at', 'desc')
            ->get()
            ->map(function ($h) use ($globalRatingText) {
                $jadwal = $h->nilai->presensi->jadwal ?? null;

                return [
                    'mahasiswa' => $jadwal->pendaftaran->mahasiswa ?? null,
                    'nomor_station' => $jadwal->nomor_station ?? null,
                    'archived_at' => $h->archived_at,
                    'changed_by' => $h->changedBy->name ?? '-',
                    'actual_mark' => $h->actual_mark,
                    'global_rating_label' => $globalRatingText[$h->global_rating] ?? '-',
                    'catatan' => $h->catatan,
                ];
            });
    }

    public function show($id_periode)
    {
        $periode = Periode::findOrFail($id_periode);
        $data = $this->computeGroupings($id_periode);
        $nilaiHistory = $this->computeNilaiHistory($id_periode);

        return view('internal.nilai.show', array_merge(['periode' => $periode, 'nilaiHistory' => $nilaiHistory], $data));
    }

    public function exportNilaiPerStation($id_periode)
    {
        $periode = Periode::findOrFail($id_periode);
        $data = $this->computeGroupings($id_periode);

        $fileName = 'Nilai-per-Station-' . Str::slug($periode->nama_periode) . '.xlsx';

        return Excel::download(new NilaiPerStationExport($data['stationGroup']), $fileName);
    }

    public function exportRekapNilai($id_periode)
    {
        $periode = Periode::findOrFail($id_periode);
        $data = $this->computeGroupings($id_periode);

        $fileName = 'Rekap-Nilai-' . Str::slug($periode->nama_periode) . '.xlsx';

        return Excel::download(
            new RekapNilaiExport($data['rekapStationGroup'], $data['nblAverage'], $data['nblGroup']),
            $fileName
        );
    }

    public function detail($id_jadwal)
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

        $backUrl = route('nilai.show', $jadwal->pendaftaran->periode->id_periode);
        $sourceMode = 'nilai';

        return view('internal.nilai.detail', compact('jadwal', 'backUrl', 'sourceMode'));
    }
}
