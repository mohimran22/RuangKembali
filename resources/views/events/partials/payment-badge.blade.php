@if(in_array($registration->status, ['paid', 'confirmed', 'attended']))
    <span class="badge bg-success"><i class="ti ti-circle-check me-1"></i>Lunas</span>
@elseif($registration->status === 'pending')
    @if($registration->transaction?->status === 'waiting_confirmation')
        <span class="badge bg-blue">
            <i class="ti ti-hourglass me-1"></i>Menunggu Konfirmasi
        </span>
    @else
        <span class="badge bg-warning">
            <i class="ti ti-clock me-1"></i>Menunggu Pembayaran
        </span>
    @endif
@elseif($registration->status === 'cancelled')
    <span class="badge bg-danger"><i class="ti ti-circle-x me-1"></i>Dibatalkan</span>
@else
    <span class="badge bg-secondary">{{ ucfirst($registration->status ?? '-') }}</span>
@endif