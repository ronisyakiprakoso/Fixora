<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->makeNullable('assets', 'category_id', static function (Blueprint $table): void {
            $table->foreignId('category_id')->nullable()->change();
        });
        $this->makeNullable('maintenance_requests', 'user_id', static function (Blueprint $table): void {
            $table->foreignId('user_id')->nullable()->change();
        });
        $this->makeNullable('work_orders', 'request_id', static function (Blueprint $table): void {
            $table->foreignId('request_id')->nullable()->change();
        });
        $this->makeNullable('work_orders', 'technician_id', static function (Blueprint $table): void {
            $table->foreignId('technician_id')->nullable()->change();
        });
        $this->makeNullable('maintenance_schedules', 'scheduled_date', static function (Blueprint $table): void {
            $table->date('scheduled_date')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Keep legacy columns nullable so canonical writes remain valid after rollback.
    }

    private function makeNullable(string $tableName, string $columnName, Closure $changeColumn): void
    {
        if (! Schema::hasColumn($tableName, $columnName)) {
            return;
        }

        $column = collect(Schema::getColumns($tableName))->firstWhere('name', $columnName);
        if (! $column || $column['nullable']) {
            return;
        }

        Schema::table($tableName, static function (Blueprint $table) use ($changeColumn): void {
            $changeColumn($table);
        });
    }
};
