{{-- Partial: tombol Simpan + Batal pada form. Param: $cancelUrl, $submitLabel (opsi) --}}
<div>
    <button type="submit" class="btn btn-primary">{{ $submitLabel ?? 'Simpan' }}</button>
    <a href="{{ $cancelUrl }}" class="btn btn-outline-secondary ms-2">Batal</a>
</div>
