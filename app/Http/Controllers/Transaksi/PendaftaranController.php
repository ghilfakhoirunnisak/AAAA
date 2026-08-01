<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\BerkasPendaftaran;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Models\Periode;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PendaftaranController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->hasRole('Super-Admin')) {
            $pendaftaran = Pendaftaran::with(['mahasiswa', 'periode'])->get();
        } elseif ($user->mahasiswa) {
            $pendaftaran = Pendaftaran::with(['mahasiswa', 'periode'])
                ->where('id_mahasiswa', $user->mahasiswa->id_mahasiswa)
                ->get();
        } else {
            $pendaftaran = collect();
        }

        return view('internal.pendaftaran.index', compact('pendaftaran'));
    }

    public function create()
    {
        $user = Auth::user();
        $mahasiswa = $user->mahasiswa;
        $existingPendaftarans = collect();

        if ($mahasiswa) {
            $periodes = Periode::where('id_program_studi', $mahasiswa->id_program_studi)
                ->where('tanggal_selesai', '>=', now()->toDateString())
                ->orderBy('tanggal_selesai', 'asc')
                ->with('syarat')
                ->get();

            $existingPendaftarans = Pendaftaran::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
                ->get()
                ->keyBy('id_periode');
        } else {
            $periodes = Periode::where('tanggal_selesai', '>=', now()->toDateString())
                ->orderBy('tanggal_selesai', 'asc')
                ->with(['syarat', 'programStudi'])
                ->get();
        }

        return view('internal.pendaftaran.create', compact('periodes', 'existingPendaftarans'));
    }

    public function store(Request $request)
    {
        if (!$request->id_mahasiswa) {
            return redirect()->back()->withInput()->with('error', 'Pendaftaran gagal: Anda harus terdaftar sebagai Mahasiswa untuk melakukan pendaftaran.');
        }
        $mahasiswa = Mahasiswa::findOrFail($request->id_mahasiswa);

        $rules = [
            'id_periode' => 'required|exists:periode,id_periode',
            'id_mahasiswa' => 'required|exists:mahasiswa,id_mahasiswa',
            'setuju_tata_tertib' => 'required|accepted',
            'berkas' => 'required|array',
            'berkas.*' => 'required|file|mimes:pdf,png,jpg,jpeg|max:2048',
        ];

        if (!$mahasiswa->foto) {
            $rules['foto'] = 'required|image|mimes:jpeg,png,jpg|max:2048';
        } else {
            $rules['foto'] = 'nullable|image|mimes:jpeg,png,jpg|max:2048';
        }

        $messages = [
            'foto.required' => 'Foto mahasiswa wajib diunggah.',
            'foto.image' => 'Foto harus berupa file gambar.',
            'foto.mimes' => 'Format foto harus JPEG, PNG, atau JPG.',
            'foto.max' => 'Ukuran foto maksimal 2MB.',
            'setuju_tata_tertib.accepted' => 'Anda harus menyetujui tata tertib.',
            'berkas.required' => 'Seluruh berkas persyaratan wajib diunggah.',
            'berkas.*.required' => 'Berkas persyaratan wajib diunggah.',
            'berkas.*.file' => 'Berkas harus berupa file.',
            'berkas.*.mimes' => 'Format berkas harus PDF, PNG, JPG, atau JPEG.',
            'berkas.*.max' => 'Ukuran berkas maksimal 2MB.',
        ];

        $request->validate($rules, $messages);

        $requiredSyaratIds = DB::table('detail_syarat')
            ->where('id_periode', $request->id_periode)
            ->pluck('id_syarat')
            ->toArray();

        foreach ($requiredSyaratIds as $id_syarat) {
            if (!$request->hasFile("berkas.$id_syarat")) {
                return redirect()->back()->withInput()->with('error', 'Harap unggah seluruh berkas persyaratan yang wajib untuk periode ujian ini.');
            }
        }

        $exists = Pendaftaran::where('id_periode', $request->id_periode)
            ->where('id_mahasiswa', $request->id_mahasiswa)
            ->whereNotIn('status_pendaftaran', ['ditolak', 'dibatalkan'])
            ->exists();

        if ($exists) {
            return redirect()
                ->back()->withInput()
                ->with('error', 'Anda sudah mendaftar pada periode ujian OSCE ini.');
        }

        DB::beginTransaction();
        try {
            if ($request->hasFile('foto')) {
                $fotoPath = $request->file('foto')->store('mahasiswa/foto', 'public');
                $mahasiswa->update([
                    'foto' => $fotoPath
                ]);
            }

            $pendaftaran = Pendaftaran::create([
                'id_periode' => $request->id_periode,
                'id_mahasiswa' => $request->id_mahasiswa,
                'setuju_tata_tertib' => true,
                'status_pendaftaran' => 'menunggu',
            ]);

            foreach ($request->file('berkas') as $id_syarat => $file) {
                if (in_array($id_syarat, $requiredSyaratIds)) {
                    $filePath = $file->store('berkas-pendaftaran', 'public');

                    BerkasPendaftaran::create([
                        'id_pendaftaran' => $pendaftaran->id_pendaftaran,
                        'id_syarat' => $id_syarat,
                        'file' => $filePath,
                    ]);
                }
            }

            DB::commit();
            return redirect()
                ->route('pendaftaran.index')
                ->with('success', 'Pendaftaran ujian OSCE Anda berhasil dikirim.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal memproses pendaftaran: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $pendaftaran = Pendaftaran::with([
            'mahasiswa.programStudi',
            'periode',
            'berkasPendaftaran.syarat'
        ])->findOrFail($id);

        return view('internal.pendaftaran.show', compact('pendaftaran'));
    }

    public function destroy($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        if ($pendaftaran->status_pendaftaran != 'menunggu') {
            return redirect()->back()->with('error', 'Pendaftaran yang sudah diverifikasi tidak dapat dibatalkan.');
        }

        $pendaftaran->update(['status_pendaftaran' => 'dibatalkan']);
        return redirect()->route('pendaftaran.index')->with('success', 'Pendaftaran berhasil dibatalkan.');
    }
}
