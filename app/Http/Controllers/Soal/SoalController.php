<?php

namespace App\Http\Controllers\Soal;

use App\Http\Controllers\Controller;
use App\Models\Soal;
use App\Models\Periode;
use App\Models\KategoriTema;
use App\Models\Kompetensi;
use App\Models\Alat;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class SoalController extends Controller
{
    public function index(Request $request)
    {
        if ($request->has('id_periode')) {
            $periode = Periode::findOrFail($request->id_periode);
            $soal = Soal::with(['kategoriTema'])->where('id_periode', $request->id_periode)->get();
            return view('internal.soal.list', compact('soal', 'periode'));
        }

        $totalPeriode = Periode::count();
        $totalSoal = Soal::count();
        $activePeriode = Periode::where('tanggal_mulai', '<=', now()->toDateString())
            ->where('tanggal_selesai', '>=', now()->toDateString())
            ->first();
        $activePeriodeSoalCount = 0;
        if ($activePeriode) {
            $activePeriodeSoalCount = Soal::where('id_periode', $activePeriode->id_periode)->count();
        }
        $totalRuangan = Ruangan::count();
        $periode = Periode::withCount('soal')->orderBy('created_at', 'desc')->get();

        return view('internal.soal.index', compact(
            'totalPeriode', 
            'totalSoal', 
            'activePeriode', 
            'activePeriodeSoalCount', 
            'totalRuangan', 
            'periode'
        ));
    }

    public function create()
    {
        $periode = Periode::orderBy('nama_periode', 'asc')->get();
        $kategoriTema = KategoriTema::where('status', 'aktif')->orderBy('nama_kategori_tema', 'asc')->get();
        $kompetensi = Kompetensi::where('status', 'aktif')->orderBy('nama_kompetensi', 'asc')->get();
        $alat = Alat::orderBy('nama_alat', 'asc')->get();

        return view('internal.soal.create', compact('periode', 'kategoriTema', 'kompetensi', 'alat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_periode' => 'required|exists:periode,id_periode',
            'id_kategori_tema' => 'nullable|exists:kategori_tema,id_kategori_tema',
            'judul_tema' => 'required|string|max:150',
            'waktu_tema' => 'required|integer|min:1',
            'tujuan_tema' => 'required|string',
            'skenario_klinik' => 'required|string',
            'tugas' => 'required|string',
            'instruksi_penguji' => 'required|string',
            'instruksi_klien_standar' => 'nullable|string',
            'setting_station' => 'required|string',
            'gambar_setting_station' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status_laboran' => 'required|in:ada,tidak_ada',
            'tugas_laboran' => 'nullable|string',
            'penulis' => 'nullable|string|max:100',
            'referensi' => 'nullable|string',
            'kompetensi' => 'nullable|array',
            'alat' => 'nullable|array',
        ], [
            'id_periode.required' => 'Periode wajib dipilih.',
            'id_periode.exists' => 'Periode tidak valid.',
            'judul_tema.required' => 'Judul tema wajib diisi.',
            'judul_tema.max' => 'Judul tema maksimal 150 karakter.',
            'waktu_tema.required' => 'Waktu tema wajib diisi.',
            'waktu_tema.integer' => 'Waktu tema harus berupa angka.',
            'tujuan_tema.required' => 'Tujuan tema wajib diisi.',
            'skenario_klinik.required' => 'Skenario klinik wajib diisi.',
            'tugas.required' => 'Tugas wajib diisi.',
            'instruksi_penguji.required' => 'Instruksi penguji wajib diisi.',
            'setting_station.required' => 'Setting station wajib diisi.',
            'gambar_setting_station.image' => 'File harus berupa gambar.',
            'gambar_setting_station.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif.',
            'gambar_setting_station.max' => 'Ukuran gambar maksimal 2MB.',
            'status_laboran.required' => 'Status laboran wajib dipilih.',
            'status_laboran.in' => 'Status laboran tidak valid.',
        ]);

        $filePath = null;
        if ($request->hasFile('gambar_setting_station')) {
            $filePath = $request->file('gambar_setting_station')->store('gambar_setting_station', 'public');
        }

        $soal = Soal::create([
            'id_periode' => $request->id_periode,
            'id_kategori_tema' => $request->id_kategori_tema,
            'judul_tema' => $request->judul_tema,
            'waktu_tema' => $request->waktu_tema,
            'tujuan_tema' => $request->tujuan_tema,
            'skenario_klinik' => $request->skenario_klinik,
            'tugas' => $request->tugas,
            'instruksi_penguji' => $request->instruksi_penguji,
            'instruksi_klien_standar' => $request->instruksi_klien_standar,
            'setting_station' => $request->setting_station,
            'gambar_setting_station' => $filePath,
            'status_laboran' => $request->status_laboran,
            'tugas_laboran' => $request->tugas_laboran,
            'penulis' => $request->penulis,
            'referensi' => $request->referensi,
        ]);

        // Sync Kompetensi
        if ($request->has('kompetensi')) {
            $kompetensiData = [];
            foreach ($request->input('kompetensi') as $kompId => $pivotValues) {
                if (isset($pivotValues['checked']) && $pivotValues['checked'] == '1') {
                    $kompetensiData[$kompId] = [
                        'bobot' => $pivotValues['bobot'] ?? 0,
                        'skor_0' => $pivotValues['skor_0'] ?? null,
                        'skor_1' => $pivotValues['skor_1'] ?? null,
                        'skor_2' => $pivotValues['skor_2'] ?? null,
                        'skor_3' => $pivotValues['skor_3'] ?? null,
                    ];
                }
            }
            $soal->kompetensi()->sync($kompetensiData);
        }

        // Sync Alat
        if ($request->has('alat')) {
            $alatData = [];
            foreach ($request->input('alat') as $alatId => $pivotValues) {
                if (isset($pivotValues['checked']) && $pivotValues['checked'] == '1') {
                    $alatData[$alatId] = [
                        'jumlah' => $pivotValues['jumlah'] ?? 0,
                    ];
                }
            }
            $soal->alat()->sync($alatData);
        }

        return redirect()->route('soal.index', ['id_periode' => $soal->id_periode])->with('success', 'Soal berhasil ditambahkan.');
    }

    public function show($id_soal)
    {
        $soal = Soal::with(['periode', 'periode.programStudi', 'kategoriTema', 'alat', 'detailKompetensi.kompetensi'])
            ->findOrFail($id_soal);

        return view('internal.soal.show', compact('soal'));
    }

    public function exportPdf($id_soal)
    {
        $soal = Soal::with(['periode', 'periode.programStudi', 'kategoriTema', 'alat', 'detailKompetensi.kompetensi'])
            ->findOrFail($id_soal);

        $logoPath = public_path('assets3/images/unuja.png');
        $logoPath = file_exists($logoPath) ? $logoPath : null;

        $settingImagePath = null;
        if ($soal->gambar_setting_station) {
            $path = storage_path('app/public/' . $soal->gambar_setting_station);
            $settingImagePath = file_exists($path) ? $path : null;
        }

        $pdf = Pdf::loadView('internal.soal.pdf', compact('soal', 'logoPath', 'settingImagePath'))
            ->setPaper('a4', 'portrait');

        $fileName = 'Soal-OSCE-' . \Illuminate\Support\Str::slug($soal->judul_tema) . '.pdf';

        return $pdf->stream($fileName);
    }

    public function edit($id_soal)
    {
        $soal = Soal::with(['kompetensi', 'alat'])->findOrFail($id_soal);
        $periode = Periode::orderBy('nama_periode', 'asc')->get();
        $kategoriTema = KategoriTema::where('status', 'aktif')->orderBy('nama_kategori_tema', 'asc')->get();
        $kompetensi = Kompetensi::where('status', 'aktif')->orderBy('nama_kompetensi', 'asc')->get();
        $alat = Alat::orderBy('nama_alat', 'asc')->get();

        return view('internal.soal.edit', compact('soal', 'periode', 'kategoriTema', 'kompetensi', 'alat'));
    }

    public function update(Request $request, $id_soal)
    {
        $soal = Soal::findOrFail($id_soal);

        $request->validate([
            'id_periode' => 'required|exists:periode,id_periode',
            'id_kategori_tema' => 'nullable|exists:kategori_tema,id_kategori_tema',
            'judul_tema' => 'required|string|max:150',
            'waktu_tema' => 'required|integer|min:1',
            'tujuan_tema' => 'required|string',
            'skenario_klinik' => 'required|string',
            'tugas' => 'required|string',
            'instruksi_penguji' => 'required|string',
            'instruksi_klien_standar' => 'nullable|string',
            'setting_station' => 'required|string',
            'gambar_setting_station' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status_laboran' => 'required|in:ada,tidak_ada',
            'tugas_laboran' => 'nullable|string',
            'penulis' => 'nullable|string|max:100',
            'referensi' => 'nullable|string',
            'kompetensi' => 'nullable|array',
            'alat' => 'nullable|array',
        ], [
            'id_periode.required' => 'Periode wajib dipilih.',
            'id_periode.exists' => 'Periode tidak valid.',
            'judul_tema.required' => 'Judul tema wajib diisi.',
            'judul_tema.max' => 'Judul tema maksimal 150 karakter.',
            'waktu_tema.required' => 'Waktu tema wajib diisi.',
            'waktu_tema.integer' => 'Waktu tema harus berupa angka.',
            'tujuan_tema.required' => 'Tujuan tema wajib diisi.',
            'skenario_klinik.required' => 'Skenario klinik wajib diisi.',
            'tugas.required' => 'Tugas wajib diisi.',
            'instruksi_penguji.required' => 'Instruksi penguji wajib diisi.',
            'setting_station.required' => 'Setting station wajib diisi.',
            'gambar_setting_station.image' => 'File harus berupa gambar.',
            'gambar_setting_station.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif.',
            'gambar_setting_station.max' => 'Ukuran gambar maksimal 2MB.',
            'status_laboran.required' => 'Status laboran wajib dipilih.',
            'status_laboran.in' => 'Status laboran tidak valid.',
        ]);

        if ($request->hasFile('gambar_setting_station')) {
            if ($soal->gambar_setting_station) {
                Storage::disk('public')->delete($soal->gambar_setting_station);
            }
            $soal->gambar_setting_station = $request->file('gambar_setting_station')->store('gambar_setting_station', 'public');
        }

        $soal->update([
            'id_periode' => $request->id_periode,
            'id_kategori_tema' => $request->id_kategori_tema,
            'judul_tema' => $request->judul_tema,
            'waktu_tema' => $request->waktu_tema,
            'tujuan_tema' => $request->tujuan_tema,
            'skenario_klinik' => $request->skenario_klinik,
            'tugas' => $request->tugas,
            'instruksi_penguji' => $request->instruksi_penguji,
            'instruksi_klien_standar' => $request->instruksi_klien_standar,
            'setting_station' => $request->setting_station,
            'gambar_setting_station' => $soal->gambar_setting_station,
            'status_laboran' => $request->status_laboran,
            'tugas_laboran' => $request->tugas_laboran,
            'penulis' => $request->penulis,
            'referensi' => $request->referensi,
        ]);

        // Sync Kompetensi
        if ($request->has('kompetensi')) {
            $kompetensiData = [];
            foreach ($request->input('kompetensi') as $kompId => $pivotValues) {
                if (isset($pivotValues['checked']) && $pivotValues['checked'] == '1') {
                    $kompetensiData[$kompId] = [
                        'bobot' => $pivotValues['bobot'] ?? 0,
                        'skor_0' => $pivotValues['skor_0'] ?? null,
                        'skor_1' => $pivotValues['skor_1'] ?? null,
                        'skor_2' => $pivotValues['skor_2'] ?? null,
                        'skor_3' => $pivotValues['skor_3'] ?? null,
                    ];
                }
            }
            $soal->kompetensi()->sync($kompetensiData);
        } else {
            $soal->kompetensi()->detach();
        }

        // Sync Alat
        if ($request->has('alat')) {
            $alatData = [];
            foreach ($request->input('alat') as $alatId => $pivotValues) {
                if (isset($pivotValues['checked']) && $pivotValues['checked'] == '1') {
                    $alatData[$alatId] = [
                        'jumlah' => $pivotValues['jumlah'] ?? 0,
                    ];
                }
            }
            $soal->alat()->sync($alatData);
        } else {
            $soal->alat()->detach();
        }

        return redirect()->route('soal.index', ['id_periode' => $soal->id_periode])->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroy($id_soal)
    {
        $soal = Soal::findOrFail($id_soal);

        if ($soal->gambar_setting_station) {
            Storage::disk('public')->delete($soal->gambar_setting_station);
        }

        $id_periode = $soal->id_periode;
        $soal->delete();

        return redirect()->route('soal.index', ['id_periode' => $id_periode])->with('success', 'Soal berhasil dihapus.');
    }
}
