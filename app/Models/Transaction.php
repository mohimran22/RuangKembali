<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Transaction extends Model
{
    use HasUuids;

    protected $fillable = [
        'id',
        'transaction_code',
        'event_id',
        'registered_by',
        'total_amount',
        'payment_method',
        'proof_of_payment',
        'status',
        'paid_at',
        'proof_uploaded_by',
        'expires_at',
        'voucher_id', 'voucher_code', 'subtotal_amount', 'discount_amount',
        'registration_type', 'complimentary_note',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'expires_at' => 'datetime'
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function registeredBy()
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

public function registrations()
{
    return $this->hasMany(EventRegistration::class, 'transaction_id');
}

public function proofUploader()
{
    return $this->belongsTo(User::class, 'proof_uploaded_by');
}

public function voucher()
{
    return $this->belongsTo(EventVoucher::class);
}

public function getIsExpiredAttribute(): bool
{
    return $this->status === 'expired'
        || (in_array($this->status, ['pending', 'rejected'])
            && $this->expires_at
            && $this->expires_at->isPast());
}

// Status untuk ditampilkan: pending yang sudah lewat batas dianggap expired
public function getDisplayStatusAttribute(): string
{
    return $this->is_expired ? 'expired' : $this->status;
}
}
