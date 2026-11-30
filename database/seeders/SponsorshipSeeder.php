<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\SponsorshipApproval;
use App\Models\SponsorshipMagicLink;
use App\Models\SponsorshipMessage;
use App\Models\SponsorshipOfferVersion;
use App\Models\SponsorshipRequest;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Crypt;

class SponsorshipSeeder extends Seeder
{
    public function run(): void
    {
        $ormawa = User::where('email', 'ormawa@collabspace.test')->firstOrFail();
        $sponsor = User::where('email', 'sponsor@collabspace.test')->firstOrFail();
        $campaigns = Campaign::whereIn('slug', ['festival-kampus-2026-demo', 'seminar-inovasi-digital-2026-demo'])->get()->keyBy('slug');

        // Definisikan lima request yang mewakili seluruh status sponsorship.
        $requests = [
            ['code' => 'DEMO-SPON-PENDING', 'campaign' => 'festival-kampus-2026-demo', 'status' => SponsorshipRequest::STATUS_PENDING, 'title' => 'Festival Kampus Nusantara', 'invited_days_ago' => 1],
            ['code' => 'DEMO-SPON-NEGOTIATING', 'campaign' => 'seminar-inovasi-digital-2026-demo', 'status' => SponsorshipRequest::STATUS_NEGOTIATING, 'title' => 'Seminar Inovasi Digital', 'invited_days_ago' => 3],
            ['code' => 'DEMO-SPON-AGREED', 'campaign' => 'festival-kampus-2026-demo', 'status' => SponsorshipRequest::STATUS_AGREED, 'title' => 'Festival Kampus Nusantara', 'invited_days_ago' => 8],
            ['code' => 'DEMO-SPON-ONGOING', 'campaign' => 'seminar-inovasi-digital-2026-demo', 'status' => SponsorshipRequest::STATUS_ONGOING, 'title' => 'Seminar Inovasi Digital', 'invited_days_ago' => 20],
            ['code' => 'DEMO-SPON-COMPLETED', 'campaign' => 'festival-kampus-2026-demo', 'status' => SponsorshipRequest::STATUS_COMPLETED, 'title' => 'Festival Kampus Nusantara', 'invited_days_ago' => 45],
        ];

        foreach ($requests as $index => $spec) {
            $campaign = $campaigns->get($spec['campaign']);
            $request = SponsorshipRequest::updateOrCreate(
                ['code' => $spec['code']],
                [
                    'event_id' => $campaign->event_id,
                    'campaign_id' => $campaign->id,
                    'user_id' => $ormawa->id,
                    'sponsor_user_id' => $sponsor->id,
                    'sponsor_name' => $sponsor->name,
                    'contact_name' => 'Alya Pratama',
                    'sponsor_email' => $sponsor->email,
                    'invitation_message' => 'Kami mengundang PT Kopi Nusantara untuk membahas dukungan pada '.$spec['title'].'.',
                    'status' => $spec['status'],
                    'response_due_at' => now()->addDays(30),
                    'invited_at' => now()->subDays($spec['invited_days_ago']),
                ],
            );

            // Simpan riwayat versi penawaran dengan nominal sesuai tahap negosiasi.
            $versions = match ($spec['status']) {
                SponsorshipRequest::STATUS_PENDING => [[1, $ormawa, 'ormawa', 12000000, 'Penawaran awal untuk mendukung kegiatan kampus.']],
                SponsorshipRequest::STATUS_NEGOTIATING => [
                    [1, $ormawa, 'ormawa', 8000000, 'Penawaran awal dukungan kegiatan.'],
                    [2, $sponsor, 'sponsor', 10000000, 'Counter-offer sponsor dengan tambahan paket publikasi.'],
                ],
                SponsorshipRequest::STATUS_AGREED => [
                    [1, $ormawa, 'ormawa', 12000000, 'Penawaran awal.'],
                    [2, $ormawa, 'ormawa', 13500000, 'Versi final setelah penyesuaian kebutuhan acara.'],
                ],
                SponsorshipRequest::STATUS_ONGOING => [
                    [1, $ormawa, 'ormawa', 9000000, 'Penawaran awal kegiatan seminar.'],
                    [2, $sponsor, 'sponsor', 11000000, 'Versi final yang disepakati kedua pihak.'],
                ],
                default => [
                    [1, $ormawa, 'ormawa', 10000000, 'Penawaran awal untuk kegiatan festival.'],
                    [2, $sponsor, 'sponsor', 11500000, 'Versi final kemitraan yang telah selesai.'],
                ],
            };
            $offerVersions = [];
            foreach ($versions as [$version, $proposer, $proposerType, $amount, $note]) {
                $offerVersions[$version] = SponsorshipOfferVersion::updateOrCreate(
                    ['sponsorship_request_id' => $request->id, 'version' => $version],
                    [
                        'proposed_by' => $proposer->id,
                        'proposer_type' => $proposerType,
                        'amount' => $amount,
                        'terms' => [
                            'items' => $campaign->sponsorshipItems()->get(['type', 'item_name', 'quantity', 'target_amount'])->toArray(),
                            'benefits' => $campaign->benefits()->get(['tier_or_category', 'title', 'description'])->toArray(),
                        ],
                        'note' => '<p>'.$note.'</p>',
                    ],
                );
            }

            // Catat persetujuan kedua pihak pada versi final yang disepakati.
            if (in_array($spec['status'], [SponsorshipRequest::STATUS_AGREED, SponsorshipRequest::STATUS_ONGOING, SponsorshipRequest::STATUS_COMPLETED], true)) {
                foreach ([['ormawa', $ormawa], ['sponsor', $sponsor]] as [$type, $user]) {
                    SponsorshipApproval::updateOrCreate(
                        ['offer_version_id' => $offerVersions[2]->id, 'approver_type' => $type],
                        [
                            'user_id' => $user->id,
                            'approver_name' => $user->name,
                            'approver_email' => $user->email,
                            'approved_at' => now()->subDays(max(1, 6 - $index)),
                        ],
                    );
                }
            }

            // Berikan isi percakapan pada undangan pending dan negosiasi aktif.
            if ($spec['status'] === SponsorshipRequest::STATUS_PENDING) {
                $this->storeMessage($request, $ormawa, 'ormawa', '<p>Halo, kami mengirimkan proposal kerja sama untuk ditinjau.</p>');
            }
            if ($spec['status'] === SponsorshipRequest::STATUS_NEGOTIATING) {
                $this->storeMessage($request, $ormawa, 'ormawa', '<p>Apakah paket publikasi digital dapat disertakan?</p>');
                $this->storeMessage($request, $sponsor, 'sponsor', '<p>Kami mengajukan penyesuaian dukungan pada versi kedua.</p>');
                $this->storeMessage($request, $ormawa, 'ormawa', '<p>Counter-offer sudah kami terima dan sedang ditinjau.</p>');
            }

            // Buat tautan magic yang stabil dan aktif tanpa mengirim undangan lewat email.
            $token = str_pad('collabspace-demo-'.$spec['code'].'-guest-access', 64, 'x');
            SponsorshipMagicLink::updateOrCreate(
                ['token_hash' => hash('sha256', $token)],
                [
                    'sponsorship_request_id' => $request->id,
                    'token_encrypted' => Crypt::encryptString($token),
                    'expires_at' => now()->addYear(),
                    'revoked_at' => null,
                    'last_used_at' => null,
                ],
            );

            if ($spec['status'] === SponsorshipRequest::STATUS_PENDING) {
                $this->command?->info('URL portal guest demo: '.route('sponsor.guest.portal', ['token' => $token]));
            }
        }
    }

    private function storeMessage(SponsorshipRequest $request, User $sender, string $senderType, string $body): void
    {
        SponsorshipMessage::firstOrCreate(
            ['sponsorship_request_id' => $request->id, 'sender_type' => $senderType, 'body' => $body],
            ['user_id' => $sender->id],
        );
    }
}
