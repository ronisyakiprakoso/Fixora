<?php

namespace Tests\Feature;

use App\Models\Role;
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
            'role_id' => Role::where('slug', 'admin')->value('id'),
        ]);

        $this->artisan('fixora:create-admin', [
            '--name' => 'Second Administrator',
            '--email' => 'second-admin@example.com',
        ])
            ->expectsOutput('Akun Administrator sudah tersedia; tidak ada perubahan.')
            ->assertExitCode(0);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_first_admin_can_be_created_from_runtime_environment(): void
    {
        (new RoleSeeder)->run();
        $environment = [
            'FIXORA_BOOTSTRAP_ADMIN_NAME' => 'Runtime Administrator',
            'FIXORA_BOOTSTRAP_ADMIN_EMAIL' => 'runtime-admin@example.com',
            'FIXORA_BOOTSTRAP_ADMIN_PASSWORD' => 'SecurePassword!2026',
        ];
        $original = [];

        foreach ($environment as $key => $value) {
            $original[$key] = [
                'process' => getenv($key),
                'env' => $_ENV[$key] ?? null,
                'server' => $_SERVER[$key] ?? null,
                'had_env' => array_key_exists($key, $_ENV),
                'had_server' => array_key_exists($key, $_SERVER),
            ];
            putenv($key.'='.$value);
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }

        try {
            $this->artisan('fixora:create-admin', ['--from-env' => true])
                ->expectsOutput('Akun Administrator berhasil dibuat.')
                ->assertExitCode(0);
        } finally {
            foreach ($original as $key => $values) {
                if ($values['process'] === false) {
                    putenv($key);
                } else {
                    putenv($key.'='.$values['process']);
                }

                if ($values['had_env']) {
                    $_ENV[$key] = $values['env'];
                } else {
                    unset($_ENV[$key]);
                }

                if ($values['had_server']) {
                    $_SERVER[$key] = $values['server'];
                } else {
                    unset($_SERVER[$key]);
                }
            }
        }

        $admin = User::where('email', 'runtime-admin@example.com')->firstOrFail();

        $this->assertSame('admin', $admin->role->slug);
        $this->assertTrue(Hash::check('SecurePassword!2026', $admin->password));
    }
}
