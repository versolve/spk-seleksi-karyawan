<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Lowongan;
use App\Services\SawService;

class DashboardController extends Controller
{
    public function __invoke(SawService $saw)
    {
        $hrd = auth()->user()->isHrd();
        $totalBobot = Kriteria::totalBobot();
        $tugas = [];

        if ($hrd && $totalBobot !== 1.0) {
            $tugas[] = ['Total bobot kriteria belum 1, ranking belum bisa dihitung.', 'Atur bobot', route('kriteria.index')];
        }

        $lowongan = Lowongan::where('status', 'dibuka')->with('hasil')->latest('id')->get();

        foreach ($lowongan as $l) {
            $data = $saw->untukLowongan($l);
            $l->jumlah_kandidat = $data['kandidat']->count();
            $l->jumlah_dinilai = count($data['matriks']);
            $l->juara = collect($data['saw']['skor'] ?? [])->take(3)->map(fn ($skor, $id) => [
                'nama' => $data['kandidat'][$id]->nama,
                'skor' => $skor,
                'peringkat' => $data['saw']['peringkat'][$id],
            ]);

            $param = ['lowongan' => $l->id];
            $sisaKuota = $l->kuota - $l->hasil->where('keputusan', 'diterima')->count();

            if ($hrd && $l->jumlah_kandidat === 0) {
                $tugas[] = ["{$l->posisi} belum punya kandidat.", 'Tambah kandidat', route('kandidat.create', $param)];
            }
            if ($hrd && $data['belumLengkap']) {
                $tugas[] = [count($data['belumLengkap'])." kandidat {$l->posisi} belum dinilai lengkap.", 'Isi nilai', route('penilaian.index', $param)];
            }
            if ($hrd && $data['saw'] && $l->hasil->isEmpty()) {
                $tugas[] = ["Ranking {$l->posisi} belum disimpan ke laporan.", 'Buka perhitungan', route('perhitungan.index', $param)];
            }
            if ($sisaKuota > 0 && $l->hasil->contains('keputusan', 'menunggu')) {
                $tugas[] = ["{$l->posisi} masih butuh {$sisaKuota} orang.", 'Tentukan keputusan', route('laporan.index', $param)];
            }
        }

        return view('dashboard', [
            'hrd' => $hrd,
            'lowongan' => $lowongan,
            'tugas' => $tugas,
            'kriteria' => Kriteria::orderByDesc('bobot')->get(),
            'ringkas' => [
                'Lowongan dibuka' => $lowongan->count(),
                'Kandidat' => $lowongan->sum('jumlah_kandidat'),
                'Sudah dinilai lengkap' => $lowongan->sum('jumlah_dinilai'),
                'Diterima' => $lowongan->sum(fn ($l) => $l->hasil->where('keputusan', 'diterima')->count()),
            ],
        ]);
    }
}
