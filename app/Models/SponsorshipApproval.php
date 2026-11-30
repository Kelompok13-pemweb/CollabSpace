<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SponsorshipApproval extends Model
{
    protected $fillable = ['offer_version_id', 'user_id', 'approver_type', 'approver_name', 'approver_email', 'approved_at'];

    protected function casts(): array
    {
        return ['approved_at' => 'datetime'];
    }

    public function offerVersion(): BelongsTo
    {
        return $this->belongsTo(SponsorshipOfferVersion::class, 'offer_version_id');
    }
}
