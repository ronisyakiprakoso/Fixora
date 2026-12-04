<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hasUniqueLocationCode = collect(Schema::getIndexes('locations'))
            ->contains(fn (array $index): bool => $index['unique']
                && $index['columns'] === ['building_id', 'location_code']);

        if (! $hasUniqueLocationCode) {
            Schema::table('locations', function (Blueprint $table): void {
                $table->unique(['building_id', 'location_code']);
            });
        }
    }

    public function down(): void
    {
        Schema::table('locations', function (Blueprint $table): void {
            $table->dropUnique(['building_id', 'location_code']);
        });
    }
};
