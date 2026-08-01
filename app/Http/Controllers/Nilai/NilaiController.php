<?php

namespace App\Http\Controllers\Nilai;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Nilai;
use App\Models\NilaiHistory;
use App\Models\Rubrik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NilaiController extends Controller
{
    private const GLOBAL_RATING_MAP = [
        'tidak_lulus' => 0,
        'borderline' => 1,
        'lulus' => 2,
        'superior' => 3,
    ];

    public function store(Request $request, $id_jadwal)
    {
        $jadwal = Jadwal::with(['pendaftaran.periode', 'presensi.nilai.rubrik', 'soal.detailKompetensi'])
            ->findOrFail($id_jadwal);

        $routeName = match ($request->query('from')) {
            'riwayat' => 'penilaian.riwayat.show',
            'nilai' => 'nilai.show',
            default => 'penilaian.show',
        };
        $backUrl = route($routeName, $jadwal->pendaftaran->periode->id_periode);
        if ($request->query('panel')) {
            $backUrl .= '?panel=' . $request->query('panel');
        }

        if (!$jadwal->presensi || $jadwal->presensi->status_presensi !== 'hadir') {
            return redirect($backUrl)->with('error', 'Mahasiswa belum tercatat hadir, penilaian tidak dapat disimpan.');
        }

        $existingNilai = $jadwal->presensi->nilai;
        if ($existingNilai && $existingNilai->isLocked()) {
            return redirect($backUrl)->with('error', 'Penilaian sudah dikunci. Minta admin membuka penilaian untuk mengedit.');
        }

        $rules = [
            'global_rating' => 'required|in:tidak_lulus,borderline,lulus,superior',
            'catatan' => 'nullable|string|max:500',
        ];
        foreach ($jadwal->soal->detailKompetensi as $dk) {
            $rules['skor.' . $dk->id_detail_kompetensi] = 'required|integer|between:0,3';
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($validated, $jadwal, $existingNilai) {
            // Archive the current state before overwriting, so past submissions are never lost
            if ($existingNilai) {
                NilaiHistory::create([
                    'id_nilai' => $existingNilai->id_nilai,
                    'actual_mark' => $existingNilai->actual_mark,
                    'global_rating' => $existingNilai->global_rating,
                    'catatan' => $existingNilai->catatan,
                    'rubrik_snapshot' => $existingNilai->rubrik->map(function ($r) {
                        return [
                            'id_detail_kompetensi' => $r->id_detail_kompetensi,
                            'skor' => $r->skor,
                            'nilai_kompetensi' => $r->nilai_kompetensi,
                        ];
                    })->values()->all(),
                    'changed_by' => Auth::id(),
                    'archived_at' => now(),
                ]);
            }

            $total = 0;
            $rubrikRows = [];

            foreach ($jadwal->soal->detailKompetensi as $dk) {
                $skor = (int) $validated['skor'][$dk->id_detail_kompetensi];
                $nilaiKompetensi = $skor * $dk->bobot;
                $total += $nilaiKompetensi;

                $rubrikRows[$dk->id_detail_kompetensi] = [
                    'skor' => $skor,
                    'nilai_kompetensi' => $nilaiKompetensi,
                ];
            }

            $nilai = Nilai::updateOrCreate(
                ['id_presensi' => $jadwal->presensi->id_presensi],
                [
                    'actual_mark' => $total,
                    'global_rating' => self::GLOBAL_RATING_MAP[$validated['global_rating']],
                    'catatan' => $validated['catatan'] ?? null,
                    // Lock immediately after this submission; clear any unlock window that allowed it
                    'locked_at' => now(),
                    'locked_by' => Auth::id(),
                    'unlocked_until' => null,
                    'unlocked_by' => null,
                ]
            );

            foreach ($rubrikRows as $idDetailKompetensi => $data) {
                Rubrik::updateOrCreate(
                    ['id_nilai' => $nilai->id_nilai, 'id_detail_kompetensi' => $idDetailKompetensi],
                    $data
                );
            }
        });

        return redirect($backUrl)->with('success', 'Penilaian berhasil disimpan.');
    }

    public function unlock(Request $request, $id_jadwal)
    {
        $user = Auth::user();
        if ($user->hasRole('Penguji')) {
            abort(403, 'Penguji tidak dapat membuka kunci penilaian sendiri.');
        }

        $jadwal = Jadwal::with(['pendaftaran.periode', 'presensi.nilai'])->findOrFail($id_jadwal);
        $nilai = $jadwal->presensi->nilai ?? null;

        $routeName = match ($request->query('from')) {
            'riwayat' => 'penilaian.riwayat.show',
            'nilai' => 'nilai.show',
            default => 'penilaian.show',
        };
        $backUrl = route($routeName, $jadwal->pendaftaran->periode->id_periode);
        if ($request->query('panel')) {
            $backUrl .= '?panel=' . $request->query('panel');
        }

        if (!$nilai) {
            return redirect($backUrl)->with('error', 'Belum ada penilaian yang bisa dibuka.');
        }

        $nilai->update([
            'unlocked_until' => now()->addHours(1),
            'unlocked_by' => $user->id,
        ]);

        return redirect($backUrl)->with('success', 'Penilaian dibuka untuk diedit selama 1 jam.');
    }
}
