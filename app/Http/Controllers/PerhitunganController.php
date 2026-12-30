<?php

namespace App\Http\Controllers;

use App\Models\Hasil;
use App\Models\Lowongan;
use App\Services\SawService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PerhitunganController extends Controller
{
    public function index(Request $request, SawService $saw)
    {
        $daftar = Lowongan::latest('id')->get();
        $lowongan = $this->pilihLowongan($request, $daftar);

        return view('perhitungan', ['daftar' => $daftar, 'lowongan' => $lowongan]
            + ($lowongan ? $saw->untukLowongan($lowongan) : []));
    }

    /** Simpan ranking sebagai laporan. Keputusan yang sudah dibuat tidak berubah. */
    public function simpan(Lowongan $lowongan, SawService $saw)
    {
        $hasil = $saw->untukLowongan($lowongan)['saw'];
        if (! $hasil) {
            return back()->with('gagal', 'Ranking belum bisa disimpan. Lengkapi nilai dan pastikan total bobot = 1.');
        }

        DB::transaction(function () use ($lowongan, $hasil) {
            Hasil::whereIn('kandidat_id', $lowongan->kandidat()->select('id'))
                ->whereNotIn('kandidat_id', array_keys($hasil['skor']))->delete();
            foreach ($hasil['skor'] as $id => $skor) {
                Hasil::updateOrCreate(['kandidat_id' => $id], ['skor' => $skor, 'peringkat' => $hasil['peringkat'][$id]])->touch();
            }
        });

        return redirect()->route('laporan.index', ['lowongan' => $lowongan->id])->with('sukses', 'Ranking disimpan ke laporan.');
    }
}
