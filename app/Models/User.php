<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    public const ACCOUNT_ACTIVE = 'active';

    public const ACCOUNT_SUSPENDED = 'suspended';

    public const ACCOUNT_PENDING = 'pending';

    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'account_status',
    ];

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
        ];
    }

    public function organizationProfile(): HasOne
    {
        return $this->hasOne(OrganizationProfile::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class);
    }

    public function sponsorshipRequests(): HasMany
    {
        return $this->hasMany(SponsorshipRequest::class);
    }

    public function isVerifiedOrmawa(): bool
    {
        return $this->hasRole('ormawa') && $this->organizationProfile()->whereHas('verification', fn ($q) => $q->where('status', OrganizationVerification::STATUS_APPROVED))->exists();
    }

    public function syncSponsorSponsorshipRequests(): int
    {
        if (! $this->roles()->where('name', 'sponsor')->where('guard_name', $this->getDefaultGuardName())->exists()) {
            return 0;
        }

        return SponsorshipRequest::query()
            ->whereNull('sponsor_user_id')
            ->whereRaw('LOWER(sponsor_email) = ?', [mb_strtolower($this->email)])
            ->update(['sponsor_user_id' => $this->id]);
    }
}
