<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SponsorshipRequest extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_PENDING = 'pending';

    public const STATUS_NEGOTIATING = 'negotiating';

    public const STATUS_AGREED = 'agreed';

    public const STATUS_ONGOING = 'ongoing';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_EXPIRED = 'expired';

    public const STATUS_COMPLETED = 'completed';

    protected $fillable = ['code', 'event_id', 'campaign_id', 'user_id', 'sponsor_user_id', 'sponsor_name', 'contact_name', 'sponsor_email', 'invitation_message', 'status', 'response_due_at', 'invited_at'];

    protected function casts(): array
    {
        return ['response_due_at' => 'datetime', 'invited_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::creating(function (self $request) {
            if ($request->campaign_id) {
                $request->event_id = Campaign::query()->whereKey($request->campaign_id)->value('event_id');
            }
        });
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sponsorUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sponsor_user_id');
    }

    public function latestOffer(): HasOne
    {
        // Urutkan relasi langsung agar eager load tidak membuat subquery agregat
        // yang ambigu pada MySQL saat dashboard memuat banyak request sekaligus.
        return $this->hasOne(SponsorshipOfferVersion::class)
            ->orderByDesc('version')
            ->orderByDesc('id');
    }

    public function offerVersions(): HasMany
    {
        return $this->hasMany(SponsorshipOfferVersion::class);
    }

    public function magicLinks(): HasMany
    {
        return $this->hasMany(SponsorshipMagicLink::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(SponsorshipMessage::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }
}
