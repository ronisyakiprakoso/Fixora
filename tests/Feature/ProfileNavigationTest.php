<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_dashboard_renders_profile_navigation_link(): void
    {
        $employeeRole = Role::create([
            'name' => 'Employee',
            'slug' => 'employee',
            'description' => 'Mengajukan permintaan maintenance.',
        ]);
        $response = $this->actingAs(User::factory()->create(['role_id' => $employeeRole->id]))
            ->get(route('dashboard'));

        $response->assertOk()
            ->assertSee(route('profile.edit'), false)
            ->assertSee('aria-label="FIXORA - kembali ke dashboard"', false)
            ->assertSee('viewBox="0 0 48 48"', false)
            ->assertSee('href="'.route('dashboard').'"', false)
            ->assertSee('Laporkan masalah, pantau progres.')
            ->assertSee('href="'.route('maintenance-requests.create').'"', false);
    }

    public function test_guest_brand_logo_links_to_the_home_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('aria-label="FIXORA - kembali ke halaman utama"', false);
    }
}
