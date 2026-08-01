<?php

namespace App\Http\Controllers\Transaksi;

use App\Exports\Peserta\PesertaExport;
use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Periode;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class PesertaController extends Controller
{
    public function index()
    {
        $periodes = Periode::orderBy('created_at', 'desc')->get()
            ->map(function ($periode) {
                $periode->total_peserta = Pendaftaran::where('id_periode', $periode->id_periode)
                    ->where('status_pendaftaran', 'disetujui')
                    ->count();

                return $periode;
            });

        return view('internal.peserta.index', compact('periodes'));
    }

    public function show($id_periode)
    {
        $periode = Periode::findOrFail($id_periode);

        $pendaftarans = Pendaftaran::with(['mahasiswa.programStudi'])
            ->where('id_periode', $id_periode)
            ->where('status_pendaftaran', 'disetujui')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('internal.peserta.show', compact('periode', 'pendaftarans'));
    }

    public function export($id_periode)
    {
        $periode = Periode::findOrFail($id_periode);

        $pendaftarans = Pendaftaran::with(['mahasiswa.programStudi'])
            ->where('id_periode', $id_periode)
            ->where('status_pendaftaran', 'disetujui')
            ->orderBy('created_at', 'asc')
            ->get();

        $fileName = 'Data-Peserta-' . Str::slug($periode->nama_periode) . '.xlsx';

        return Excel::download(new PesertaExport($pendaftarans), $fileName);
    }

    public function detail($id_pendaftaran)
    {
        $pendaftaran = Pendaftaran::with([
            'mahasiswa.programStudi',
            'periode',
            'berkasPendaftaran.syarat',
        ])->findOrFail($id_pendaftaran);

        return view('internal.peserta.detail', compact('pendaftaran'));
    }
}
