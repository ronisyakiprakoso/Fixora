<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_dashboard_renders_profile_navigation_link(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->get(route('dashboard'));

        $response->assertOk()
            ->assertSee(route('profile.edit'), false)
            ->assertSee('aria-label="FIXORA - kembali ke dashboard"', false)
            ->assertSee('href="'.route('dashboard').'"', false)
            ->assertSee('Semua fasilitas, satu kendali.')
            ->assertSee('href="'.route('maintenance-requests.create').'"', false);
    }

    public function test_guest_brand_logo_links_to_the_home_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('aria-label="FIXORA - kembali ke halaman utama"', false);
    }
}
