<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SponsorshipMessage extends Model
{
    protected $fillable = ['sponsorship_request_id', 'user_id', 'sender_type', 'body'];

    public function request(): BelongsTo
    {
        return $this->belongsTo(SponsorshipRequest::class, 'sponsorship_request_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
