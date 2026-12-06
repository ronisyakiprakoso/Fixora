<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\Building;
use App\Models\Location;
use App\Models\MaintenanceRequest;
use App\Models\Role;
use App\Models\SparePart;
use App\Models\Technician;
use App\Models\User;
use App\Models\WorkOrder;
use Database\Seeders\AssetCategorySeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DomainCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        (new RoleSeeder)->run();
        (new AssetCategorySeeder)->run();
    }

    public function test_manager_can_create_asset_and_employee_cannot_open_asset_management(): void
    {
        $location = $this->createLocation();
        $category = AssetCategory::firstOrFail();
        $manager = $this->userWithRole('facility-manager');

        $this->actingAs($manager)
            ->post(route('assets.store'), [
                'asset_code' => 'HVAC-001',
                'name' => 'Air Conditioner',
                'location_id' => $location->id,
                'asset_category_id' => $category->id,
                'condition' => 'good',
                'status' => 'active',
            ])
            ->assertRedirect(route('assets.index'));

        $this->assertDatabaseHas('assets', [
            'asset_code' => 'HVAC-001',
            'asset_category_id' => $category->id,
        ]);

        $this->get(route('assets.show', Asset::firstOrFail()))->assertOk();

        $this->actingAs($this->userWithRole('employee'))
            ->get(route('assets.index'))
            ->assertForbidden();
    }

    public function test_manager_can_render_domain_pages(): void
    {
        $this->actingAs($this->userWithRole('facility-manager'));

        foreach ([
            'buildings.index',
            'buildings.create',
            'locations.index',
            'locations.create',
            'assets.index',
            'assets.create',
            'technicians.index',
            'technicians.create',
            'maintenance-requests.index',
            'work-orders.index',
            'work-orders.create',
            'spare-parts.index',
            'spare-parts.create',
        ] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }

        $this->get(route('maintenance-requests.create'))->assertForbidden();
        $this->post(route('maintenance-requests.store'))->assertForbidden();
    }

    public function test_low_volume_dashboard_chart_includes_dates(): void
    {
        $manager = $this->userWithRole('facility-manager');
        $location = $this->createLocation();

        foreach (range(1, 3) as $number) {
            MaintenanceRequest::create([
                'request_code' => 'REQ-DATE-'.$number,
                'location_id' => $location->id,
                'reported_by' => $manager->id,
                'title' => 'Pemeriksaan fasilitas '.$number,
                'description' => 'Pemeriksaan rutin.',
                'priority' => 'medium',
                'status' => 'pending',
            ]);
        }

        $response = $this->actingAs($manager)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('data-compact-chart', false);

        foreach ([today()->subDays(29), today()->subDays(15), today()] as $date) {
            $response->assertSee($date->locale('id')->translatedFormat('d M'));
        }
    }

    public function test_manager_can_manage_buildings_locations_and_technicians(): void
    {
        $this->actingAs($this->userWithRole('facility-manager'))
            ->post(route('buildings.store'), [
                'building_code' => 'BLD-01',
                'name' => 'North Building',
                'address' => '2 Example Avenue',
                'status' => 'active',
            ])
            ->assertRedirect(route('buildings.index'));

        $building = Building::firstOrFail();

        $this->post(route('locations.store'), [
            'building_id' => $building->id,
            'location_code' => 'N-101',
            'name' => 'Room 101',
            'floor' => '1',
        ])->assertRedirect(route('locations.index'));

        $location = Location::firstOrFail();
        $this->put(route('locations.update', $location), [
            'building_id' => $building->id,
            'location_code' => 'N-102',
            'name' => 'Room 102',
            'floor' => '1',
        ])->assertRedirect(route('locations.index'));

        $this->post(route('technicians.store'), [
            'name' => 'Jordan Technician',
            'expertise' => 'HVAC',
            'employment_status' => 'active',
            'notes' => '',
        ])->assertRedirect(route('technicians.index'));

        $this->assertDatabaseHas('locations', [
            'id' => $location->id,
            'location_code' => 'N-102',
            'name' => 'Room 102',
        ]);
        $this->assertDatabaseHas('technicians', [
            'name' => 'Jordan Technician',
            'expertise' => 'HVAC',
            'specialization' => 'HVAC',
        ]);
    }

    public function test_technician_profile_requires_a_technician_user_role(): void
    {
        $manager = $this->userWithRole('facility-manager');
        $employee = $this->userWithRole('employee');

        $this->actingAs($manager)
            ->post(route('technicians.store'), [
                'user_id' => $employee->id,
                'name' => 'Misassigned User',
                'expertise' => 'HVAC',
                'employment_status' => 'active',
            ])
            ->assertSessionHasErrors('user_id');

        $this->assertDatabaseCount('technicians', 0);
    }

    public function test_technician_role_cannot_be_removed_while_work_is_active(): void
    {
        $location = $this->createLocation();
        $admin = $this->userWithRole('admin');
        $employee = $this->userWithRole('employee');
        $technicianUser = $this->userWithRole('technician');
        $technician = Technician::create([
            'user_id' => $technicianUser->id,
            'name' => 'Assigned Technician',
            'employment_status' => 'active',
        ]);
        $maintenanceRequest = MaintenanceRequest::create([
            'request_code' => 'REQ-ROLE-001',
            'location_id' => $location->id,
            'reported_by' => $employee->id,
            'title' => 'Repair light',
            'description' => 'The light is not working.',
            'priority' => 'medium',
            'status' => 'approved',
        ]);
        WorkOrder::create([
            'work_order_code' => 'WO-ROLE-001',
            'maintenance_request_id' => $maintenanceRequest->id,
            'technician_id' => $technician->id,
            'created_by' => $admin->id,
            'title' => $maintenanceRequest->title,
            'status' => 'assigned',
        ]);

        $this->actingAs($admin)
            ->put(route('user-roles.update', $technicianUser), [
                'role_id' => Role::where('slug', 'employee')->value('id'),
            ])
            ->assertSessionHasErrors('role_id');

        $this->assertSame('technician', $technicianUser->fresh()->role->slug);
    }

    public function test_only_active_technicians_can_be_assigned_and_active_work_cannot_be_archived(): void
    {
        $location = $this->createLocation();
        $employee = $this->userWithRole('employee');
        $manager = $this->userWithRole('facility-manager');
        $maintenanceRequest = MaintenanceRequest::create([
            'request_code' => 'REQ-TECH-001',
            'location_id' => $location->id,
            'reported_by' => $employee->id,
            'title' => 'Repair light',
            'description' => 'The light is not working.',
            'priority' => 'medium',
            'status' => 'pending',
        ]);
        $inactiveTechnician = Technician::create([
            'name' => 'Inactive Technician',
            'employment_status' => 'inactive',
        ]);

        $this->actingAs($manager)
            ->from(route('work-orders.create'))
            ->post(route('work-orders.store'), [
                'maintenance_request_id' => $maintenanceRequest->id,
                'technician_id' => $inactiveTechnician->id,
                'status' => 'assigned',
            ])
            ->assertSessionHasErrors('technician_id');

        $technicianUser = $this->userWithRole('technician');
        $technician = Technician::create([
            'user_id' => $technicianUser->id,
            'name' => 'Active Technician',
            'employment_status' => 'active',
        ]);

        $this->post(route('work-orders.store'), [
            'maintenance_request_id' => $maintenanceRequest->id,
            'technician_id' => $technician->id,
            'status' => 'assigned',
        ])->assertRedirect();

        $workOrder = WorkOrder::firstOrFail();

        $this->from(route('technicians.index'))
            ->delete(route('technicians.destroy', $technician))
            ->assertRedirect(route('technicians.index'))
            ->assertSessionHasErrors('technician');

        $this->assertNull($technician->fresh()->deleted_at);

        $technician->delete();

        $this->actingAs($technicianUser)
            ->get(route('work-orders.index'))
            ->assertOk()
            ->assertSee($workOrder->work_order_code);
    }

    public function test_work_order_cancellation_requires_a_reason_and_controls_request_status(): void
    {
        $location = $this->createLocation();
        $employee = $this->userWithRole('employee');
        $manager = $this->userWithRole('facility-manager');
        $technicianUser = $this->userWithRole('technician');
        $technician = Technician::create([
            'user_id' => $technicianUser->id,
            'name' => 'Cancellation Test Technician',
            'employment_status' => 'active',
        ]);
        $maintenanceRequest = MaintenanceRequest::create([
            'request_code' => 'REQ-CANCEL-001',
            'location_id' => $location->id,
            'reported_by' => $employee->id,
            'title' => 'Repair door',
            'description' => 'The door will not close.',
            'priority' => 'high',
            'status' => 'pending',
        ]);

        $this->actingAs($manager)
            ->post(route('work-orders.store'), [
                'maintenance_request_id' => $maintenanceRequest->id,
                'technician_id' => $technician->id,
                'status' => 'assigned',
            ])
            ->assertRedirect();

        $workOrder = WorkOrder::firstOrFail();

        $this->actingAs($manager)
            ->get(route('maintenance-requests.edit', $maintenanceRequest))
            ->assertOk()
            ->assertSee('Status permintaan mengikuti progres work order')
            ->assertDontSee('name="status"', false);

        $this->put(route('maintenance-requests.update', $maintenanceRequest), [
            'location_id' => $location->id,
            'title' => $maintenanceRequest->title,
            'description' => $maintenanceRequest->description,
            'priority' => $maintenanceRequest->priority,
            'status' => 'completed',
        ])->assertSessionHasErrors('status');

        $this->assertSame('approved', $maintenanceRequest->fresh()->status);

        $this->from(route('work-orders.edit', $workOrder))
            ->put(route('work-orders.update', $workOrder), [
                'status' => 'cancelled',
                'technician_id' => $technician->id,
                'actual_cost' => 0,
                'completion_notes' => '',
            ])
            ->assertRedirect(route('work-orders.edit', $workOrder))
            ->assertSessionHasErrors('cancellation_reason');

        $this->put(route('work-orders.update', $workOrder), [
            'status' => 'cancelled',
            'technician_id' => $technician->id,
            'actual_cost' => 0,
            'completion_notes' => '',
            'cancellation_reason' => 'Permintaan dibatalkan oleh pengelola.',
        ])->assertRedirect(route('work-orders.show', $workOrder));

        $this->assertSame('cancelled', $workOrder->fresh()->status);
        $this->assertSame('rejected', $maintenanceRequest->fresh()->status);
        $this->assertSame(
            'Permintaan dibatalkan oleh pengelola.',
            $maintenanceRequest->fresh()->rejection_reason,
        );
    }

    public function test_employee_request_can_be_converted_to_work_order_and_logged(): void
    {
        $location = $this->createLocation();
        $employee = $this->userWithRole('employee');

        $this->actingAs($employee)
            ->post(route('maintenance-requests.store'), [
                'location_id' => $location->id,
                'title' => 'Lamp is not working',
                'description' => 'The light in the meeting room does not turn on.',
                'priority' => 'medium',
            ])
            ->assertRedirect(route('maintenance-requests.index'));

        $maintenanceRequest = MaintenanceRequest::firstOrFail();
        $manager = $this->userWithRole('facility-manager');
        $technicianUser = $this->userWithRole('technician');
        $technician = Technician::create([
            'user_id' => $technicianUser->id,
            'name' => 'Assigned Technician',
            'expertise' => 'Electrical',
            'employment_status' => 'active',
        ]);

        $this->actingAs($manager)
            ->post(route('work-orders.store'), [
                'maintenance_request_id' => $maintenanceRequest->id,
                'technician_id' => $technician->id,
                'status' => 'assigned',
            ])
            ->assertRedirect();

        $workOrder = WorkOrder::firstOrFail();
        $this->assertSame('approved', $maintenanceRequest->fresh()->status);
        $this->get(route('work-orders.edit', $workOrder))
            ->assertOk()
            ->assertSee('Teknisi memperbarui progres dan menandai pekerjaan selesai.')
            ->assertDontSee('Diproses')
            ->assertDontSee('Selesai');
        $this->get(route('work-orders.show', $workOrder))->assertOk();

        $this->from(route('work-orders.edit', $workOrder))
            ->put(route('work-orders.update', $workOrder), [
            'status' => 'in_progress',
            'technician_id' => $technician->id,
            'actual_cost' => 0,
            'completion_notes' => '',
        ])->assertRedirect(route('work-orders.edit', $workOrder))
            ->assertSessionHasErrors('status');

        $this->assertSame('assigned', $workOrder->fresh()->status);

        $this->from(route('work-orders.edit', $workOrder))
            ->put(route('work-orders.update', $workOrder), [
                'status' => 'verified',
                'technician_id' => $technician->id,
                'actual_cost' => 0,
                'completion_notes' => '',
            ])->assertRedirect(route('work-orders.edit', $workOrder))
            ->assertSessionHasErrors('status');

        $this->actingAs($technicianUser)
            ->put(route('work-orders.update', $workOrder), [
                'status' => 'in_progress',
                'actual_cost' => 0,
                'completion_notes' => '',
            ])->assertRedirect(route('work-orders.show', $workOrder));

        $this->assertSame('in_progress', $workOrder->fresh()->status);
        $this->assertSame('in_progress', $maintenanceRequest->fresh()->status);
        $this->assertDatabaseHas('maintenance_logs', [
            'work_order_id' => $workOrder->id,
            'new_status' => 'in_progress',
        ]);

        $this->actingAs($manager)
            ->from(route('work-orders.edit', $workOrder))
            ->put(route('work-orders.update', $workOrder), [
                'status' => 'completed',
                'technician_id' => $technician->id,
                'actual_cost' => 0,
                'completion_notes' => '',
            ])->assertRedirect(route('work-orders.edit', $workOrder))
            ->assertSessionHasErrors('status');

        $this->actingAs($technicianUser)
            ->put(route('work-orders.update', $workOrder), [
                'status' => 'completed',
                'actual_cost' => 0,
                'completion_notes' => 'Lamp replaced and tested.',
            ])->assertRedirect(route('work-orders.show', $workOrder));

        $this->actingAs($manager)
            ->put(route('work-orders.update', $workOrder), [
                'status' => 'verified',
                'technician_id' => $technician->id,
                'actual_cost' => 0,
                'completion_notes' => 'Lamp replaced and tested.',
            ])->assertRedirect(route('work-orders.show', $workOrder));

        $this->assertSame('verified', $workOrder->fresh()->status);
        $this->assertSame($manager->id, $workOrder->fresh()->verified_by);

        $this->actingAs($technicianUser)
            ->from(route('work-orders.edit', $workOrder))
            ->put(route('work-orders.update', $workOrder), [
                'status' => 'completed',
                'actual_cost' => 0,
                'completion_notes' => 'Lamp replaced and tested.',
            ])->assertRedirect(route('work-orders.edit', $workOrder))
            ->assertSessionHasErrors('status');
    }

    public function test_spare_part_stock_adjustments_are_recorded(): void
    {
        $manager = $this->userWithRole('facility-manager');

        $this->actingAs($manager)
            ->get(route('spare-parts.create'))
            ->assertOk()
            ->assertDontSee('name="stock_adjustment_reason"')
            ->assertDontSee('id="is_active"');

        $this->actingAs($manager)
            ->post(route('spare-parts.store'), [
                'name' => 'Air filter',
                'unit' => 'pcs',
                'stock_quantity' => 10,
                'minimum_stock' => 2,
                'unit_cost' => 12.5,
                'is_active' => 1,
            ])
            ->assertRedirect(route('spare-parts.index'));

        $sparePart = SparePart::firstOrFail();

        $this->put(route('spare-parts.update', $sparePart), [
            'part_code' => $sparePart->part_code,
            'name' => $sparePart->name,
            'unit' => 'pcs',
            'stock_quantity' => 7,
            'minimum_stock' => 2,
            'unit_cost' => 12.5,
            'is_active' => 1,
            'stock_adjustment_reason' => 'Stock count',
        ])->assertRedirect(route('spare-parts.index'));

        $this->assertSame(7, $sparePart->fresh()->stock_quantity);
        $this->assertDatabaseHas('spare_part_transactions', [
            'spare_part_id' => $sparePart->id,
            'transaction_type' => 'opening',
            'quantity' => 10,
        ]);
        $this->assertDatabaseHas('spare_part_transactions', [
            'spare_part_id' => $sparePart->id,
            'transaction_type' => 'adjustment_out',
            'quantity' => 3,
            'notes' => 'Stock count',
        ]);
    }

    private function createLocation(): Location
    {
        $building = Building::create([
            'building_code' => 'BLD-TEST',
            'name' => 'Main Building',
            'address' => '1 Example Street',
            'status' => 'active',
        ]);

        return Location::create([
            'building_id' => $building->id,
            'location_code' => 'LOC-TEST',
            'name' => 'Meeting Room',
        ]);
    }

    private function userWithRole(string $slug): User
    {
        return User::factory()->create([
            'role_id' => Role::where('slug', $slug)->value('id'),
        ]);
    }
}
