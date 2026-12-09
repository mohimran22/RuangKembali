@php $cert = $cert ?? null; @endphp

<style>
    .cert-preview {
        aspect-ratio: 16 / 9;
        display: flex; align-items: center; justify-content: center;
        border: 1px dashed var(--tblr-border-color, #dadfe5);
        border-radius: .5rem;
        background: rgba(0, 0, 0, .03);
        overflow: hidden;
    }
    .cert-preview img { width: 100%; height: 100%; object-fit: contain; }
    .cert-preview.has-img { border-style: solid; }
    .cert-preview.has-img .cert-empty { display: none; }
</style>

<div class="card mb-3">
    <div class="card-header"><h3 class="card-title">E-Certificate</h3></div>
    <div class="card-body">

        <input type="hidden" name="has_certificate" value="0">
        <label class="form-check form-switch mb-0">
            <input type="checkbox" id="has_certificate" name="has_certificate" value="1"
                class="form-check-input"
                @checked((bool) old('has_certificate', $cert ? 1 : 0))>
            <span class="form-check-label fw-semibold">Event ini memberikan e-certificate</span>
        </label>

        <div id="certificate-fields" class="mt-4">

            {{-- Desain depan & belakang berdampingan --}}
            <div class="row g-4">
                <div class="col-12 col-lg-6">
                    <label class="form-label">Desain sertifikat (depan)</label>
                    <input type="file" name="certificate_template"
                        accept="image/png,image/jpeg"
                        class="form-control cert-file" data-preview="#certFrontPreview">
                    <div class="form-text">Kosongkan area nama di desain. Nama peserta ditempatkan sesuai pengaturan di bawah.</div>

                    <div class="cert-preview mt-2 {{ $cert?->template ? 'has-img' : '' }}">
                        <span class="cert-empty text-secondary small">Belum ada desain</span>
                        <img id="certFrontPreview" alt=""
                            class="{{ $cert?->template ? '' : 'd-none' }}"
                            src="{{ $cert?->template ? asset('storage/'.$cert->template) : '' }}">
                    </div>
                    @if($cert?->template)
                        <div class="form-text">Pilih file baru hanya jika ingin mengganti desain.</div>
                    @endif
                </div>

                <div class="col-12 col-lg-6">
                    <label class="form-label">Halaman belakang <span class="text-secondary">(opsional)</span></label>
                    <input type="file" name="certificate_back"
                        accept="image/png,image/jpeg"
                        class="form-control cert-file" data-preview="#certBackPreview">
                    <div class="form-text">Mis. rundown / event highlight. Tidak ada nama peserta di sisi ini.</div>

                    <div class="cert-preview mt-2 {{ $cert?->back_template ? 'has-img' : '' }}">
                        <span class="cert-empty text-secondary small">Belum ada halaman belakang</span>
                        <img id="certBackPreview" alt=""
                            class="{{ $cert?->back_template ? '' : 'd-none' }}"
                            src="{{ $cert?->back_template ? asset('storage/'.$cert->back_template) : '' }}">
                    </div>
                    @if($cert?->back_template)
                        <label class="form-check mt-2 mb-0">
                            <input type="checkbox" name="remove_certificate_back" value="1" class="form-check-input">
                            <span class="form-check-label">Hapus halaman belakang</span>
                        </label>
                    @endif
                </div>
            </div>

            {{-- Pengaturan nama --}}
            <hr class="my-4">
            <div class="mb-2 fw-semibold">Pengaturan nama peserta</div>
            <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3">
                <div class="col">
                    <label class="form-label">Posisi atas (%)</label>
                    <input type="number" name="name_top" min="0" max="100" class="form-control"
                        value="{{ old('name_top', $cert->name_top ?? 50) }}">
                </div>
                <div class="col">
                    <label class="form-label">Posisi kiri (%)</label>
                    <input type="number" name="name_left" min="0" max="100" class="form-control"
                        value="{{ old('name_left', $cert->name_left ?? 0) }}">
                </div>
                <div class="col">
                    <label class="form-label">Lebar area (%)</label>
                    <input type="number" name="name_width" min="10" max="100" class="form-control"
                        value="{{ old('name_width', $cert->name_width ?? 100) }}">
                </div>
                <div class="col">
                    <label class="form-label">Ukuran huruf</label>
                    <input type="number" name="name_size" min="12" max="100" class="form-control"
                        value="{{ old('name_size', $cert->name_size ?? 40) }}">
                </div>
                <div class="col">
                    <label class="form-label">Warna</label>
                    <input type="color" name="name_color" class="form-control form-control-color w-100"
                        value="{{ old('name_color', $cert->name_color ?? '#000000') }}">
                </div>
            </div>
            <div class="form-text mt-2">Nama dipusatkan di dalam area yang dibatasi posisi kiri dan lebar.</div>
        </div>
    </div>
</div>
<script>
(function () {
    // Saklar tampil/sembunyi
    const toggle = document.getElementById('has_certificate');
    const fields = document.getElementById('certificate-fields');
    if (toggle && fields) {
        const sync = () => fields.classList.toggle('d-none', !toggle.checked);
        toggle.addEventListener('change', sync);
        sync();
    }

    // Preview gambar saat memilih file
    document.querySelectorAll('.cert-file').forEach(function (input) {
        input.addEventListener('change', function () {
            const file = input.files && input.files[0];
            const img  = document.querySelector(input.dataset.preview);
            if (!file || !img) return;

            if (img.dataset.blob) URL.revokeObjectURL(img.dataset.blob);
            const url = URL.createObjectURL(file);
            img.dataset.blob = url;
            img.src = url;
            img.classList.remove('d-none');
            img.closest('.cert-preview').classList.add('has-img');
        });
    });
})();
</script>