@extends('layout')
@section('judul', 'Penilaian')
@section('isi')
@php $f = fn ($n) => rtrim(rtrim(number_format($n, 2, ',', ''), '0'), ','); @endphp
@if (! $lowongan) @include('bagian.tanpa-lowongan') @else
<div class="judul"><h1>Penilaian</h1>@include('bagian.pilih-lowongan')</div>
@if ($errors->any())
    <div class="pesan gagal" role="alert"><p>Nilai belum disimpan:</p><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif
@if ($kriteria->isEmpty())
    <p>Belum ada kriteria. <a href="{{ route('kriteria.create') }}">Tambah kriteria</a> dulu.</p>
@elseif ($kandidat->isEmpty())
    <p>Belum ada kandidat untuk {{ $lowongan->posisi }}. <a href="{{ route('kandidat.create', ['lowongan' => $lowongan->id]) }}">Tambah kandidat</a> dulu.</p>
@else
<form method="post" action="{{ route('penilaian.update', $lowongan) }}">
    @csrf @method('put')
    <div class="gulir">
    <table>
        <thead><tr><th>Kandidat</th>@foreach ($kriteria as $c)<th class="angka">{{ $c->nama }}<small>{{ $f($c->nilai_min) }} – {{ $f($c->nilai_maks) }}</small></th>@endforeach</tr></thead>
        <tbody>
        @foreach ($kandidat as $k)
            @php $nilai = $k->penilaian->pluck('nilai', 'kriteria_id'); @endphp
            <tr>
                <th scope="row">{{ $k->nama }}</th>
                @foreach ($kriteria as $c)
                    <td class="angka"><input type="number" step="0.01" min="{{ $c->nilai_min }}" max="{{ $c->nilai_maks }}" name="nilai[{{ $k->id }}][{{ $c->id }}]" value="{{ old("nilai.{$k->id}.{$c->id}", $nilai[$c->id] ?? '') }}" aria-label="{{ $c->nama }} untuk {{ $k->nama }}" @error("nilai.{$k->id}.{$c->id}") aria-invalid="true" @enderror></td>
                @endforeach
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
    <div class="aksi"><button>Simpan nilai</button><a class="tombol lain" href="{{ route('perhitungan.index', ['lowongan' => $lowongan->id]) }}">Lihat perhitungan</a></div>
</form>
<h2>Panduan skala</h2>
<ul>@foreach ($kriteria as $c)<li><strong>{{ $c->nama }}</strong> ({{ $c->jenis }}): {{ $c->keterangan ?: 'nilai '.$f($c->nilai_min).' sampai '.$f($c->nilai_maks) }}</li>@endforeach</ul>
@endif
@endif
@endsection
