<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\KategoriTema;
use Illuminate\Http\Request;

class KategoriTemaController extends Controller
{
    public function index()
    {
        $kategoriTema = KategoriTema::orderBy('nama_kategori_tema', 'asc')->get();
        return view('internal.master.kategori-tema.index', compact('kategoriTema'));
    }

    public function create()
    {
        return view('internal.master.kategori-tema.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori_tema' => 'required|string|max:150|unique:kategori_tema,nama_kategori_tema,NULL,id_kategori_tema,deleted_at,NULL',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ], [
            'nama_kategori_tema.required' => 'Nama kategori tema wajib diisi.',
            'nama_kategori_tema.string' => 'Nama kategori tema harus berupa teks.',
            'nama_kategori_tema.max' => 'Nama kategori tema maksimal 150 karakter.',
            'nama_kategori_tema.unique' => 'Nama kategori tema sudah digunakan.',
            'deskripsi.string' => 'Deskripsi harus berupa teks.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus aktif atau nonaktif.',
        ]);

        KategoriTema::create([
            'nama_kategori_tema' => $request->nama_kategori_tema,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        return redirect()->route('kategori-tema.index')->with('success', 'Kategori tema berhasil ditambahkan.');
    }

    public function edit($id_kategori_tema)
    {
        $kategoriTema = KategoriTema::findOrFail($id_kategori_tema);
        return view('internal.master.kategori-tema.edit', compact('kategoriTema'));
    }

    public function update(Request $request, $id_kategori_tema)
    {
        $kategoriTema = KategoriTema::findOrFail($id_kategori_tema);

        $request->validate([
            'nama_kategori_tema' => 'required|string|max:150|unique:kategori_tema,nama_kategori_tema,' . $id_kategori_tema . ',id_kategori_tema,deleted_at,NULL',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ], [
            'nama_kategori_tema.required' => 'Nama kategori tema wajib diisi.',
            'nama_kategori_tema.string' => 'Nama kategori tema harus berupa teks.',
            'nama_kategori_tema.max' => 'Nama kategori tema maksimal 150 karakter.',
            'nama_kategori_tema.unique' => 'Nama kategori tema sudah digunakan.',
            'deskripsi.string' => 'Deskripsi harus berupa teks.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus aktif atau nonaktif.',
        ]);

        $kategoriTema->update([
            'nama_kategori_tema' => $request->nama_kategori_tema,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        return redirect()->route('kategori-tema.index')->with('success', 'Kategori tema berhasil diperbarui.');
    }

    public function destroy($id_kategori_tema)
    {
        $kategoriTema = KategoriTema::findOrFail($id_kategori_tema);

        if ($kategoriTema->status === 'aktif') {
            $kategoriTema->update(['status' => 'nonaktif']);
            return redirect()->route('kategori-tema.index')->with('warning', 'Kategori tema berhasil dinonaktifkan.');
        }

        $kategoriTema->delete();
        return redirect()->route('kategori-tema.index')->with('success', 'Kategori tema berhasil dihapus.');
    }
}
