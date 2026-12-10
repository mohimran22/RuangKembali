<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, HasUuid;

    protected $guard_name = 'web';
    

    public $incrementing = false;
    protected $keyType = 'string';

    public function uploadedProjectTaskFiles()
    {
        return $this->hasMany(ProjectTaskFile::class, 'uploaded_by');
    }

public function team()
{
    return $this->hasOne(Team::class);
}

    public function customer()
{
    return $this->hasOne(Customer::class);
}

    public function affiliator()
{
    return $this->hasOne(Affiliator::class);
}

public function activeRole()
{
    return $this->belongsTo(Role::class, 'active_role');
}

    
    protected $fillable = [
        'fullname',
        'nickname',
        'email',
        'password',
        'gender',
        'birth_place',
        'birth_date',
        'religion_id',
        'address',
        'province_id',
        'city_id',
        'district_id',
        'sub_district_id',
        'postal_code_id',
        'phone',
        'photo',
        'identity_number',
        'npwp',
        'bank_id',
        'account_number',
        'account_holder',
        'active_role',
        'identity_photo',
        'is_speakers',
        'email_verified_at',
        'title'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'identity_number',
        'remember_token',
        'account_number',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function religion() {
        return $this->belongsTo(Religion::class);
    }

    public function province() {
        return $this->belongsTo(Province::class);
    }

    public function city() {
        return $this->belongsTo(City::class);
    }

    public function district() {
        return $this->belongsTo(District::class);
    }

    public function subDistrict() {
        return $this->belongsTo(SubDistrict::class);
    }

    public function postalCode() {
        return $this->belongsTo(PostalCode::class);
    }

    public function bank()
{
    return $this->belongsTo(Bank::class);
}

public function registrations(): HasMany
{
    return $this->hasMany(EventRegistration::class);
}

public function speakingEvents()
{
    return $this->belongsToMany(Event::class, 'event_speakers', 'user_id', 'event_id')
                ->withTimestamps();
}
    public function getPhotoUrlAttribute()
    {
        return $this->photo
            ? asset('storage/' . $this->photo)
            : null;
    }

    public function getBirthDateFormattedAttribute()
    {
        return $this->birth_date ? Carbon::parse($this->birth_date)->format('d/m/Y') : '-';
    }

    public function getReadableGenderAttribute()
    {
    return [
        1 => 'Laki-Laki',
        2 => 'Perempuan',
    ][$this->gender] ?? 'Tidak diketahui';
    }
        public function getReadableTitleAttribute()
    {
    return [
        1 => 'Bapak',
        2 => 'Ibu',
        3 => 'Kak',
    ][$this->title] ?? 'Kak';
    }
public function setActiveRoleAttribute($value)
{
    // Larangan nilai angka
    if (is_numeric($value)) {
        $this->attributes['active_role'] = null;
        return;
    }

    $this->attributes['active_role'] = $value;
}
public function getShortNameAttribute()
{
    return collect(explode(' ', $this->fullname))
        ->take(2)
        ->implode(' ');
}
public function isInternal(): bool
{
    return $this->roles()
        ->where('role_group', 'Internal')
        ->exists();
}

public function isExternal(): bool
{
    return $this->roles()
        ->where('role_group', 'Eksternal')
        ->exists();
}
public function hasGender(): bool
{
    return in_array((int) $this->gender, [1, 2], true);
}
// public function missingProfileFields(): array
// {
//     $required = [
//         'gender'          => 'Jenis kelamin',
//         'birth_date'      => 'Tanggal lahir',
//         'address'         => 'Alamat lengkap',
//         'province_id'     => 'Provinsi',
//         'city_id'         => 'Kota/Kabupaten',
//         'district_id'     => 'Kecamatan',
//         'sub_district_id' => 'Kelurahan',
//         'postal_code_id'  => 'Kode pos',
//     ];

//     $missing = [];

//     foreach ($required as $field => $label) {
//         $value = $this->{$field};

//         if ($value === null || (is_string($value) && trim($value) === '')) {
//             $missing[] = $label;
//         }
//     }

//     return $missing;
// }

// public function hasCompleteProfile(): bool
// {
//     return empty($this->missingProfileFields());
// }
}