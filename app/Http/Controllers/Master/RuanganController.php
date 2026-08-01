<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    public function index()
    {
        $ruangan = Ruangan::orderBy('nama_ruangan', 'asc')->get();
        return view('internal.master.ruangan.index', compact('ruangan'));
    }

    public function create()
    {
        return view('internal.master.ruangan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_ruangan' => 'required|string|max:100|unique:ruangan,nama_ruangan,NULL,id_ruangan,deleted_at,NULL',
            'lokasi' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:0',
            'status' => 'required|in:aktif,nonaktif',
        ], [
            'nama_ruangan.required' => 'Nama ruangan wajib diisi.',
            'nama_ruangan.string' => 'Nama ruangan harus berupa teks.',
            'nama_ruangan.max' => 'Nama ruangan maksimal 100 karakter.',
            'nama_ruangan.unique' => 'Nama ruangan sudah digunakan.',
            'lokasi.required' => 'Lokasi wajib diisi.',
            'lokasi.string' => 'Lokasi harus berupa teks.',
            'lokasi.max' => 'Lokasi maksimal 255 karakter.',
            'kapasitas.required' => 'Kapasitas wajib diisi.',
            'kapasitas.integer' => 'Kapasitas harus berupa angka bulat.',
            'kapasitas.min' => 'Kapasitas minimal 0.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus aktif atau nonaktif.',
        ]);

        Ruangan::create([
            'nama_ruangan' => $request->nama_ruangan,
            'lokasi' => $request->lokasi,
            'kapasitas' => $request->kapasitas,
            'status' => $request->status,
        ]);

        return redirect()->route('ruangan.index')->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function edit($id_ruangan)
    {
        $ruangan = Ruangan::findOrFail($id_ruangan);
        return view('internal.master.ruangan.edit', compact('ruangan'));
    }

    public function update(Request $request, $id_ruangan)
    {
        $ruangan = Ruangan::findOrFail($id_ruangan);

        $request->validate([
            'nama_ruangan' => 'required|string|max:100|unique:ruangan,nama_ruangan,' . $id_ruangan . ',id_ruangan,deleted_at,NULL',
            'lokasi' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:0',
            'status' => 'required|in:aktif,nonaktif',
        ], [
            'nama_ruangan.required' => 'Nama ruangan wajib diisi.',
            'nama_ruangan.string' => 'Nama ruangan harus berupa teks.',
            'nama_ruangan.max' => 'Nama ruangan maksimal 100 karakter.',
            'nama_ruangan.unique' => 'Nama ruangan sudah digunakan.',
            'lokasi.required' => 'Lokasi wajib diisi.',
            'lokasi.string' => 'Lokasi harus berupa teks.',
            'lokasi.max' => 'Lokasi maksimal 255 karakter.',
            'kapasitas.required' => 'Kapasitas wajib diisi.',
            'kapasitas.integer' => 'Kapasitas harus berupa angka bulat.',
            'kapasitas.min' => 'Kapasitas minimal 0.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus aktif atau nonaktif.',
        ]);

        $ruangan->update([
            'nama_ruangan' => $request->nama_ruangan,
            'lokasi' => $request->lokasi,
            'kapasitas' => $request->kapasitas,
            'status' => $request->status,
        ]);

        return redirect()->route('ruangan.index')->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function destroy($id_ruangan)
    {
        $ruangan = Ruangan::findOrFail($id_ruangan);

        if ($ruangan->status === 'aktif') {
            $ruangan->update(['status' => 'nonaktif']);
            return redirect()->route('ruangan.index')->with('warning', 'Ruangan berhasil dinonaktifkan.');
        }

        $ruangan->delete();
        return redirect()->route('ruangan.index')->with('success', 'Ruangan berhasil dihapus.');
    }
}
