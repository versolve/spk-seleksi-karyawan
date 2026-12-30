<?php

namespace App\Services;

use App\Models\Kriteria;
use App\Models\Lowongan;

/**
 * Perhitungan metode SAW (Simple Additive Weighting).
 *
 * 1. Matriks keputusan X : nilai kandidat i pada kriteria j
 * 2. Normalisasi R       : benefit r = x / max(x),  cost r = min(x) / x
 * 3. Skor preferensi V   : jumlah (bobot x r), skor terbesar = peringkat 1
 */
class SawService
{
    /**
     * @param  array  $matriks   [idKandidat => [idKriteria => nilai]]
     * @param  array  $kriteria  [idKriteria => ['jenis' => 'benefit|cost', 'bobot' => float]]
     * @return array{pembagi: array, normalisasi: array, terbobot: array, skor: array, peringkat: array}
     */
    public function hitung(array $matriks, array $kriteria): array
    {
        $pembagi = $normalisasi = $terbobot = $skor = [];

        foreach ($kriteria as $j => $k) {
            $kolom = array_column($matriks, $j);
            if ($kolom) {
                $pembagi[$j] = $k['jenis'] === 'cost' ? min($kolom) : max($kolom);
            }
        }

        foreach ($matriks as $i => $baris) {
            foreach ($kriteria as $j => $k) {
                $x = $baris[$j];
                $r = $k['jenis'] === 'cost'
                    ? ($x > 0 ? $pembagi[$j] / $x : 0)
                    : ($pembagi[$j] > 0 ? $x / $pembagi[$j] : 0);

                $normalisasi[$i][$j] = $r;
                $terbobot[$i][$j] = $k['bobot'] * $r;
            }
            $skor[$i] = round(array_sum($terbobot[$i]), 6);
        }

        arsort($skor);

        // Skor yang sama mendapat peringkat yang sama (1, 2, 2, 4).
        $peringkat = [];
        $urutan = 0;
        $sebelumnya = null;
        foreach ($skor as $i => $v) {
            $urutan++;
            $peringkat[$i] = $v === $sebelumnya ? $peringkat[$idSebelumnya] : $urutan;
            $sebelumnya = $v;
            $idSebelumnya = $i;
        }

        return compact('pembagi', 'normalisasi', 'terbobot', 'skor', 'peringkat');
    }

    /** Ambil data satu lowongan dari database, lalu hitung. */
    public function untukLowongan(Lowongan $lowongan): array
    {
        $kriteria = Kriteria::orderBy('kode')->get();
        $kandidat = $lowongan->kandidat()->with('penilaian')->orderBy('id')->get()->keyBy('id');

        $matriks = [];
        $belumLengkap = [];
        foreach ($kandidat as $k) {
            $nilai = $k->penilaian->pluck('nilai', 'kriteria_id')->all();
            if ($kriteria->every(fn ($c) => isset($nilai[$c->id]))) {
                $matriks[$k->id] = $nilai;
            } else {
                $belumLengkap[] = $k->nama;
            }
        }

        $totalBobot = Kriteria::totalBobot();
        $siap = $matriks && $kriteria->isNotEmpty() && $totalBobot === 1.0;

        return [
            'kriteria' => $kriteria,
            'kandidat' => $kandidat,
            'matriks' => $matriks,
            'belumLengkap' => $belumLengkap,
            'totalBobot' => $totalBobot,
            'saw' => $siap ? $this->hitung(
                $matriks,
                $kriteria->mapWithKeys(fn ($c) => [$c->id => ['jenis' => $c->jenis, 'bobot' => $c->bobot]])->all(),
            ) : null,
        ];
    }
}
