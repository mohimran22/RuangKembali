@extends('tablar::page')

@section('content')

<div class="container-xl">

    <div class="page-header d-print-none mb-4">

        <div class="row align-items-center">

            <div class="col">

                <h2>
                    Pendaftaran Event
                </h2>

                <div class="text-secondary">
                    Silakan lengkapi proses pendaftaran untuk mengikuti event.
                </div>

            </div>

        </div>

    </div>


    {{-- Alert --}}
    @if(session('success'))

        <div class="alert alert-success">
            <i class="ti ti-circle-check me-2"></i>
            {{ session('success') }}
        </div>

    @endif


    @if(session('error'))

        <div class="alert alert-danger">
            <i class="ti ti-alert-circle me-2"></i>
            {{ session('error') }}
        </div>

    @endif

    <div class="row g-4">

        {{-- Informasi Event --}}
        <div class="col-lg-5">

            <div class="card">

                @if($event->poster)

                    <img src="{{ Storage::url($event->poster) }}"
                         alt="{{ $event->name }}"
                         class="card-img-top">

                @endif

                <div class="card-body">

                    <div class="text-secondary small mb-2">
                        {{ $event->category?->name }}
                    </div>

                    <h2 class="mb-3">
                        {{ $event->name }}
                    </h2>

                    <div class="mb-3">

                        <div class="text-secondary small">
                            <i class="ti ti-calendar me-1"></i>
                            Jadwal
                        </div>

                        <div class="fw-semibold">
                            {{ $event->start_at->translatedFormat('d F Y') }}
                        </div>

                        <div class="text-secondary">
                            {{ $event->start_at->format('H:i') }}
                            -
                            {{ $event->end_at->format('H:i') }}
                            WIB
                        </div>

                    </div>


                    @if($event->location)

                        <div class="mb-3">

                            <div class="text-secondary small">
                                <i class="ti ti-map-pin me-1"></i>
                                Lokasi
                            </div>

                            <div class="fw-semibold">
                                {{ $event->location }}
                            </div>

                        </div>

                    @endif


                    <div>

                        <div class="text-secondary small">
                            Harga Tiket
                        </div>

                        <div class="fs-2 fw-bold">

                            @if($event->event_type === 'free')
                                Gratis
                            @else
                                Rp {{ number_format($event->price, 0, ',', '.') }}
                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-7">

            <div class="card">

                <div class="card-header">

                    <h3 class="card-title">
                        <i class="ti ti-user-plus me-2"></i>
                        Form Pendaftaran
                    </h3>

                </div>


                <div class="card-body">

                    @if($registration)

                        <div class="alert alert-success">

                            <div class="d-flex">

                                <i class="ti ti-circle-check fs-2 me-3"></i>

                                <div>

                                    <h3 class="alert-title">
                                        Kamu sudah terdaftar
                                    </h3>

                                    <div class="text-secondary">
                                        Kamu sudah memiliki pendaftaran untuk event ini.
                                        Kamu masih bisa mendaftarkan peserta lain di bawah.
                                    </div>
                                </div>

                            </div>

                        </div>


                        <div class="card card-sm border">

                            <div class="card-body">

                                <div class="text-secondary small">
                                    Kode Tiket
                                </div>

                                <div class="fs-2 fw-bold">
                                    {{ $registration->ticket_code }}
                                </div>


                                <div class="mt-3">

                                    <div class="text-secondary small">
                                        Status
                                    </div>
                                    @php
                                        $regTrx = $registration->transaction;
                                        $badge = match (true) {
                                            $registration->status === 'paid'     => ['success', 'Terdaftar'],
                                            $registration->status === 'attended' => ['info', 'Sudah Hadir'],
                                            $regTrx?->status === 'waiting_confirmation' => ['blue', 'Menunggu Konfirmasi'],
                                            default => ['warning', 'Menunggu Pembayaran'],
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $badge[0] }}-lt">{{ $badge[1] }}</span>
                                    @if($registration->status === 'pending' && $registration->transaction_id)
                                        <a href="{{ route('transactions.show', $registration->transaction_id) }}"
                                        class="btn btn-sm btn-warning mt-2">
                                            {{ $regTrx?->status === 'waiting_confirmation' ? 'Lihat Transaksi' : 'Bayar Sekarang' }}
                                        </a>
                                    @endif
                                </div>

                            </div>

                        </div>

                        @endif
                        @if(count($missingProfile))
                            <div class="alert alert-warning mb-3">
                                <h3 class="alert-title">Lengkapi data dirimu dulu</h3>
                                <div class="text-secondary">
                                    Pembagian kursi event ini dipisah berdasarkan jenis kelamin, jadi data diri peserta wajib lengkap.
                                    Yang belum diisi: {{ implode(', ', $missingProfile) }}.
                                </div>
                                <a href="{{ route('member.profile') }}" class="btn btn-sm btn-warning mt-2">
                                    Lengkapi Data Diri
                                </a>
                            </div>
                        @endif
                        <form action="{{ route('events.register.store', $event->slug) }}"
                            method="POST"
                            id="registrationForm">

                            @csrf
                            @if($registrationClosed)
                                <div class="alert alert-warning">
                                    <i class="ti ti-lock me-2"></i>
                                    Pendaftaran publik sudah ditutup. Kamu hanya bisa menambahkan peserta jalur sponsor atau undangan.
                                </div>
                            @endif
                            @if($canGiveComplimentary && $event->event_type !== 'free')
                                <div class="mb-4">
                                    <label class="form-label">Jenis Pendaftaran</label>
                                    <select name="registration_type" class="form-select" id="registrationType">
                                        @unless($registrationClosed)
                                            <option value="regular">Reguler (bayar)</option>
                                        @endunless
                                        <option value="sponsor">Sponsor (gratis)</option>
                                        <option value="invitation">Undangan (gratis)</option>
                                    </select>

                                    <div class="mt-2 d-none" id="complimentaryNoteWrap">
                                        <input type="text" name="complimentary_note" class="form-control"
                                            placeholder="Contoh: Sponsor PT ABC / Undangan Ustadz X">
                                    </div>
                                </div>
                            @endif
                            <div class="mb-4">

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h3 class="mb-0">Data Peserta</h3>
                                    <div class="text-end">
                                        <div class="text-secondary small">No. Transaksi</div>
                                        <div class="fw-semibold">{{ $transactionCode }}</div>
                                    </div>
                                </div>

                                <div class="alert alert-info">
                                    <i class="ti ti-info-circle me-2"></i>
                                    Peserta bisa dipilih dari akun terdaftar, atau ditambahkan manual jika belum punya akun.
                                </div>

                                <div id="participantsWrapper">
                                    @if(!$registration && \App\Helpers\ActiveRole::name() !== 'Super-Admin')
                                        {{-- Peserta pertama = akun yang login. Boleh dimatikan bila hanya mendaftarkan orang lain --}}
                                        <div class="card card-sm border mb-3 participant-row participant-self" data-user-id="{{ auth()->id() }}">
                                            <div class="card-body d-flex justify-content-between align-items-center gap-3">
                                                <div class="self-info">
                                                    <div class="text-secondary small fw-semibold">Kamu (Pendaftar)</div>
                                                    <div class="fw-semibold">{{ auth()->user()->fullname ?? auth()->user()->name }}</div>
                                                    <div class="text-secondary small">{{ auth()->user()->email }}</div>
                                                    <div class="small text-secondary mt-1 d-none" id="selfOffHint">
                                                        Kamu hanya mendaftarkan peserta lain dan tidak ikut sebagai peserta.
                                                    </div>
                                                </div>

                                                <label class="form-check form-switch mb-0 flex-shrink-0">
                                                    <input class="form-check-input" type="checkbox" id="selfParticipateSwitch" checked>
                                                    <span class="form-check-label small">Saya ikut</span>
                                                </label>
                                            </div>
                                            <input type="hidden" name="participants[0][user_id]" value="{{ auth()->id() }}">
                                        </div>
                                    @endif
                                </div>

                                {{-- Search box untuk tambah peserta --}}
{{-- Tombol tambah peserta --}}
                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    <button type="button" class="btn btn-outline-primary flex-fill flex-md-grow-0" id="toggleAccountBoxBtn">
                                        <i class="ti ti-user-search me-1"></i>
                                        Tambahkan Peserta
                                    </button>

                                    <button type="button" class="btn btn-outline-secondary flex-fill flex-md-grow-0" id="toggleGuestFormBtn">
                                        <i class="ti ti-user-plus me-1"></i>
                                        Peserta belum punya akun? Tambahkan manual
                                    </button>
                                </div>

                                {{-- Panel pencarian peserta yang sudah punya akun --}}
                                <div id="accountBox" class="card card-sm border mb-3" style="display: none;">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="fw-semibold small">Cari peserta yang sudah punya akun</div>
                                            <button type="button" class="btn btn-sm btn-link text-secondary p-0" id="closeAccountBoxBtn">
                                                Selesai
                                            </button>
                                        </div>

                                        <div class="position-relative">
                                            <div class="text-danger small mb-2" id="participantError" style="display:none;"></div>

                                            <input type="text"
                                                class="form-control"
                                                id="participantSearchInput"
                                                autocomplete="off"
                                                placeholder="Ketik nama atau email (minimal 2 huruf)...">

                                            <div class="list-group position-absolute w-100 bg-white shadow-sm rounded border"
                                                id="participantSearchResults"
                                                style="z-index: 1000; display: none; max-height: 250px; overflow-y: auto; top: 100%;">
                                            </div>
                                        </div>

                                        <div class="form-hint mt-2">
                                            Pilih nama dari hasil pencarian. Kamu bisa menambahkan lebih dari satu peserta.
                                        </div>
                                    </div>
                                </div>

                                <div id="guestFormBox" class="card card-sm border mb-3" style="display: none;">
                                    <div class="card-body">
                                        <div class="row g-2 align-items-end">
                                            <div class="col-md-4">
                                                <label class="form-label small mb-1 required" for="guestNameInput">Nama lengkap</label>
                                                <input type="text" class="form-control form-control-sm" id="guestNameInput" placeholder="Nama lengkap">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label small mb-1 {{ $canGiveComplimentary ? '' : 'required' }}"
                                                    for="guestEmailInput" id="guestEmailLabel">Email</label>
                                                <input type="email" class="form-control form-control-sm" id="guestEmailInput" placeholder="Email">
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label small mb-1 required" for="guestGenderSelect">Jenis kelamin</label>
                                                <select class="form-select form-select-sm" id="guestGenderSelect">
                                                    <option value="">Pilih</option>
                                                    <option value="1">Laki-laki</option>
                                                    <option value="2">Perempuan</option>
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <button type="button" class="btn btn-sm btn-primary w-100" id="addGuestBtn">Tambah</button>
                                            </div>
                                        </div>
                                        <div class="text-secondary small mt-2" id="guestFormError" style="display:none;"></div>
                                    </div>
                                </div>
                            </div>

                            {{-- Hidden input transaction_code: selalu ikut ke-submit, terlepas jenis event --}}
                            <input type="hidden" name="transaction_code" value="{{ $transactionCode }}">
                            @if($event->event_type !== 'free')
                                <div class="mb-4" id="paymentSection">
                                    <input type="hidden" name="voucher_code" id="voucherCodeHidden"
                                        value="{{ old('voucher_code', $prefillVoucher ?? '') }}">

                                    <div class="mb-3" id="voucherRow">

                                        {{-- Belum ada voucher: baris yang bisa diketuk --}}
                                        <button type="button" class="voucher-row" id="voucherEmptyState"
                                                data-bs-toggle="modal" data-bs-target="#voucherModal">
                                            <span class="voucher-icon"><i class="ti ti-discount-2"></i></span>
                                            <span class="flex-fill fw-semibold">Yuk, gunakan voucher!</span>
                                            <i class="ti ti-chevron-right text-secondary"></i>
                                        </button>

                                        {{-- Voucher sudah diterapkan --}}
                                        <div class="voucher-row is-applied d-none" id="voucherAppliedState">
                                            <span class="voucher-icon"><i class="ti ti-circle-check"></i></span>
                                            <span class="flex-fill">
                                                <span class="fw-semibold d-block">
                                                    Voucher <span id="voucherAppliedCode"></span> diterapkan
                                                </span>
                                                <span class="small text-success" id="voucherAppliedInfo"></span>
                                            </span>
                                            <button type="button" class="btn btn-sm btn-link" data-bs-toggle="modal" data-bs-target="#voucherModal">
                                                Ganti
                                            </button>
                                            <button type="button" class="btn btn-sm btn-link text-danger" id="removeVoucherBtn">
                                                Hapus
                                            </button>
                                            <div class="small text-danger mt-2 d-none" id="voucherNotice"></div>
                                        </div>

                                    </div>
                                    <div class="card card-sm border mb-4" id="telkomselInfo">
                                        <div class="card-body d-flex align-items-center gap-3">
                                            <img src="{{ asset('images/telkomsel.png') }}" alt="Telkomsel"
                                                style="height: 32px; width: auto;" loading="lazy">

                                            <div class="flex-fill">
                                                <div class="fw-semibold">Diskon khusus pelanggan Telkomsel</div>
                                                <div class="small text-muted">
                                                    Tukar 1000 poin, dapat diskon Rp 50.000. Kirim SMS dengan mengetik
                                                    <code id="telkomselCode">JMBWDWA1100026</code> ke <strong>777</strong>.
                                                </div>
                                            </div>

                                            <button type="button" class="btn btn-sm btn-outline-secondary flex-shrink-0" id="copyTelkomselCode">
                                                Salin kode
                                            </button>
                                        </div>
                                    </div>
                                    <h3 class="mb-3">
                                        Ringkasan Pembayaran
                                    </h3>

                                    <div class="card card-sm border mb-3">

                                        <div class="card-body">
                                            {{-- <div class="d-flex justify-content-between mb-2">
                                                <div class="text-secondary">
                                                    No. Transaksi
                                                </div>
                                                <div class="fw-semibold">
                                                    {{ $transactionCode }}
                                                </div>
                                            </div>

                                            <hr class="my-2"> --}}
                                            <div class="d-flex justify-content-between mb-2">
                                                <div class="text-secondary">
                                                    Harga per Peserta
                                                </div>
                                                <div class="fw-semibold">
                                                    Rp {{ number_format($event->price, 0, ',', '.') }}
                                                </div>
                                            </div>

                                            <div class="d-flex justify-content-between mb-2">
                                                <div class="text-secondary">
                                                    Jumlah Peserta
                                                </div>
                                                <div class="fw-semibold" id="participantCountLabel">
                                                    1
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-between d-none" id="discountRow">
                                                <div class="text-secondary">Potongan Voucher</div>
                                                <div class="fw-semibold text-success" id="discountLabel">- Rp 0</div>
                                            </div>
                                            <hr class="my-2">

                                            <div class="d-flex justify-content-between">
                                                <div class="fw-bold">
                                                    Total Harga
                                                </div>
                                                <div class="fs-3 fw-bold text-primary" id="totalPriceLabel">
                                                    Rp {{ number_format($event->price, 0, ',', '.') }}
                                                </div>
                                            </div>
                                            <input type="hidden" name="total_price" id="totalPriceInput" value="{{ $event->price }}">
                                            {{-- <input type="hidden" name="transaction_code" value="{{ $transactionCode }}"> --}}

                                        </div>

                                    </div>
                                    <div class="mb-3">

                                        <label class="form-label">
                                            Metode Pembayaran
                                        </label>

                                        <div class="form-selectgroup w-100">

                                            <label class="form-selectgroup-item flex-fill">
                                                <input type="radio"
                                                    name="payment_method"
                                                    value="transfer"
                                                    class="form-selectgroup-input"
                                                    required>
                                                <div class="form-selectgroup-label d-flex align-items-center p-3">
                                                    <i class="ti ti-building-bank me-2 fs-2"></i>
                                                    <div>
                                                        <div class="fw-semibold">Transfer Bank</div>
                                                        <div class="text-secondary small">Upload bukti transfer manual</div>
                                                    </div>
                                                </div>
                                            </label>

                                            <label class="form-selectgroup-item flex-fill">
                                                <input type="radio"
                                                    name="payment_method"
                                                    value="gateway"
                                                    class="form-selectgroup-input"
                                                    disabled>
                                                <div class="form-selectgroup-label d-flex align-items-center p-3 opacity-50">
                                                    <i class="ti ti-credit-card me-2 fs-2"></i>
                                                    <div>
                                                        <div class="fw-semibold">
                                                            Payment Gateway
                                                            <span class="badge bg-secondary-lt ms-1">Segera Hadir</span>
                                                        </div>
                                                        <div class="text-secondary small">QRIS, e-wallet, kartu, dll — belum tersedia</div>
                                                    </div>
                                                </div>
                                            </label>

                                        </div>

                                    </div>
                                    
                                </div>

                            @endif

                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="registrationAgreement" required>
                                    <label class="form-check-label" for="registrationAgreement">
                                        Saya menyatakan bahwa data yang digunakan untuk pendaftaran adalah benar dan bersedia mengikuti ketentuan event.
                                    </label>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary" id="submitBtn" @disabled(count($missingProfile))>
                                    <i class="ti ti-check me-1"></i>
                                    Daftar Event
                                </button>
                            </div>

                        </form>

                </div>

            </div>

        </div>

    </div>

</div>
@if($event->event_type !== 'free')
    <div class="modal modal-blur fade" id="voucherModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Gunakan Voucher</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <label class="form-label" for="voucherInput">Kode Voucher</label>
                    <div class="input-group">
                        <input type="text" id="voucherInput" class="form-control text-uppercase"
                            maxlength="50" autocomplete="off" placeholder="Masukkan kode voucher">
                        <button type="button" class="btn btn-primary" id="applyVoucherBtn">Terapkan</button>
                    </div>
                    <div class="small mt-2" id="voucherMessage"></div>
                </div>

            </div>
        </div>
    </div>
@endif
@endsection
@push('js')
<script>
(function () {
    const wrapper = document.getElementById('participantsWrapper');
    const selfSwitch = document.getElementById('selfParticipateSwitch');
    const selfHint   = document.getElementById('selfOffHint');
    const searchInput = document.getElementById('participantSearchInput');
    const searchResults = document.getElementById('participantSearchResults');

    const eventId = '{{ $event->id }}';
    const pricePerParticipant = {{ $event->price ?? 0 }};

    let debounceTimer = null;

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }
    // 1) helper kecil (taruh di dekat isValidEmail)
    const GENDER_LABEL = { '1': 'Laki-laki', '2': 'Perempuan' };
    const typeSelect = document.getElementById('registrationType');
    const isComplimentary = () => typeSelect && typeSelect.value !== 'regular';
    const activeRows = () => Array.from(wrapper.querySelectorAll('.participant-row'))
        .filter(r => !r.hasAttribute('data-off'));
    
    function getSelectedUserIds() {
        return activeRows().map(row => row.dataset.userId).filter(Boolean);
    }
    function esc(text) {
        return String(text ?? '')
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    const participantError = document.getElementById('participantError');
    function showParticipantError(msg) {
        participantError.textContent = msg;
        participantError.style.display = 'block';
    }
    function hideParticipantError() {
        participantError.style.display = 'none';
    }
    function getSelectedGuestEmails() {
        return Array.from(wrapper.querySelectorAll('.participant-row[data-guest="true"]'))
            .map(row => row.dataset.guestEmail?.toLowerCase());
    }

    function addGuestParticipant(name, email, gender) {
        const errorBox = document.getElementById('guestFormError');
        errorBox.style.display = 'none';

        if (!name || !gender || (!isComplimentary() && !email)) {
            errorBox.textContent = isComplimentary()
                ? 'Nama dan jenis kelamin wajib diisi.'
                : 'Nama, email, dan jenis kelamin wajib diisi.';
            errorBox.style.display = 'block';
            return;
        }
        if (email && !isValidEmail(email)) {
            errorBox.textContent = 'Format email tidak valid.';
            errorBox.style.display = 'block';
            return;
        }
        if (email && getSelectedGuestEmails().includes(email.toLowerCase())) {
            errorBox.textContent = 'Peserta dengan email ini sudah ditambahkan.';
            errorBox.style.display = 'block';
            return;
        }

        const row = document.createElement('div');
        row.className = 'card card-sm border mb-3 participant-row';
        row.dataset.guest = 'true';
        row.dataset.guestEmail = email;

        row.innerHTML = `
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-semibold">${esc(name)}</div>
                    ${email ? `<div class="text-secondary small">${esc(email)}</div>` : ''}
                    <span class="badge bg-orange-lt small">Belum punya akun</span>
                    <span class="badge bg-secondary-lt small">${GENDER_LABEL[gender]}</span>
                </div>
                <button type="button" class="btn btn-sm btn-link text-danger removeParticipantBtn">
                    <i class="ti ti-trash"></i>
                </button>
            </div>
            <input type="hidden" class="guest-name-input" name="participants[__index__][name]" value="${esc(name)}">
            <input type="hidden" class="guest-email-input" name="participants[__index__][email]" value="${esc(email)}">
            <input type="hidden" name="participants[__index__][gender]" value="${gender}">
        `;

        wrapper.appendChild(row);
        renumberParticipants();
    }
    const selfRow = wrapper.querySelector('.participant-self');

    function syncSelf() {
        if (!selfRow || !selfSwitch) return;

        const off = !selfSwitch.checked;

        selfRow.classList.toggle('is-off', off);
        if (selfHint) selfHint.classList.toggle('d-none', !off);

        off ? selfRow.setAttribute('data-off', '') : selfRow.removeAttribute('data-off');

        renumberParticipants();
    }

    if (selfSwitch) selfSwitch.addEventListener('change', syncSelf);
        if (typeSelect) {
        const paymentSection = document.getElementById('paymentSection');
        const noteWrap = document.getElementById('complimentaryNoteWrap');

        const submitBtn = document.getElementById('submitBtn');
        const submitInitiallyDisabled = submitBtn.disabled;

        typeSelect.addEventListener('change', function () {
            const free = isComplimentary();
            const emailLabel = document.getElementById('guestEmailLabel');
            if (emailLabel) emailLabel.classList.toggle('required', !free);
            noteWrap.classList.toggle('d-none', !free);

            if (paymentSection) {
                paymentSection.classList.toggle('d-none', free);
                paymentSection.querySelectorAll('input[name="payment_method"]').forEach(function (r) {
                    r.required = !free && r.value === 'transfer';
                    if (free) r.checked = false;
                });
            }

            if (selfRow) {
                selfRow.classList.toggle('d-none', free);

                const optedOut = selfSwitch && !selfSwitch.checked;

                (free || optedOut)
                    ? selfRow.setAttribute('data-off', '')
                    : selfRow.removeAttribute('data-off');
            }

            // data diri staf tidak relevan saat mendaftarkan tamu
            submitBtn.disabled = free ? false : submitInitiallyDisabled;

            renumberParticipants();
        });
    }
    function renumberParticipants() {
        const rows = wrapper.querySelectorAll('.participant-row');
        let index = 0;

        rows.forEach(function (row) {
            const off = row.hasAttribute('data-off');
            row.querySelectorAll('input[type="hidden"]').forEach(function (input) {
                input.disabled = off;                 // baris off tidak ikut ter-submit
                if (off) return;
                input.name = input.name.replace(/participants\[[^\]]*\]/, `participants[${index}]`);
            });
            if (!off) index++;
        });

        updateTotalPrice(index);
    }
    // function renumberParticipants() {
    //     const rows = wrapper.querySelectorAll('.participant-row');

    //     rows.forEach(function (row, index) {
    //         row.querySelectorAll('input[type="hidden"]').forEach(function (input) {
    //             if (input.name.includes('[user_id]')) {
    //                 input.name = `participants[${index}][user_id]`;
    //             } else if (input.name.includes('[name]')) {
    //                 input.name = `participants[${index}][name]`;
    //             } else if (input.name.includes('[email]')) {
    //                 input.name = `participants[${index}][email]`;
    //             } else if (input.name.includes('[gender]')) {
    //                 input.name = `participants[${index}][gender]`;
    //             }
    //         });
    //     });

    //     updateTotalPrice(rows.length);
    // }
    const toggleGuestFormBtn = document.getElementById('toggleGuestFormBtn');
    const guestFormBox = document.getElementById('guestFormBox');
    if (toggleGuestFormBtn) {
        toggleGuestFormBtn.addEventListener('click', function () {
            guestFormBox.style.display = guestFormBox.style.display === 'none' ? 'block' : 'none';
        });
    }
    const toggleAccountBoxBtn = document.getElementById('toggleAccountBoxBtn');
const closeAccountBoxBtn  = document.getElementById('closeAccountBoxBtn');
const accountBox          = document.getElementById('accountBox');

function openAccountBox() {
    if (guestFormBox) guestFormBox.style.display = 'none';   // satu panel terbuka pada satu waktu
    accountBox.style.display = 'block';
    searchInput.focus();
}

function closeAccountBox() {
    accountBox.style.display = 'none';
    searchInput.value = '';
    searchResults.style.display = 'none';
    searchResults.innerHTML = '';
    hideParticipantError();
}

toggleAccountBoxBtn.addEventListener('click', function () {
    accountBox.style.display === 'none' ? openAccountBox() : closeAccountBox();
});

closeAccountBoxBtn.addEventListener('click', closeAccountBox);

// Membuka form manual menutup panel akun
if (toggleGuestFormBtn) {
    toggleGuestFormBtn.addEventListener('click', function () {
        if (guestFormBox.style.display === 'block') closeAccountBox();
    });
}
    const addGuestBtn = document.getElementById('addGuestBtn');
    if (addGuestBtn) {
        addGuestBtn.addEventListener('click', function () {
            const nameInput = document.getElementById('guestNameInput');
            const emailInput = document.getElementById('guestEmailInput');
            const genderSelect = document.getElementById('guestGenderSelect');

            addGuestParticipant(nameInput.value.trim(), emailInput.value.trim(), genderSelect.value);

            nameInput.value = '';
            emailInput.value = '';
            genderSelect.value = '';
        });
    }
    let discountPerTicket = 0;
    function updateTotalPrice(count) {
        const net   = Math.max(0, pricePerParticipant - discountPerTicket);
        const total = net * count;

        const countLabel = document.getElementById('participantCountLabel');
        const totalLabel = document.getElementById('totalPriceLabel');
        const totalInput = document.getElementById('totalPriceInput');
        const discountRow = document.getElementById('discountRow');
        const discountLabel = document.getElementById('discountLabel');

        if (countLabel) countLabel.textContent = count;
        if (totalLabel) totalLabel.textContent = 'Rp ' + total.toLocaleString('id-ID');
        if (totalInput) totalInput.value = total;

        if (discountRow && discountLabel) {
            discountRow.classList.toggle('d-none', discountPerTicket <= 0);
            discountLabel.textContent = '- Rp ' + (discountPerTicket * count).toLocaleString('id-ID');
        }
    }
    const voucherRow = document.getElementById('voucherRow');

    if (voucherRow) {

        const hidden        = document.getElementById('voucherCodeHidden');
        const emptyState    = document.getElementById('voucherEmptyState');
        const appliedState  = document.getElementById('voucherAppliedState');
        const appliedCode   = document.getElementById('voucherAppliedCode');
        const appliedInfo   = document.getElementById('voucherAppliedInfo');
        const modalEl       = document.getElementById('voucherModal');
        const input         = document.getElementById('voucherInput');
        const message       = document.getElementById('voucherMessage');
        const applyBtn      = document.getElementById('applyVoucherBtn');
        const removeBtn     = document.getElementById('removeVoucherBtn');
        document.body.appendChild(modalEl);

        const participantCount = () => wrapper.querySelectorAll('.participant-row:not([data-off])').length;
        const rupiah = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');

        function showMessage(text, ok) {
            message.textContent = text;
            message.className = 'small mt-2 ' + (ok ? 'text-success' : 'text-danger');
        }
        const notice = document.getElementById('voucherNotice');

        function showNotice(text) {
            notice.textContent = text;
            notice.classList.remove('d-none');
        }

        function hideNotice() {
            notice.textContent = '';
            notice.classList.add('d-none');
        }
        function setApplied(code, perTicket) {
            hidden.value = code;
            discountPerTicket = perTicket;

            appliedCode.textContent = code;
            appliedInfo.textContent = 'Hemat ' + rupiah(perTicket) + ' per tiket';

            emptyState.classList.add('d-none');
            appliedState.classList.remove('d-none');

            updateTotalPrice(participantCount());
            hideNotice();
        }

        function clearVoucher() {
            hidden.value = '';
            discountPerTicket = 0;
            input.value = '';
            message.textContent = '';

            appliedState.classList.add('d-none');
            emptyState.classList.remove('d-none');

            updateTotalPrice(participantCount());
            hideNotice();
        }
        function closeVoucherModal() {
            modalEl.querySelector('[data-bs-dismiss="modal"]').click();
        }
        async function checkVoucher(code, silent) {
            applyBtn.disabled = true;

            try {
                const res = await fetch(`{{ route('events.voucher.check', $event->slug) }}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ code: code, participants: participantCount() || 1 }),
                });
                const data = await res.json();

                if (!res.ok || !data.valid) {
                    if (silent) {
                        clearVoucher();
                        input.value = code;   // kode tetap terisi di modal supaya mudah diganti
                        showNotice('Voucher ' + code + ' tidak bisa dipakai: ' + (data.message || 'tidak valid.'));
                    } else {
                        showMessage(data.message || 'Voucher tidak valid.', false);
                    }
                    return;
                }

                setApplied(code, Number(data.per_ticket_discount) || 0);
                message.textContent = '';
                closeVoucherModal();

            } catch (e) {
                if (silent) {
                    clearVoucher();
                    input.value = code;
                    showNotice('Voucher ' + code + ' belum bisa diperiksa. Ketuk "Yuk, gunakan voucher!" untuk mencoba lagi.');
                } else {
                    showMessage('Voucher tidak bisa diperiksa. Coba lagi.', false);
                }
            } finally {
                applyBtn.disabled = false;
            }
        }

        applyBtn.addEventListener('click', function () {
            const code = input.value.trim().toUpperCase();

            if (!code) {
                showMessage('Masukkan kode voucher.', false);
                return;
            }

            checkVoucher(code, false);
        });

        // Enter di kolom kode = Terapkan (modal di luar form, jadi tidak mengirim pendaftaran)
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                applyBtn.click();
            }
        });

        input.addEventListener('input', () => { message.textContent = ''; });

        removeBtn.addEventListener('click', clearVoucher);

        modalEl.addEventListener('shown.bs.modal', () => input.focus());
        modalEl.addEventListener('hidden.bs.modal', function () {
            document.querySelectorAll('.modal-backdrop').forEach(function (b) { b.remove(); });
            document.body.classList.remove('modal-open');
            document.body.style.removeProperty('overflow');
            document.body.style.removeProperty('padding-right');
        });
        // Halaman dimuat ulang setelah error validasi: pulihkan voucher yang tadi dipakai
        if (hidden.value) {
            checkVoucher(hidden.value.toUpperCase(), true);
        }

        // Jenis Pendaftaran sponsor/undangan tidak memakai voucher
        const typeSelect = document.querySelector('[name="registration_type"]');

        if (typeSelect) {
            typeSelect.addEventListener('change', function () {
                if (typeSelect.value !== 'regular') clearVoucher();
            });
        }
    }
    function addParticipant(user) {
        if (getSelectedUserIds().includes(String(user.id))) {
            return; // sudah dipilih, jangan duplikat
        }

        const row = document.createElement('div');
        row.className = 'card card-sm border mb-3 participant-row';
        row.dataset.userId = user.id;

        row.innerHTML = `
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-semibold">${esc(user.name)}</div>
                    <div class="text-secondary small">${esc(user.email)}</div>
                </div>
                <button type="button" class="btn btn-sm btn-link text-danger removeParticipantBtn">
                    <i class="ti ti-trash"></i>
                </button>
            </div>
            <input type="hidden" name="participants[__index__][user_id]" value="${user.id}">
        `;

        wrapper.appendChild(row);
        renumberParticipants();
    }
    const copyTsel = document.getElementById('copyTelkomselCode');
    if (copyTsel) {
        copyTsel.addEventListener('click', function () {
            const code = document.getElementById('telkomselCode').textContent;
            const done = () => { copyTsel.textContent = 'Tersalin'; setTimeout(() => copyTsel.textContent = 'Salin kode', 1500); };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(code).then(done);
            } else {
                const ta = document.createElement('textarea');
                ta.value = code; document.body.appendChild(ta); ta.select();
                document.execCommand('copy'); document.body.removeChild(ta); done();
            }
        });
    }
    // Hapus peserta
    wrapper.addEventListener('click', function (e) {
        const btn = e.target.closest('.removeParticipantBtn');
        if (btn) {
            btn.closest('.participant-row').remove();
            renumberParticipants();
        }
    });

    // Search dengan debounce
    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        const query = searchInput.value.trim();

        if (query.length < 2) {
            searchResults.style.display = 'none';
            searchResults.innerHTML = '';
            return;
        }

        debounceTimer = setTimeout(function () {
            fetch(`{{ route('users.search') }}?q=${encodeURIComponent(query)}&event_id=${eventId}`)
                .then(res => res.json())
                .then(users => {
                    searchResults.innerHTML = '';

                    if (users.length === 0) {
                        searchResults.innerHTML = `
                            <div class="list-group-item text-secondary small">
                                Tidak ditemukan user dengan kata kunci tersebut.
                            </div>`;
                        searchResults.style.display = 'block';
                        return;
                    }

                    // 4) hasil pencarian: tandai dan blokir akun yang datanya belum lengkap
                    
                    users.forEach(function (user) {
                        const item = document.createElement('button');
                        item.type = 'button';
                        item.className = 'list-group-item list-group-item-action';

                        item.innerHTML = `
                            <div class="fw-semibold">${esc(user.name)}</div>
                            <div class="text-secondary small">${esc(user.email)}</div>
                        `;

                        item.addEventListener('click', function () {
                            hideParticipantError();

                            addParticipant(user);

                            searchInput.value = '';
                            searchResults.style.display = 'none';
                            searchResults.innerHTML = '';
                            searchInput.focus();
                        });

                        searchResults.appendChild(item);
                    });

                    searchResults.style.display = 'block';
                });
        }, 300); // debounce 300ms
    });

    // Tutup dropdown kalau klik di luar
    document.addEventListener('click', function (e) {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.style.display = 'none';
        }
    });
    const form = document.getElementById('registrationForm');
    form.addEventListener('submit', function (e) {
        if (activeRows().length === 0) {
            e.preventDefault();
            alert('Tambahkan minimal 1 peserta sebelum mendaftar.');
            openAccountBox();
        }
    });
    if (typeSelect) typeSelect.dispatchEvent(new Event('change'));
    renumberParticipants();
})();
</script> 
@endpush