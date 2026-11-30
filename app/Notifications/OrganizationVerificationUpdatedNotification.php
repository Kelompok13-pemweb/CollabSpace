<?php

namespace App\Notifications;

use App\Models\OrganizationVerification;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrganizationVerificationUpdatedNotification extends Notification
{
    use Queueable;

    public function __construct(public OrganizationVerification $verification) {}

    public function via(object $notifiable): array
    {
        // Simpan langsung ke lonceng aplikasi; pengiriman email tidak diperlukan.
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        [$title, $statusMessage] = match ($this->verification->status) {
            OrganizationVerification::STATUS_APPROVED => ['Organisasi disetujui', 'Organisasi kamu sudah disetujui.'],
            OrganizationVerification::STATUS_REJECTED => ['Pengajuan ditolak', 'Pengajuan verifikasi organisasi kamu ditolak.'],
            default => ['Perbaikan profil diminta', 'Admin meminta kamu memperbaiki data organisasi.'],
        };

        return [
            'title' => $title,
            'message' => $statusMessage.($this->verification->verification_notes ? ' Catatan admin: '.$this->verification->verification_notes : ''),
            'url' => route('ormawa.dashboard'),
            'icon' => 'building',
        ];
    }
}
