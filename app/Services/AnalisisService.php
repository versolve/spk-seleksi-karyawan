<?php

namespace App\Services;

use Random\Engine\Mt19937;
use Random\Randomizer;

/**
 * Analisis sebelum keputusan akhir diambil.
 *
 * $r     : matriks normalisasi SAW [idKandidat => [idKriteria => nilai 0-1]]
 * $bobot : [idKriteria => bobot], totalnya 1
 * $kuota : jumlah orang yang akan diterima
 */
class AnalisisService
{
    public const PERCOBAAN = 1000;

    /** Skor V = jumlah (bobot x r), diurutkan dari yang terbesar. */
    public function skor(array $r, array $bobot): array
    {
        $skor = [];
        foreach ($r as $i => $baris) {
            $v = 0;
            foreach ($bobot as $j => $w) {
                $v += $w * $baris[$j];
            }
            $skor[$i] = round($v, 6);
        }
        arsort($skor);

        return $skor;
    }

    /** Ubah skor kepentingan (misalnya 0-100) menjadi bobot dengan total 1. */
    public function jadikanBobot(array $kepentingan): array
    {
        $total = array_sum($kepentingan);

        return array_map(fn ($x) => $x / $total, $kepentingan);
    }

    /** Bobot ROC (Rank Order Centroid) dari urutan prioritas bobot sekarang. */
    public function bobotRoc(array $bobot): array
    {
        arsort($bobot);
        $n = count($bobot);
        $roc = [];
        foreach (array_keys($bobot) as $urutan => $j) {
            $jumlah = 0;
            for ($k = $urutan + 1; $k <= $n; $k++) {
                $jumlah += 1 / $k;
            }
            $roc[$j] = $jumlah / $n;
        }

        return $roc;
    }

    /**
     * Evaluasi bobot (analisis sensitivitas).
     *
     * Satu bobot diubah menjadi w, bobot lain menyesuaikan secara proporsional agar
     * total tetap 1. Selisih skor dua kandidat menjadi garis lurus terhadap w:
     *     selisih(w) = w * a + (1 - w) * b
     * sehingga titik saat keduanya bertukar posisi adalah w = b / (b - a).
     *
     * @return array [idKriteria => ['bawah' => float, 'atas' => float]] rentang yang tidak mengubah pilihan
     */
    public function rentangAman(array $r, array $bobot, int $kuota): array
    {
        $urutan = array_keys($this->skor($r, $bobot));
        $terpilih = array_slice($urutan, 0, $kuota);
        $cadangan = array_slice($urutan, $kuota);

        $hasil = [];
        foreach ($bobot as $j => $w0) {
            $bawah = 0.0;
            $atas = 1.0;
            if ($w0 < 1) {
                $sisa = fn ($i) => array_sum(array_map(
                    fn ($k) => $k === $j ? 0 : $bobot[$k] * $r[$i][$k], array_keys($bobot)
                )) / (1 - $w0);

                foreach ($terpilih as $p) {
                    foreach ($cadangan as $q) {
                        $a = $r[$p][$j] - $r[$q][$j];
                        $b = $sisa($p) - $sisa($q);
                        if (abs($b - $a) < 1e-9) {
                            continue; // selisihnya tetap, tidak pernah bertukar
                        }
                        $w = $b / ($b - $a);
                        if ($w >= 0 && $w <= $w0 + 1e-9) {
                            $bawah = max($bawah, min($w, $w0));
                        }
                        if ($w <= 1 && $w >= $w0 - 1e-9) {
                            $atas = min($atas, max($w, $w0));
                        }
                    }
                }
            }
            $hasil[$j] = ['bawah' => $bawah, 'atas' => $atas];
        }

        return $hasil;
    }

    /**
     * Simulasi Monte Carlo: semua bobot digoyang acak sebesar +/- $variasi, lalu
     * dihitung seberapa sering tiap kandidat masuk kuota. Benih acak dibuat tetap
     * supaya hasilnya sama setiap kali dibuka.
     *
     * @return array [idKandidat => peluang 0-1]
     */
    public function peluangTerpilih(array $r, array $bobot, int $kuota, float $variasi = 0.2): array
    {
        $acak = new Randomizer(new Mt19937(2026));
        $terpilih = array_fill_keys(array_keys($this->skor($r, $bobot)), 0);

        for ($n = 0; $n < self::PERCOBAAN; $n++) {
            $uji = array_map(fn ($w) => $w * (1 - $variasi + 2 * $variasi * $acak->getInt(0, 1000000) / 1000000), $bobot);
            foreach (array_slice(array_keys($this->skor($r, $this->jadikanBobot($uji))), 0, $kuota) as $i) {
                $terpilih[$i]++;
            }
        }

        return array_map(fn ($x) => $x / self::PERCOBAAN, $terpilih);
    }

    /** Kesimpulan dari peluang terkecil di antara kandidat yang disarankan. */
    public function kesimpulan(array $r, array $bobot, int $kuota, float $variasi = 0.2): array
    {
        $peluang = $this->peluangTerpilih($r, $bobot, $kuota, $variasi);
        $terlemah = min(array_slice($peluang, 0, $kuota, true));

        return [
            'peluang' => $peluang,
            'terlemah' => $terlemah,
            'tingkat' => $terlemah >= 0.9 ? 'kuat' : ($terlemah >= 0.7 ? 'cukup' : 'rawan'),
        ];
    }

    /**
     * Optimasi: pilih paling banyak $kuota kandidat dengan total skor tertinggi dan
     * total biaya tidak melebihi $anggaran (knapsack 0/1, program dinamis).
     *
     * Untuk tiap jumlah orang hanya disimpan kombinasi yang tidak kalah, yaitu tidak ada
     * kombinasi lain yang lebih murah sekaligus skornya lebih tinggi.
     *
     * @return array{orang: array, skor: float, biaya: float}
     */
    public function optimasi(array $skor, array $biaya, int $kuota, float $anggaran): array
    {
        $kuota = min($kuota, count($skor));
        $daftar = array_fill(0, $kuota + 1, []);
        $daftar[0] = [['orang' => [], 'skor' => 0.0, 'biaya' => 0.0]];

        foreach ($skor as $i => $v) {
            for ($n = $kuota; $n >= 1; $n--) {
                foreach ($daftar[$n - 1] as $k) {
                    $total = round($k['biaya'] + $biaya[$i], 2);
                    if ($total <= $anggaran) {
                        $daftar[$n][] = ['orang' => [...$k['orang'], $i], 'skor' => $k['skor'] + $v, 'biaya' => $total];
                    }
                }
                usort($daftar[$n], fn ($x, $y) => [$x['biaya'], $y['skor']] <=> [$y['biaya'], $x['skor']]);
                $terbaik = -1;
                $daftar[$n] = array_values(array_filter($daftar[$n], function ($k) use (&$terbaik) {
                    if ($k['skor'] <= $terbaik) {
                        return false;
                    }
                    $terbaik = $k['skor'];

                    return true;
                }));
            }
        }

        $semua = array_merge(...$daftar);
        usort($semua, fn ($x, $y) => [$y['skor'], $x['biaya']] <=> [$x['skor'], $y['biaya']]);

        return $semua[0];
    }
}
