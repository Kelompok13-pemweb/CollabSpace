<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::deleting(function (Event $event) {
            if ($event->campaigns()->whereHas('sponsorshipRequests')->exists()) {
                throw new \LogicException('Event dengan riwayat sponsorship tidak dapat dihapus.');
            }
        });
    }

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'event_date',
        'location',
        'organizer',
        'event_info',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class);
    }
}
