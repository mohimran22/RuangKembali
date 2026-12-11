@php
    $statusLabels = [
        'paid'      => 'Lunas',
        'confirmed' => 'Terkonfirmasi',
        'attended'  => 'Lunas',
        'cancelled' => 'Dibatalkan',
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        h2 { margin: 0 0 2px; }
        .sub { color: #666; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 5px 6px; text-align: left; vertical-align: top; }
        th { background: #f1ece3; }
        tr { page-break-inside: avoid; }
        .muted { color: #888; }
        .group-row { background: #e4dac6; font-weight: bold; }
        .note { font-size: 8px; color: #777; font-style: italic; margin-top: 2px; }
    </style>
</head>
<body>
    <h2>Daftar Peserta {{ $event->name }}</h2>
    <div class="sub">
        {{ $event->start_at->translatedFormat('d F Y') }}
        @if($typeLabel) · Jenis: {{ $typeLabel }} @endif
        @if(!empty($voucherLabel)) · Voucher: {{ $voucherLabel }} @endif
        @if(!empty($genderLabel)) · Jenis Kelamin: {{ $genderLabel }} @endif
        · Total {{ $registrations->count() }} peserta
        · Dicetak {{ now()->translatedFormat('d F Y H:i') }} WIB
    </div>

    <table>
        <thead>
            <tr>
                <th width="25">No</th>
                <th>Peserta</th>
                <th>Jenis Kelamin</th>
                <th>Pembayaran</th>
                <th>Kode Tiket</th>
                <th>Terdaftar</th>
                <th>Check-in</th>
            </tr>
        </thead>
        @php
            $groupLabels = ['sponsor' => 'Peserta Sponsor', 'invitation' => 'Peserta Undangan', 'regular' => 'Peserta Reguler'];
            $groups = $registrations->groupBy(fn ($r) => $r->transaction?->registration_type ?? 'regular');
        @endphp
        <tbody>
            @foreach($groupLabels as $key => $label)
                @if(isset($groups[$key]))
                    <tr>
                        <td colspan="7" class="group-row">
                            {{ $label }} ({{ $groups[$key]->count() }})
                        </td>
                    </tr>
                    @foreach($groups[$key] as $reg)
                        @php $d = $reg->registered_at ?? $reg->created_at; @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                {{ $reg->participant_name }}
                                @if($showNote && $reg->transaction?->complimentary_note)
                                    <div class="note">{{ $reg->transaction->complimentary_note }}</div>
                                @endif
                            </td>
                            <td>
                                @if(in_array((int) $reg->participant_gender, [1, 2], true))
                                    {{ $reg->participant_gender_label }}
                                @else
                                    <span class="muted">Belum diisi</span>
                                @endif
                            </td>
                            <td>{{ $statusLabels[$reg->status] ?? ucfirst($reg->status) }}</td>
                            <td>{{ $reg->ticket_code }}</td>
                            <td>{{ $d ? $d->format('d/m/Y H:i') : '-' }}</td>
                            <td>
                                @if($reg->status === 'attended')
                                    Sudah
                                    @if($reg->checked_in_at)
                                        <br><span class="muted">{{ \Carbon\Carbon::parse($reg->checked_in_at)->format('d/m/Y H:i') }} WIB</span>
                                    @endif
                                @else
                                    Belum
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @endif
            @endforeach
        </tbody>
    </table>
</body>
</html>