<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use App\Models\Lowongan;
use App\Models\Penilaian;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Akun demo dan data contoh (kandidat fiktif). */
    public function run(): void
    {
        User::create(['name' => 'Staf HRD', 'email' => 'hrd@spk.test', 'password' => 'password', 'role' => 'hrd']);
        User::create(['name' => 'Pimpinan', 'email' => 'pimpinan@spk.test', 'password' => 'password', 'role' => 'pimpinan']);

        $kriteria = collect([
            ['C1', 'Pendidikan', 'benefit', 0.15, 1, 5, '1 = SMA/SMK, 2 = D3, 3 = D4, 4 = S1, 5 = S2'],
            ['C2', 'Pengalaman', 'benefit', 0.25, 0, 40, 'Lama kerja di bidang terkait (tahun)'],
            ['C3', 'Tes kemampuan', 'benefit', 0.30, 0, 100, 'Skor tes 0-100'],
            ['C4', 'Wawancara', 'benefit', 0.20, 0, 100, 'Skor wawancara 0-100'],
            ['C5', 'Ekspektasi gaji', 'cost', 0.10, 1, 100, 'Dalam juta rupiah per bulan'],
        ])->map(fn ($k) => Kriteria::create(array_combine(
            ['kode', 'nama', 'jenis', 'bobot', 'nilai_min', 'nilai_maks', 'keterangan'], $k
        )));

        $data = [
            ['Staf Administrasi', 1, [
                'Andi Pratama' => [4, 2, 80, 75, 6],
                'Bunga Lestari' => [3, 4, 75, 90, 8],
                'Citra Maharani' => [4, 3, 90, 80, 7.5],
            ]],
            ['Staf IT Support', 2, [
                'Dimas Saputra' => [4, 3, 85, 78, 7],
                'Eka Wulandari' => [2, 5, 78, 84, 6.5],
                'Fajar Nugroho' => [4, 1, 92, 70, 6],
                'Gita Permata' => [5, 2, 88, 86, 9],
                'Hendra Wijaya' => [1, 6, 70, 72, 5.5],
                'Intan Safitri' => [4, 4, 82, 88, 7.5],
            ]],
        ];

        foreach ($data as [$posisi, $kuota, $kandidat]) {
            $lowongan = Lowongan::create(compact('posisi', 'kuota'));
            foreach ($kandidat as $nama => $nilai) {
                $k = $lowongan->kandidat()->create([
                    'nama' => $nama,
                    'email' => str($nama)->slug('.').'@example.com',
                ]);
                foreach ($kriteria as $i => $c) {
                    Penilaian::create(['kandidat_id' => $k->id, 'kriteria_id' => $c->id, 'nilai' => $nilai[$i]]);
                }
            }
        }
    }
}
