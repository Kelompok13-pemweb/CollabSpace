<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrganizationProfile extends Model
{
    protected $fillable = [
        'user_id',
        'legal_name',
        'organization_type',
        'campus_unit',
        'contact',
        'supporting_data',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verification(): HasOne
    {
        return $this->hasOne(OrganizationVerification::class);
    }
}
