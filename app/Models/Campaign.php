<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Campaign extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PENDING_REVIEW = 'pending_review';

    public const STATUS_REVISION_REQUESTED = 'revision_requested';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_ARCHIVED = 'archived';

    public const STATUSES = [
        self::STATUS_DRAFT => 'Draft',
        self::STATUS_PENDING_REVIEW => 'Pending Review',
        self::STATUS_REVISION_REQUESTED => 'Perlu Revisi',
        self::STATUS_REJECTED => 'Ditolak',
        self::STATUS_PUBLISHED => 'Published',
        self::STATUS_ARCHIVED => 'Archived',
    ];

    protected $fillable = [
        'event_id',
        'user_id',
        'title',
        'slug',
        'summary',
        'description',
        'status',
        'proposal_path',
        'proposal_original_name',
        'proposal_size',
        'submitted_at',
        'review_notes',
        'reviewed_by',
        'reviewed_at',
        'published_at',
        'archived_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'published_at' => 'datetime',
            'archived_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Campaign $campaign) {
            if (empty($campaign->slug)) {
                $baseSlug = Str::slug($campaign->title);
                $campaign->slug = $baseSlug.'-'.Str::lower(Str::random(6));
            }
        });
        static::deleting(function (Campaign $campaign) {
            if ($campaign->sponsorshipRequests()->exists()) {
                throw new \LogicException('Campaign dengan riwayat sponsorship tidak dapat dihapus.');
            }
        });
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sponsorshipItems(): HasMany
    {
        return $this->hasMany(CampaignSponsorshipItem::class);
    }

    public function benefits(): HasMany
    {
        return $this->hasMany(CampaignBenefit::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function sponsorshipRequests(): HasMany
    {
        return $this->hasMany(SponsorshipRequest::class);
    }

    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function canBeEdited(): bool
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_REVISION_REQUESTED, self::STATUS_REJECTED], true);
    }
}
