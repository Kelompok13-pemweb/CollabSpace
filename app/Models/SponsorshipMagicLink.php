<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SponsorshipMagicLink extends Model
{
    protected $fillable = ['sponsorship_request_id', 'token_hash', 'token_encrypted', 'expires_at', 'revoked_at', 'last_used_at'];

    protected function casts(): array
    {
        return ['expires_at' => 'datetime', 'revoked_at' => 'datetime', 'last_used_at' => 'datetime'];
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(SponsorshipRequest::class, 'sponsorship_request_id');
    }
}
