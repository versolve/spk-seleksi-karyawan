<?php

namespace App\Http\Controllers;

use App\Models\Kandidat;
use App\Models\Kriteria;
use App\Models\Lowongan;
use Illuminate\Http\Request;

class KandidatController extends Controller
{
    public function index(Request $request)
    {
        $daftar = Lowongan::latest('id')->get();
        $lowongan = $this->pilihLowongan($request, $daftar);

        return view('kandidat.index', [
            'daftar' => $daftar,
            'lowongan' => $lowongan,
            'kandidat' => $lowongan ? $lowongan->kandidat()->withCount('penilaian')->orderBy('id')->get() : collect(),
            'jumlahKriteria' => Kriteria::count(),
        ]);
    }

    public function create(Request $request)
    {
        return view('kandidat.form', [
            'kandidat' => new Kandidat(['lowongan_id' => $request->integer('lowongan')]),
            'daftar' => Lowongan::latest('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $kandidat = Kandidat::create($this->validasi($request));

        return redirect()->route('kandidat.index', ['lowongan' => $kandidat->lowongan_id])->with('sukses', 'Kandidat ditambahkan.');
    }

    public function edit(Kandidat $kandidat)
    {
        return view('kandidat.form', ['kandidat' => $kandidat, 'daftar' => Lowongan::latest('id')->get()]);
    }

    public function update(Request $request, Kandidat $kandidat)
    {
        $kandidat->fill($this->validasi($request));
        if ($kandidat->isDirty('lowongan_id')) {
            $kandidat->hasil()->delete(); // peringkat lama tidak berlaku di lowongan lain
        }
        $kandidat->save();

        return redirect()->route('kandidat.index', ['lowongan' => $kandidat->lowongan_id])->with('sukses', 'Kandidat diperbarui.');
    }

    public function destroy(Kandidat $kandidat)
    {
        $kandidat->delete();

        return redirect()->route('kandidat.index', ['lowongan' => $kandidat->lowongan_id])->with('sukses', 'Kandidat dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'lowongan_id' => ['required', 'exists:lowongan,id'],
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
