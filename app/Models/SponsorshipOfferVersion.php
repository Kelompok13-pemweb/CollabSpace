<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SponsorshipOfferVersion extends Model
{
    protected $fillable = ['sponsorship_request_id', 'version', 'proposed_by', 'proposer_type', 'amount', 'terms', 'note'];

    protected function casts(): array
    {
        return ['terms' => 'array', 'amount' => 'decimal:2'];
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(SponsorshipRequest::class, 'sponsorship_request_id');
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(SponsorshipApproval::class, 'offer_version_id');
    }
}
