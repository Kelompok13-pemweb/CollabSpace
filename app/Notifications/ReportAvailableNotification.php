<?php

namespace App\Notifications;

use App\Models\Report;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReportAvailableNotification extends Notification
{
    use Queueable;

    public function __construct(public Report $report, public ?string $sponsorPortalUrl = null) {}

    public function via(object $notifiable): array
    {
        return $notifiable instanceof AnonymousNotifiable ? ['mail'] : ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('Dokumen laporan baru tersedia - CollabSpace')
            ->greeting('Halo,')
            ->line('Dokumen laporan baru telah diunggah pada campaign: '.$this->report->campaign->title)
            ->line('Jenis: '.strtoupper($this->report->type).' | Kategori: '.$this->report->category)
            ->line('Judul: '.$this->report->title)
            ->line('Pengunggah: '.$this->report->uploader->name);

        if ($this->sponsorPortalUrl) {
            return $mail->line('Laporan dapat ditinjau melalui portal sponsor privat tanpa perlu membuat akun.')
                ->action('Buka laporan LPJ/PoP', $this->sponsorPortalUrl)
                ->salutation('CollabSpace');
        }

        return $mail->line('Silakan masuk ke CollabSpace untuk meninjau dokumen tersebut.')
            ->action('Buka laporan', route('admin.reports.index'))
            ->salutation('CollabSpace');
    }

    public function toArray(object $notifiable): array
    {
        $url = $notifiable instanceof User && $notifiable->hasRole('sponsor')
            ? route('sponsor.reports.index')
            : route('admin.reports.index');

        return [
            'title' => 'Dokumen laporan baru tersedia',
            'message' => $this->report->title.' · '.$this->report->campaign->title,
            'url' => $url,
            'icon' => 'document',
        ];
    }
}
