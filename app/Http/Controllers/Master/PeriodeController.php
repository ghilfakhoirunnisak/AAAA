<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\ProgramStudi;
use App\Models\Syarat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PeriodeController extends Controller
{
    public function index()
    {
        $periode = Periode::with('programStudi')->orderBy('nama_periode', 'asc')->get();
        return view('internal.master.periode.index', compact('periode'));
    }

    public function create()
    {
        $programStudi = ProgramStudi::where('status', 'aktif')->orderBy('nama_program_studi', 'asc')->get();
        $syarat = Syarat::where('status', 'aktif')->orderBy('nama_syarat', 'asc')->get();
        return view('internal.master.periode.create', compact('programStudi', 'syarat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_program_studi' => 'required|exists:program_studi,id_program_studi',
            'nama_periode' => 'required|string|max:100',
            'tahun_akademik' => 'required|string|max:20',
            'semester' => 'required|in:ganjil,genap',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'file_tata_tertib' => 'required|file|mimes:pdf|max:2048',
            'id_syarat' => 'required|array',
            'id_syarat.*' => 'exists:syarat,id_syarat',
        ], [
            'id_program_studi.required' => 'Program studi wajib dipilih.',
            'id_program_studi.exists' => 'Program studi tidak valid.',
            'nama_periode.required' => 'Nama periode wajib diisi.',
            'nama_periode.max' => 'Nama periode maksimal 100 karakter.',
            'tahun_akademik.required' => 'Tahun akademik wajib diisi.',
            'tahun_akademik.max' => 'Tahun akademik maksimal 20 karakter.',
            'semester.required' => 'Semester wajib dipilih.',
            'semester.in' => 'Semester harus ganjil atau genap.',
            'tanggal_mulai.required' => 'Tanggal mulai pendaftaran wajib diisi.',
            'tanggal_mulai.date' => 'Format tanggal mulai tidak valid.',
            'tanggal_selesai.required' => 'Tanggal selesai pendaftaran wajib diisi.',
            'tanggal_selesai.date' => 'Format tanggal selesai tidak valid.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal mulai.',
            'file_tata_tertib.required' => 'File tata tertib wajib diunggah.',
            'file_tata_tertib.mimes' => 'File tata tertib harus berformat PDF.',
            'file_tata_tertib.max' => 'File tata tertib maksimal 2MB.',
            'id_syarat.required' => 'Syarat pendaftaran wajib dipilih minimal satu.',
            'id_syarat.array' => 'Format syarat pendaftaran tidak valid.',
            'id_syarat.*.exists' => 'Syarat pendaftaran yang dipilih tidak valid.',
        ]);

        $filePath = null;
        if ($request->hasFile('file_tata_tertib')) {
            $filePath = $request->file('file_tata_tertib')->store('tata_tertib', 'public');
        }

        $periode = Periode::create([
            'id_program_studi' => $request->id_program_studi,
            'nama_periode' => $request->nama_periode,
            'tahun_akademik' => $request->tahun_akademik,
            'semester' => $request->semester,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'file_tata_tertib' => $filePath,
        ]);

        $periode->syarat()->sync($request->id_syarat);

        return redirect()->route('periode.index')->with('success', 'Periode berhasil ditambahkan.');
    }

    public function edit($id_periode)
    {
        $periode = Periode::with('syarat')->findOrFail($id_periode);
        $programStudi = ProgramStudi::where('status', 'aktif')->orderBy('nama_program_studi', 'asc')->get();
        $syarat = Syarat::where('status', 'aktif')->orderBy('nama_syarat', 'asc')->get();
        return view('internal.master.periode.edit', compact('periode', 'programStudi', 'syarat'));
    }

    public function update(Request $request, $id_periode)
    {
        $periode = Periode::findOrFail($id_periode);

        $request->validate([
            'id_program_studi' => 'required|exists:program_studi,id_program_studi',
            'nama_periode' => 'required|string|max:100',
            'tahun_akademik' => 'required|string|max:20',
            'semester' => 'required|in:ganjil,genap',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'file_tata_tertib' => 'nullable|file|mimes:pdf|max:2048',
            'id_syarat' => 'required|array',
            'id_syarat.*' => 'exists:syarat,id_syarat',
        ], [
            'id_program_studi.required' => 'Program studi wajib dipilih.',
            'id_program_studi.exists' => 'Program studi tidak valid.',
            'nama_periode.required' => 'Nama periode wajib diisi.',
            'nama_periode.max' => 'Nama periode maksimal 100 karakter.',
            'tahun_akademik.required' => 'Tahun akademik wajib diisi.',
            'tahun_akademik.max' => 'Tahun akademik maksimal 20 karakter.',
            'semester.required' => 'Semester wajib dipilih.',
            'semester.in' => 'Semester harus ganjil atau genap.',
            'tanggal_mulai.required' => 'Tanggal mulai pendaftaran wajib diisi.',
            'tanggal_mulai.date' => 'Format tanggal mulai tidak valid.',
            'tanggal_selesai.required' => 'Tanggal selesai pendaftaran wajib diisi.',
            'tanggal_selesai.date' => 'Format tanggal selesai tidak valid.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal mulai.',
            'file_tata_tertib.mimes' => 'File tata tertib harus berformat PDF.',
            'file_tata_tertib.max' => 'File tata tertib maksimal 2MB.',
            'id_syarat.required' => 'Syarat pendaftaran wajib dipilih minimal satu.',
            'id_syarat.array' => 'Format syarat pendaftaran tidak valid.',
            'id_syarat.*.exists' => 'Syarat pendaftaran yang dipilih tidak valid.',
        ]);

        if ($request->hasFile('file_tata_tertib')) {
            if ($periode->file_tata_tertib) {
                Storage::disk('public')->delete($periode->file_tata_tertib);
            }
            $periode->file_tata_tertib = $request->file('file_tata_tertib')->store('tata_tertib', 'public');
        }

        $periode->update([
            'id_program_studi' => $request->id_program_studi,
            'nama_periode' => $request->nama_periode,
            'tahun_akademik' => $request->tahun_akademik,
            'semester' => $request->semester,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'file_tata_tertib' => $periode->file_tata_tertib,
        ]);

        $periode->syarat()->sync($request->id_syarat);

        return redirect()->route('periode.index')->with('success', 'Periode berhasil diperbarui.');
    }

    public function destroy($id_periode)
    {
        $periode = Periode::findOrFail($id_periode);

        if ($periode->file_tata_tertib) {
            Storage::disk('public')->delete($periode->file_tata_tertib);
        }

        $periode->delete();
        return redirect()->route('periode.index')->with('success', 'Periode berhasil dihapus.');
    }
}
