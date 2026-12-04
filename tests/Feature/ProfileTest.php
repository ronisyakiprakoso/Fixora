<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Location;
use App\Models\MaintenanceRequest;
use App\Models\Role;
use App\Models\Technician;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }

    public function test_account_with_maintenance_history_cannot_be_deleted(): void
    {
        $user = User::factory()->create();
        $building = Building::create([
            'building_code' => 'BLD-PROFILE',
            'name' => 'Profile Test Building',
            'address' => '1 Example Street',
            'status' => 'active',
        ]);
        $location = Location::create([
            'building_id' => $building->id,
            'location_code' => 'LOC-PROFILE',
            'name' => 'Profile Test Room',
        ]);
        MaintenanceRequest::create([
            'request_code' => 'REQ-PROFILE-001',
            'location_id' => $location->id,
            'reported_by' => $user->id,
            'title' => 'Test request',
            'description' => 'Test maintenance history.',
            'priority' => 'medium',
            'status' => 'pending',
        ]);

        $this->actingAs($user)
            ->from('/profile')
            ->delete('/profile', ['password' => 'password'])
            ->assertRedirect('/profile')
            ->assertSessionHasErrorsIn('userDeletion', 'password');

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh());
    }

    public function test_technician_with_active_work_cannot_delete_their_account(): void
    {
        (new \Database\Seeders\RoleSeeder)->run();
        $technicianUser = User::factory()->create([
            'role_id' => Role::where('slug', 'technician')->value('id'),
        ]);
        $reporter = User::factory()->create([
            'role_id' => Role::where('slug', 'employee')->value('id'),
        ]);
        $building = Building::create([
            'building_code' => 'BLD-TECH-PROFILE',
            'name' => 'Technician Test Building',
            'address' => '1 Example Street',
            'status' => 'active',
        ]);
        $location = Location::create([
            'building_id' => $building->id,
            'location_code' => 'LOC-TECH-PROFILE',
            'name' => 'Technician Test Room',
        ]);
        $technician = Technician::create([
            'user_id' => $technicianUser->id,
            'name' => 'Assigned Technician',
            'employment_status' => 'active',
        ]);
        $maintenanceRequest = MaintenanceRequest::create([
            'request_code' => 'REQ-TECH-PROFILE-001',
            'location_id' => $location->id,
            'reported_by' => $reporter->id,
            'title' => 'Assigned work',
            'description' => 'Active work assigned to the technician.',
            'priority' => 'medium',
            'status' => 'approved',
        ]);
        WorkOrder::create([
            'work_order_code' => 'WO-TECH-PROFILE-001',
            'maintenance_request_id' => $maintenanceRequest->id,
            'technician_id' => $technician->id,
            'created_by' => $reporter->id,
            'title' => $maintenanceRequest->title,
            'status' => 'assigned',
        ]);

        $this->actingAs($technicianUser)
            ->from('/profile')
            ->delete('/profile', ['password' => 'password'])
            ->assertRedirect('/profile')
            ->assertSessionHasErrorsIn('userDeletion', 'password');

        $this->assertAuthenticatedAs($technicianUser);
        $this->assertNotNull($technicianUser->fresh());
    }
}
