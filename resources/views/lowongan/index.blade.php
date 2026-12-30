@extends('layout')
@section('judul', 'Lowongan')
@section('isi')
<div class="judul"><h1>Lowongan</h1><a class="tombol" href="{{ route('lowongan.create') }}">Tambah lowongan</a></div>
<div class="gulir">
<table>
    <thead><tr><th>Posisi</th><th class="angka">Kuota</th><th class="angka">Kandidat</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($lowongan as $l)
        <tr>
            <th scope="row">{{ $l->posisi }}</th>
            <td class="angka">{{ $l->kuota }}</td>
            <td class="angka"><a href="{{ route('kandidat.index', ['lowongan' => $l->id]) }}">{{ $l->kandidat_count }}</a></td>
            <td><span class="status {{ $l->status === 'dibuka' ? 'baik' : '' }}">{{ ucfirst($l->status) }}</span></td>
            <td><div class="aksi">
                <a class="tombol lain" href="{{ route('lowongan.edit', $l) }}">Ubah</a>
                <form method="post" action="{{ route('lowongan.destroy', $l) }}" data-tanya="Hapus lowongan {{ $l->posisi }} beserta semua kandidat dan nilainya?">@csrf @method('delete')<button class="hapus">Hapus</button></form>
            </div></td>
        </tr>
    @empty
        <tr><td colspan="5">Belum ada lowongan. Tambahkan yang pertama.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
