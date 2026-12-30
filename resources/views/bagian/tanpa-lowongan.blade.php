<div class="kosong">
    <h1>Belum ada lowongan</h1>
    @if (auth()->user()->isHrd())
        <p>Tambahkan lowongan dulu, lalu masukkan kandidatnya.</p>
        <a class="tombol" href="{{ route('lowongan.create') }}">Tambah lowongan</a>
    @else
        <p>HRD belum menambahkan lowongan.</p>
    @endif
</div>
