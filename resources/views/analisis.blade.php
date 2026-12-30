@extends('layout')
@section('judul', 'Analisis')
@section('isi')
<link rel="stylesheet" href="{{ asset('css/analisis.css') }}">
@php
    $f = fn ($n, $p = 2) => rtrim(rtrim(number_format($n, $p, ',', ''), '0'), ',');
    $d = fn ($n) => number_format($n, 4, ',', '');
    $hrd = auth()->user()->isHrd();
@endphp
@if (! $lowongan) @include('bagian.tanpa-lowongan') @else
<div class="judul"><h1>Analisis sebelum keputusan</h1>@include('bagian.pilih-lowongan')</div>

@if (! $saw)
    <div class="pesan awas">Analisis belum bisa dijalankan. Pastikan total bobot 1 dan ada kandidat {{ $lowongan->posisi }} yang nilainya lengkap.</div>
@else
@php $nama = fn ($id) => $kandidat[$id]->nama; @endphp
<p>Disarankan untuk {{ $lowongan->posisi }} (kuota {{ $lowongan->kuota }}): <strong>{{ implode(', ', array_map($nama, $disarankan)) }}</strong>.</p>
@include('bagian.kesimpulan', ['jumlah' => count($skor)])
<nav class="lompat" aria-label="Bagian analisis"><a href="#evaluasi">Evaluasi bobot</a><a href="#simulasi">Simulasi</a><a href="#optimasi">Optimasi</a></nav>

<section class="bagian" id="evaluasi">
    <h2>Evaluasi bobot</h2>
    @if ($rentang)
    <h3>Sejauh mana bobot boleh berubah</h3>
    <p>Hijau adalah rentang bobot yang tidak mengubah siapa yang disarankan. Garis tegak adalah bobot sekarang. Saat satu bobot diubah, bobot lain ikut menyesuaikan agar total tetap 1.</p>
    <div class="gulir"><table>
        <thead><tr><th>Kriteria</th><th class="angka">Bobot</th><th class="angka">Rentang aman</th><th style="width:35%">0 sampai 1</th><th>Status</th></tr></thead>
        <tbody>
        @foreach ($kriteria as $c)
            @php $x = $rentang[$c->id]; $jarak = min($x['bawah'] > 0 ? $c->bobot - $x['bawah'] : 1, $x['atas'] < 1 ? $x['atas'] - $c->bobot : 1); @endphp
            <tr>
                <th scope="row">{{ $c->nama }}</th>
                <td class="angka">{{ $f($c->bobot, 4) }}</td>
                <td class="angka">{{ $f($x['bawah'], 3) }} – {{ $f($x['atas'], 3) }}</td>
                <td><div class="rentang" aria-hidden="true"><i style="left:{{ $x['bawah'] * 100 }}%;width:{{ ($x['atas'] - $x['bawah']) * 100 }}%"></i><b style="left:{{ $c->bobot * 100 }}%"></b></div></td>
                <td><span class="status {{ $jarak < 0.05 ? 'buruk' : 'baik' }}">{{ $jarak < 0.05 ? 'Sensitif' : 'Aman' }}</span></td>
            </tr>
        @endforeach
        </tbody>
    </table></div>
    <p class="redup">Sensitif: bobot berubah kurang dari 0,05 saja sudah mengganti kandidat yang disarankan.</p>
    @endif

    <h3>Kalau bobot ditentukan dengan cara lain</h3>
    <div class="gulir"><table>
        <thead><tr><th>Cara pembobotan</th>@foreach ($kriteria as $c)<th class="angka">{{ $c->kode }}</th>@endforeach<th>Disarankan</th></tr></thead>
        <tbody>
        @foreach ($metode as $label => $w)
            <tr><th scope="row">{{ $label }}</th>@foreach ($kriteria as $c)<td class="angka">{{ $f($w[$c->id], 3) }}</td>@endforeach
                <td>{{ implode(', ', array_map($nama, array_slice(array_keys($skorMetode($w)), 0, $lowongan->kuota))) }}</td></tr>
        @endforeach
        </tbody>
    </table></div>
    <p class="redup">ROC (Rank Order Centroid) memakai urutan prioritas dari bobot sekarang.</p>
</section>

<section class="bagian" id="simulasi">
    <h2>Simulasi</h2>
    <h3>Coba bobot lain</h3>
    <p>Geser tingkat kepentingan, lalu jalankan. Sistem mengubahnya menjadi bobot dengan total 1. Data asli tidak berubah.</p>
    <div class="simulasi">
        <form method="get" action="#simulasi" id="fsim">
            <input type="hidden" name="lowongan" value="{{ $lowongan->id }}">
            @foreach ($kriteria as $c)
                <div class="geser">
                    <label for="p{{ $c->id }}">{{ $c->nama }}</label>
                    <output for="p{{ $c->id }}">{{ $simBobot ? $f($simBobot[$c->id] * 100, 1).'%' : '-' }}</output>
                    <input type="range" id="p{{ $c->id }}" name="p[{{ $c->id }}]" min="0" max="100" step="any" value="{{ $kepentingan[$c->id] }}">
                </div>
            @endforeach
            <div class="aksi"><button>Jalankan simulasi</button><a class="tombol lain" href="{{ route('analisis.index', ['lowongan' => $lowongan->id]) }}#simulasi">Kembali ke bobot sekarang</a></div>
        </form>
        <div>
        @if (! $simSkor)
            <div class="pesan awas">Minimal satu kriteria harus lebih dari 0.</div>
        @else
            @php $lama = array_flip(array_keys($skor)); @endphp
            <div class="gulir"><table>
                <thead><tr><th>Peringkat</th><th>Kandidat</th><th class="angka">Skor</th><th>Perubahan</th></tr></thead>
                <tbody>
                @foreach (array_keys($simSkor) as $no => $id)
                    @php $geser = $lama[$id] - $no; @endphp
                    <tr @class(['terpilih' => $no < $lowongan->kuota])><td>{{ $no + 1 }}</td><th scope="row">{{ $nama($id) }}</th><td class="angka">{{ $d($simSkor[$id]) }}</td>
                        <td>@if ($geser > 0)<span class="naik">Naik {{ $geser }}</span>@elseif ($geser < 0)<span class="turun">Turun {{ -$geser }}</span>@else Tetap @endif</td></tr>
                @endforeach
                </tbody>
            </table></div>
            @if ($hrd)
            <form method="post" action="{{ route('analisis.terapkan') }}" data-tanya="Ganti bobot kriteria dengan hasil simulasi ini? Berlaku untuk semua lowongan.">
                @csrf <input type="hidden" name="lowongan" value="{{ $lowongan->id }}">
                @foreach ($kepentingan as $id => $v)<input type="hidden" name="p[{{ $id }}]" value="{{ $v }}">@endforeach
                <button class="lain">Pakai bobot ini</button>
            </form>
            @endif
        @endif
        </div>
    </div>

    <h3>Peluang tetap terpilih</h3>
    <p>Sistem mengacak semua bobot {{ number_format(\App\Services\AnalisisService::PERCOBAAN, 0, ',', '.') }} kali, lalu menghitung seberapa sering tiap kandidat masuk kuota.</p>
    <form class="pilih" method="get" action="#simulasi" style="margin-bottom:12px">
        <input type="hidden" name="lowongan" value="{{ $lowongan->id }}">
        <label for="variasi">Bobot diacak sebesar</label>
        <select id="variasi" name="variasi" onchange="this.form.submit()">@foreach ([10, 20, 30] as $v)<option value="{{ $v }}" @selected($variasi === $v)>±{{ $v }}%</option>@endforeach</select>
    </form>
    <div class="gulir"><table>
        <thead><tr><th>Kandidat</th><th class="angka">Peluang</th><th style="width:50%"></th></tr></thead>
        <tbody>
        @foreach ($kesimpulan['peluang'] as $id => $p)
            <tr @class(['terpilih' => in_array($id, $disarankan, true)])><th scope="row">{{ $nama($id) }}</th><td class="angka">{{ $f($p * 100, 1) }}%</td><td><div class="batang" aria-hidden="true"><i style="width:{{ $p * 100 }}%"></i></div></td></tr>
        @endforeach
        </tbody>
    </table></div>
    <p class="redup">Baris hijau adalah kandidat yang disarankan sekarang. Peluang ini mengukur kestabilan ranking, bukan perkiraan kinerja kandidat setelah bekerja.</p>
</section>

<section class="bagian" id="optimasi">
    <h2>Optimasi</h2>
    @if (! $cost)
        <p>Optimasi butuh minimal satu kriteria berjenis cost, misalnya ekspektasi gaji.</p>
    @else
    <p>Cari kombinasi kandidat dengan total skor tertinggi yang masih masuk anggaran, paling banyak {{ $lowongan->kuota }} orang.</p>
    <form class="sebaris" method="get" action="#optimasi">
        <input type="hidden" name="lowongan" value="{{ $lowongan->id }}">
        <div><label for="cost">Dibatasi oleh</label><select id="cost" name="cost">@foreach ($kriteriaCost as $c)<option value="{{ $c->id }}" @selected($c->id === $cost->id)>{{ $c->nama }}</option>@endforeach</select></div>
        <div><label for="anggaran">Batas total</label><input type="number" id="anggaran" name="anggaran" min="0" step="0.01" required value="{{ $optimasi['anggaran'] }}"></div>
        <button>Cari kombinasi terbaik</button>
    </form>
    @if ($cost->keterangan)<p class="redup">{{ $cost->nama }}: {{ $cost->keterangan }}. Batas awal diisi 10% di bawah total pilihan ranking sebagai contoh.</p>@endif
    @php $h = $optimasi['hasil']; @endphp
    <div class="gulir"><table>
        <thead><tr><th>Pilihan</th><th>Kandidat</th><th class="angka">Total skor</th><th class="angka">Total {{ $cost->nama }}</th></tr></thead>
        <tbody>
            <tr><th scope="row">Menurut ranking saja</th><td>{{ implode(', ', array_map($nama, $disarankan)) }}</td><td class="angka">{{ $d($optimasi['skorRanking']) }}</td><td class="angka">{{ $f($optimasi['biayaRanking']) }}</td></tr>
            <tr class="terpilih"><th scope="row">Hasil optimasi</th><td>{{ $h['orang'] ? implode(', ', array_map($nama, $h['orang'])) : 'Tidak ada yang masuk anggaran' }}</td><td class="angka">{{ $d($h['skor']) }}</td><td class="angka">{{ $f($h['biaya']) }}</td></tr>
        </tbody>
    </table></div>
    @if ($h['orang'] && count($h['orang']) < min($lowongan->kuota, count($skor)))
        <div class="pesan awas">Anggaran hanya cukup untuk {{ count($h['orang']) }} orang, kuota {{ $lowongan->kuota }} belum terpenuhi.</div>
    @elseif ($h['orang'] && $optimasi['biayaRanking'] <= $optimasi['anggaran'])
        <div class="pesan sukses">Pilihan ranking sudah masuk anggaran, jadi tidak perlu diganti.</div>
    @endif
    @endif
</section>

<section class="bagian">
    <h2>Lanjut ke keputusan</h2>
    <p>Sistem memberi bahan pertimbangan. Yang diterima tetap ditentukan HRD atau pimpinan.</p>
    <div class="aksi">
        @if ($hrd)<form method="post" action="{{ route('perhitungan.simpan', $lowongan) }}">@csrf<button>Simpan ranking ke laporan</button></form>
        @else<a class="tombol" href="{{ route('laporan.index', ['lowongan' => $lowongan->id]) }}">Buka laporan</a>@endif
    </div>
</section>
<script>
    document.getElementById('fsim').addEventListener('input', e => {
        const g = [...e.currentTarget.querySelectorAll('input[type=range]')], total = g.reduce((a, x) => a + +x.value, 0);
        g.forEach(x => x.previousElementSibling.value = total ? (x.value / total * 100).toFixed(1).replace('.', ',') + '%' : '-');
    });
</script>
@endif
@endif
@endsection
