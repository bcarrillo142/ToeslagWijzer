<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'address',
        'city',
        'annual_income',
        'household_size',
        'is_blocked',
    ];

    public const ROLE_USER = 'user';
    public const ROLE_MEDEWERKER = 'medewerker';
    public const ROLE_ADMIN = 'admin';

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_blocked' => 'boolean',
        ];
    }

    public function partner(): HasOne
    {
        return $this->hasOne(Partner::class);
    }

    public function calculations(): HasMany
    {
        return $this->hasMany(Calculation::class);
    }

    public function toeslagRequests(): HasMany
    {
        return $this->hasMany(ToeslagRequest::class);
    }

    public function reviewedRequests(): HasMany
    {
        return $this->hasMany(ToeslagRequest::class, 'reviewed_by');
    }

    public function requestMessages(): HasMany
    {
        return $this->hasMany(ToeslagRequestMessage::class, 'sender_id');
    }

    public function isBurger(): bool { return $this->role === self::ROLE_USER; }
    public function isMedewerker(): bool { return $this->role === self::ROLE_MEDEWERKER; }
    public function isAdmin(): bool { return $this->role === self::ROLE_ADMIN; }
}
