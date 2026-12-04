<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules;
use Symfony\Component\Console\Command\Command;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('fixora:create-admin {--name=} {--email=} {--from-env}', function () {
    if (User::whereHas('role', fn ($query) => $query->where('slug', 'admin'))->exists()) {
        $this->info('Akun Administrator sudah tersedia; tidak ada perubahan.');

        return Command::SUCCESS;
    }

    $adminRole = Role::query()->where('slug', 'admin')->first();

    if (! $adminRole) {
        $this->error('Role belum tersedia. Jalankan php artisan db:seed --force terlebih dahulu.');

        return Command::FAILURE;
    }

    $fromEnvironment = (bool) $this->option('from-env');
    $name = $this->option('name') ?: env('FIXORA_BOOTSTRAP_ADMIN_NAME');
    $email = $this->option('email') ?: env('FIXORA_BOOTSTRAP_ADMIN_EMAIL');

    if (! $fromEnvironment) {
        $name = $name ?: $this->ask('Nama Administrator');
        $email = $email ?: $this->ask('Email Administrator');
        $password = $this->secret('Kata sandi Administrator');
        $passwordConfirmation = $this->secret('Konfirmasi kata sandi');
    } else {
        $password = env('FIXORA_BOOTSTRAP_ADMIN_PASSWORD');
        $passwordConfirmation = $password;
    }

    $validator = Validator::make([
        'name' => $name,
        'email' => $email,
        'password' => $password,
        'password_confirmation' => $passwordConfirmation,
    ], [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
    ]);

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $error) {
            $this->error($error);
        }

        return Command::FAILURE;
    }

    $created = DB::transaction(function () use ($adminRole, $name, $email, $password): bool {
        $lockedRole = Role::query()
            ->whereKey($adminRole->id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($lockedRole->users()->exists()) {
            return false;
        }

        User::create([
            'role_id' => $lockedRole->id,
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
        ]);

        return true;
    });

    if (! $created) {
        $this->info('Akun Administrator sudah tersedia; tidak ada perubahan.');

        return Command::SUCCESS;
    }

    $this->info('Akun Administrator berhasil dibuat.');

    return Command::SUCCESS;
})->purpose('Create the first FIXORA Administrator account');
