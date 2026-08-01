<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Syarat;
use Illuminate\Http\Request;

class SyaratController extends Controller
{
    public function index()
    {
        $syarat = Syarat::orderBy('nama_syarat', 'asc')->get();
        return view('internal.master.syarat.index', compact('syarat'));
    }

    public function create()
    {
        return view('internal.master.syarat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_syarat' => 'required|string|max:100|unique:syarat,nama_syarat,NULL,id_syarat,deleted_at,NULL',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ], [
            'nama_syarat.required' => 'Nama syarat wajib diisi.',
            'nama_syarat.string' => 'Nama syarat harus berupa teks.',
            'nama_syarat.max' => 'Nama syarat maksimal 100 karakter.',
            'nama_syarat.unique' => 'Nama syarat sudah digunakan.',
            'deskripsi.string' => 'Deskripsi harus berupa teks.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus aktif atau nonaktif.',
        ]);

        Syarat::create([
            'nama_syarat' => $request->nama_syarat,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        return redirect()->route('syarat.index')->with('success', 'Syarat berhasil ditambahkan.');
    }

    public function edit($id_syarat)
    {
        $syarat = Syarat::findOrFail($id_syarat);
        return view('internal.master.syarat.edit', compact('syarat'));
    }

    public function update(Request $request, $id_syarat)
    {
        $syarat = Syarat::findOrFail($id_syarat);

        $request->validate([
            'nama_syarat' => 'required|string|max:100|unique:syarat,nama_syarat,' . $id_syarat . ',id_syarat,deleted_at,NULL',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ], [
            'nama_syarat.required' => 'Nama syarat wajib diisi.',
            'nama_syarat.string' => 'Nama syarat harus berupa teks.',
            'nama_syarat.max' => 'Nama syarat maksimal 100 karakter.',
            'nama_syarat.unique' => 'Nama syarat sudah digunakan.',
            'deskripsi.string' => 'Deskripsi harus berupa teks.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus aktif atau nonaktif.',
        ]);

        $syarat->update([
            'nama_syarat' => $request->nama_syarat,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        return redirect()->route('syarat.index')->with('success', 'Syarat berhasil diperbarui.');
    }

    public function destroy($id_syarat)
    {
        $syarat = Syarat::findOrFail($id_syarat);

        if ($syarat->status === 'aktif') {
            $syarat->update(['status' => 'nonaktif']);
            return redirect()->route('syarat.index')->with('warning', 'Syarat berhasil dinonaktifkan.');
        }

        $syarat->delete();
        return redirect()->route('syarat.index')->with('success', 'Syarat berhasil dihapus.');
    }
}
