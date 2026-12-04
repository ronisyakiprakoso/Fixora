<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateFirstAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_admin_can_be_created_with_a_hidden_password_prompt(): void
    {
        (new RoleSeeder)->run();

        $this->artisan('fixora:create-admin', [
            '--name' => 'Initial Administrator',
            '--email' => 'admin@example.com',
        ])
            ->expectsQuestion('Kata sandi Administrator', 'SecurePassword!2026')
            ->expectsQuestion('Konfirmasi kata sandi', 'SecurePassword!2026')
            ->assertExitCode(0);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->assertSame('admin', $admin->role->slug);
        $this->assertTrue(Hash::check('SecurePassword!2026', $admin->password));
    }

    public function test_command_refuses_to_create_a_second_admin(): void
    {
        (new RoleSeeder)->run();
        User::factory()->create([
            'role_id' => \App\Models\Role::where('slug', 'admin')->value('id'),
        ]);

        $this->artisan('fixora:create-admin', [
            '--name' => 'Second Administrator',
            '--email' => 'second-admin@example.com',
        ])
            ->expectsOutput('Akun Administrator sudah tersedia.')
            ->assertExitCode(1);

        $this->assertDatabaseCount('users', 1);
    }
}
