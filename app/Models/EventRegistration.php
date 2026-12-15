<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class EventRegistration extends Model
{
    use HasUuids;

    protected $table = 'event_registrations';

    protected $fillable = [
        'id',
        'event_id',
        'user_id',
        'registered_by',
        'transaction_id',
        'ticket_code',
        'status',
        'price',
        'payment_method',
        'registered_at',
        'checked_in_at',
        'checked_in_by',
        'guest_name',
        'guest_email',
        'guest_gender',
        'certificate_code',
    ];

protected $casts = [
    'registered_at' => 'datetime',
    'checked_in_at' => 'datetime',
    'price' => 'decimal:2',
];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function registeredBy()
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    public function transaction()
{
    return $this->belongsTo(Transaction::class);
}

public function certificate()
{
    return $this->hasOne(EventCertificate::class, 'registration_id');
}

public function getParticipantNameAttribute()
{
    return $this->user?->fullname ?? $this->user?->name ?? $this->guest_name;
}

public function getParticipantEmailAttribute()
{
    return $this->user?->email ?? $this->guest_email;
}
public function getParticipantGenderAttribute()
{
    return $this->user_id ? $this->user?->gender : $this->guest_gender;
}

public function getParticipantGenderLabelAttribute(): string
{
    return [1 => 'Laki-laki', 2 => 'Perempuan'][(int) $this->participant_gender] ?? '-';
}

public function canDownloadCertificate(): bool
{
    return $this->status === 'attended'
        && $this->checked_in_at !== null
        && $this->event?->end_at?->isPast();
}
public function checkedInBy()
{
    return $this->belongsTo(User::class, 'checked_in_by');
}
// public function certificateUrl(bool $download = false): string
// {
//     // 'unduh' harus ikut ditandatangani. Kalau ditambah manual setelah signing, signature jadi tidak valid.
//     return \URL::temporarySignedRoute(
//         'certificates.public',
//         now()->addDays(90),
//         ['registration' => $this->id] + ($download ? ['unduh' => 1] : [])
//     );
// }
public function certificateUrl(bool $download = false): string
{
    return \Illuminate\Support\Facades\URL::signedRoute(
        'certificates.public',
        ['registration' => $this->id] + ($download ? ['unduh' => 1] : [])
    );
}
}
