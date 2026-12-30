<?php

namespace App\Http\Controllers;

use App\Models\Hasil;
use App\Models\Kriteria;
use App\Models\Lowongan;
use App\Services\AnalisisService;
use App\Services\SawService;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request, SawService $saw, AnalisisService $analisis)
    {
        $daftar = Lowongan::latest('id')->get();
        $lowongan = $this->pilihLowongan($request, $daftar);
        $hasil = $lowongan ? $this->hasil($lowongan) : collect();

        return view('laporan.index', [
            'daftar' => $daftar,
            'lowongan' => $lowongan,
            'hasil' => $hasil,
            'usang' => $hasil->isNotEmpty() && $this->usang($lowongan, $hasil, $saw),
            'kesimpulan' => $hasil->isNotEmpty() ? $this->kesimpulan($lowongan, $saw, $analisis) : null,
        ]);
    }

    public function cetak(Lowongan $lowongan, SawService $saw, AnalisisService $analisis)
    {
        $hasil = $this->hasil($lowongan);
        abort_if($hasil->isEmpty(), 404);

        return view('laporan.cetak', [
            'lowongan' => $lowongan,
            'hasil' => $hasil,
            'kriteria' => Kriteria::orderBy('kode')->get(),
            'usang' => $this->usang($lowongan, $hasil, $saw),
            'kesimpulan' => $this->kesimpulan($lowongan, $saw, $analisis),
        ]);
    }

    public function keputusan(Request $request, Hasil $hasil)
    {
        $data = $request->validate(['keputusan' => ['required', 'in:menunggu,diterima,ditolak']]);
        $lowongan = $hasil->kandidat->lowongan;

        $diterima = $lowongan->hasil()->where('keputusan', 'diterima')->where('hasil.id', '!=', $hasil->id)->count();
        if ($data['keputusan'] === 'diterima' && $diterima >= $lowongan->kuota) {
            return back()->with('gagal', "Kuota {$lowongan->posisi} sudah terisi ({$lowongan->kuota} orang).");
        }

        $hasil->timestamps = false; // updated_at dipakai sebagai tanggal perhitungan
        $hasil->update($data);

        return back()->with('sukses', "Keputusan untuk {$hasil->kandidat->nama} disimpan.");
    }

    private function hasil(Lowongan $lowongan)
    {
        // Analisis mendahulukan ID kandidat yang lebih kecil saat skor seri.
        return $lowongan->hasil()->with('kandidat')->orderBy('peringkat')->orderBy('hasil.kandidat_id')->get();
    }

    /** Hasil uji kestabilan ranking, ditampilkan sebelum keputusan dipilih. */
    private function kesimpulan(Lowongan $lowongan, SawService $saw, AnalisisService $analisis): ?array
    {
        $data = $saw->untukLowongan($lowongan);

        return $data['saw'] ? $analisis->kesimpulan(
            $data['saw']['normalisasi'], $data['kriteria']->pluck('bobot', 'id')->all(), $lowongan->kuota
        ) : null;
    }

    /** True bila nilai atau bobot berubah sesudah ranking disimpan. */
    private function usang(Lowongan $lowongan, $hasil, SawService $saw): bool
    {
        $sekarang = $saw->untukLowongan($lowongan)['saw']['skor'] ?? [];

        return count($sekarang) !== $hasil->count()
            || $hasil->contains(fn ($h) => abs(($sekarang[$h->kandidat_id] ?? -1) - $h->skor) > 0.0000015);
    }
}
