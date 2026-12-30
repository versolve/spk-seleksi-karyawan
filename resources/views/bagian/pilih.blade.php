<div class="kolom">
    <label for="{{ $nama }}">{{ $label }}</label>
    <select id="{{ $nama }}" name="{{ $nama }}" required>
        @foreach ($opsi as $isi => $teks)
            <option value="{{ $isi }}" @selected((string) old($nama, $nilai ?? '') === (string) $isi)>{{ $teks }}</option>
        @endforeach
    </select>
    @isset($bantuan) <small>{{ $bantuan }}</small> @endisset
    @error($nama) <p class="salah">{{ $message }}</p> @enderror
</div>
