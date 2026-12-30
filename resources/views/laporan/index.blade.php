@extends('layout')
@section('judul', 'Laporan')
@section('isi')
@if (! $lowongan) @include('bagian.tanpa-lowongan') @else
<div class="judul"><h1>Laporan hasil seleksi</h1>
    <div class="aksi">@include('bagian.pilih-lowongan')
        @if ($hasil->isNotEmpty()) <a class="tombol" href="{{ route('laporan.cetak', $lowongan) }}">Buka versi cetak</a> @endif
    </div>
</div>
@if ($hasil->isEmpty())
    <p>Ranking {{ $lowongan->posisi }} belum disimpan. Buka <a href="{{ route('perhitungan.index', ['lowongan' => $lowongan->id]) }}">Perhitungan</a>{{ auth()->user()->isHrd() ? ', lalu pilih "Simpan ke laporan".' : ' untuk melihat ranking sementara.' }}</p>
@else
    @if ($usang)
        <div class="pesan awas">Nilai, kandidat, atau bobot sudah berubah sejak ranking ini disimpan. Simpan ulang dari <a href="{{ route('perhitungan.index', ['lowongan' => $lowongan->id]) }}">Perhitungan</a> agar laporan sesuai.</div>
    @endif
    @if ($kesimpulan && ! $usang)
        @include('bagian.kesimpulan', ['jumlah' => $hasil->count()])
        <p><a href="{{ route('analisis.index', ['lowongan' => $lowongan->id]) }}">Lihat analisis lengkap</a></p>
    @endif
    <p>{{ $lowongan->posisi }}, kuota {{ $lowongan->kuota }} orang. Diterima {{ $hasil->where('keputusan', 'diterima')->count() }}. Dihitung {{ $hasil->max('updated_at')->translatedFormat('j F Y, H.i') }}.</p>
    <div class="gulir">
    <table>
        <thead><tr><th>Peringkat</th><th>Kandidat</th><th class="angka">Skor</th><th>Rekomendasi</th><th>Keputusan</th></tr></thead>
        <tbody>
        @foreach ($hasil as $h)
            <tr class="peringkat-{{ $h->peringkat }}">
                <td><span class="nomor">{{ $h->peringkat }}</span></td>
                <th scope="row">{{ $h->kandidat->nama }}</th>
                <td class="angka">{{ number_format($h->skor, 4, ',', '') }}</td>
                <td>{{ $loop->iteration <= $lowongan->kuota ? 'Disarankan' : 'Cadangan' }}</td>
                <td><form class="aksi" style="justify-content:flex-start" method="post" action="{{ route('laporan.keputusan', $h) }}">
                    @csrf @method('put')
                    <select name="keputusan" aria-label="Keputusan untuk {{ $h->kandidat->nama }}">
                        @foreach (['menunggu', 'diterima', 'ditolak'] as $s)<option value="{{ $s }}" @selected($h->keputusan === $s)>{{ ucfirst($s) }}</option>@endforeach
                    </select>
                    <button class="lain">Simpan</button>
                </form></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
    <p class="redup">Jika skor seri di batas kuota, kandidat yang lebih dulu tercatat di sistem didahulukan dalam rekomendasi.</p>
@endif
@endif
@endsection
