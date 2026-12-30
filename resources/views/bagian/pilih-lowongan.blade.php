<form class="pilih" method="get">
    <label for="lowongan">Lowongan</label>
    <select id="lowongan" name="lowongan" onchange="this.form.submit()">
        @foreach ($daftar as $l)
            <option value="{{ $l->id }}" @selected($lowongan?->id === $l->id)>{{ $l->posisi }}</option>
        @endforeach
    </select>
    <noscript><button class="lain">Buka</button></noscript>
</form>
