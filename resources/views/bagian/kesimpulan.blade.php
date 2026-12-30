@php
    $persen = str_replace('.', ',', (string) round($kesimpulan['terlemah'] * 100, 1));
    $semua = $jumlah <= $lowongan->kuota;
@endphp
<div class="pesan {{ $semua || $kesimpulan['tingkat'] === 'kuat' ? 'sukses' : ($kesimpulan['tingkat'] === 'cukup' ? 'awas' : 'gagal') }}">
@if ($semua)
    <strong>Kuota cukup untuk semua kandidat.</strong> Perubahan bobot tidak mengubah siapa yang disarankan.
@else
    <strong>Rekomendasi {{ ['kuat' => 'kuat', 'cukup' => 'cukup kuat', 'rawan' => 'rawan berubah'][$kesimpulan['tingkat']] }}.</strong>
    Kandidat disarankan yang paling lemah tetap terpilih dalam {{ $persen }}% simulasi perubahan bobot ±{{ $variasi ?? 20 }}%.
    {{ ['kuat' => 'Ranking bisa dijadikan dasar keputusan.', 'cukup' => 'Bandingkan lagi dengan kandidat cadangan terdekat.', 'rawan' => 'Selisihnya tipis, jadi pertimbangkan tes atau wawancara tambahan.'][$kesimpulan['tingkat']] }}
@endif
</div>
