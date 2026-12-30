@extends('layout')
@section('judul', $kandidat->exists ? 'Ubah kandidat' : 'Tambah kandidat')
@section('isi')
@if ($daftar->isEmpty()) @include('bagian.tanpa-lowongan') @else
<div class="judul"><h1>{{ $kandidat->exists ? 'Ubah kandidat' : 'Tambah kandidat' }}</h1></div>
<form class="formulir" method="post" action="{{ $kandidat->exists ? route('kandidat.update', $kandidat) : route('kandidat.store') }}">
    @csrf @if ($kandidat->exists) @method('put') @endif
    @include('bagian.pilih', ['nama' => 'lowongan_id', 'label' => 'Lowongan', 'nilai' => $kandidat->lowongan_id, 'opsi' => $daftar->pluck('posisi', 'id')])
    @include('bagian.input', ['nama' => 'nama', 'label' => 'Nama lengkap', 'nilai' => $kandidat->nama, 'lain' => 'required maxlength=100'])
    <div class="dua">
        @include('bagian.input', ['nama' => 'email', 'label' => 'Email (opsional)', 'tipe' => 'email', 'nilai' => $kandidat->email])
        @include('bagian.input', ['nama' => 'telepon', 'label' => 'Telepon (opsional)', 'tipe' => 'tel', 'nilai' => $kandidat->telepon, 'lain' => 'maxlength=20'])
    </div>
    @include('bagian.area', ['nama' => 'catatan', 'label' => 'Catatan (opsional)', 'nilai' => $kandidat->catatan])
    <div class="aksi"><button>Simpan</button><a class="tombol lain" href="{{ route('kandidat.index', $kandidat->lowongan_id ? ['lowongan' => $kandidat->lowongan_id] : []) }}">Batal</a></div>
</form>
@endif
@endsection
