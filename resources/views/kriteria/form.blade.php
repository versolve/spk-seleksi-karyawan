@extends('layout')
@section('judul', $kriteria->exists ? 'Ubah kriteria' : 'Tambah kriteria')
@section('isi')
<div class="judul"><h1>{{ $kriteria->exists ? 'Ubah kriteria' : 'Tambah kriteria' }}</h1></div>
<form class="formulir" method="post" action="{{ $kriteria->exists ? route('kriteria.update', $kriteria) : route('kriteria.store') }}">
    @csrf @if ($kriteria->exists) @method('put') @endif
    <div class="dua">
        @include('bagian.input', ['nama' => 'kode', 'label' => 'Kode', 'nilai' => $kriteria->kode, 'lain' => 'required maxlength=5', 'bantuan' => 'Contoh: C6'])
        @include('bagian.input', ['nama' => 'nama', 'label' => 'Nama', 'nilai' => $kriteria->nama, 'lain' => 'required maxlength=100'])
        @include('bagian.pilih', ['nama' => 'jenis', 'label' => 'Jenis', 'nilai' => $kriteria->jenis, 'opsi' => ['benefit' => 'Benefit (besar lebih baik)', 'cost' => 'Cost (kecil lebih baik)']])
        @include('bagian.input', ['nama' => 'bobot', 'label' => 'Bobot', 'tipe' => 'number', 'nilai' => $kriteria->bobot, 'lain' => 'required step=0.0001 min=0.0001 max=1', 'bantuan' => 'Total semua bobot harus 1'])
        @include('bagian.input', ['nama' => 'nilai_min', 'label' => 'Nilai minimum', 'tipe' => 'number', 'nilai' => $kriteria->nilai_min, 'lain' => 'required step=0.01 min=0', 'bantuan' => 'Untuk cost harus lebih dari 0'])
        @include('bagian.input', ['nama' => 'nilai_maks', 'label' => 'Nilai maksimum', 'tipe' => 'number', 'nilai' => $kriteria->nilai_maks, 'lain' => 'required step=0.01 min=0'])
    </div>
    @include('bagian.input', ['nama' => 'keterangan', 'label' => 'Keterangan (opsional)', 'nilai' => $kriteria->keterangan, 'lain' => 'maxlength=255', 'bantuan' => 'Penjelasan skala atau satuan, tampil saat mengisi nilai'])
    <div class="aksi"><button>Simpan</button><a class="tombol lain" href="{{ route('kriteria.index') }}">Batal</a></div>
</form>
@endsection
