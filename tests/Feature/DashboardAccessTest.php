<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DashboardAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_can_be_rendered(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('CollabSpace');
        $response->assertSee('Tentang Kami');
        $response->assertSee('Syarat & Ketentuan', false);
    }

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Syarat & Ketentuan', false);
    }

    public function test_register_page_can_be_rendered(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('Syarat & Ketentuan', false);
        $response->assertSee('Daftarkan Ormawa');
    }

    public function test_ormawa_dashboard_renders_successfully(): void
    {
        Role::findOrCreate('ormawa', 'web');
        $user = User::factory()->create(['email_verified_at' => now()]);
        $user->assignRole('ormawa');

        $response = $this->actingAs($user)->get('/ormawa/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Pemberitahuan');
        $response->assertSee('Edit Profil');
    }
}
