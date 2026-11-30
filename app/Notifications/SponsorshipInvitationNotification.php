<?php

namespace App\Notifications;

use App\Models\SponsorshipRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SponsorshipInvitationNotification extends Notification
{
    use Queueable;

    public function __construct(
        public SponsorshipRequest $request,
        public string $url,
        public mixed $expiresAt,
    ) {}

    public function via(object $notifiable): array
    {
        return $notifiable instanceof AnonymousNotifiable
            ? ['mail']
            : ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Undangan sponsorship · '.$this->request->campaign->title)
            ->greeting('Halo '.$this->request->contact_name.',')
            ->line($this->request->user->name.' mengundang '.$this->request->sponsor_name.' untuk meninjau kerja sama pada campaign **'.$this->request->campaign->title.'**.')
            ->line('Kode permintaan: '.$this->request->code)
            ->line('Batas respons: '.$this->expiresAt->timezone(config('app.timezone'))->format('d M Y H:i'))
            ->action('Tinjau undangan', $this->url)
            ->line('Tautan ini bersifat privat dan hanya berlaku sampai batas respons.')
            ->salutation('CollabSpace');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Undangan sponsorship baru',
            'message' => $this->request->campaign->title.' · '.$this->request->code,
            'url' => route('sponsor.invitations.show', $this->request),
            'icon' => 'mail',
        ];
    }
}
