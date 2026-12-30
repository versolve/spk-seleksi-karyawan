@extends('layout')
@section('judul', 'Kandidat')
@section('isi')
@if (! $lowongan) @include('bagian.tanpa-lowongan') @else
<div class="judul"><h1>Kandidat</h1>
    <div class="aksi">@include('bagian.pilih-lowongan')<a class="tombol" href="{{ route('kandidat.create', ['lowongan' => $lowongan->id]) }}">Tambah kandidat</a></div>
</div>
<div class="gulir">
<table>
    <thead><tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Penilaian</th><th></th></tr></thead>
    <tbody>
    @forelse ($kandidat as $k)
        <tr>
            <th scope="row">{{ $k->nama }}@if ($k->catatan)<small class="redup">{{ $k->catatan }}</small>@endif</th>
            <td>{{ $k->email ?? '-' }}</td>
            <td>{{ $k->telepon ?? '-' }}</td>
            <td><span class="status {{ $k->penilaian_count >= $jumlahKriteria ? 'baik' : 'buruk' }}">{{ $k->penilaian_count >= $jumlahKriteria ? 'Lengkap' : $k->penilaian_count.' dari '.$jumlahKriteria }}</span></td>
            <td><div class="aksi">
                <a class="tombol lain" href="{{ route('kandidat.edit', $k) }}">Ubah</a>
                <form method="post" action="{{ route('kandidat.destroy', $k) }}" data-tanya="Hapus {{ $k->nama }} beserta nilainya?">@csrf @method('delete')<button class="hapus">Hapus</button></form>
            </div></td>
        </tr>
    @empty
        <tr><td colspan="5">Belum ada kandidat untuk {{ $lowongan->posisi }}.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endif
@endsection
