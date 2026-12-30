<div class="kolom">
    <label for="{{ $nama }}">{{ $label }}</label>
    <textarea id="{{ $nama }}" name="{{ $nama }}" rows="3">{{ old($nama, $nilai ?? '') }}</textarea>
    @error($nama) <p class="salah">{{ $message }}</p> @enderror
</div>
