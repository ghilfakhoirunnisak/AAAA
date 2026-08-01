<?php

namespace App\Http\Controllers\Eksternal;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Nilai;
use App\Models\Presensi;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $penguji = Auth::guard('eksternal')->user();

        $jadwalQuery = Jadwal::where('jenis_penguji', 'eksternal')
            ->where('id_penguji_eksternal', $penguji->id_penguji_eksternal ?? null)
            ->where('jenis_station', 'ujian');

        $totalJadwal = (clone $jadwalQuery)->count();
        $totalMahasiswa = (clone $jadwalQuery)->distinct()->count('id_pendaftaran');
        $totalStation = (clone $jadwalQuery)->distinct()->count('nomor_station');

        $jadwalIds = (clone $jadwalQuery)->pluck('id_jadwal');
        $presensiIds = Presensi::whereIn('id_jadwal', $jadwalIds)->pluck('id_presensi');
        $totalDinilai = Nilai::whereIn('id_presensi', $presensiIds)->count();
        $totalBelumDinilai = max($totalMahasiswa - $totalDinilai, 0);

        $jadwal = (clone $jadwalQuery)
            ->with(['pendaftaran.mahasiswa.programStudi', 'ruangan', 'sesi', 'soal.kategoriTema', 'presensi.nilai'])
            ->orderBy('tanggal_ujian')
            ->orderBy('nomor_station')
            ->orderBy('id_sesi')
            ->get();

        $groups = $jadwal->groupBy(function ($item) {
            return $item->tanggal_ujian . '|' . $item->nomor_station . '|' . $item->id_sesi;
        });

        $sortedGroups = $groups
            ->sortBy(function ($group) {
                $first = $group->first();
                return $first->tanggal_ujian
                    . '-' . str_pad($first->nomor_station, 3, '0', STR_PAD_LEFT)
                    . '-' . str_pad($first->id_sesi, 3, '0', STR_PAD_LEFT);
            })
            ->values();

        $jadwalTerdekat = $sortedGroups->take(3)->map(function ($group) {
            $first = $group->first();
            $dinilai = $group->filter(function ($item) {
                return $item->presensi && $item->presensi->nilai;
            })->count();

            return [
                'first' => $first,
                'total_mahasiswa' => $group->count(),
                'total_dinilai' => $dinilai,
                'selesai' => $dinilai > 0 && $dinilai === $group->count(),
            ];
        });

        $progres = $sortedGroups->map(function ($group) {
            $first = $group->first();
            $dinilai = $group->filter(function ($item) {
                return $item->presensi && $item->presensi->nilai;
            })->count();

            return [
                'first' => $first,
                'total_mahasiswa' => $group->count(),
                'total_dinilai' => $dinilai,
                'persen' => $group->count() > 0 ? round(($dinilai / $group->count()) * 100) : 0,
            ];
        });

        return view('eksternal.dashboard.index', compact(
            'penguji',
            'totalJadwal',
            'totalMahasiswa',
            'totalStation',
            'totalDinilai',
            'totalBelumDinilai',
            'jadwalTerdekat',
            'progres'
        ));
    }
}
