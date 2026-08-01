<?php

namespace App\Http\Controllers\Jadwal;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\Jadwal;
use App\Models\Sesi;
use App\Models\Ruangan;
use App\Models\Dosen;
use App\Models\Soal;
use App\Models\Pendaftaran;
use App\Models\PengujiEksternal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JadwalController extends Controller
{
    public function index()
    {
        $periode = Periode::orderBy('created_at', 'desc')->get();

        foreach ($periode as $item) {
            $item->jadwal_count = $item->jadwal()->count();
            if ($item->jadwal_count > 0) {
                $item->station_count = $item->jadwal()->distinct('nomor_station')->count('nomor_station');
                $item->sesi_count = $item->jadwal()->distinct('id_sesi')->count('id_sesi');
                $item->mahasiswa_count = $item->jadwal()->distinct('jadwal.id_pendaftaran')->count('jadwal.id_pendaftaran');
                $item->tanggal_mulai_ujian = $item->jadwal()->min('tanggal_ujian');
                $item->tanggal_selesai_ujian = $item->jadwal()->max('tanggal_ujian');

                if (Carbon::parse($item->tanggal_selesai_ujian)->endOfDay()->isPast()) {
                    $item->status_ujian = 'Selesai';
                } else {
                    $item->status_ujian = 'Aktif';
                }
            } else {
                $item->station_count = 0;
                $item->sesi_count = 0;
                $item->mahasiswa_count = 0;
                $item->tanggal_mulai_ujian = null;
                $item->tanggal_selesai_ujian = null;
                $item->status_ujian = 'Draft';
            }
        }

        return view('internal.jadwal.index', compact('periode'));
    }

    public function create(Request $request)
    {
        $id_periode = $request->query('id_periode');
        $selectedPeriode = null;
        if ($id_periode) {
            $selectedPeriode = Periode::find($id_periode);
        }

        $periodes = Periode::orderBy('created_at', 'desc')->get();
        $sesis = Sesi::orderBy('waktu_mulai', 'asc')->get();

        $ruangans = Ruangan::where('status', 'aktif')->orderBy('nama_ruangan', 'asc')->get();

        $dosens = Dosen::whereHas('user', function ($q) {
            $q->whereHas('roles', function ($q2) {
                $q2->where('name', 'Penguji');
            });
        })->orderBy('nama_dosen', 'asc')->get();

        $pengujiEksternals = PengujiEksternal::orderBy('nama_penguji_eksternal', 'asc')->get();

        $soals = Soal::orderBy('judul_tema', 'asc')->get();
        if ($selectedPeriode) {
            $soals = Soal::where('id_periode', $selectedPeriode->id_periode)->orderBy('judul_tema', 'asc')->get();
        }

        $students = collect();
        if ($selectedPeriode) {
            $students = Pendaftaran::where('id_periode', $selectedPeriode->id_periode)
                ->where('status_pendaftaran', 'disetujui')
                ->whereDoesntHave('jadwal')
                ->with(['mahasiswa.programStudi'])
                ->get();
        }

        return view('internal.jadwal.create', compact('selectedPeriode', 'periodes', 'sesis', 'ruangans', 'dosens', 'pengujiEksternals', 'soals', 'students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_periode' => 'required|exists:periode,id_periode',
            'tanggal_ujian' => 'required|date',
            'id_sesi' => 'required|exists:sesi,id_sesi',
            'status' => 'required|in:draft,terjadwal,selesai',
            'selected_students' => 'required|array',
            'selected_students.*' => 'exists:pendaftaran,id_pendaftaran',
            'stations' => 'required|array',
            'stations.*.id_ruangan' => 'required|exists:ruangan,id_ruangan',
            'stations.*.jenis_station' => 'required|in:ujian,istirahat',
            'stations.*.jenis_penguji' => 'nullable|required_if:stations.*.jenis_station,ujian|in:internal,eksternal',
            'stations.*.id_dosen' => 'nullable|required_if:stations.*.jenis_penguji,internal',
            'stations.*.id_penguji_eksternal' => 'nullable|required_if:stations.*.jenis_penguji,eksternal',
            'stations.*.id_soal' => 'nullable|required_if:stations.*.jenis_station,ujian|exists:soal,id_soal',
            'rotations' => 'required|array',
        ]);

        DB::beginTransaction();

        try {
            $id_periode = $request->input('id_periode');
            $id_sesi = $request->input('id_sesi');
            $tanggal_ujian = $request->input('tanggal_ujian');
            $status = $request->input('status');
            $selected_students = $request->input('selected_students');
            $stations = $request->input('stations');
            $rotations = $request->input('rotations');

            Jadwal::where('tanggal_ujian', $tanggal_ujian)
                ->where('id_sesi', $id_sesi)
                ->whereIn('id_pendaftaran', function ($query) use ($id_periode) {
                    $query->select('id_pendaftaran')
                        ->from('pendaftaran')
                        ->where('id_periode', $id_periode);
                })
                ->delete();

            foreach ($selected_students as $studentId) {
                foreach ($stations as $stationIdx => $stationData) {
                    $putaran = isset($rotations[$studentId][$stationIdx]) ? $rotations[$studentId][$stationIdx] : 1;

                    $isIstirahat = $stationData['jenis_station'] === 'istirahat';
                    // Istirahat stations only need a room plotted; there is no exam, so no
                    // soal/dosen/penguji applies. jenis_penguji has no NULL option in the
                    // DB (not nullable), so it gets a meaningless placeholder that is never
                    // read back, since every penguji/nilai query already filters on
                    // jenis_station = 'ujian' before looking at jenis_penguji/id_dosen.
                    $jenisPenguji = $isIstirahat ? 'internal' : $stationData['jenis_penguji'];

                    Jadwal::create([
                        'id_pendaftaran' => $studentId,
                        'id_ruangan' => $stationData['id_ruangan'],
                        'id_sesi' => $id_sesi,
                        'id_soal' => $isIstirahat ? null : $stationData['id_soal'],
                        'jenis_penguji' => $jenisPenguji,
                        'id_dosen' => !$isIstirahat && $jenisPenguji === 'internal' ? ($stationData['id_dosen'] ?? null) : null,
                        'id_penguji_eksternal' => !$isIstirahat && $jenisPenguji === 'eksternal' ? ($stationData['id_penguji_eksternal'] ?? null) : null,
                        'tanggal_ujian' => $tanggal_ujian,
                        'nomor_station' => $stationIdx,
                        'putaran' => $putaran,
                        'jenis_station' => $stationData['jenis_station'],
                        'status' => $status,
                    ]);
                }
            }

            DB::commit();

            return redirect()
                ->route('jadwal.show', $id_periode)
                ->with('success', 'Plotting jadwal ujian berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan jadwal: ' . $e->getMessage());
        }
    }

    /**
     * Station -> tanggal+sesi grouping shared by the show page and the Excel export,
     * so the exported data always matches exactly what's shown on screen.
     */
    private function computeStationGroup($id_periode)
    {
        $jadwals = Jadwal::whereIn('id_pendaftaran', function ($query) use ($id_periode) {
            $query->select('id_pendaftaran')
                ->from('pendaftaran')
                ->where('id_periode', $id_periode);
        })
            ->with(['pendaftaran.mahasiswa', 'sesi', 'soal', 'dosen', 'pengujiEksternal', 'ruangan'])
            ->get()
            ->sortBy(function ($jadwal) {
                return sprintf(
                    '%s-%s-%03d',
                    $jadwal->tanggal_ujian,
                    $jadwal->sesi->waktu_mulai ?? '00:00:00',
                    $jadwal->putaran
                );
            });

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

        return [$jadwals, $stationGroup];
    }

    public function show($id_periode)
    {
        $periode = Periode::with('programStudi')->findOrFail($id_periode);

        [$jadwals, $stationGroup] = $this->computeStationGroup($id_periode);

        $jadwal_count = $jadwals->count();
        if ($jadwal_count > 0) {
            $mahasiswa_count = $jadwals->unique('id_pendaftaran')->count();
            $tanggal_mulai_ujian = $jadwals->min('tanggal_ujian');
            $tanggal_selesai_ujian = $jadwals->max('tanggal_ujian');

            if (\Carbon\Carbon::parse($tanggal_selesai_ujian)->endOfDay()->isPast()) {
                $status_ujian = 'Selesai';
            } else {
                $status_ujian = 'Aktif';
            }
        } else {
            $mahasiswa_count = 0;
            $tanggal_mulai_ujian = null;
            $tanggal_selesai_ujian = null;
            $status_ujian = 'Draft';
        }

        return view('internal.jadwal.show', compact(
            'periode',
            'stationGroup',
            'jadwals',
            'jadwal_count',
            'mahasiswa_count',
            'tanggal_mulai_ujian',
            'tanggal_selesai_ujian',
            'status_ujian'
        ));
    }

    public function exportJadwal($id_periode)
    {
        $periode = Periode::findOrFail($id_periode);
        [, $stationGroup] = $this->computeStationGroup($id_periode);

        $fileName = 'Jadwal-Ujian-' . \Illuminate\Support\Str::slug($periode->nama_periode) . '.xlsx';

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\Jadwal\JadwalPerStationExport($stationGroup),
            $fileName
        );
    }

    public function edit($id_jadwal)
    {
        return view('internal.jadwal.edit');
    }

    public function update(Request $request, $id_jadwal)
    {
        // Placeholder for updating a schedule
    }

    public function destroy($id_jadwal)
    {
        // Placeholder for deleting a schedule
    }
}
