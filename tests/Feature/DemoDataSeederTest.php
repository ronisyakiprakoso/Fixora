<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DemoDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_creates_role_accounts_and_sample_workspace_data_idempotently(): void
    {
        $this->seed();
        $this->seed();

        $accounts = [
            'admin@fixora.test' => 'admin',
            'manager@fixora.test' => 'facility-manager',
            'technician@fixora.test' => 'technician',
            'employee@fixora.test' => 'employee',
        ];

        foreach ($accounts as $email => $roleSlug) {
            $user = User::where('email', $email)->firstOrFail();
            $this->assertSame($roleSlug, $user->role->slug);
            $this->assertTrue(Hash::check('FixoraDemo2026!', $user->password));
        }

        $this->assertDatabaseCount('users', 9);
        $this->assertDatabaseCount('buildings', 2);
        $this->assertDatabaseCount('locations', 7);
        $this->assertDatabaseCount('assets', 10);
        $this->assertDatabaseCount('technicians', 3);
        $this->assertDatabaseCount('maintenance_requests', 12);
        $this->assertDatabaseCount('work_orders', 8);
        $this->assertDatabaseCount('maintenance_schedules', 5);
        $this->assertDatabaseCount('spare_parts', 10);
        $this->assertDatabaseCount('spare_part_usages', 1);
        $this->assertDatabaseCount('maintenance_logs', 1);
        $this->assertDatabaseCount('spare_part_transactions', 1);

        $this->assertDatabaseHas('locations', ['name' => 'Ruang Server']);
        $this->assertDatabaseHas('maintenance_requests', ['request_code' => 'DEMO-REQ-002']);
        $this->assertDatabaseHas('maintenance_requests', ['request_code' => 'DEMO-REQ-012']);
        $this->assertDatabaseHas('work_orders', ['work_order_code' => 'DEMO-WO-001']);
        $this->assertDatabaseHas('work_orders', ['work_order_code' => 'DEMO-WO-008']);
        $this->assertDatabaseHas('assets', ['asset_code' => 'DEMO-AST-010']);
        $this->assertDatabaseHas('spare_parts', ['part_code' => 'DEMO-SP-005']);
        $this->assertDatabaseHas('spare_parts', ['part_code' => 'DEMO-SP-010']);
    }

    public function test_employee_demo_can_render_a_request_form_with_sample_locations_and_assets(): void
    {
        $this->seed();
        $employee = User::where('email', 'employee@fixora.test')->firstOrFail();

        $this->actingAs($employee)
            ->get(route('maintenance-requests.create'))
            ->assertOk()
            ->assertSee('Ruang Server')
            ->assertSee('AC Ruang Server');
    }

    public function test_manager_demo_can_render_management_forms_with_sample_options(): void
    {
        $this->seed();
        $manager = User::where('email', 'manager@fixora.test')->firstOrFail();

        $this->actingAs($manager)
            ->get(route('assets.create'))
            ->assertOk()
            ->assertSee('Ruang Server')
            ->assertSee('HVAC');

        $this->get(route('work-orders.create'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Proyektor tidak menampilkan gambar');

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Tinjau permintaan')
            ->assertDontSee(route('maintenance-requests.create'), false);

        $this->get(route('maintenance-requests.index'))
            ->assertOk()
            ->assertDontSee(route('maintenance-requests.create'), false);
    }

    public function test_only_employee_can_open_the_maintenance_request_form(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@fixora.test')->firstOrFail();
        $manager = User::where('email', 'manager@fixora.test')->firstOrFail();
        $employee = User::where('email', 'employee@fixora.test')->firstOrFail();

        $this->actingAs($employee)
            ->get(route('maintenance-requests.create'))
            ->assertOk();

        foreach ([$admin, $manager] as $user) {
            $this->actingAs($user)
                ->get(route('maintenance-requests.create'))
                ->assertForbidden();

            $this->post(route('maintenance-requests.store'))
                ->assertForbidden();
        }
    }

    public function test_technician_dashboard_shows_only_assigned_work_orders_and_personal_metrics(): void
    {
        $this->seed();
        $technician = User::where('email', 'technician.siti@fixora.test')->firstOrFail();

        $this->actingAs($technician)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Fokus pekerjaan Anda.')
            ->assertSee('Work Order saya')
            ->assertSee('DEMO-WO-004')
            ->assertDontSee('DEMO-WO-003')
            ->assertDontSee('maintenance-requests.create')
            ->assertDontSee('Permintaan saya')
            ->assertDontSee('Total aset')
            ->assertDontSee('Kondisi aset')
            ->assertDontSee('Permintaan terbaru');
    }

    public function test_technician_cannot_create_maintenance_requests(): void
    {
        $this->seed();
        $technician = User::where('email', 'technician.siti@fixora.test')->firstOrFail();

        $this->actingAs($technician)
            ->get(route('maintenance-requests.create'))
            ->assertForbidden();

        $this->post(route('maintenance-requests.store'))
            ->assertForbidden();
    }

    public function test_employee_dashboard_focuses_on_personal_requests_not_global_asset_data(): void
    {
        $this->seed();
        $employee = User::where('email', 'employee@fixora.test')->firstOrFail();

        $this->actingAs($employee)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Laporkan masalah, pantau progres.')
            ->assertSee('Buat laporan')
            ->assertSee('Status permintaan saya')
            ->assertSee('Permintaan saya')
            ->assertDontSee('Perlu perhatian')
            ->assertDontSee('Total aset')
            ->assertDontSee('Kondisi aset');
    }

    public function test_only_admin_can_manage_existing_user_roles(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@fixora.test')->firstOrFail();
        $manager = User::where('email', 'manager@fixora.test')->firstOrFail();
        $employee = User::where('email', 'employee@fixora.test')->firstOrFail();
        $technicianRole = Role::where('slug', 'technician')->firstOrFail();
        $adminRole = Role::where('slug', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('user-roles.index'))
            ->assertOk()
            ->assertSee('Pengguna & Role')
            ->assertSee('employee@fixora.test')
            ->assertSee('Tambah pengguna')
            ->assertDontSee('<option value="'.$adminRole->id.'">Administrator</option>', false);

        $this->put(route('user-roles.update', $employee), ['role_id' => $technicianRole->id])
            ->assertRedirect(route('user-roles.index'));

        $this->assertDatabaseHas('users', [
            'id' => $employee->id,
            'role_id' => $technicianRole->id,
        ]);

        $this->from(route('user-roles.index'))
            ->put(route('user-roles.update', $employee), ['role_id' => $adminRole->id])
            ->assertRedirect(route('user-roles.index'))
            ->assertSessionHasErrors('role_id');

        $this->assertDatabaseHas('users', [
            'id' => $employee->id,
            'role_id' => $technicianRole->id,
        ]);

        $employeeRole = Role::where('slug', 'employee')->firstOrFail();
        $this->post(route('user-roles.store'), [
            'name' => 'New employee',
            'email' => 'new.employee@fixora.test',
            'role_id' => $employeeRole->id,
            'password' => 'StrongPassword123!',
            'password_confirmation' => 'StrongPassword123!',
        ])->assertRedirect(route('user-roles.index'));

        $newEmployee = User::where('email', 'new.employee@fixora.test')->firstOrFail();
        $this->assertDatabaseHas('users', [
            'email' => 'new.employee@fixora.test',
            'role_id' => $employeeRole->id,
        ]);
        $this->assertTrue(Hash::check('StrongPassword123!', $newEmployee->password));

        $this->from(route('user-roles.index'))->post(route('user-roles.store'), [
            'name' => 'Attempted admin',
            'email' => 'admin.invite@fixora.test',
            'role_id' => $adminRole->id,
            'password' => 'StrongPassword123!',
            'password_confirmation' => 'StrongPassword123!',
        ])->assertRedirect(route('user-roles.index'))
            ->assertSessionHasErrors('role_id');

        $this->assertDatabaseMissing('users', [
            'email' => 'admin.invite@fixora.test',
        ]);

        $this->actingAs($manager)
            ->get(route('user-roles.index'))
            ->assertForbidden();

        $this->put(route('user-roles.update', $employee), ['role_id' => $technicianRole->id])
            ->assertForbidden();

        $this->post(route('user-roles.store'), [
            'name' => 'Unauthorized user',
            'email' => 'unauthorized@fixora.test',
            'role_id' => $employeeRole->id,
            'password' => 'StrongPassword123!',
            'password_confirmation' => 'StrongPassword123!',
        ])->assertForbidden();

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Pengguna & Role');
    }

    public function test_admin_cannot_change_their_own_role(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@fixora.test')->firstOrFail();
        $employeeRole = Role::where('slug', 'employee')->firstOrFail();

        $this->actingAs($admin)
            ->from(route('user-roles.index'))
            ->put(route('user-roles.update', $admin), ['role_id' => $employeeRole->id])
            ->assertRedirect(route('user-roles.index'))
            ->assertSessionHasErrors('role_id');

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role_id' => $admin->role_id,
        ]);
    }
}
