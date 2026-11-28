<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\Event;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ReportModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::findOrCreate('ormawa', 'web');
        Role::findOrCreate('super_admin', 'web');
        Storage::fake('local');
        Notification::fake();
    }

    public function test_ormawa_can_upload_a_private_lpj_document_for_its_campaign(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $user->assignRole('ormawa');
        $campaign = $this->campaignFor($user);

        $response = $this->actingAs($user)->post(route('ormawa.reports.store'), [
            'campaign_id' => $campaign->id,
            'type' => Report::TYPE_LPJ,
            'category' => 'Laporan akhir',
            'title' => 'LPJ Kegiatan',
            'description' => 'Laporan kegiatan dan realisasi sponsorship.',
            'file' => UploadedFile::fake()->create('lpj.pdf', 100, 'application/pdf'),
        ]);

        $response->assertRedirect(route('ormawa.reports.index'));
        $this->assertDatabaseHas('reports', [
            'campaign_id' => $campaign->id,
            'user_id' => $user->id,
            'type' => 'lpj',
            'title' => 'LPJ Kegiatan',
        ]);

        $report = Report::firstOrFail();
        Storage::disk('local')->assertExists($report->file_path);
        $this->assertDatabaseHas('audit_logs', ['action' => 'report.uploaded']);
    }

    public function test_ormawa_cannot_upload_report_to_another_organizations_campaign(): void
    {
        $owner = User::factory()->create(['email_verified_at' => now()]);
        $owner->assignRole('ormawa');
        $other = User::factory()->create(['email_verified_at' => now()]);
        $other->assignRole('ormawa');
        $campaign = $this->campaignFor($owner);

        $response = $this->actingAs($other)->from(route('ormawa.reports.create'))->post(route('ormawa.reports.store'), [
            'campaign_id' => $campaign->id,
            'type' => 'pop',
            'category' => 'Media sosial',
            'title' => 'Bukti Instagram',
            'file' => UploadedFile::fake()->image('proof.jpg'),
        ]);

        $response->assertSessionHasErrors('campaign_id');
        $this->assertDatabaseCount('reports', 0);
    }

    public function test_ormawa_cannot_download_another_organizations_report(): void
    {
        $owner = User::factory()->create(['email_verified_at' => now()]);
        $owner->assignRole('ormawa');
        $other = User::factory()->create(['email_verified_at' => now()]);
        $other->assignRole('ormawa');
        $campaign = $this->campaignFor($owner);
        $path = UploadedFile::fake()->create('lpj.pdf', 50, 'application/pdf')->store('reports/'.$campaign->id, 'local');
        $report = Report::create([
            'campaign_id' => $campaign->id, 'user_id' => $owner->id, 'type' => 'lpj',
            'category' => 'LPJ', 'title' => 'LPJ Owner', 'disk' => 'local', 'file_path' => $path,
            'original_name' => 'lpj.pdf', 'mime_type' => 'application/pdf', 'file_size' => 51200,
        ]);

        $this->actingAs($other)->get(route('ormawa.reports.download', $report))->assertForbidden();
    }

    private function campaignFor(User $user): Campaign
    {
        $event = Event::create([
            'user_id' => $user->id,
            'title' => 'Seminar Teknologi',
            'event_date' => now()->addWeek(),
            'location' => 'Bogor',
            'organizer' => 'Ormawa Demo',
        ]);

        return Campaign::create([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'title' => 'Campaign Seminar Teknologi',
            'status' => 'published',
        ]);
    }
}
