<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Sesi;
use Illuminate\Http\Request;

class SesiController extends Controller
{
    public function index()
    {
        $sesi = Sesi::orderBy('waktu_mulai', 'asc')->get();
        return view('internal.master.sesi.index', compact('sesi'));
    }

    public function create()
    {
        return view('internal.master.sesi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_sesi' => 'required|string|max:100|unique:sesi,nama_sesi,NULL,id_sesi,deleted_at,NULL',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
            'status' => 'required|in:aktif,nonaktif',
        ], [
            'nama_sesi.required' => 'Nama sesi wajib diisi.',
            'nama_sesi.string' => 'Nama sesi harus berupa teks.',
            'nama_sesi.max' => 'Nama sesi maksimal 100 karakter.',
            'nama_sesi.unique' => 'Nama sesi sudah digunakan.',
            'waktu_mulai.required' => 'Waktu mulai wajib diisi.',
            'waktu_selesai.required' => 'Waktu selesai wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus aktif atau nonaktif.',
        ]);

        Sesi::create([
            'nama_sesi' => $request->nama_sesi,
            'waktu_mulai' => $request->waktu_mulai,
            'waktu_selesai' => $request->waktu_selesai,
            'status' => $request->status,
        ]);

        return redirect()->route('sesi.index')->with('success', 'Sesi berhasil ditambahkan.');
    }

    public function edit($id_sesi)
    {
        $sesi = Sesi::findOrFail($id_sesi);
        return view('internal.master.sesi.edit', compact('sesi'));
    }

    public function update(Request $request, $id_sesi)
    {
        $sesi = Sesi::findOrFail($id_sesi);

        $request->validate([
            'nama_sesi' => 'required|string|max:100|unique:sesi,nama_sesi,' . $id_sesi . ',id_sesi,deleted_at,NULL',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
            'status' => 'required|in:aktif,nonaktif',
        ], [
            'nama_sesi.required' => 'Nama sesi wajib diisi.',
            'nama_sesi.string' => 'Nama sesi harus berupa teks.',
            'nama_sesi.max' => 'Nama sesi maksimal 100 karakter.',
            'nama_sesi.unique' => 'Nama sesi sudah digunakan.',
            'waktu_mulai.required' => 'Waktu mulai wajib diisi.',
            'waktu_selesai.required' => 'Waktu selesai wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus aktif atau nonaktif.',
        ]);

        $sesi->update([
            'nama_sesi' => $request->nama_sesi,
            'waktu_mulai' => $request->waktu_mulai,
            'waktu_selesai' => $request->waktu_selesai,
            'status' => $request->status,
        ]);

        return redirect()->route('sesi.index')->with('success', 'Sesi berhasil diperbarui.');
    }

    public function destroy($id_sesi)
    {
        $sesi = Sesi::findOrFail($id_sesi);

        if ($sesi->status === 'aktif') {
            $sesi->update(['status' => 'nonaktif']);
            return redirect()->route('sesi.index')->with('warning', 'Sesi berhasil dinonaktifkan.');
        }

        $sesi->delete();
        return redirect()->route('sesi.index')->with('success', 'Sesi berhasil dihapus.');
    }
}
