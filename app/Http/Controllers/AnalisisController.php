<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Lowongan;
use App\Services\AnalisisService;
use App\Services\SawService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalisisController extends Controller
{
    public function index(Request $request, SawService $saw, AnalisisService $analisis)
    {
        $daftar = Lowongan::latest('id')->get();
        $lowongan = $this->pilihLowongan($request, $daftar);
        $data = $lowongan ? $saw->untukLowongan($lowongan) : [];
        $dasar = ['daftar' => $daftar, 'lowongan' => $lowongan] + $data;

        if (! ($data['saw'] ?? null)) {
            return view('analisis', $dasar);
        }

        $r = $data['saw']['normalisasi'];
        $kuota = $lowongan->kuota;
        $bobot = $data['kriteria']->pluck('bobot', 'id')->all();
        $skor = $analisis->skor($r, $bobot);
        $disarankan = array_slice(array_keys($skor), 0, $kuota);

        // Simulasi: skor kepentingan 0-100 dari pengguna, bawaannya bobot sekarang.
        $kepentingan = [];
        foreach ($bobot as $id => $w) {
            $isi = $request->input("p.$id");
            $kepentingan[$id] = is_numeric($isi) ? max(0, min(100, (float) $isi)) : round($w * 100, 2);
        }
        $simBobot = array_sum($kepentingan) > 0 ? $analisis->jadikanBobot($kepentingan) : null;

        // Optimasi: kriteria cost dipakai sebagai batas anggaran.
        $kriteriaCost = $data['kriteria']->where('jenis', 'cost')->values();
        $cost = $kriteriaCost->firstWhere('id', $request->integer('cost')) ?? $kriteriaCost->first();
        $optimasi = null;
        if ($cost) {
            $biaya = array_map(fn ($baris) => $baris[$cost->id], $data['matriks']);
            $biayaRanking = array_sum(array_map(fn ($i) => $biaya[$i], $disarankan));
            $isi = $request->input('anggaran');
            $anggaran = is_numeric($isi) ? max(0, (float) $isi) : round($biayaRanking * 0.9, 2);
            $optimasi = [
                'biaya' => $biaya,
                'anggaran' => $anggaran,
                'biayaRanking' => $biayaRanking,
                'skorRanking' => array_sum(array_map(fn ($i) => $skor[$i], $disarankan)),
                'hasil' => $analisis->optimasi($skor, $biaya, $kuota, $anggaran),
            ];
        }

        return view('analisis', $dasar + [
            'bobot' => $bobot,
            'skor' => $skor,
            'disarankan' => $disarankan,
            'rentang' => count($skor) > $kuota ? $analisis->rentangAman($r, $bobot, $kuota) : null,
            'metode' => [
                'Bobot sekarang' => $bobot,
                'Sama rata' => array_map(fn () => 1 / count($bobot), $bobot),
                'ROC' => $analisis->bobotRoc($bobot),
            ],
            'skorMetode' => fn (array $w) => $analisis->skor($r, $w),
            'variasi' => $variasi = in_array($request->integer('variasi'), [10, 20, 30], true) ? $request->integer('variasi') : 20,
            'kesimpulan' => $analisis->kesimpulan($r, $bobot, $kuota, $variasi / 100),
            'kepentingan' => $kepentingan,
            'simBobot' => $simBobot,
            'simSkor' => $simBobot ? $analisis->skor($r, $simBobot) : null,
            'kriteriaCost' => $kriteriaCost,
            'cost' => $cost,
            'optimasi' => $optimasi,
        ]);
    }

    /** Pakai bobot hasil simulasi sebagai bobot kriteria. */
    public function terapkan(Request $request, AnalisisService $analisis)
    {
        $kriteria = Kriteria::orderByDesc('bobot')->get();
        $request->validate(['p' => ['required', 'array'], 'p.*' => ['numeric', 'between:0,100']]);
        $kepentingan = $kriteria->mapWithKeys(fn ($k) => [$k->id => (float) $request->input("p.{$k->id}", 0)])->all();

        if (min($kepentingan) <= 0) {
            return back()->with('gagal', 'Bobot tidak diterapkan. Tiap kriteria harus lebih dari 0, atau hapus kriterianya di halaman Kriteria.');
        }

        // Bulatkan 4 desimal, selisih pembulatan dimasukkan ke bobot terbesar agar total tepat 1.
        $bobot = array_map(fn ($w) => round($w, 4), $analisis->jadikanBobot($kepentingan));
        $terbesar = array_search(max($bobot), $bobot, true);
        $bobot[$terbesar] = round($bobot[$terbesar] + 1 - array_sum($bobot), 4);

        DB::transaction(fn () => $kriteria->each(fn ($k) => $k->update(['bobot' => $bobot[$k->id]])));

        return redirect()->route('analisis.index', ['lowongan' => $request->integer('lowongan')])
            ->with('sukses', 'Bobot baru diterapkan untuk semua lowongan. Simpan ulang ranking agar laporan ikut berubah.');
    }
}
