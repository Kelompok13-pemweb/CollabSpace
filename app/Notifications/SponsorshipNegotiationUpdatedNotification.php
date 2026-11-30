<?php

namespace App\Notifications;

use App\Models\SponsorshipRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SponsorshipNegotiationUpdatedNotification extends Notification
{
    use Queueable;

    public function __construct(public SponsorshipRequest $request, public string $event, public string $message, public ?string $sponsorPortalUrl = null) {}

    public function via(object $notifiable): array
    {
        return $notifiable instanceof AnonymousNotifiable ? ['mail'] : ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $targetUrl = $this->event === 'ormawa'
            ? ($this->sponsorPortalUrl ?? throw new \LogicException('Email sponsor wajib menggunakan tautan guest portal.'))
            : route('ormawa.sponsorship-requests.show', $this->request);

        return (new MailMessage)->subject('Pembaruan sponsorship '.$this->request->code)
            ->greeting('Pembaruan negosiasi sponsorship')->line($this->message)
            ->action('Buka CollabSpace', $targetUrl);
    }

    public function toArray(object $notifiable): array
    {
        return ['title' => 'Pembaruan sponsorship', 'message' => $this->message, 'url' => $this->event === 'ormawa' ? route('sponsor.invitations.show', $this->request) : route('ormawa.sponsorship-requests.show', $this->request), 'icon' => 'handshake'];
    }
}
