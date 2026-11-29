<?php

namespace App\Notifications;

use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReportAvailableNotification extends Notification
{
    use Queueable;

    public function __construct(public Report $report)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Dokumen laporan baru tersedia - CollabSpace')
            ->greeting('Halo,')
            ->line('Dokumen laporan baru telah diunggah pada campaign: '.$this->report->campaign->title)
            ->line('Jenis: '.strtoupper($this->report->type).' | Kategori: '.$this->report->category)
            ->line('Judul: '.$this->report->title)
            ->line('Pengunggah: '.$this->report->uploader->name)
            ->line('Silakan masuk ke CollabSpace untuk meninjau dokumen tersebut.')
            ->salutation('CollabSpace');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Dokumen laporan baru tersedia',
            'message' => $this->report->title.' · '.$this->report->campaign->title,
            'url' => route('admin.reports.index'),
            'icon' => 'document',
        ];
    }
}
