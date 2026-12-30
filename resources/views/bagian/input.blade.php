<div class="kolom">
    <label for="{{ $nama }}">{{ $label }}</label>
    <input id="{{ $nama }}" name="{{ $nama }}" type="{{ $tipe ?? 'text' }}" value="{{ ($tipe ?? '') === 'password' ? '' : old($nama, $nilai ?? '') }}" {{ $lain ?? '' }} @error($nama) aria-invalid="true" @enderror>
    @isset($bantuan) <small>{{ $bantuan }}</small> @endisset
    @error($nama) <p class="salah">{{ $message }}</p> @enderror
</div>
