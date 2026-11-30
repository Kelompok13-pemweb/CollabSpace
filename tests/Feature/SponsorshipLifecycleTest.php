<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\Event;
use App\Models\OrganizationProfile;
use App\Models\OrganizationVerification;
use App\Models\Report;
use App\Models\SponsorshipRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use App\Notifications\SponsorshipInvitationNotification;
use App\Notifications\SponsorshipNegotiationUpdatedNotification;
use App\Notifications\ReportAvailableNotification;
use App\Services\SponsorMagicLinkService;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SponsorshipLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_verified_organization_can_run_full_sponsorship_lifecycle(): void
    {
        Storage::fake('local');
        Role::findOrCreate('ormawa', 'web');
        Role::findOrCreate('sponsor', 'web');

        $ormawa = User::factory()->create(['email_verified_at' => now()]);
        $ormawa->assignRole('ormawa');
        $profile = OrganizationProfile::create([
            'user_id' => $ormawa->id,
            'legal_name' => 'BEM Kampus',
            'organization_type' => 'BEM',
            'campus_unit' => 'Fakultas Teknik',
            'contact' => 'bem@example.test',
        ]);
        OrganizationVerification::create([
            'organization_profile_id' => $profile->id,
            'status' => OrganizationVerification::STATUS_APPROVED,
            'campus_email' => 'bem@campus.example.test',
            'reviewed_at' => now(),
        ]);

        $sponsor = User::factory()->create(['email' => 'sponsor@example.test', 'email_verified_at' => now()]);
        $sponsor->assignRole('sponsor');
        $event = Event::create([
            'user_id' => $ormawa->id,
            'title' => 'Festival Kampus',
            'description' => 'Acara kampus',
            'event_date' => now()->addMonth(),
            'location' => 'Bogor',
            'organizer' => 'BEM Kampus',
            'status' => 'upcoming',
        ]);
        $campaign = Campaign::create([
            'event_id' => $event->id,
            'user_id' => $ormawa->id,
            'title' => 'Festival Kampus 2026',
            'summary' => 'Kerja sama festival',
            'description' => 'Kegiatan tahunan kampus.',
            'status' => Campaign::STATUS_DRAFT,
        ]);

        $this->actingAs($ormawa)->post(route('ormawa.campaigns.publish', $campaign))->assertRedirect();
        $this->assertSame(Campaign::STATUS_PUBLISHED, $campaign->fresh()->status);

        $this->post(route('ormawa.sponsorship-requests.store'), [
            'campaign_id' => $campaign->id,
            'sponsor_name' => 'Sponsor Demo',
            'contact_name' => $sponsor->name,
            'sponsor_email' => $sponsor->email,
            'response_due_at' => now()->addDays(5)->format('Y-m-d H:i:s'),
            'invitation_message' => 'Mari bekerja sama.',
        ])->assertRedirect();
        $request = SponsorshipRequest::query()->latest('id')->firstOrFail();

        $this->post(route('ormawa.sponsorship-requests.invite', $request))->assertRedirect();
        $this->assertSame(SponsorshipRequest::STATUS_PENDING, $request->fresh()->status);
        $this->assertNotNull($request->fresh()->sponsor_user_id);

        $this->actingAs($sponsor)->post(route('sponsor.invitations.offers', $request), [
            'amount' => 2500000,
            'note' => 'Kami menawarkan dukungan sebesar Rp2.500.000.',
        ])->assertRedirect();
        $offer = $request->offerVersions()->orderByDesc('version')->firstOrFail();
        $this->assertSame(2, $offer->version);

        $this->post(route('sponsor.invitations.approve', $request), [
            'approver_name' => $sponsor->name,
            'approved' => '1',
        ])->assertRedirect();
        $this->actingAs($ormawa)->post(route('ormawa.sponsorship-requests.approve', [$request, $offer]), ['approved' => '1'])->assertRedirect();
        $this->assertSame(SponsorshipRequest::STATUS_AGREED, $request->fresh()->status);

        $this->post(route('ormawa.sponsorship-requests.ongoing', $request))->assertRedirect();
        $this->assertSame(SponsorshipRequest::STATUS_ONGOING, $request->fresh()->status);
        $this->post(route('ormawa.sponsorship-requests.completed', $request))->assertUnprocessable();

        $this->post(route('ormawa.reports.store'), [
            'campaign_id' => $campaign->id,
            'sponsorship_request_id' => $request->id,
            'type' => 'lpj',
            'category' => 'Laporan akhir',
            'title' => 'LPJ Festival Kampus',
            'description' => 'Laporan pelaksanaan.',
            'file' => UploadedFile::fake()->create('lpj.pdf', 120, 'application/pdf'),
        ])->assertRedirect();

        $this->post(route('ormawa.sponsorship-requests.completed', $request))->assertRedirect();
        $this->assertSame(SponsorshipRequest::STATUS_COMPLETED, $request->fresh()->status);
        $this->assertDatabaseHas('reports', ['sponsorship_request_id' => $request->id, 'type' => 'lpj']);
    }

    public function test_guest_magic_link_can_view_negotiate_and_access_private_lpj_without_sponsor_account(): void
    {
        Storage::fake('local');
        Role::findOrCreate('ormawa', 'web');
        $ormawa = User::factory()->create(['email_verified_at' => now()]);
        $ormawa->assignRole('ormawa');
        $event = Event::create([
            'user_id' => $ormawa->id, 'title' => 'Expo Kampus', 'description' => 'Expo',
            'event_date' => now()->addWeek(), 'location' => 'Bogor', 'organizer' => 'BEM', 'status' => 'upcoming',
        ]);
        $campaign = Campaign::create([
            'event_id' => $event->id, 'user_id' => $ormawa->id, 'title' => 'Expo 2026',
            'summary' => 'Ringkasan campaign', 'description' => 'Deskripsi lengkap', 'status' => Campaign::STATUS_PUBLISHED,
        ]);
        $request = SponsorshipRequest::create([
            'code' => 'CS-GUEST01', 'campaign_id' => $campaign->id, 'user_id' => $ormawa->id,
            'sponsor_name' => 'Sponsor tanpa akun', 'contact_name' => 'PIC Guest',
            'sponsor_email' => 'guest-sponsor@example.test', 'status' => SponsorshipRequest::STATUS_PENDING,
            'response_due_at' => now()->addDays(3),
        ]);
        $offer = $request->offerVersions()->create([
            'version' => 1, 'proposed_by' => $ormawa->id, 'proposer_type' => 'ormawa',
            'amount' => 1500000, 'terms' => ['items' => [], 'benefits' => []], 'note' => 'Penawaran awal',
        ]);

        $url = app(SponsorMagicLinkService::class)->urlFor($request, renew: true);
        $token = basename(parse_url($url, PHP_URL_PATH));
        $this->get(route('sponsor.guest.portal', $token))->assertOk()->assertSee('Expo Kampus')->assertSee('Sponsor tanpa akun');

        $this->post(route('sponsor.guest.offers', $token), ['amount' => 1800000, 'note' => 'Counter-offer guest'])->assertRedirect();
        $currentOffer = $request->offerVersions()->orderByDesc('version')->firstOrFail();
        $this->post(route('sponsor.guest.approve', $token), ['approver_name' => 'PIC Guest', 'approved' => '1'])->assertRedirect();
        $this->actingAs($ormawa)->post(route('ormawa.sponsorship-requests.approve', [$request, $currentOffer]), ['approved' => '1'])->assertRedirect();
        $request->refresh();
        $request->update(['status' => SponsorshipRequest::STATUS_ONGOING]);

        $file = UploadedFile::fake()->create('guest-lpj.pdf', 80, 'application/pdf');
        $path = $file->store('reports/'.$campaign->id, 'local');
        $report = Report::create([
            'campaign_id' => $campaign->id, 'user_id' => $ormawa->id, 'sponsorship_request_id' => $request->id,
            'type' => Report::TYPE_LPJ, 'category' => 'Laporan akhir', 'title' => 'LPJ Guest',
            'description' => 'Dokumen LPJ', 'disk' => 'local', 'file_path' => $path,
            'original_name' => 'guest-lpj.pdf', 'mime_type' => 'application/pdf', 'file_size' => 81920,
        ]);

        Auth::logout();
        $this->get(route('sponsor.guest.portal', $token))->assertOk()->assertSee('LPJ Guest');
        $this->get(route('sponsor.guest.reports.preview', [$token, $report]))->assertOk();
        $this->get(route('sponsor.guest.reports.download', [$token, $report]))->assertOk();
        $reportMail = (new ReportAvailableNotification($report, $url))->toMail(Notification::route('mail', $request->sponsor_email));
        $this->assertSame($url, $reportMail->actionUrl);
        $this->assertDatabaseMissing('users', ['email' => 'guest-sponsor@example.test']);

        Role::findOrCreate('sponsor', 'web');
        $registeredLater = User::factory()->create(['email' => 'guest-sponsor@example.test', 'email_verified_at' => now()]);
        $registeredLater->assignRole('sponsor');
        $registeredLater->syncSponsorSponsorshipRequests();
        $this->assertSame($registeredLater->id, $request->fresh()->sponsor_user_id);
    }

    public function test_guest_invitation_notification_uses_magic_link_even_for_registered_sponsor(): void
    {
        Notification::fake();
        Role::findOrCreate('ormawa', 'web');
        Role::findOrCreate('sponsor', 'web');
        $ormawa = User::factory()->create(['email_verified_at' => now()]);
        $ormawa->assignRole('ormawa');
        $sponsor = User::factory()->create(['email' => 'sponsor-link@example.test', 'email_verified_at' => now()]);
        $sponsor->assignRole('sponsor');
        $event = Event::create([
            'user_id' => $ormawa->id, 'title' => 'Seminar', 'description' => 'Seminar',
            'event_date' => now()->addWeek(), 'location' => 'Bogor', 'organizer' => 'BEM', 'status' => 'upcoming',
        ]);
        $campaign = Campaign::create(['event_id' => $event->id, 'user_id' => $ormawa->id, 'title' => 'Seminar 2026', 'status' => Campaign::STATUS_PUBLISHED]);
        $request = SponsorshipRequest::create([
            'code' => 'CS-MAIL01', 'campaign_id' => $campaign->id, 'user_id' => $ormawa->id,
            'sponsor_name' => 'Sponsor', 'sponsor_email' => $sponsor->email,
            'status' => SponsorshipRequest::STATUS_DRAFT, 'response_due_at' => now()->addDays(3),
        ]);

        $this->actingAs($ormawa)->post(route('ormawa.sponsorship-requests.invite', $request))->assertRedirect();
        Auth::logout();
        Notification::assertSentTo($sponsor, SponsorshipInvitationNotification::class, function ($notification) use ($request) {
            $this->assertStringContainsString('/sponsor/guest/', $notification->url);
            $this->assertStringNotContainsString('/sponsor/invitations/'.$request->id, $notification->url);
            $token = basename(parse_url($notification->url, PHP_URL_PATH));
            $this->get(route('sponsor.guest.portal', $token))->assertOk();

            return true;
        });
    }

    public function test_unregistered_sponsor_invitation_and_approval_emails_use_working_guest_portal_url(): void
    {
        Notification::fake();
        Role::findOrCreate('ormawa', 'web');
        $ormawa = User::factory()->create(['email_verified_at' => now()]);
        $ormawa->assignRole('ormawa');
        $event = Event::create([
            'user_id' => $ormawa->id, 'title' => 'Konferensi', 'description' => 'Konferensi',
            'event_date' => now()->addWeek(), 'location' => 'Bogor', 'organizer' => 'BEM', 'status' => 'upcoming',
        ]);
        $campaign = Campaign::create(['event_id' => $event->id, 'user_id' => $ormawa->id, 'title' => 'Konferensi 2026', 'status' => Campaign::STATUS_PUBLISHED]);
        $request = SponsorshipRequest::create([
            'code' => 'CS-EMAIL01', 'campaign_id' => $campaign->id, 'user_id' => $ormawa->id,
            'sponsor_name' => 'Sponsor Guest', 'sponsor_email' => 'unregistered@example.test',
            'status' => SponsorshipRequest::STATUS_DRAFT, 'response_due_at' => now()->addDays(3),
        ]);
        $request->offerVersions()->create([
            'version' => 1, 'proposed_by' => $ormawa->id, 'proposer_type' => 'ormawa',
            'amount' => 500000, 'terms' => ['items' => [], 'benefits' => []], 'note' => 'Penawaran awal',
        ]);

        $this->actingAs($ormawa)->post(route('ormawa.sponsorship-requests.invite', $request))->assertRedirect();
        Auth::logout();
        $guestUrl = null;
        Notification::assertSentOnDemand(SponsorshipInvitationNotification::class, function ($notification, $channels, $notifiable) use (&$guestUrl) {
            $guestUrl = $notification->url;
            $this->assertStringContainsString('/sponsor/guest/', $guestUrl);
            $this->assertSame($guestUrl, $notification->toMail($notifiable)->actionUrl);
            $this->get($guestUrl)->assertOk();

            return true;
        });
        $token = basename(parse_url($guestUrl, PHP_URL_PATH));

        $this->post(route('sponsor.guest.approve', $token), ['approver_name' => 'PIC Guest', 'approved' => '1'])->assertRedirect();
        $offer = $request->latestOffer()->firstOrFail();
        $this->actingAs($ormawa)->post(route('ormawa.sponsorship-requests.approve', [$request, $offer]), ['approved' => '1'])->assertRedirect();
        Auth::logout();

        Notification::assertSentOnDemand(SponsorshipNegotiationUpdatedNotification::class, function ($notification, $channels, $notifiable) {
            $this->assertNotNull($notification->sponsorPortalUrl);
            $this->assertStringContainsString('/sponsor/guest/', $notification->sponsorPortalUrl);
            $this->assertSame($notification->sponsorPortalUrl, $notification->toMail($notifiable)->actionUrl);
            $this->get($notification->sponsorPortalUrl)->assertOk();

            return true;
        });
        $this->assertDatabaseMissing('users', ['email' => 'unregistered@example.test']);
    }
}
