<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'license_id',
        'event_code',
        'name',
        'event_category_id',
        'event_type',
        'audience_type',
        'registration_open',
        'registration_close',
        'start_at',
        'end_at',
        'location',
        'price',
        'quota',
        'poster',
        'thumbnail',
        'description',
        'status',
        'is_published',
        'youtube_url',
        'google_maps_url',
        'sponsorship_whatsapp',
        'sponsorship_qris',
        'cash_account_id',
        'income_account_id',
        'transfer_bank_name',
        'transfer_account_number',
        'transfer_account_holder',
    ];

    protected $casts = [
        'registration_open'  => 'datetime',
        'registration_close' => 'datetime',
        'start_at'           => 'datetime',
        'end_at'             => 'datetime',
        'price'              => 'decimal:2',
        'is_published'       => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(EventCategory::class, 'event_category_id');
    }

public function speakers()
{
    return $this->belongsToMany(User::class, 'event_speakers', 'event_id', 'user_id')
                ->withTimestamps();
}

public function faqs() 
{ 
    return $this->hasMany(EventFaq::class, 'event_id')->orderBy('sort_order'); 
}

    public function galleries()
    {
        return $this->hasMany(EventGallery::class)
            ->orderBy('sort_order');
    }

    public function sponsors()
    {
        return $this->hasMany(EventSponsor::class);
    }

    public function vouchers()
    {
        return $this->hasMany(EventVoucher::class);
    }

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function certificate()
    {
        return $this->hasOne(EventCertificate::class);
    }
    public function cashAccount()
{
    return $this->belongsTo(AccountingAccount::class, 'cash_account_id');
}
public function materials() { return $this->hasMany(EventMaterial::class); }
public function incomeAccount()
{
    return $this->belongsTo(AccountingAccount::class, 'income_account_id');
}

public function youtubeLinks()
{
    return $this->hasMany(EventYoutubeLink::class)->orderBy('sort_order');
}
    public function getRemainingQuotaAttribute()
    {
        if (is_null($this->quota)) {
            return null;
        }

        return max(
            0,
            $this->quota - $this->registrations()->count()
        );
    }

    public function getIsRegistrationOpenAttribute()
    {
        if (!$this->registration_open || !$this->registration_close) {
            return false;
        }

        $now = now();

        return $now->between(
            $this->registration_open->startOfDay(),
            $this->registration_close->endOfDay()
        );
    }

    public function getIsFullAttribute()
    {
        if (is_null($this->quota)) {
            return false;
        }

        return $this->remaining_quota <= 0;
    }

    public function getStatusLabelAttribute()
    {
        $now = now();

        if ($this->start_at && $now->lt($this->start_at)) {

            if (
                $this->registration_open &&
                $now->gte($this->registration_open->startOfDay()) &&
                $this->registration_close &&
                $now->lte($this->registration_close->endOfDay())
            ) {
                return $this->is_full
                    ? 'Sold Out'
                    : 'Pendaftaran';
            }

            return 'Coming Soon';
        }

        if (
            $this->start_at &&
            $this->end_at &&
            $now->between($this->start_at, $this->end_at)
        ) {
            return 'Sedang Berlangsung';
        }

        if ($this->end_at && $now->gt($this->end_at)) {
            return 'Selesai';
        }

        return 'Coming Soon';
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_at', '>', now());
    }

    public function scopeOngoing($query)
    {
        return $query
            ->where('start_at', '<=', now())
            ->where('end_at', '>=', now());
    }

    public function scopeFinished($query)
    {
        return $query->where('end_at', '<', now());
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

public function getYoutubeEmbedUrlAttribute(): ?string
{
    $id = \App\Support\VideoEmbed::youtubeId((string) $this->youtube_url);

    return $id ? 'https://www.youtube-nocookie.com/embed/' . $id : null;
}
public function rundowns()
{
    return $this->hasMany(EventRundown::class)
        ->orderBy('rundown_date')
        ->orderBy('sort_order')
        ->orderBy('start_time');
}

protected static function booted(): void
{
    static::creating(function (Event $event) {
        if (empty($event->slug)) {
            $event->slug = static::generateUniqueSlug($event->name);
        }
    });
}

public static function generateUniqueSlug(string $name): string
{
    $base = Str::slug($name) ?: 'event';
    $slug = $base;
    $i = 2;

    // withTrashed: slug event yang sudah dihapus lunak tetap terpakai di indeks unik
    while (static::withTrashed()->where('slug', $slug)->exists()) {
        $slug = $base . '-' . $i++;
    }

    return $slug;
}

// Terima slug maupun UUID, supaya link lama tetap hidup
public function resolveRouteBinding($value, $field = null)
{
    if ($field !== null) {
        return parent::resolveRouteBinding($value, $field);
    }

    // UUID tidak boleh dibandingkan dengan kolom teks di PostgreSQL, jadi dipisah
    if (Str::isUuid($value)) {
        return $this->where('id', $value)->first();
    }

    return $this->where('slug', $value)
        ->orWhere('event_code', $value)
        ->first();
}

public function isCheckinOpen(): bool
{
    $now = now();

    return $now->betweenIncluded(
        $this->start_at->copy()->startOfDay(),
        $this->end_at
    );
}
public function isCheckinFinished(): bool
{
    return now()->gt($this->end_at);
}
public function getRegistrationStateAttribute(): array
{
    $closed = fn (string $label) => ['open' => false, 'label' => $label];

    return match (true) {
        ! $this->is_published
            => $closed('Pendaftaran Ditutup'),

        $this->status === 'cancelled'
            => $closed('Event Dibatalkan'),

        $this->status === 'finished' || ($this->end_at && now()->gt($this->end_at))
            => $closed('Event Selesai'),

        $this->status === 'ongoing' || ($this->start_at && now()->gte($this->start_at))
            => $closed('Event Sedang Berlangsung'),

        $this->registration_open && now()->lt($this->registration_open)
            => $closed('Pendaftaran Belum Dibuka'),

        $this->registration_close && now()->gt($this->registration_close)
            => $closed('Pendaftaran Ditutup'),

        $this->status === 'sold_out' || $this->is_full
            => $closed('Kuota Penuh'),

        default => ['open' => true, 'label' => 'Daftar Sekarang'],
    };
}
public function canAccessMaterials(?\App\Models\User $user): bool
{
    if (! $user) {
        return false;
    }

    // pengelola event (sesuaikan dengan cara $canManage kamu dihitung)
    if ($user->can('lihat materi event')) {
        return true;
    }

    return $this->registrations()
        ->where('user_id', $user->id)
        ->when($this->event_type === 'paid', fn ($q) => $q->where('status', 'paid'))
        ->exists();
}
}