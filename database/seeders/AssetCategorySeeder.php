<?php

namespace Database\Seeders;

use App\Models\AssetCategory;
use Illuminate\Database\Seeder;

class AssetCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'HVAC',
            'Electrical',
            'Plumbing',
            'Fire Safety',
            'IT Equipment',
            'Furniture',
        ];

        foreach ($categories as $name) {
            AssetCategory::firstOrCreate(['name' => $name]);
        }
    }
}
