<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KriteriaController extends Controller
{
    public function index()
    {
        return view('kriteria.index', [
            'kriteria' => Kriteria::orderBy('kode')->get(),
            'totalBobot' => Kriteria::totalBobot(),
        ]);
    }

    public function create()
    {
        return view('kriteria.form', [
            'kriteria' => new Kriteria(['jenis' => 'benefit', 'nilai_min' => 0, 'nilai_maks' => 100]),
        ]);
    }

    public function store(Request $request)
    {
        Kriteria::create($this->validasi($request));

        return redirect()->route('kriteria.index')->with('sukses', 'Kriteria ditambahkan.');
    }

    public function edit(Kriteria $kriteria)
    {
        return view('kriteria.form', compact('kriteria'));
    }

    public function update(Request $request, Kriteria $kriteria)
    {
        $kriteria->update($this->validasi($request, $kriteria));

        return redirect()->route('kriteria.index')->with('sukses', 'Kriteria diperbarui.');
    }

    public function destroy(Kriteria $kriteria)
    {
        $kriteria->delete();

        return redirect()->route('kriteria.index')->with('sukses', 'Kriteria dihapus. Pastikan total bobot kembali 1.');
    }

    private function validasi(Request $request, ?Kriteria $kriteria = null): array
    {
        return $request->validate([
            'kode' => ['required', 'string', 'max:5', Rule::unique('kriteria')->ignore($kriteria)],
            'nama' => ['required', 'string', 'max:100'],
            'jenis' => ['required', 'in:benefit,cost'],
            'bobot' => ['required', 'numeric', 'gt:0', 'max:1', 'decimal:0,4'],
            // Nilai cost menjadi pembagi, jadi tidak boleh 0.
            'nilai_min' => ['required', 'numeric', 'decimal:0,2', $request->input('jenis') === 'cost' ? 'gt:0' : 'min:0'],
            'nilai_maks' => ['required', 'numeric', 'decimal:0,2', 'gt:nilai_min', 'max:99999999'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
