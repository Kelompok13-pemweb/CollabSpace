<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SponsorshipRequest extends Model
{
    protected $fillable = ['code', 'event_id', 'campaign_id', 'user_id', 'sponsor_name', 'contact_name', 'sponsor_email', 'invitation_message', 'status', 'response_due_at', 'invited_at'];

    protected function casts(): array { return ['response_due_at' => 'datetime', 'invited_at' => 'datetime']; }
    public function event(): BelongsTo { return $this->belongsTo(Event::class); }
    public function campaign(): BelongsTo { return $this->belongsTo(Campaign::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function offerVersions(): HasMany { return $this->hasMany(SponsorshipOfferVersion::class); }
    public function magicLinks(): HasMany { return $this->hasMany(SponsorshipMagicLink::class); }
    public function messages(): HasMany { return $this->hasMany(SponsorshipMessage::class); }
    public function reports(): HasMany { return $this->hasMany(Report::class); }
}
