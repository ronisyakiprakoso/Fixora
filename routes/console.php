<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules;
use Symfony\Component\Console\Command\Command;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('fixora:create-admin {--name=} {--email=}', function () {
    if (User::whereHas('role', fn ($query) => $query->where('slug', 'admin'))->exists()) {
        $this->error('Akun Administrator sudah tersedia.');

        return Command::FAILURE;
    }

    $adminRole = Role::query()->where('slug', 'admin')->first();

    if (! $adminRole) {
        $this->error('Role belum tersedia. Jalankan php artisan db:seed --force terlebih dahulu.');

        return Command::FAILURE;
    }

    $name = $this->option('name') ?: $this->ask('Nama Administrator');
    $email = $this->option('email') ?: $this->ask('Email Administrator');
    $password = $this->secret('Kata sandi Administrator');
    $passwordConfirmation = $this->secret('Konfirmasi kata sandi');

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

    User::create([
        'role_id' => $adminRole->id,
        'name' => $name,
        'email' => $email,
        'password' => Hash::make($password),
    ]);

    $this->info('Akun Administrator berhasil dibuat.');

    return Command::SUCCESS;
})->purpose('Create the first FIXORA Administrator account');
