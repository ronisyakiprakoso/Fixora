<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Administrator',
                'slug' => 'admin',
                'description' => 'Mengelola seluruh sistem FIXORA.',
            ],
            [
                'name' => 'Facility Manager',
                'slug' => 'facility-manager',
                'description' => 'Mengelola fasilitas dan aktivitas maintenance.',
            ],
            [
                'name' => 'Technician',
                'slug' => 'technician',
                'description' => 'Melaksanakan pekerjaan maintenance.',
            ],
            [
                'name' => 'Employee',
                'slug' => 'employee',
                'description' => 'Mengajukan permintaan maintenance.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name']],
                [
                    'slug' => $role['slug'],
                    'description' => $role['description'],
                ]
            );
        }
    }
}
