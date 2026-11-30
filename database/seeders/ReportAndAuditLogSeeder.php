<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Campaign;
use App\Models\OrganizationVerification;
use App\Models\OrganizationProfile;
use App\Models\Report;
use App\Models\SponsorshipRequest;
use App\Models\User;
use App\Notifications\CampaignReviewNotification;
use App\Notifications\OrganizationVerificationUpdatedNotification;
use App\Notifications\ReportAvailableNotification;
use App\Notifications\SponsorshipInvitationNotification;
use App\Notifications\SponsorshipNegotiationUpdatedNotification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ReportAndAuditLogSeeder extends Seeder
{
    public function run(): void
    {
        $ormawa = User::where('email', 'ormawa@collabspace.test')->firstOrFail();
        $admin = User::where('email', 'admin@collabspace.test')->firstOrFail();
        $sponsor = User::where('email', 'sponsor@collabspace.test')->firstOrFail();
        $pendingOrmawa = User::where('email', 'ormawa.pending@collabspace.test')->firstOrFail();
        $revisionOrmawa = User::where('email', 'ormawa.revisi@collabspace.test')->firstOrFail();

        // Unggah empat dokumen privat untuk kemitraan yang sedang dan sudah berjalan.
        $documents = [
            ['request' => 'DEMO-SPON-ONGOING', 'type' => Report::TYPE_LPJ, 'category' => 'Laporan kegiatan', 'title' => 'LPJ Seminar Inovasi Digital', 'file' => 'lpj-seminar-inovasi.pdf', 'mime' => 'application/pdf'],
            ['request' => 'DEMO-SPON-ONGOING', 'type' => Report::TYPE_POP, 'category' => 'Dokumentasi Instagram', 'title' => 'Bukti promosi Seminar Inovasi Digital', 'file' => 'pop-seminar-inovasi.png', 'mime' => 'image/png'],
            ['request' => 'DEMO-SPON-COMPLETED', 'type' => Report::TYPE_LPJ, 'category' => 'Laporan keuangan', 'title' => 'LPJ Festival Kampus Nusantara', 'file' => 'lpj-festival-kampus.pdf', 'mime' => 'application/pdf'],
            ['request' => 'DEMO-SPON-COMPLETED', 'type' => Report::TYPE_POP, 'category' => 'Dokumentasi acara', 'title' => 'Bukti promosi Festival Kampus Nusantara', 'file' => 'pop-festival-kampus.png', 'mime' => 'image/png'],
        ];
        $seededReports = [];
        foreach ($documents as $document) {
            $request = SponsorshipRequest::where('code', $document['request'])->firstOrFail();
            $filePath = 'reports/'.$request->campaign_id.'/'.$document['file'];
            $content = $document['mime'] === 'application/pdf'
                ? DemoFileFactory::pdf($document['title'])
                : DemoFileFactory::png();
            Storage::disk('local')->put($filePath, $content);

            $seededReports[$document['request'].'-'.$document['type']] = Report::updateOrCreate(
                ['sponsorship_request_id' => $request->id, 'title' => $document['title']],
                [
                    'campaign_id' => $request->campaign_id,
                    'user_id' => $ormawa->id,
                    'type' => $document['type'],
                    'category' => $document['category'],
                    'description' => '<p>Dokumen contoh demo yang dapat dipratinjau dan diunduh secara privat.</p>',
                    'disk' => 'local',
                    'file_path' => $filePath,
                    'original_name' => $document['file'],
                    'mime_type' => $document['mime'],
                    'file_size' => strlen($content),
                ],
            );
        }

        // Tambahkan notifikasi database langsung agar proses seeding tidak mengirim email.
        $pendingCampaign = Campaign::where('slug', 'forum-kewirausahaan-mahasiswa-demo')->firstOrFail();
        $pendingVerification = OrganizationProfile::where('user_id', $pendingOrmawa->id)
            ->firstOrFail()->verification()->firstOrFail();
        $pendingRequest = SponsorshipRequest::where('code', 'DEMO-SPON-PENDING')->firstOrFail();
        $ongoingReport = $seededReports['DEMO-SPON-ONGOING-lpj'];
        $notifications = [
            [$admin, OrganizationVerificationUpdatedNotification::class, 'demo-admin-verification', ['title' => 'Verifikasi organisasi menunggu', 'message' => 'Himpunan Mahasiswa Komputer menunggu tinjauan admin.', 'url' => route('admin.verifications'), 'icon' => 'building']],
            [$admin, CampaignReviewNotification::class, 'demo-admin-campaign-review', ['title' => 'Campaign menunggu review', 'message' => 'Forum Kewirausahaan Mahasiswa menunggu ditinjau admin.', 'url' => route('admin.campaign-reviews.index'), 'icon' => 'campaign-review']],
            [$admin, ReportAvailableNotification::class, 'demo-admin-report', ['title' => 'Dokumen laporan tersedia', 'message' => $ongoingReport->title, 'url' => route('admin.reports.index'), 'icon' => 'document']],
            [$revisionOrmawa, OrganizationVerificationUpdatedNotification::class, 'demo-ormawa-revision', ['title' => 'Perbaikan profil diminta', 'message' => 'Admin meminta perbaikan profil UKM Musik & Seni.', 'url' => route('ormawa.profile'), 'icon' => 'building']],
            [$ormawa, CampaignReviewNotification::class, 'demo-ormawa-campaign', ['title' => 'Campaign dalam antrean review', 'message' => $pendingCampaign->title.' sedang ditinjau admin.', 'url' => route('ormawa.campaigns.index'), 'icon' => 'campaign-review']],
            [$ormawa, ReportAvailableNotification::class, 'demo-ormawa-report', ['title' => 'Laporan berhasil diunggah', 'message' => $ongoingReport->title.' tersimpan pada kemitraan.', 'url' => route('ormawa.reports.index'), 'icon' => 'document']],
            [$sponsor, SponsorshipInvitationNotification::class, 'demo-sponsor-invitation', ['title' => 'Undangan sponsorship baru', 'message' => $pendingRequest->campaign->title.' · '.$pendingRequest->code, 'url' => route('sponsor.invitations.index'), 'icon' => 'mail']],
            [$sponsor, SponsorshipNegotiationUpdatedNotification::class, 'demo-sponsor-negotiation', ['title' => 'Pembaruan sponsorship', 'message' => 'Ormawa mengirim counter-offer untuk Seminar Inovasi Digital.', 'url' => route('sponsor.invitations.index'), 'icon' => 'handshake']],
            [$sponsor, ReportAvailableNotification::class, 'demo-sponsor-report', ['title' => 'Dokumen laporan baru tersedia', 'message' => $ongoingReport->title, 'url' => route('sponsor.reports.index'), 'icon' => 'document']],
        ];
        foreach ($notifications as [$user, $type, $key, $data]) {
            $user->notifications()->updateOrCreate(
                ['id' => self::stableUuid($key)],
                ['type' => $type, 'data' => $data, 'read_at' => null],
            );
        }

        // Isi grafik aktivitas dengan rekam demo baru dan bulan sebelumnya.
        $this->seedAuditLogs($admin, $ormawa, $pendingOrmawa, $revisionOrmawa, $sponsor, $pendingVerification, $pendingCampaign, $pendingRequest, $seededReports);
    }

    private function seedAuditLogs(User $admin, User $ormawa, User $pendingOrmawa, User $revisionOrmawa, User $sponsor, OrganizationVerification $verification, Campaign $pendingCampaign, SponsorshipRequest $pendingRequest, array $reports): void
    {
        $approvedVerification = OrganizationProfile::where('user_id', $ormawa->id)->firstOrFail()->verification()->firstOrFail();
        $publishedCampaign = Campaign::where('slug', 'festival-kampus-2026-demo')->firstOrFail();
        $negotiatingRequest = SponsorshipRequest::where('code', 'DEMO-SPON-NEGOTIATING')->firstOrFail();
        $agreedRequest = SponsorshipRequest::where('code', 'DEMO-SPON-AGREED')->firstOrFail();
        $completedRequest = SponsorshipRequest::where('code', 'DEMO-SPON-COMPLETED')->firstOrFail();
        $entries = [
            ['org-approved', $admin, 'organization.verified', $approvedVerification, ['status' => 'approved'], 32],
            ['org-pending', $pendingOrmawa, 'organization.submitted', $verification, ['status' => 'pending'], 4],
            ['org-revision', $admin, 'organization.revision_requested', OrganizationProfile::where('user_id', $revisionOrmawa->id)->firstOrFail()->verification()->firstOrFail(), ['status' => 'revision_requested'], 22],
            ['campaign-published', $admin, 'campaign.published', $publishedCampaign, ['status' => 'published'], 18],
            ['campaign-review-pending', $ormawa, 'campaign.submitted_for_review', $pendingCampaign, ['status' => 'pending_review'], 1],
            ['sponsor-invited-pending', $ormawa, 'sponsorship.invited', $pendingRequest, ['status' => 'pending'], 1],
            ['sponsor-message-pending', $sponsor, 'sponsorship.message_sent', $pendingRequest, ['sender_type' => 'sponsor'], 0],
            ['negotiation-invited', $ormawa, 'sponsorship.invited', $negotiatingRequest, ['status' => 'negotiating'], 7],
            ['counter-offer', $sponsor, 'sponsorship.counter_offered', $negotiatingRequest, ['version' => 2, 'amount' => 10000000], 2],
            ['negotiation-message', $ormawa, 'sponsorship.message_sent', $negotiatingRequest, ['sender_type' => 'ormawa'], 1],
            ['offer-approved-ormawa', $ormawa, 'sponsorship.approved', $agreedRequest, ['approver_type' => 'ormawa', 'status' => 'agreed'], 12],
            ['offer-approved-sponsor', $sponsor, 'sponsorship.approved', $agreedRequest, ['approver_type' => 'sponsor', 'status' => 'agreed'], 11],
            ['partnership-ongoing', $ormawa, 'sponsorship.marked_ongoing', SponsorshipRequest::where('code', 'DEMO-SPON-ONGOING')->firstOrFail(), ['status' => 'ongoing'], 5],
            ['ongoing-report-lpj', $ormawa, 'report.uploaded', $reports['DEMO-SPON-ONGOING-lpj'], ['type' => 'lpj'], 1],
            ['ongoing-report-pop', $ormawa, 'report.uploaded', $reports['DEMO-SPON-ONGOING-pop'], ['type' => 'pop'], 0],
            ['completed-report-lpj', $ormawa, 'report.uploaded', $reports['DEMO-SPON-COMPLETED-lpj'], ['type' => 'lpj'], 28],
            ['completed-report-pop', $ormawa, 'report.uploaded', $reports['DEMO-SPON-COMPLETED-pop'], ['type' => 'pop'], 27],
            ['partnership-completed', $ormawa, 'sponsorship.marked_completed', $completedRequest, ['status' => 'completed'], 25],
            ['admin-campaign-review', $admin, 'campaign.review_queue_viewed', $pendingCampaign, ['status' => 'pending_review'], 0],
            ['sponsor-partnership-view', $sponsor, 'sponsorship.partnership_viewed', $completedRequest, ['status' => 'completed'], 0],
        ];

        foreach ($entries as $index => [$key, $user, $action, $subject, $values, $daysAgo]) {
            // Kunci demo disimpan di JSON agar update ulang tidak menggandakan audit log.
            $log = AuditLog::query()->where('new_values->seed_key', $key)->first() ?? new AuditLog;
            $createdAt = now()->subDays($daysAgo)->setTime(9 + ($index % 8), ($index * 7) % 60);
            $log->fill([
                'user_id' => $user->id,
                'action' => $action,
                'auditable_type' => $subject->getMorphClass(),
                'auditable_id' => $subject->getKey(),
                'old_values' => null,
                'new_values' => ['seed_key' => $key] + $values,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'CollabSpace demo seeder',
            ]);
            $log->created_at = $createdAt;
            $log->updated_at = $createdAt;
            $log->save();
        }
    }

    private static function stableUuid(string $key): string
    {
        $hash = substr(hash('sha256', 'collabspace-demo-notification:'.$key), 0, 32);

        return substr($hash, 0, 8).'-'.substr($hash, 8, 4).'-4'.substr($hash, 13, 3).'-a'.substr($hash, 17, 3).'-'.substr($hash, 20, 12);
    }
}
