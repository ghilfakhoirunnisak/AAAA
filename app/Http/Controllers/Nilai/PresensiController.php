<?php

namespace App\Http\Controllers\Nilai;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Periode;
use App\Models\Presensi;
use Illuminate\Http\Request;

class PresensiController extends Controller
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

        return view('internal.presensi.index', compact('periodes'));
    }

    public function show($id_periode)
    {
        $periode = Periode::with('programStudi')->findOrFail($id_periode);

        $jadwals = Jadwal::whereIn('id_pendaftaran', function ($q) use ($id_periode) {
            $q->select('id_pendaftaran')->from('pendaftaran')->where('id_periode', $id_periode);
        })
            ->where('jenis_station', 'ujian')
            ->with(['sesi', 'soal', 'presensi', 'pendaftaran.mahasiswa.programStudi'])
            ->get();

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
                            'jadwals' => $groupItems->sortBy('putaran')->values(),
                        ];
                    })
                    ->sortBy(function ($section) {
                        return $section['tanggal_ujian'] . '_' . ($section['sesi']->waktu_mulai ?? '00:00:00');
                    })
                    ->values();
            });

        return view('internal.presensi.show', compact('periode', 'stationGroup'));
    }

    public function store(Request $request, $id_jadwal)
    {
        $request->validate([
            'status_presensi' => 'required|in:hadir,izin,tanpa_keterangan',
        ], [
            'status_presensi.required' => 'Status kehadiran wajib dipilih.',
            'status_presensi.in' => 'Status kehadiran tidak valid.',
        ]);

        $jadwal = Jadwal::with('pendaftaran.periode')->findOrFail($id_jadwal);

        if ($request->query('from') === 'eksternal') {
            $pengujiId = auth('eksternal')->id();
            if (!$pengujiId || $jadwal->id_penguji_eksternal !== $pengujiId) {
                abort(403, 'Anda tidak memiliki akses ke jadwal ini.');
            }
        }

        Presensi::updateOrCreate(
            ['id_jadwal' => $jadwal->id_jadwal],
            ['status_presensi' => $request->status_presensi]
        );

        $routeName = match ($request->query('from')) {
            'riwayat' => 'penilaian.riwayat.show',
            'nilai' => 'nilai.show',
            'presensi' => 'presensi.show',
            'eksternal' => 'eksternal.penilaian.show',
            default => 'penilaian.show',
        };
        $url = route($routeName, $jadwal->pendaftaran->periode->id_periode);
        if ($request->query('panel')) {
            $url .= '?panel=' . $request->query('panel');
        }

        return redirect($url)->with('success', 'Presensi berhasil disimpan.');
    }
}
