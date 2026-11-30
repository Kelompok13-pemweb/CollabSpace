<?php

namespace App\Notifications;

use App\Models\Campaign;
use Illuminate\Notifications\Notification;

class CampaignReviewNotification extends Notification
{
    public function __construct(
        public Campaign $campaign,
        public string $event,
        public ?string $notes = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        [$title, $message, $url] = match ($this->event) {
            'submitted' => [
                'Campaign menunggu review',
                'Campaign "'.$this->campaign->title.'" menunggu ditinjau admin.',
                route('admin.campaign-reviews.index'),
            ],
            'approved' => [
                'Campaign disetujui dan diterbitkan',
                'Campaign "'.$this->campaign->title.'" sudah disetujui admin dan tampil untuk publik.',
                route('ormawa.campaigns.index'),
            ],
            'revision' => [
                'Campaign perlu revisi',
                'Campaign "'.$this->campaign->title.'" perlu diperbaiki. Catatan admin: '.$this->notes,
                route('ormawa.campaigns.index'),
            ],
            default => [
                'Campaign ditolak',
                'Campaign "'.$this->campaign->title.'" ditolak. Catatan admin: '.$this->notes,
                route('ormawa.campaigns.index'),
            ],
        };

        return [
            'title' => $title,
            'message' => $message,
            'url' => $url,
            'icon' => 'campaign-review',
        ];
    }
}
