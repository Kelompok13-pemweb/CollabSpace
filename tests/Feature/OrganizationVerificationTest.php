<?php

namespace Tests\Feature;

use App\Models\OrganizationProfile;
use App\Models\OrganizationVerification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class OrganizationVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_ormawa_accounts_appear_in_admin_verification_list(): void
    {
        Role::findOrCreate('super_admin', 'web');
        Role::findOrCreate('ormawa', 'web');
        $admin = User::factory()->create(['email_verified_at' => now()]);
        $admin->assignRole('super_admin');
        $organization = User::factory()->create(['email_verified_at' => now()]);
        $organization->assignRole('ormawa');

        $this->actingAs($admin)
            ->get(route('admin.verifications'))
            ->assertOk()
            ->assertSee($organization->name)
            ->assertSee('Profil belum lengkap');
    }

    public function test_admin_revision_returns_to_pending_after_profile_update_then_approval_activates_account(): void
    {
        Notification::fake();
        Role::findOrCreate('super_admin', 'web');
        Role::findOrCreate('ormawa', 'web');
        $admin = User::factory()->create(['email_verified_at' => now()]);
        $admin->assignRole('super_admin');
        $organization = User::factory()->create(['email_verified_at' => now(), 'account_status' => User::ACCOUNT_PENDING]);
        $organization->assignRole('ormawa');

        $this->actingAs($admin)->post(route('admin.verifications.revision', $organization->id), [
            'verification_notes' => 'Mohon lengkapi unit kampus.',
        ])->assertRedirect();

        $profile = OrganizationProfile::where('user_id', $organization->id)->firstOrFail();
        $this->assertSame(OrganizationVerification::STATUS_REVISION_REQUESTED, $profile->verification->status);

        $this->actingAs($organization)->post(route('ormawa.profile.store'), [
            'legal_name' => 'BEM Kampus',
            'organization_type' => 'BEM',
            'campus_unit' => 'Fakultas Teknik',
            'contact' => 'bem@example.test',
            'supporting_data' => 'Dokumen pendukung organisasi.',
        ])->assertRedirect(route('ormawa.profile'));

        $this->assertSame(OrganizationVerification::STATUS_PENDING, $profile->fresh()->verification->status);

        $this->actingAs($admin)
            ->post(route('admin.verifications.approve', $organization->id))
            ->assertRedirect();

        $this->assertSame(OrganizationVerification::STATUS_APPROVED, $profile->fresh()->verification->status);
        $this->assertSame(User::ACCOUNT_ACTIVE, $organization->fresh()->account_status);
    }
}
