<?php

namespace App\Notifications;

use App\Models\SponsorshipRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SponsorshipInvitationNotification extends Notification
{
    use Queueable;

    public function __construct(public SponsorshipRequest $request) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Undangan sponsorship baru',
            'message' => $this->request->campaign->title.' dari '.$this->request->user->name,
            'url' => route('sponsor.invitations.show', $this->request),
            'icon' => 'mail',
        ];
    }
}
