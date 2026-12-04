@if(in_array($registration->status, ['paid', 'confirmed', 'attended']))
    <span class="badge bg-success"><i class="ti ti-circle-check me-1"></i>Lunas</span>
@elseif($registration->status === 'pending')
    <span class="badge bg-warning">
        <i class="ti ti-clock me-1"></i>
        {{ $registration->transaction?->status === 'waiting_confirmation' ? 'Menunggu Konfirmasi' : 'Menunggu Pembayaran' }}
    </span>
@elseif($registration->status === 'cancelled')
    <span class="badge bg-danger"><i class="ti ti-circle-x me-1"></i>Dibatalkan</span>
@else
    <span class="badge bg-secondary">{{ ucfirst($registration->status ?? '-') }}</span>
@endif
@php $rowVoucher = $registration->transaction?->voucher_code; @endphp

@if($rowVoucher)
    <div class="small text-success mt-1">
        <i class="ti ti-discount-2 me-1"></i>{{ $rowVoucher }}
        · hemat Rp {{ number_format(max(0, (float) $event->price - (float) $registration->price), 0, ',', '.') }}
    </div>
@endif