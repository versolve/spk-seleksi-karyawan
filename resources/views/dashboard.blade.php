@extends('layout')
@section('judul', 'Dashboard')
@section('isi')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<div class="judul">
    <h1>Dashboard</h1>
    @if ($hrd) <a class="tombol" href="{{ route('kandidat.create') }}">Tambah kandidat</a> @endif
</div>

<dl class="ringkas">
    @foreach ($ringkas as $label => $angka)
        <div @class(['sorot' => $loop->last])><dt>{{ $label }}</dt><dd>{{ $angka }}</dd></div>
    @endforeach
</dl>

<div class="dasbor">
    <div>
        <h2>Ranking sementara</h2>
        @forelse ($lowongan as $l)
            <article class="seleksi">
                <header>
                    <div><h3>{{ $l->posisi }}</h3><p>Kuota {{ $l->kuota }} orang, {{ $l->jumlah_dinilai }} dari {{ $l->jumlah_kandidat }} kandidat dinilai</p></div>
                    <a class="tombol lain" href="{{ route('perhitungan.index', ['lowongan' => $l->id]) }}">Lihat ranking</a>
                </header>
                @if ($l->juara->isEmpty())
                    <p class="redup">Belum ada ranking.</p>
                @else
                    <ol class="juara">
                        @foreach ($l->juara as $j)
                            <li @class(['satu' => $j['peringkat'] === 1])>
                                <span class="nomor">{{ $j['peringkat'] }}</span>
                                <span class="nama">{{ $j['nama'] }}</span>
                                <span>{{ number_format($j['skor'], 4, ',', '') }}</span>
                                <div class="batang" aria-hidden="true"><i style="width:{{ round($j['skor'] * 100, 2) }}%"></i></div>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </article>
        @empty
            <p>Tidak ada lowongan yang dibuka.</p>
        @endforelse
    </div>

    <aside class="samping">
        <section>
            <h2>Perlu dikerjakan</h2>
            <ul class="tugas">
                @forelse ($tugas as [$teks, $aksi, $url])
                    <li><span>{{ $teks }}</span><a href="{{ $url }}">{{ $aksi }}</a></li>
                @empty
                    <li>Semua sudah beres.</li>
                @endforelse
            </ul>
        </section>
        <section>
            <h2>Bobot kriteria</h2>
            <dl class="bobot">
                @foreach ($kriteria as $k)
                    <div><dt>{{ $k->nama }}</dt><dd>{{ rtrim(rtrim(number_format($k->bobot * 100, 2, ',', ''), '0'), ',') }}%</dd><div class="batang" aria-hidden="true"><i style="width:{{ $k->bobot * 100 }}%"></i></div></div>
                @endforeach
            </dl>
        </section>
    </aside>
</div>
@endsection
