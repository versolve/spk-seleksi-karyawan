<?php

namespace App\Http\Controllers;

use App\Models\Lowongan;
use Illuminate\Http\Request;

class LowonganController extends Controller
{
    public function index()
    {
        return view('lowongan.index', ['lowongan' => Lowongan::withCount('kandidat')->latest('id')->get()]);
    }

    public function create()
    {
        return view('lowongan.form', ['lowongan' => new Lowongan(['kuota' => 1, 'status' => 'dibuka'])]);
    }

    public function store(Request $request)
    {
        Lowongan::create($this->validasi($request));

        return redirect()->route('lowongan.index')->with('sukses', 'Lowongan ditambahkan.');
    }

    public function edit(Lowongan $lowongan)
    {
        return view('lowongan.form', compact('lowongan'));
    }

    public function update(Request $request, Lowongan $lowongan)
    {
        $lowongan->update($this->validasi($request));

        return redirect()->route('lowongan.index')->with('sukses', 'Lowongan diperbarui.');
    }

    public function destroy(Lowongan $lowongan)
    {
        $lowongan->delete();

        return redirect()->route('lowongan.index')->with('sukses', 'Lowongan dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'posisi' => ['required', 'string', 'max:100'],
            'kuota' => ['required', 'integer', 'min:1', 'max:1000'],
            'status' => ['required', 'in:dibuka,ditutup'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
