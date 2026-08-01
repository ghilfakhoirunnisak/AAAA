<?php

namespace App\Http\Controllers\Eksternal;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    private function jadwalQuery($idPengujiEksternal)
    {
        return Jadwal::where('jenis_penguji', 'eksternal')
            ->where('id_penguji_eksternal', $idPengujiEksternal)
            ->where('jenis_station', 'ujian');
    }

    private function groupJadwalByOccurrence($jadwals)
    {
        return $jadwals
            ->groupBy(function ($item) {
                return $item->tanggal_ujian . '|' . $item->nomor_station . '|' . $item->id_sesi;
            })
            ->sortBy(function ($group) {
                $first = $group->first();
                return $first->tanggal_ujian
                    . '-' . str_pad($first->nomor_station, 3, '0', STR_PAD_LEFT)
                    . '-' . str_pad($first->id_sesi, 3, '0', STR_PAD_LEFT);
            })
            ->values();
    }

    private function getPeriodes($idPengujiEksternal)
    {
        $jadwals = $this->jadwalQuery($idPengujiEksternal)
            ->with([
                'pendaftaran.mahasiswa.programStudi',
                'pendaftaran.periode',
                'ruangan',
                'sesi',
                'soal.kategoriTema',
                'presensi.nilai',
            ])
            ->orderBy('tanggal_ujian')
            ->orderBy('nomor_station')
            ->get();

        return $jadwals
            ->groupBy(function ($item) {
                $periode = $item->pendaftaran->periode;
                return (string) ($periode->id_periode ?? 'tanpa-periode');
            })
            ->map(function ($items) {
                $periode = $items->first()->pendaftaran->periode;
                $total = $items->count();
                $done = $items->filter(function ($item) {
                    $presensi = $item->presensi;
                    return $presensi && ($presensi->status_presensi !== 'hadir' || $presensi->nilai);
                })->count();

                return [
                    'id_periode' => $periode->id_periode ?? null,
                    'nama_periode' => $periode->nama_periode ?? 'Tanpa Periode',
                    'tahun_akademik' => $periode->tahun_akademik ?? '-',
                    'semester' => $periode->semester ?? '-',
                    'selesai' => $total > 0 && $done >= $total,
                    'total_station' => $items->pluck('nomor_station')->unique()->count(),
                    'total_jadwal' => $total,
                    'groups' => $this->groupJadwalByOccurrence($items),
                ];
            })
            ->sortBy(function ($periode) {
                return $periode['groups']->first()->first()->tanggal_ujian ?? '9999-12-31';
            })
            ->values();
    }

    public function index()
    {
        $idPengujiEksternal = Auth::guard('eksternal')->id();

        $periodes = $this->getPeriodes($idPengujiEksternal)
            ->filter(function ($periode) {
                return !$periode['selesai'];
            })
            ->values();

        return view('eksternal.jadwal.index', compact('periodes'));
    }

    public function riwayat()
    {
        $idPengujiEksternal = Auth::guard('eksternal')->id();

        $periodes = $this->getPeriodes($idPengujiEksternal)
            ->filter(function ($periode) {
                return $periode['selesai'];
            })
            ->values();

        return view('eksternal.jadwal.riwayat', compact('periodes'));
    }
}
