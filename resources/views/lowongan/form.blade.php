@extends('layout')
@section('judul', $lowongan->exists ? 'Ubah lowongan' : 'Tambah lowongan')
@section('isi')
<div class="judul"><h1>{{ $lowongan->exists ? 'Ubah lowongan' : 'Tambah lowongan' }}</h1></div>
<form class="formulir" method="post" action="{{ $lowongan->exists ? route('lowongan.update', $lowongan) : route('lowongan.store') }}">
    @csrf @if ($lowongan->exists) @method('put') @endif
    @include('bagian.input', ['nama' => 'posisi', 'label' => 'Posisi', 'nilai' => $lowongan->posisi, 'lain' => 'required maxlength=100'])
    <div class="dua">
        @include('bagian.input', ['nama' => 'kuota', 'label' => 'Kuota', 'tipe' => 'number', 'nilai' => $lowongan->kuota, 'lain' => 'required min=1', 'bantuan' => 'Jumlah orang yang akan diterima'])
        @include('bagian.pilih', ['nama' => 'status', 'label' => 'Status', 'nilai' => $lowongan->status, 'opsi' => ['dibuka' => 'Dibuka', 'ditutup' => 'Ditutup']])
    </div>
    @include('bagian.area', ['nama' => 'deskripsi', 'label' => 'Deskripsi (opsional)', 'nilai' => $lowongan->deskripsi])
    <div class="aksi"><button>Simpan</button><a class="tombol lain" href="{{ route('lowongan.index') }}">Batal</a></div>
</form>
@endsection
