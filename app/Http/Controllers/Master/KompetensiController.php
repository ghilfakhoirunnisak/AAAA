<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Kompetensi;
use Illuminate\Http\Request;

class KompetensiController extends Controller
{
    public function index()
    {
        $kompetensi = Kompetensi::orderBy('nama_kompetensi', 'asc')->get();
        return view('internal.master.kompetensi.index', compact('kompetensi'));
    }

    public function create()
    {
        return view('internal.master.kompetensi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kompetensi' => 'required|string|max:150|unique:kompetensi,nama_kompetensi,NULL,id_kompetensi,deleted_at,NULL',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ], [
            'nama_kompetensi.required' => 'Nama kompetensi wajib diisi.',
            'nama_kompetensi.string' => 'Nama kompetensi harus berupa teks.',
            'nama_kompetensi.max' => 'Nama kompetensi maksimal 150 karakter.',
            'nama_kompetensi.unique' => 'Nama kompetensi sudah digunakan.',
            'deskripsi.string' => 'Deskripsi harus berupa teks.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus aktif atau nonaktif.',
        ]);

        Kompetensi::create([
            'nama_kompetensi' => $request->nama_kompetensi,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        return redirect()->route('kompetensi.index')->with('success', 'Kompetensi berhasil ditambahkan.');
    }

    public function edit($id_kompetensi)
    {
        $kompetensi = Kompetensi::findOrFail($id_kompetensi);
        return view('internal.master.kompetensi.edit', compact('kompetensi'));
    }

    public function update(Request $request, $id_kompetensi)
    {
        $kompetensi = Kompetensi::findOrFail($id_kompetensi);

        $request->validate([
            'nama_kompetensi' => 'required|string|max:150|unique:kompetensi,nama_kompetensi,' . $id_kompetensi . ',id_kompetensi,deleted_at,NULL',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ], [
            'nama_kompetensi.required' => 'Nama kompetensi wajib diisi.',
            'nama_kompetensi.string' => 'Nama kompetensi harus berupa teks.',
            'nama_kompetensi.max' => 'Nama kompetensi maksimal 150 karakter.',
            'nama_kompetensi.unique' => 'Nama kompetensi sudah digunakan.',
            'deskripsi.string' => 'Deskripsi harus berupa teks.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus aktif atau nonaktif.',
        ]);

        $kompetensi->update([
            'nama_kompetensi' => $request->nama_kompetensi,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        return redirect()->route('kompetensi.index')->with('success', 'Kompetensi berhasil diperbarui.');
    }

    public function destroy($id_kompetensi)
    {
        $kompetensi = Kompetensi::findOrFail($id_kompetensi);

        if ($kompetensi->status === 'aktif') {
            $kompetensi->update(['status' => 'nonaktif']);
            return redirect()->route('kompetensi.index')->with('warning', 'Kompetensi berhasil dinonaktifkan.');
        }

        $kompetensi->delete();
        return redirect()->route('kompetensi.index')->with('success', 'Kompetensi berhasil dihapus.');
    }
}
