@extends('layout')
@section('judul', 'Perhitungan SAW')
@section('isi')
@php
    $f = fn ($n) => rtrim(rtrim(number_format($n, 4, ',', ''), '0'), ',');
    $d = fn ($n, $p = 4) => number_format($n, $p, ',', '');
@endphp
@if (! $lowongan) @include('bagian.tanpa-lowongan') @else
<div class="judul"><h1>Perhitungan SAW</h1>@include('bagian.pilih-lowongan')</div>

@if ($belumLengkap)
    <div class="pesan awas">Tidak ikut dihitung karena nilainya belum lengkap: {{ implode(', ', $belumLengkap) }}.
        @if (auth()->user()->isHrd()) <a href="{{ route('penilaian.index', ['lowongan' => $lowongan->id]) }}">Lengkapi nilai</a> @endif
    </div>
@endif

@if (! $saw)
    @if ($totalBobot !== 1.0)
        <div class="pesan awas">Total bobot kriteria {{ $f($totalBobot) }}, seharusnya 1. Ranking belum bisa dihitung.
            @if (auth()->user()->isHrd()) <a href="{{ route('kriteria.index') }}">Atur bobot</a> @endif</div>
    @else
        <p>Belum ada kandidat dengan nilai lengkap untuk {{ $lowongan->posisi }}.</p>
    @endif
@else
    <h2 style="margin-top:0">Ranking {{ $lowongan->posisi }}</h2>
    <div class="gulir">
    <table>
        <thead><tr><th>Peringkat</th><th>Kandidat</th><th class="angka">Skor V</th><th class="kolom-batang" style="width:40%"></th></tr></thead>
        <tbody>
        @foreach ($saw['skor'] as $id => $v)
            <tr class="peringkat-{{ $saw['peringkat'][$id] }}">
                <td><span class="nomor">{{ $saw['peringkat'][$id] }}</span></td>
                <th scope="row">{{ $kandidat[$id]->nama }}</th>
                <td class="angka"><strong>{{ $d($v) }}</strong></td>
                <td class="kolom-batang"><div class="batang" aria-hidden="true"><i style="width:{{ round($v * 100, 2) }}%"></i></div></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
    <p>Kuota posisi ini {{ $lowongan->kuota }} orang. Ranking ini rekomendasi, keputusan akhir ditentukan HRD atau pimpinan di Laporan.</p>
    <div class="aksi">
        <a class="tombol" href="{{ route('analisis.index', ['lowongan' => $lowongan->id]) }}">Analisis hasil ini</a>
        @if (auth()->user()->isHrd())
            <form method="post" action="{{ route('perhitungan.simpan', $lowongan) }}">@csrf<button class="lain">Simpan ke laporan</button></form>
        @endif
    </div>

    <h2>Langkah 1: Matriks keputusan (X)</h2>
    <p>Nilai asli tiap kandidat. Baris terakhir adalah pembagi: nilai maksimum untuk benefit, minimum untuk cost.</p>
    <div class="gulir">
    <table>
        <thead><tr><th>Kandidat</th>@foreach ($kriteria as $c)<th class="angka">{{ $c->kode }} {{ $c->nama }}<small>{{ $c->jenis }}</small></th>@endforeach</tr></thead>
        <tbody>
        @foreach ($matriks as $id => $baris)
            <tr><th scope="row">{{ $kandidat[$id]->nama }}</th>@foreach ($kriteria as $c)<td class="angka">{{ $f($baris[$c->id]) }}</td>@endforeach</tr>
        @endforeach
        </tbody>
        <tfoot><tr><th>Pembagi</th>@foreach ($kriteria as $c)<td class="angka">{{ $c->jenis === 'cost' ? 'min' : 'maks' }} {{ $f($saw['pembagi'][$c->id]) }}</td>@endforeach</tr></tfoot>
    </table>
    </div>

    <h2>Langkah 2: Normalisasi (R)</h2>
    <p>Benefit: r = nilai / maksimum. Cost: r = minimum / nilai.</p>
    <div class="gulir">
    <table>
        <thead><tr><th>Kandidat</th>@foreach ($kriteria as $c)<th class="angka">{{ $c->kode }}</th>@endforeach</tr></thead>
        <tbody>
        @foreach ($saw['normalisasi'] as $id => $baris)
            <tr><th scope="row">{{ $kandidat[$id]->nama }}</th>@foreach ($kriteria as $c)<td class="angka">{{ $d($baris[$c->id]) }}</td>@endforeach</tr>
        @endforeach
        </tbody>
    </table>
    </div>

    <h2>Langkah 3: Skor preferensi (V)</h2>
    <p>Tiap nilai normalisasi dikali bobotnya, lalu dijumlahkan.</p>
    <div class="gulir">
    <table>
        <thead><tr><th>Kandidat</th>@foreach ($kriteria as $c)<th class="angka">{{ $c->kode }}<small>bobot {{ $f($c->bobot) }}</small></th>@endforeach<th class="angka">Skor V</th></tr></thead>
        <tbody>
        @foreach ($saw['terbobot'] as $id => $baris)
            <tr><th scope="row">{{ $kandidat[$id]->nama }}</th>@foreach ($kriteria as $c)<td class="angka">{{ $d($baris[$c->id]) }}</td>@endforeach<td class="angka"><strong>{{ $d($saw['skor'][$id]) }}</strong></td></tr>
        @endforeach
        </tbody>
    </table>
    </div>
@endif
@endif
@endsection
