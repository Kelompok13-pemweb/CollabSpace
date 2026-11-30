<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrganizationVerification extends Model
{
    // Status awal setelah Ormawa mengirim atau memperbarui profil.
    public const STATUS_PENDING = 'pending';

    // Status akhir ketika admin menyetujui organisasi.
    public const STATUS_APPROVED = 'approved';

    // Status akhir ketika pengajuan tidak dapat diterima.
    public const STATUS_REJECTED = 'rejected';

    // Status sementara ketika Ormawa harus memperbaiki data.
    public const STATUS_REVISION_REQUESTED = 'revision_requested';

    protected $fillable = [
        'organization_profile_id',
        'campus_email',
        'document_path',
        'status',
        'verification_notes',
        'verified_by',
        'reviewed_at',
    ];

    // Konversi waktu tinjauan agar dapat diformat sebagai objek tanggal.
    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    // Relasi ke profil organisasi yang sedang ditinjau.
    public function organizationProfile(): BelongsTo
    {
        return $this->belongsTo(OrganizationProfile::class);
    }

    // Relasi ke admin yang terakhir memutuskan pengajuan.
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
