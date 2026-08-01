<?php

namespace App\Http\Controllers\Jadwal;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalMahasiswaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $mahasiswa = $user->mahasiswa;

        if ($user->hasRole('Super-Admin')) {
            $pendaftarans = Pendaftaran::whereHas('jadwal')
                ->with(['mahasiswa', 'periode', 'jadwal'])
                ->get();
        } elseif ($mahasiswa) {
            $pendaftarans = Pendaftaran::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
                ->whereHas('jadwal')
                ->with(['mahasiswa', 'periode', 'jadwal'])
                ->get();
        } else {
            $pendaftarans = collect();
        }

        return view('internal.jadwal-mahasiswa.index', compact('pendaftarans'));
    }

    public function show($id_pendaftaran)
    {
        $user = Auth::user();
        $mahasiswa = $user->mahasiswa;

        // Find the pendaftaran record
        $pendaftaran = Pendaftaran::with(['mahasiswa.programStudi', 'periode'])
            ->findOrFail($id_pendaftaran);

        // Security check: if student, they can only view their own schedule
        if (!$user->hasRole('Super-Admin') && ($mahasiswa && $pendaftaran->id_mahasiswa !== $mahasiswa->id_mahasiswa)) {
            abort(403, 'Unauthorized action.');
        }

        // Get all schedules for this pendaftaran
        $jadwals = Jadwal::where('id_pendaftaran', $id_pendaftaran)
            ->with(['sesi', 'ruangan'])
            ->orderBy('nomor_station', 'asc')
            ->get();

        return view('internal.jadwal-mahasiswa.show', compact('pendaftaran', 'jadwals'));
    }
}
