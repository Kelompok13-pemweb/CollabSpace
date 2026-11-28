<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\Event;
use App\Models\Report;
use App\Models\SponsorshipOfferVersion;
use App\Models\SponsorshipRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SponsorRegisteredTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::findOrCreate('ormawa', 'web');
        Role::findOrCreate('sponsor', 'web');
        Storage::fake('local');
    }

    public function test_sponsor_only_sees_invitations_addressed_to_their_account_email(): void
    {
        [$owner, $sponsor, $request] = $this->partnershipFixture();
        $otherSponsor = User::factory()->create(['email' => 'other@example.test', 'email_verified_at' => now()]);
        $otherSponsor->assignRole('sponsor');

        $this->actingAs($sponsor)->get(route('sponsor.invitations.index'))
            ->assertOk()
            ->assertSee($request->code);
        $this->get(route('sponsor.invitations.show', $request))
            ->assertOk()
            ->assertSee('Festival Kampus 2026');
        $this->get(route('sponsor.dashboard'))->assertOk()->assertSee('Undangan terbaru');

        $this->actingAs($otherSponsor)->get(route('sponsor.invitations.show', $request))
            ->assertForbidden();
    }

    public function test_sponsor_counter_offer_creates_a_new_version_and_both_approvals_agree_on_same_version(): void
    {
        [$owner, $sponsor, $request] = $this->partnershipFixture();

        $this->actingAs($sponsor)->post(route('sponsor.invitations.offers', $request), [
            'amount' => 8000000,
            'note' => 'Kami mengusulkan nominal delapan juta rupiah.',
        ])->assertRedirect(route('sponsor.invitations.show', $request));

        $this->assertDatabaseCount('sponsorship_offer_versions', 2);
        $newOffer = $request->offerVersions()->orderByDesc('version')->firstOrFail();
        $this->assertSame(2, $newOffer->version);
        $this->assertSame('sponsor', $newOffer->proposer_type);
        $this->assertSame('negotiating', $request->fresh()->status);

        $this->actingAs($sponsor)->post(route('sponsor.invitations.approve', $request), [
            'approver_name' => $sponsor->name,
            'approved' => '1',
        ])->assertRedirect();

        $this->assertSame('negotiating', $request->fresh()->status);
        $this->actingAs($owner)->post(route('ormawa.sponsorship-requests.approve', [$request, $newOffer]), [
            'approved' => '1',
        ])->assertRedirect();

        $this->assertSame('agreed', $request->fresh()->status);
        $this->assertDatabaseHas('sponsorship_approvals', ['offer_version_id' => $newOffer->id, 'approver_type' => 'sponsor']);
        $this->assertDatabaseHas('sponsorship_approvals', ['offer_version_id' => $newOffer->id, 'approver_type' => 'ormawa']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'sponsorship.counter_offer_created']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'sponsorship.approved_by_sponsor']);
    }

    public function test_sponsor_can_view_and_download_private_report_for_its_own_ongoing_partnership(): void
    {
        [$owner, $sponsor, $request, $campaign] = $this->partnershipFixture('ongoing');
        $this->actingAs($sponsor)->get(route('sponsor.partnerships.index'))->assertOk()->assertSee($request->code);
        $this->get(route('sponsor.partnerships.show', $request))->assertOk()->assertSee('Terms final yang disepakati');
        $file = UploadedFile::fake()->create('lpj.pdf', 80, 'application/pdf');
        $path = $file->store('reports/'.$campaign->id, 'local');
        $report = Report::create([
            'campaign_id' => $campaign->id,
            'user_id' => $owner->id,
            'sponsorship_request_id' => $request->id,
            'type' => Report::TYPE_LPJ,
            'category' => 'Laporan akhir',
            'title' => 'LPJ kegiatan',
            'description' => 'Laporan pelaksanaan kerja sama.',
            'disk' => 'local',
            'file_path' => $path,
            'original_name' => 'lpj.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 81920,
        ]);

        $this->actingAs($sponsor)->get(route('sponsor.reports.index'))
            ->assertOk()
            ->assertSee('LPJ kegiatan');
        $this->get(route('sponsor.reports.preview', $report))->assertOk();
        $this->get(route('sponsor.reports.download', $report))->assertOk();

        $otherSponsor = User::factory()->create(['email' => 'outsider@example.test', 'email_verified_at' => now()]);
        $otherSponsor->assignRole('sponsor');
        $this->actingAs($otherSponsor)->get(route('sponsor.reports.download', $report))->assertForbidden();
    }

    private function partnershipFixture(string $status = 'pending'): array
    {
        $owner = User::factory()->create(['email_verified_at' => now()]);
        $owner->assignRole('ormawa');
        $sponsor = User::factory()->create(['email' => 'partner@example.test', 'email_verified_at' => now()]);
        $sponsor->assignRole('sponsor');

        $event = Event::create([
            'user_id' => $owner->id,
            'title' => 'Festival Kampus',
            'event_date' => now()->addMonth(),
            'location' => 'Jakarta',
            'organizer' => 'Ormawa Demo',
        ]);
        $campaign = Campaign::create([
            'event_id' => $event->id,
            'user_id' => $owner->id,
            'title' => 'Festival Kampus 2026',
            'summary' => 'Kolaborasi kampus dan industri.',
            'status' => 'published',
        ]);
        $request = SponsorshipRequest::create([
            'code' => 'CS-TEST01',
            'event_id' => $event->id,
            'campaign_id' => $campaign->id,
            'user_id' => $owner->id,
            'sponsor_name' => 'Partner Demo',
            'contact_name' => $sponsor->name,
            'sponsor_email' => $sponsor->email,
            'status' => $status,
            'response_due_at' => now()->addWeek(),
        ]);
        $request->offerVersions()->create([
            'version' => 1,
            'proposed_by' => $owner->id,
            'proposer_type' => 'ormawa',
            'amount' => 10000000,
            'terms' => ['items' => [], 'benefits' => []],
            'note' => 'Penawaran awal',
        ]);

        return [$owner, $sponsor, $request, $campaign];
    }
}
