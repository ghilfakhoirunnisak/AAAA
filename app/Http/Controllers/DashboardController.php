<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\Mahasiswa;
use App\Models\Pendaftaran;
use App\Models\Periode;
use App\Models\Soal;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /** Maps an active role name to the dashboard partial that renders its stats. */
    private const ROLE_PARTIAL = [
        'Super-Admin' => 'lainnya',
        'Admin' => 'lainnya',
        'Dekan' => 'dekankaprodi',
        'Kaprodi' => 'dekankaprodi',
        'TU' => 'TU',
        'Penguji' => 'penguji',
        'Mahasiswa' => 'mahasiswa',
    ];

    public function index()
    {
        $user = Auth::user();
        $roleNames = method_exists($user, 'getRoleNames') ? $user->getRoleNames() : collect();

        $activeRole = session('active_role');
        if (!$activeRole || !$roleNames->contains($activeRole)) {
            $activeRole = $roleNames->first();
        }

        $partial = self::ROLE_PARTIAL[$activeRole] ?? 'lainnya';

        $data = match ($partial) {
            'dekankaprodi' => $this->statsDekanKaprodi(),
            'TU' => $this->statsTu(),
            'penguji' => $this->statsPenguji($user),
            'mahasiswa' => $this->statsMahasiswa($user),
            default => $this->statsAdmin(),
        };

        return view('internal.dashboard.index', array_merge(['partial' => $partial], $data));
    }

    private function periodeAktif()
    {
        return Periode::where('tanggal_selesai', '>=', Carbon::now()->toDateString())
            ->orderBy('tanggal_selesai', 'asc')
            ->first();
    }

    private function statsAdmin(): array
    {
        return [
            'totalMahasiswa' => Mahasiswa::count(),
            'totalDosen' => Dosen::count(),
            'totalPeriode' => Periode::count(),
            'totalSoal' => Soal::count(),
            'pendaftaranMenunggu' => Pendaftaran::where('status_pendaftaran', 'menunggu')->count(),
        ];
    }

    private function statsDekanKaprodi(): array
    {
        $periodeAktif = $this->periodeAktif();

        $totalUjian = 0;
        $selesaiUjian = 0;
        $ratingCounts = [0 => 0, 1 => 0, 2 => 0, 3 => 0];

        if ($periodeAktif) {
            $jadwalQuery = Jadwal::whereIn('id_pendaftaran', function ($q) use ($periodeAktif) {
                $q->select('id_pendaftaran')->from('pendaftaran')->where('id_periode', $periodeAktif->id_periode);
            })->where('jenis_station', 'ujian');

            $totalUjian = (clone $jadwalQuery)->count();
            $selesaiUjian = (clone $jadwalQuery)->whereHas('presensi', function ($q) {
                $q->where('status_presensi', '!=', 'hadir')->orWhereHas('nilai');
            })->count();

            (clone $jadwalQuery)->with('presensi.nilai')->get()->each(function ($jadwal) use (&$ratingCounts) {
                $nilai = $jadwal->presensi->nilai ?? null;
                if ($nilai && $nilai->global_rating !== null) {
                    $ratingCounts[(int) $nilai->global_rating]++;
                }
            });
        }

        return [
            'totalMahasiswa' => Mahasiswa::count(),
            'totalDosen' => Dosen::count(),
            'periodeAktif' => $periodeAktif,
            'pendaftaranMenunggu' => Pendaftaran::where('status_pendaftaran', 'menunggu')->count(),
            'totalUjian' => $totalUjian,
            'selesaiUjian' => $selesaiUjian,
            'persenSelesai' => $totalUjian > 0 ? round($selesaiUjian / $totalUjian * 100) : 0,
            'ratingCounts' => $ratingCounts,
        ];
    }

    private function statsTu(): array
    {
        return [
            'pendaftaranMenunggu' => Pendaftaran::where('status_pendaftaran', 'menunggu')->count(),
            'pendaftaranHariIni' => Pendaftaran::whereDate('created_at', Carbon::today())->count(),
            'totalMahasiswa' => Mahasiswa::count(),
            'periodeAktif' => $this->periodeAktif(),
        ];
    }

    private function statsPenguji($user): array
    {
        $dosen = $user->dosen ?? null;

        $jadwalQuery = Jadwal::where('jenis_station', 'ujian');
        if ($dosen) {
            $jadwalQuery->where('jenis_penguji', 'internal')->where('id_dosen', $dosen->id_dosen);
        } else {
            $jadwalQuery->whereRaw('1 = 0');
        }

        $totalStation = (clone $jadwalQuery)->distinct()->count('nomor_station');
        $totalMahasiswaDiuji = (clone $jadwalQuery)->distinct()->count('id_pendaftaran');
        $totalTugas = (clone $jadwalQuery)->count();
        $selesaiDinilai = (clone $jadwalQuery)->whereHas('presensi', function ($q) {
            $q->where('status_presensi', '!=', 'hadir')->orWhereHas('nilai');
        })->count();

        return [
            'totalStation' => $totalStation,
            'totalMahasiswaDiuji' => $totalMahasiswaDiuji,
            'totalTugas' => $totalTugas,
            'selesaiDinilai' => $selesaiDinilai,
            'menungguDinilai' => max($totalTugas - $selesaiDinilai, 0),
        ];
    }

    private function statsMahasiswa($user): array
    {
        $mahasiswa = $user->mahasiswa ?? null;
        $periodeAktif = $this->periodeAktif();

        $pendaftaranAktif = null;
        $totalJadwal = 0;
        if ($mahasiswa && $periodeAktif) {
            $pendaftaranAktif = Pendaftaran::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
                ->where('id_periode', $periodeAktif->id_periode)
                ->first();

            if ($pendaftaranAktif) {
                $totalJadwal = Jadwal::where('id_pendaftaran', $pendaftaranAktif->id_pendaftaran)
                    ->where('jenis_station', 'ujian')
                    ->count();
            }
        }

        return [
            'mahasiswa' => $mahasiswa,
            'periodeAktif' => $periodeAktif,
            'pendaftaranAktif' => $pendaftaranAktif,
            'totalJadwal' => $totalJadwal,
        ];
    }
}
