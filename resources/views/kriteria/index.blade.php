@extends('layout')
@section('judul', 'Kriteria')
@section('isi')
@php $f = fn ($n) => rtrim(rtrim(number_format($n, 4, ',', ''), '0'), ','); @endphp
<div class="judul"><h1>Kriteria dan bobot</h1><a class="tombol" href="{{ route('kriteria.create') }}">Tambah kriteria</a></div>
<p>Benefit: makin besar nilainya makin baik. Cost: makin kecil makin baik. Kriteria ini berlaku untuk semua lowongan.</p>
<div class="gulir">
<table>
    <thead><tr><th>Kode</th><th>Kriteria</th><th>Jenis</th><th class="angka">Rentang nilai</th><th class="angka">Bobot</th><th></th></tr></thead>
    <tbody>
    @forelse ($kriteria as $k)
        <tr>
            <td>{{ $k->kode }}</td>
            <th scope="row">{{ $k->nama }}<small class="redup">{{ $k->keterangan }}</small></th>
            <td>{{ ucfirst($k->jenis) }}</td>
            <td class="angka">{{ $f($k->nilai_min) }} – {{ $f($k->nilai_maks) }}</td>
            <td class="angka">{{ $f($k->bobot) }}</td>
            <td><div class="aksi">
                <a class="tombol lain" href="{{ route('kriteria.edit', $k) }}">Ubah</a>
                <form method="post" action="{{ route('kriteria.destroy', $k) }}" data-tanya="Hapus kriteria {{ $k->nama }} beserta semua nilainya?">@csrf @method('delete')<button class="hapus">Hapus</button></form>
            </div></td>
        </tr>
    @empty
        <tr><td colspan="6">Belum ada kriteria. Tambahkan yang pertama.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="pesan {{ $totalBobot === 1.0 ? 'sukses' : 'awas' }}">
    Total bobot {{ $f($totalBobot) }}.
    @if ($totalBobot < 1) Tambah {{ $f(1 - $totalBobot) }} lagi supaya ranking bisa dihitung.
    @elseif ($totalBobot > 1) Kurangi {{ $f($totalBobot - 1) }} supaya ranking bisa dihitung.
    @else Sudah tepat 1, ranking bisa dihitung. @endif
</div>
@endsection
