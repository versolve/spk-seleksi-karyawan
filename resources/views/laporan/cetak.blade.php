<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Seleksi {{ $lowongan->posisi }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@php $f = fn ($n) => rtrim(rtrim(number_format($n, 4, ',', ''), '0'), ','); @endphp
<main class="lembar lebar" style="max-width:820px">
    <div class="aksi tanpa-cetak" style="margin-bottom:24px">
        <button onclick="print()">Cetak atau simpan PDF</button>
        <a class="tombol lain" href="{{ route('laporan.index', ['lowongan' => $lowongan->id]) }}">Kembali</a>
    </div>
    @if ($usang)<div class="pesan awas">Data sudah berubah sejak ranking ini disimpan. Simpan ulang dari halaman Perhitungan sebelum mencetak.</div>@endif
    <h1>Laporan Hasil Seleksi Calon Karyawan</h1>
    <p>Posisi {{ $lowongan->posisi }}, kuota {{ $lowongan->kuota }} orang<br>Metode Simple Additive Weighting (SAW), dihitung {{ $hasil->max('updated_at')->translatedFormat('j F Y') }}</p>
    <h2>Kriteria penilaian</h2>
    <table>
        <thead><tr><th>Kode</th><th>Kriteria</th><th>Jenis</th><th class="angka">Bobot</th></tr></thead>
        <tbody>@foreach ($kriteria as $k)<tr><td>{{ $k->kode }}</td><td>{{ $k->nama }}</td><td>{{ ucfirst($k->jenis) }}</td><td class="angka">{{ $f($k->bobot) }}</td></tr>@endforeach</tbody>
    </table>
    <h2>Hasil ranking</h2>
    <table>
        <thead><tr><th>Peringkat</th><th>Kandidat</th><th class="angka">Skor</th><th>Keputusan</th></tr></thead>
        <tbody>@foreach ($hasil as $h)<tr><td>{{ $h->peringkat }}</td><td>{{ $h->kandidat->nama }}</td><td class="angka">{{ number_format($h->skor, 4, ',', '') }}</td><td>{{ ucfirst($h->keputusan) }}</td></tr>@endforeach</tbody>
    </table>
    @if ($kesimpulan && ! $usang)
        <h2>Evaluasi sebelum keputusan</h2>
        @include('bagian.kesimpulan', ['jumlah' => $hasil->count()])
    @endif
    <div style="margin:56px 0 0 auto;width:220px">
        <p>{{ now()->translatedFormat('j F Y') }}<br>Penanggung jawab,</p>
        <p style="margin-top:72px;border-top:1px solid">Nama dan tanda tangan</p>
    </div>
</main>
</body>
</html>
