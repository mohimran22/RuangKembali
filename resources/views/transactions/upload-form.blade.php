<form action="{{ route('transactions.upload-proof', $transaction->id) }}"
      method="POST"
      enctype="multipart/form-data"
      class="mb-3 proof-upload-form">
    @csrf

    <label class="form-label">Bukti Pembayaran (Silahkan unggah bukti pembayaran disini)</label>
    <input type="file"
           name="proof_of_payment"
           accept="image/png,image/jpeg,image/webp"
           class="form-control proof-input @error('proof_of_payment') is-invalid @enderror"
           required>
    @error('proof_of_payment')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-hint">Format gambar (JPG/PNG), maksimal 5 MB. Pengunggah akan tercatat atas nama kamu.</div>

    <img class="proof-preview img-fluid rounded border mt-2 d-none" style="max-height:200px" alt="Pratinjau bukti">

    <button type="submit" class="btn btn-primary mt-3">
        <i class="ti ti-upload me-1"></i>
        Upload Bukti
    </button>
</form>

@once
<script>
document.addEventListener('change', function (e) {
    const input = e.target.closest('.proof-input');
    if (!input) return;

    const img = input.closest('form').querySelector('.proof-preview');
    const f = input.files[0];

    if (!f) { img.classList.add('d-none'); return; }

    if (f.size < 5120) {
        alert('Berkas terlalu kecil (' + f.size + ' byte). Pilih foto bukti transfer yang asli.');
        input.value = '';
        img.classList.add('d-none');
        return;
    }
    if (f.size > 5 * 1024 * 1024) {
        alert('Berkas lebih dari 5 MB. Pilih foto yang lebih kecil.');
        input.value = '';
        img.classList.add('d-none');
        return;
    }

    img.src = URL.createObjectURL(f);
    img.classList.remove('d-none');
});
</script>
@endonce