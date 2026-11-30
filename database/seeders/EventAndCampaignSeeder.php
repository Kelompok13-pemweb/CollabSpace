<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\CampaignBenefit;
use App\Models\CampaignSponsorshipItem;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class EventAndCampaignSeeder extends Seeder
{
    public function run(): void
    {
        $ormawa = User::where('email', 'ormawa@collabspace.test')->firstOrFail();

        // Buat tiga event demo dengan status yang berbeda untuk mengisi dashboard.
        $eventSpecs = [
            ['title' => 'Festival Kampus Nusantara 2026', 'description' => '<p>Festival kolaborasi mahasiswa, komunitas, dan mitra kampus.</p>', 'event_date' => now()->addDays(21), 'location' => 'Graha Widya Wisuda IPB', 'status' => 'upcoming'],
            ['title' => 'Seminar Inovasi Digital 2026', 'description' => '<p>Seminar teknologi dan inovasi untuk mahasiswa.</p>', 'event_date' => now()->subDay(), 'location' => 'Auditorium CCR IPB', 'status' => 'ongoing'],
            ['title' => 'Pentas Seni Mahasiswa 2026', 'description' => '<p>Pentas musik, tari, dan seni rupa mahasiswa.</p>', 'event_date' => now()->subDays(35), 'location' => 'Kampus Dramaga', 'status' => 'finished'],
        ];
        $events = [];
        foreach ($eventSpecs as $spec) {
            $events[$spec['title']] = Event::updateOrCreate(
                ['user_id' => $ormawa->id, 'title' => $spec['title']],
                $spec + ['user_id' => $ormawa->id, 'organizer' => $ormawa->name, 'event_info' => 'Kontak panitia melalui akun Ormawa demo.'],
            );
        }

        // Siapkan empat campaign demo untuk publikasi, review admin, dan draft.
        $campaignSpecs = [
            [
                'slug' => 'festival-kampus-2026-demo', 'title' => 'Festival Kampus Nusantara 2026', 'event' => 'Festival Kampus Nusantara 2026',
                'status' => Campaign::STATUS_PUBLISHED, 'summary' => '<p>Ruang kolaborasi untuk brand yang ingin dekat dengan mahasiswa.</p>',
                'description' => '<p>Festival selama tiga hari dengan panggung utama, bazar kreatif, dan zona komunitas.</p><p>Target pengunjung berasal dari berbagai fakultas dan komunitas kampus.</p>',
                'published_at' => now()->subDays(12), 'submitted_at' => now()->subDays(15),
            ],
            [
                'slug' => 'seminar-inovasi-digital-2026-demo', 'title' => 'Seminar Inovasi Digital 2026', 'event' => 'Seminar Inovasi Digital 2026',
                'status' => Campaign::STATUS_PUBLISHED, 'summary' => '<p>Seminar teknologi untuk membangun ide dan jejaring profesional muda.</p>',
                'description' => '<p>Acara menghadirkan sesi pemaparan, diskusi, dan demo produk digital.</p><ul><li>Peserta mahasiswa lintas jurusan</li><li>Publikasi melalui kanal kampus</li></ul>',
                'published_at' => now()->subDays(6), 'submitted_at' => now()->subDays(9),
            ],
            [
                'slug' => 'forum-kewirausahaan-mahasiswa-demo', 'title' => 'Forum Kewirausahaan Mahasiswa', 'event' => 'Festival Kampus Nusantara 2026',
                'status' => Campaign::STATUS_PENDING_REVIEW, 'summary' => '<p>Forum berbagi pengalaman membangun usaha rintisan mahasiswa.</p>',
                'description' => '<p>Campaign ini sedang menunggu pemeriksaan admin sebelum dapat ditampilkan kepada publik.</p>',
                'published_at' => null, 'submitted_at' => now()->subDay(),
            ],
            [
                'slug' => 'pentas-seni-kampus-demo', 'title' => 'Pentas Seni Kampus', 'event' => 'Pentas Seni Mahasiswa 2026',
                'status' => Campaign::STATUS_DRAFT, 'summary' => '<p>Draft proposal pentas seni mahasiswa.</p>',
                'description' => '<p>Lengkapi rincian acara dan proposal sebelum mengajukan review.</p>',
                'published_at' => null, 'submitted_at' => null,
            ],
        ];

        foreach ($campaignSpecs as $spec) {
            // Simpan proposal PDF demo pada disk privat yang sama dengan fitur proposal.
            $proposalPath = 'proposals/'.$spec['slug'].'.pdf';
            if (in_array($spec['status'], [Campaign::STATUS_PUBLISHED, Campaign::STATUS_PENDING_REVIEW], true)) {
                Storage::disk('local')->put($proposalPath, DemoFileFactory::pdf('Proposal - '.$spec['title']));
            } else {
                Storage::disk('local')->delete($proposalPath);
                $proposalPath = null;
            }

            $campaign = Campaign::updateOrCreate(
                ['slug' => $spec['slug']],
                [
                    'event_id' => $events[$spec['event']]->id,
                    'user_id' => $ormawa->id,
                    'title' => $spec['title'],
                    'summary' => $spec['summary'],
                    'description' => $spec['description'],
                    'status' => $spec['status'],
                    'proposal_path' => $proposalPath,
                    'proposal_original_name' => $proposalPath ? str($spec['title'])->slug('-').'-proposal.pdf' : null,
                    'proposal_size' => $proposalPath ? Storage::disk('local')->size($proposalPath) : null,
                    'submitted_at' => $spec['submitted_at'],
                    'published_at' => $spec['published_at'],
                    'archived_at' => null,
                    'review_notes' => null,
                    'reviewed_by' => null,
                    'reviewed_at' => null,
                ],
            );

            // Isi kebutuhan dan benefit berjenjang pada campaign publik serta antrean review.
            if (in_array($spec['status'], [Campaign::STATUS_PUBLISHED, Campaign::STATUS_PENDING_REVIEW], true)) {
                $this->seedItemsAndBenefits($campaign);
            }
        }
    }

    private function seedItemsAndBenefits(Campaign $campaign): void
    {
        $items = [
            ['type' => CampaignSponsorshipItem::TYPE_UANG, 'item_name' => 'Dukungan dana kegiatan', 'target_amount' => 15000000, 'quantity' => 1, 'notes' => '<p>Untuk produksi panggung dan kebutuhan teknis.</p>'],
            ['type' => CampaignSponsorshipItem::TYPE_BARANG, 'item_name' => 'Paket minuman peserta', 'target_amount' => null, 'quantity' => 300, 'notes' => '<p>Produk dibagikan kepada peserta selama acara.</p>'],
            ['type' => CampaignSponsorshipItem::TYPE_JASA, 'item_name' => 'Dukungan publikasi digital', 'target_amount' => null, 'quantity' => 1, 'notes' => '<p>Publikasi pada kanal media sosial kampus.</p>'],
        ];
        foreach ($items as $item) {
            CampaignSponsorshipItem::updateOrCreate(
                ['campaign_id' => $campaign->id, 'item_name' => $item['item_name']],
                $item,
            );
        }

        $benefits = [
            ['tier_or_category' => 'Platinum', 'title' => 'Logo utama dan booth premium', 'description' => '<p>Penempatan logo utama dan booth di area strategis.</p>'],
            ['tier_or_category' => 'Gold', 'title' => 'Logo pada materi publikasi', 'description' => '<p>Logo pada poster digital dan penyebutan oleh pembawa acara.</p>'],
            ['tier_or_category' => 'Silver', 'title' => 'Penyebutan mitra pendukung', 'description' => '<p>Nama sponsor dicantumkan pada halaman ucapan terima kasih.</p>'],
        ];
        foreach ($benefits as $benefit) {
            CampaignBenefit::updateOrCreate(
                ['campaign_id' => $campaign->id, 'title' => $benefit['title']],
                $benefit,
            );
        }
    }
}
