<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    public const TYPE_LPJ = 'lpj';

    public const TYPE_POP = 'pop';

    protected $fillable = [
        'campaign_id', 'user_id', 'sponsorship_request_id', 'type', 'category',
        'title', 'description', 'disk', 'file_path', 'original_name', 'mime_type', 'file_size',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function sponsorshipRequest(): BelongsTo
    {
        return $this->belongsTo(SponsorshipRequest::class);
    }

    public function isPdf(): bool
    {
        return $this->mime_type === 'application/pdf';
    }
}
