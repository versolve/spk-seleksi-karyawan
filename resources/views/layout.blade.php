<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') | SPK Seleksi Karyawan</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@php
    $menu = auth()->user()->isHrd()
        ? ['dashboard' => 'Dashboard', 'lowongan.index' => 'Lowongan', 'kriteria.index' => 'Kriteria', 'kandidat.index' => 'Kandidat', 'penilaian.index' => 'Penilaian', 'perhitungan.index' => 'Perhitungan', 'analisis.index' => 'Analisis', 'laporan.index' => 'Laporan']
        : ['dashboard' => 'Dashboard', 'perhitungan.index' => 'Perhitungan', 'analisis.index' => 'Analisis', 'laporan.index' => 'Laporan'];
@endphp
<header class="kepala tanpa-cetak">
    <div class="lebar">
        <div class="kepala-atas">
            <a class="merek" href="{{ route('dashboard') }}">SPK Seleksi Karyawan</a>
            <form class="akun" method="post" action="{{ route('logout') }}">
                @csrf
                <span>{{ auth()->user()->name }}</span>
                <button>Keluar</button>
            </form>
        </div>
        <nav class="tab" aria-label="Menu utama">
            @foreach ($menu as $rute => $label)
                <a href="{{ route($rute) }}" @if (request()->routeIs(str($rute)->before('.').'*')) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
    </div>
</header>
<main class="lembar lebar">
    @if (session('sukses')) <div class="pesan sukses" role="status">{{ session('sukses') }}</div> @endif
    @if (session('gagal')) <div class="pesan gagal" role="alert">{{ session('gagal') }}</div> @endif
    @yield('isi')
</main>
<script>
    document.querySelector('.tab [aria-current]')?.scrollIntoView({ block: 'nearest', inline: 'center' });
    document.addEventListener('submit', e => {
        const tanya = e.target.dataset.tanya;
        if (tanya && !confirm(tanya)) e.preventDefault();
    });
</script>
</body>
</html>
