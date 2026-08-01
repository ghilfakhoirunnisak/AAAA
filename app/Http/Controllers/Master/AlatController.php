<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    public function index()
    {
        $alat = Alat::orderBy('nama_alat', 'asc')->get();
        $totalAlat = $alat->count();
        $totalHabisPakai = $alat->where('jenis_alat', 'habis_pakai')->count();
        $totalNonHabisPakai = $alat->where('jenis_alat', 'non_habis_pakai')->count();

        return view('internal.master.alat.index', compact('alat', 'totalAlat', 'totalHabisPakai', 'totalNonHabisPakai'));
    }

    public function create()
    {
        return view('internal.master.alat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_alat' => 'nullable|string|max:50|unique:alat,kode_alat,NULL,id_alat,deleted_at,NULL',
            'nama_alat' => 'required|string|max:100|unique:alat,nama_alat,NULL,id_alat,deleted_at,NULL',
            'jenis_alat' => 'required|in:habis_pakai,non_habis_pakai',
            'satuan' => 'required|string|max:20',
            'deskripsi' => 'nullable|string',
        ], [
            'kode_alat.max' => 'Kode alat maksimal 50 karakter.',
            'kode_alat.unique' => 'Kode alat sudah digunakan.',
            'nama_alat.required' => 'Nama alat wajib diisi.',
            'nama_alat.string' => 'Nama alat harus berupa teks.',
            'nama_alat.max' => 'Nama alat maksimal 100 karakter.',
            'nama_alat.unique' => 'Nama alat sudah digunakan.',
            'jenis_alat.required' => 'Jenis alat wajib dipilih.',
            'jenis_alat.in' => 'Jenis alat harus berupa Habis Pakai atau Non-Habis Pakai.',
            'satuan.required' => 'Satuan wajib diisi.',
            'satuan.string' => 'Satuan harus berupa teks.',
            'satuan.max' => 'Satuan maksimal 20 karakter.',
            'deskripsi.string' => 'Deskripsi harus berupa teks.',
        ]);

        Alat::create([
            'kode_alat' => $request->kode_alat,
            'nama_alat' => $request->nama_alat,
            'jenis_alat' => $request->jenis_alat,
            'satuan' => $request->satuan,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('alat.index')->with('success', 'Alat berhasil ditambahkan.');
    }

    public function edit($id_alat)
    {
        $alat = Alat::findOrFail($id_alat);
        return view('internal.master.alat.edit', compact('alat'));
    }

    public function update(Request $request, $id_alat)
    {
        $alat = Alat::findOrFail($id_alat);

        $request->validate([
            'kode_alat' => 'nullable|string|max:50|unique:alat,kode_alat,' . $id_alat . ',id_alat,deleted_at,NULL',
            'nama_alat' => 'required|string|max:100|unique:alat,nama_alat,' . $id_alat . ',id_alat,deleted_at,NULL',
            'jenis_alat' => 'required|in:habis_pakai,non_habis_pakai',
            'satuan' => 'required|string|max:20',
            'deskripsi' => 'nullable|string',
        ], [
            'kode_alat.max' => 'Kode alat maksimal 50 karakter.',
            'kode_alat.unique' => 'Kode alat sudah digunakan.',
            'nama_alat.required' => 'Nama alat wajib diisi.',
            'nama_alat.string' => 'Nama alat harus berupa teks.',
            'nama_alat.max' => 'Nama alat maksimal 100 karakter.',
            'nama_alat.unique' => 'Nama alat sudah digunakan.',
            'jenis_alat.required' => 'Jenis alat wajib dipilih.',
            'jenis_alat.in' => 'Jenis alat harus berupa Habis Pakai atau Non-Habis Pakai.',
            'satuan.required' => 'Satuan wajib diisi.',
            'satuan.string' => 'Satuan harus berupa teks.',
            'satuan.max' => 'Satuan maksimal 20 karakter.',
            'deskripsi.string' => 'Deskripsi harus berupa teks.',
        ]);

        $alat->update([
            'kode_alat' => $request->kode_alat,
            'nama_alat' => $request->nama_alat,
            'jenis_alat' => $request->jenis_alat,
            'satuan' => $request->satuan,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('alat.index')->with('success', 'Alat berhasil diperbarui.');
    }

    public function destroy($id_alat)
    {
        $alat = Alat::findOrFail($id_alat);
        $alat->delete();
        return redirect()->route('alat.index')->with('success', 'Alat berhasil dihapus.');
    }
}
