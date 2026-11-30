<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CampaignSponsorshipItem extends Model
{
    public const TYPE_UANG = 'uang';

    public const TYPE_BARANG = 'barang';

    public const TYPE_JASA = 'jasa';

    protected $fillable = [
        'campaign_id',
        'type',
        'item_name',
        'target_amount',
        'quantity',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'target_amount' => 'decimal:2',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }
}
