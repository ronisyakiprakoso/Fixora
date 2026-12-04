<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_schema_includes_asset_soft_deletes_and_transaction_audit_columns(): void
    {
        $tables = [
            'roles',
            'users',
            'buildings',
            'locations',
            'asset_categories',
            'assets',
            'technicians',
            'maintenance_requests',
            'work_orders',
            'maintenance_schedules',
            'spare_parts',
            'spare_part_usages',
            'spare_part_transactions',
            'maintenance_logs',
            'notifications',
            'activity_logs',
        ];

        foreach ($tables as $table) {
            $this->assertTrue(Schema::hasTable($table), "Expected the {$table} table to exist.");
        }

        $this->assertTrue(Schema::hasColumns('roles', [
            'slug',
            'description',
        ]));

        $this->assertTrue(Schema::hasColumn('asset_categories', 'deleted_at'));

        $this->assertTrue(Schema::hasColumns('assets', [
            'asset_category_id',
            'location_id',
            'status',
            'deleted_at',
        ]));

        $this->assertTrue(Schema::hasColumns('maintenance_requests', [
            'request_code',
            'location_id',
            'reported_by',
            'reviewed_by',
        ]));

        $this->assertTrue(Schema::hasColumns('work_orders', [
            'work_order_code',
            'maintenance_request_id',
            'created_by',
            'completed_at',
        ]));

        $this->assertTrue(Schema::hasColumns('spare_parts', [
            'part_code',
            'stock_quantity',
            'minimum_stock',
        ]));

        $this->assertTrue(Schema::hasColumns('spare_part_transactions', [
            'spare_part_id',
            'work_order_id',
            'user_id',
            'transaction_type',
            'quantity',
            'unit_cost',
            'reference',
            'notes',
            'occurred_at',
        ]));
    }
}
