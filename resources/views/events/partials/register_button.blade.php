@php
    $state = $event->registration_state;
    $class = $class ?? 'btn btn-primary';

    $voucher = strtoupper(trim((string) request('voucher')));
    $voucher = preg_match('/^[A-Z0-9\-]{1,50}$/', $voucher) ? $voucher : null;
@endphp

<div class="register-actions d-flex flex-column flex-md-row gap-2 w-100 w-md-auto">
    @if($state['open'])

        <a href="{{ route('events.register', ['event' => $event->slug, 'voucher' => $voucher]) }}" class="{{ $class }} w-100">
            <i class="ti ti-ticket me-1"></i>
            {{ !empty($alreadyRegistered) ? 'Daftarkan Peserta Lain' : 'Daftar Sekarang' }}
        </a>

    @else

        <button type="button" class="{{ $class }} is-closed w-100" disabled aria-disabled="true">
            <i class="ti ti-lock me-1"></i>{{ $state['label'] }}
        </button>

        @if(($withStaffButton ?? true)
            && in_array(\App\Helpers\ActiveRole::name(), ['Super-Admin', 'Tim'], true)
            && ! $event->end_at->isPast())
            <a href="{{ route('events.register', $event->slug) }}" class="btn btn-primary w-100">
                <i class="ti ti-user-plus me-1"></i> Sponsor/Undangan
            </a>
        @endif

    @endif
</div>