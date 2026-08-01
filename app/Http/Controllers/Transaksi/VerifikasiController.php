<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Periode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class VerifikasiController extends Controller
{
    public function index()
    {
        // 1. Menunggu Verifikasi
        $totalMenunggu = Pendaftaran::where('status_pendaftaran', 'menunggu')->count();

        // 2. Periode Aktif
        $periodeAktif = Periode::where('tanggal_selesai', '>=', Carbon::now()->toDateString())
            ->orderBy('tanggal_selesai', 'asc')
            ->first();

        // 3. Pendaftaran Hari Ini
        $totalHariIni = Pendaftaran::whereDate('created_at', Carbon::today())->count();

        // 4. Daftar Pendaftaran
        $pendaftarans = Pendaftaran::with(['mahasiswa.programStudi', 'periode'])
            ->where('status_pendaftaran', 'menunggu')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('internal.verifikasi.index', compact('totalMenunggu', 'periodeAktif', 'totalHariIni', 'pendaftarans'));
    }

    public function riwayat()
    {
        // 1. Statistik Riwayat
        $totalDisetujui = Pendaftaran::where('status_pendaftaran', 'disetujui')->count();
        $totalDitolak = Pendaftaran::where('status_pendaftaran', 'ditolak')->count();
        $totalDibatalkan = Pendaftaran::where('status_pendaftaran', 'dibatalkan')->count();
        $totalSemua = Pendaftaran::count();

        // 2. Daftar Riwayat (selain menunggu)
        $pendaftarans = Pendaftaran::with(['mahasiswa.programStudi', 'periode', 'verifiedBy'])
            ->whereIn('status_pendaftaran', ['disetujui', 'ditolak', 'dibatalkan'])
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('internal.verifikasi.riwayat', compact('totalDisetujui', 'totalDitolak', 'totalDibatalkan', 'totalSemua', 'pendaftarans'));
    }

    public function verifikasiBersama(Request $request)
    {
        $ids = $request->input('ids');
        if (empty($ids)) {
            return response()->json(['success' => false, 'message' => 'Tidak ada pendaftaran yang dipilih.']);
        }

        DB::beginTransaction();
        try {
            Pendaftaran::whereIn('id_pendaftaran', $ids)
                ->where('status_pendaftaran', 'menunggu')
                ->update([
                    'status_pendaftaran' => 'disetujui',
                    'verified_by' => auth()->id(),
                    'verified_at' => Carbon::now(),
                    'catatan_verifikasi' => 'Disetujui secara massal melalui verifikasi bersama.'
                ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => count($ids) . ' pendaftaran berhasil diverifikasi.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal memverifikasi: ' . $e->getMessage()]);
        }
    }

    public function bulkForm(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'exists:pendaftaran,id_pendaftaran',
        ], [
            'ids.required' => 'Pilih minimal satu pendaftaran terlebih dahulu.',
        ]);

        $pendaftarans = Pendaftaran::with(['mahasiswa.programStudi', 'periode', 'berkasPendaftaran.syarat'])
            ->whereIn('id_pendaftaran', $request->ids)
            ->where('status_pendaftaran', 'menunggu')
            ->orderBy('created_at', 'desc')
            ->get();

        if ($pendaftarans->isEmpty()) {
            return redirect()->route('verifikasi.index')
                ->with('error', 'Pendaftaran terpilih sudah tidak berstatus menunggu verifikasi.');
        }

        // Total syarat berkas yang wajib diunggah, per periode masing-masing pendaftaran.
        $totalSyaratByPeriode = [];
        foreach ($pendaftarans as $p) {
            if (!isset($totalSyaratByPeriode[$p->id_periode])) {
                $totalSyaratByPeriode[$p->id_periode] = $p->periode->syarat()->count();
            }
            $p->total_syarat = $totalSyaratByPeriode[$p->id_periode];
        }

        return view('internal.verifikasi.verifikasi', compact('pendaftarans'));
    }

    public function simpanBulk(Request $request)
    {
        $request->validate([
            'keputusan' => 'required|array|min:1',
            'keputusan.*.status' => 'required|in:disetujui,ditolak',
            'keputusan.*.catatan_verifikasi' => 'nullable|string|max:255',
        ], [
            'keputusan.required' => 'Tidak ada keputusan yang dikirim.',
            'keputusan.*.status.required' => 'Setiap mahasiswa terpilih harus diberi keputusan Setujui atau Tolak.',
        ]);

        DB::beginTransaction();
        try {
            $count = 0;
            foreach ($request->keputusan as $idPendaftaran => $data) {
                $pendaftaran = Pendaftaran::where('id_pendaftaran', $idPendaftaran)
                    ->where('status_pendaftaran', 'menunggu')
                    ->first();

                if (!$pendaftaran) {
                    continue;
                }

                $pendaftaran->update([
                    'status_pendaftaran' => $data['status'],
                    'catatan_verifikasi' => $data['catatan_verifikasi'] ?? null,
                    'verified_by' => auth()->id(),
                    'verified_at' => Carbon::now(),
                ]);
                $count++;
            }

            DB::commit();
            return redirect()->route('verifikasi.index')
                ->with('success', $count . ' pendaftaran berhasil diverifikasi.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()
                ->with('error', 'Gagal menyimpan keputusan: ' . $e->getMessage());
        }
    }

    public function show($id_pendaftaran)
    {
        $pendaftaran = Pendaftaran::with([
            'mahasiswa.programStudi',
            'periode',
            'berkasPendaftaran.syarat'
        ])->findOrFail($id_pendaftaran);

        return view('internal.verifikasi.show', compact('pendaftaran'));
    }

    public function verifikasi(Request $request, $id_pendaftaran)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'catatan_verifikasi' => 'nullable|string'
        ]);

        $pendaftaran = Pendaftaran::findOrFail($id_pendaftaran);
        $pendaftaran->update([
            'status_pendaftaran' => $request->status,
            'catatan_verifikasi' => $request->catatan_verifikasi,
            'verified_by' => auth()->id(),
            'verified_at' => Carbon::now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status pendaftaran berhasil diperbarui.'
        ]);
    }
}
