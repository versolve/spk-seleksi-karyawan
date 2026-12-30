<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Lowongan;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenilaianController extends Controller
{
    public function index(Request $request)
    {
        $daftar = Lowongan::latest('id')->get();
        $lowongan = $this->pilihLowongan($request, $daftar);

        return view('penilaian', [
            'daftar' => $daftar,
            'lowongan' => $lowongan,
            'kriteria' => Kriteria::orderBy('kode')->get(),
            'kandidat' => $lowongan ? $lowongan->kandidat()->with('penilaian')->orderBy('id')->get() : collect(),
        ]);
    }

    public function update(Request $request, Lowongan $lowongan)
    {
        $kandidat = $lowongan->kandidat()->pluck('nama', 'id');
        $kriteria = Kriteria::all();

        $aturan = $nama = [];
        foreach ($kandidat as $id => $namaKandidat) {
            foreach ($kriteria as $k) {
                $kunci = "nilai.$id.{$k->id}";
                $aturan[$kunci] = ['nullable', 'numeric', 'decimal:0,2', "between:{$k->nilai_min},{$k->nilai_maks}"];
                $nama[$kunci] = "{$k->nama} ({$namaKandidat})";
            }
        }
        $request->validate($aturan, [], $nama);

        DB::transaction(function () use ($request, $kandidat, $kriteria) {
            foreach ($kandidat as $id => $_) {
                foreach ($kriteria as $k) {
                    $kunci = ['kandidat_id' => $id, 'kriteria_id' => $k->id];
                    $nilai = $request->input("nilai.$id.{$k->id}");
                    $nilai === null
                        ? Penilaian::where($kunci)->delete()
                        : Penilaian::updateOrCreate($kunci, ['nilai' => $nilai]);
                }
            }
        });

        return redirect()->route('penilaian.index', ['lowongan' => $lowongan->id])->with('sukses', 'Nilai disimpan.');
    }
}
