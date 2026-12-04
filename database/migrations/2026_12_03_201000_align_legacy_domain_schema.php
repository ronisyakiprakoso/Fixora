<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $added = [];

        $added['buildings'] = $this->addMissingColumns('buildings', [
            'building_code' => static fn (Blueprint $table) => $table->string('building_code')->nullable()->unique(),
            'status' => static fn (Blueprint $table) => $table->string('status')->default('active'),
            'description' => static fn (Blueprint $table) => $table->text('description')->nullable(),
            'deleted_at' => static fn (Blueprint $table) => $table->softDeletes(),
        ]);
        $added['locations'] = $this->addMissingColumns('locations', [
            'location_code' => static fn (Blueprint $table) => $table->string('location_code')->nullable(),
            'floor' => static fn (Blueprint $table) => $table->string('floor')->nullable(),
            'description' => static fn (Blueprint $table) => $table->text('description')->nullable(),
            'deleted_at' => static fn (Blueprint $table) => $table->softDeletes(),
        ]);
        $added['asset_categories'] = $this->addMissingColumns('asset_categories', [
            'description' => static fn (Blueprint $table) => $table->text('description')->nullable(),
        ]);
        $added['assets'] = $this->addMissingColumns('assets', [
            'asset_category_id' => static fn (Blueprint $table) => $table->foreignId('asset_category_id')->nullable(),
            'brand' => static fn (Blueprint $table) => $table->string('brand')->nullable(),
            'model' => static fn (Blueprint $table) => $table->string('model')->nullable(),
            'serial_number' => static fn (Blueprint $table) => $table->string('serial_number')->nullable()->unique(),
            'purchase_date' => static fn (Blueprint $table) => $table->date('purchase_date')->nullable(),
            'purchase_price' => static fn (Blueprint $table) => $table->decimal('purchase_price', 15, 2)->nullable(),
            'warranty_expires_at' => static fn (Blueprint $table) => $table->date('warranty_expires_at')->nullable(),
            'status' => static fn (Blueprint $table) => $table->string('status')->default('active'),
            'description' => static fn (Blueprint $table) => $table->text('description')->nullable(),
            'image_path' => static fn (Blueprint $table) => $table->string('image_path')->nullable(),
            'deleted_at' => static fn (Blueprint $table) => $table->softDeletes(),
        ]);
        $added['technicians'] = $this->addMissingColumns('technicians', [
            'user_id' => static fn (Blueprint $table) => $table->foreignId('user_id')->nullable()->unique(),
            'employee_code' => static fn (Blueprint $table) => $table->string('employee_code')->nullable()->unique(),
            'name' => static fn (Blueprint $table) => $table->string('name')->nullable(),
            'expertise' => static fn (Blueprint $table) => $table->string('expertise')->nullable(),
            'specialization' => static fn (Blueprint $table) => $table->string('specialization')->nullable(),
            'employment_status' => static fn (Blueprint $table) => $table->string('employment_status')->default('active'),
            'notes' => static fn (Blueprint $table) => $table->text('notes')->nullable(),
            'deleted_at' => static fn (Blueprint $table) => $table->softDeletes(),
        ]);
        $added['maintenance_requests'] = $this->addMissingColumns('maintenance_requests', [
            'request_code' => static fn (Blueprint $table) => $table->string('request_code')->nullable()->unique(),
            'location_id' => static fn (Blueprint $table) => $table->foreignId('location_id')->nullable(),
            'reported_by' => static fn (Blueprint $table) => $table->foreignId('reported_by')->nullable(),
            'reviewed_by' => static fn (Blueprint $table) => $table->foreignId('reviewed_by')->nullable(),
            'title' => static fn (Blueprint $table) => $table->string('title')->nullable(),
            'description' => static fn (Blueprint $table) => $table->text('description')->nullable(),
            'image_path' => static fn (Blueprint $table) => $table->string('image_path')->nullable(),
            'reviewed_at' => static fn (Blueprint $table) => $table->timestamp('reviewed_at')->nullable(),
            'rejection_reason' => static fn (Blueprint $table) => $table->text('rejection_reason')->nullable(),
            'deleted_at' => static fn (Blueprint $table) => $table->softDeletes(),
        ]);
        $added['work_orders'] = $this->addMissingColumns('work_orders', [
            'work_order_code' => static fn (Blueprint $table) => $table->string('work_order_code')->nullable()->unique(),
            'maintenance_request_id' => static fn (Blueprint $table) => $table->foreignId('maintenance_request_id')->nullable()->unique(),
            'created_by' => static fn (Blueprint $table) => $table->foreignId('created_by')->nullable(),
            'verified_by' => static fn (Blueprint $table) => $table->foreignId('verified_by')->nullable(),
            'title' => static fn (Blueprint $table) => $table->string('title')->nullable(),
            'description' => static fn (Blueprint $table) => $table->text('description')->nullable(),
            'scheduled_start_at' => static fn (Blueprint $table) => $table->dateTime('scheduled_start_at')->nullable(),
            'started_at' => static fn (Blueprint $table) => $table->dateTime('started_at')->nullable(),
            'completed_at' => static fn (Blueprint $table) => $table->dateTime('completed_at')->nullable(),
            'verified_at' => static fn (Blueprint $table) => $table->dateTime('verified_at')->nullable(),
            'estimated_cost' => static fn (Blueprint $table) => $table->decimal('estimated_cost', 15, 2)->nullable(),
            'actual_cost' => static fn (Blueprint $table) => $table->decimal('actual_cost', 15, 2)->nullable(),
            'completion_notes' => static fn (Blueprint $table) => $table->text('completion_notes')->nullable(),
            'before_image_path' => static fn (Blueprint $table) => $table->string('before_image_path')->nullable(),
            'after_image_path' => static fn (Blueprint $table) => $table->string('after_image_path')->nullable(),
            'deleted_at' => static fn (Blueprint $table) => $table->softDeletes(),
        ]);
        $added['maintenance_schedules'] = $this->addMissingColumns('maintenance_schedules', [
            'assigned_technician_id' => static fn (Blueprint $table) => $table->foreignId('assigned_technician_id')->nullable(),
            'title' => static fn (Blueprint $table) => $table->string('title')->nullable(),
            'description' => static fn (Blueprint $table) => $table->text('description')->nullable(),
            'frequency' => static fn (Blueprint $table) => $table->string('frequency')->default('monthly'),
            'start_date' => static fn (Blueprint $table) => $table->date('start_date')->nullable(),
            'next_due_date' => static fn (Blueprint $table) => $table->date('next_due_date')->nullable(),
            'last_completed_at' => static fn (Blueprint $table) => $table->date('last_completed_at')->nullable(),
            'status' => static fn (Blueprint $table) => $table->string('status')->default('active'),
            'reminder_days' => static fn (Blueprint $table) => $table->unsignedTinyInteger('reminder_days')->default(7),
            'deleted_at' => static fn (Blueprint $table) => $table->softDeletes(),
        ]);
        $added['spare_parts'] = $this->addMissingColumns('spare_parts', [
            'part_code' => static fn (Blueprint $table) => $table->string('part_code')->nullable()->unique(),
            'category' => static fn (Blueprint $table) => $table->string('category')->nullable(),
            'unit' => static fn (Blueprint $table) => $table->string('unit')->default('pcs'),
            'stock_quantity' => static fn (Blueprint $table) => $table->unsignedInteger('stock_quantity')->default(0),
            'minimum_stock' => static fn (Blueprint $table) => $table->unsignedInteger('minimum_stock')->default(0),
            'unit_cost' => static fn (Blueprint $table) => $table->decimal('unit_cost', 15, 2)->default(0),
            'storage_location' => static fn (Blueprint $table) => $table->string('storage_location')->nullable(),
            'description' => static fn (Blueprint $table) => $table->text('description')->nullable(),
            'is_active' => static fn (Blueprint $table) => $table->boolean('is_active')->default(true),
            'deleted_at' => static fn (Blueprint $table) => $table->softDeletes(),
        ]);
        $added['spare_part_usages'] = $this->addMissingColumns('spare_part_usages', [
            'unit_cost' => static fn (Blueprint $table) => $table->decimal('unit_cost', 15, 2)->default(0),
            'notes' => static fn (Blueprint $table) => $table->text('notes')->nullable(),
        ]);
        $added['maintenance_logs'] = $this->addMissingColumns('maintenance_logs', [
            'user_id' => static fn (Blueprint $table) => $table->foreignId('user_id')->nullable(),
            'log_type' => static fn (Blueprint $table) => $table->string('log_type')->default('update'),
            'old_status' => static fn (Blueprint $table) => $table->string('old_status')->nullable(),
            'new_status' => static fn (Blueprint $table) => $table->string('new_status')->nullable(),
            'attachment_path' => static fn (Blueprint $table) => $table->string('attachment_path')->nullable(),
            'logged_at' => static fn (Blueprint $table) => $table->dateTime('logged_at')->nullable(),
        ]);
        $added['notifications'] = $this->addMissingColumns('notifications', [
            'message' => static fn (Blueprint $table) => $table->text('message')->nullable(),
            'type' => static fn (Blueprint $table) => $table->string('type')->default('info'),
            'related_type' => static fn (Blueprint $table) => $table->string('related_type')->nullable(),
            'related_id' => static fn (Blueprint $table) => $table->unsignedBigInteger('related_id')->nullable(),
            'read_at' => static fn (Blueprint $table) => $table->timestamp('read_at')->nullable(),
        ]);
        $this->addMissingColumns('activity_logs', [
            'subject_type' => static fn (Blueprint $table) => $table->string('subject_type')->nullable(),
            'subject_id' => static fn (Blueprint $table) => $table->unsignedBigInteger('subject_id')->nullable(),
            'description' => static fn (Blueprint $table) => $table->text('description')->nullable(),
            'ip_address' => static fn (Blueprint $table) => $table->string('ip_address', 45)->nullable(),
            'user_agent' => static fn (Blueprint $table) => $table->text('user_agent')->nullable(),
        ]);

        $this->copyLegacyColumn('assets', 'category_id', 'asset_category_id');
        $this->copyLegacyColumn('maintenance_requests', 'user_id', 'reported_by');
        $this->copyLegacyColumn('work_orders', 'request_id', 'maintenance_request_id');
        $this->copyLegacyColumn('spare_parts', 'stock', 'stock_quantity');

        if (
            in_array('location_id', $added['maintenance_requests'], true)
            && Schema::hasColumn('assets', 'location_id')
        ) {
            DB::table('maintenance_requests')
                ->join('assets', 'assets.id', '=', 'maintenance_requests.asset_id')
                ->whereNull('maintenance_requests.location_id')
                ->update(['maintenance_requests.location_id' => DB::raw('assets.location_id')]);
        }

        if (
            in_array('created_by', $added['work_orders'], true)
            && Schema::hasColumn('maintenance_requests', 'reported_by')
        ) {
            DB::table('work_orders')
                ->join('maintenance_requests', 'maintenance_requests.id', '=', 'work_orders.maintenance_request_id')
                ->whereNull('work_orders.created_by')
                ->update(['work_orders.created_by' => DB::raw('maintenance_requests.reported_by')]);
        }

        if (
            in_array('title', $added['work_orders'], true)
            && Schema::hasColumn('maintenance_requests', 'title')
        ) {
            DB::table('work_orders')
                ->join('maintenance_requests', 'maintenance_requests.id', '=', 'work_orders.maintenance_request_id')
                ->whereNull('work_orders.title')
                ->update(['work_orders.title' => DB::raw('maintenance_requests.title')]);
        }

        if (Schema::hasColumn('maintenance_schedules', 'scheduled_date')) {
            $this->copyLegacyColumn('maintenance_schedules', 'scheduled_date', 'start_date');
            $this->copyLegacyColumn('maintenance_schedules', 'scheduled_date', 'next_due_date');
        }

        $this->fillGeneratedCodes('buildings', 'building_code', 'BLD');
        $this->fillGeneratedCodes('locations', 'location_code', 'LOC');
        $this->fillGeneratedCodes('technicians', 'employee_code', 'TECH');
        $this->fillGeneratedCodes('maintenance_requests', 'request_code', 'REQ');
        $this->fillGeneratedCodes('work_orders', 'work_order_code', 'WO');
        $this->fillGeneratedCodes('spare_parts', 'part_code', 'PART');

        $this->fillMissingText('maintenance_requests', 'title', 'Imported maintenance request');
        $this->fillMissingText('maintenance_requests', 'description', '');
        $this->fillMissingText('work_orders', 'title', 'Imported work order');
        $this->fillMissingText('maintenance_schedules', 'title', 'Imported maintenance schedule');

        if (Schema::hasColumn('maintenance_logs', 'logged_at') && Schema::hasColumn('maintenance_logs', 'created_at')) {
            DB::table('maintenance_logs')
                ->whereNull('logged_at')
                ->update(['logged_at' => DB::raw('created_at')]);
        }

        $this->addForeignKeyIfAdded($added, 'assets', 'asset_category_id', 'asset_categories', 'restrict');
        $this->addForeignKeyIfAdded($added, 'technicians', 'user_id', 'users', 'null');
        $this->addForeignKeyIfAdded($added, 'maintenance_requests', 'location_id', 'locations', 'restrict');
        $this->addForeignKeyIfAdded($added, 'maintenance_requests', 'reported_by', 'users', 'restrict');
        $this->addForeignKeyIfAdded($added, 'maintenance_requests', 'reviewed_by', 'users', 'null');
        $this->addForeignKeyIfAdded($added, 'work_orders', 'maintenance_request_id', 'maintenance_requests', 'restrict');
        $this->addForeignKeyIfAdded($added, 'work_orders', 'created_by', 'users', 'restrict');
        $this->addForeignKeyIfAdded($added, 'work_orders', 'verified_by', 'users', 'null');
        $this->addForeignKeyIfAdded($added, 'maintenance_schedules', 'assigned_technician_id', 'technicians', 'null');
        $this->addForeignKeyIfAdded($added, 'maintenance_logs', 'user_id', 'users', 'null');
    }

    public function down(): void
    {
        // Legacy columns and copied data are intentionally retained on rollback.
    }

    private function addMissingColumns(string $tableName, array $columns): array
    {
        $missing = array_filter(
            array_keys($columns),
            static fn (string $column): bool => ! Schema::hasColumn($tableName, $column)
        );

        if ($missing !== []) {
            Schema::table($tableName, static function (Blueprint $table) use ($columns, $missing): void {
                foreach ($missing as $column) {
                    $columns[$column]($table);
                }
            });
        }

        return array_values($missing);
    }

    private function copyLegacyColumn(string $tableName, string $source, string $target): void
    {
        if (Schema::hasColumn($tableName, $source) && Schema::hasColumn($tableName, $target)) {
            DB::table($tableName)
                ->whereNull($target)
                ->update([$target => DB::raw($source)]);
        }
    }

    private function fillGeneratedCodes(string $tableName, string $column, string $prefix): void
    {
        foreach (DB::table($tableName)->whereNull($column)->orderBy('id')->get(['id']) as $row) {
            DB::table($tableName)
                ->where('id', $row->id)
                ->update([$column => sprintf('%s-%06d', $prefix, $row->id)]);
        }
    }

    private function fillMissingText(string $tableName, string $column, string $value): void
    {
        if (Schema::hasColumn($tableName, $column)) {
            DB::table($tableName)
                ->whereNull($column)
                ->update([$column => $value]);
        }
    }

    private function addForeignKeyIfAdded(
        array $added,
        string $tableName,
        string $column,
        string $relatedTable,
        string $deleteAction
    ): void {
        if (! in_array($column, $added[$tableName] ?? [], true)) {
            return;
        }

        Schema::table($tableName, static function (Blueprint $table) use ($column, $relatedTable, $deleteAction): void {
            $foreign = $table->foreign($column)->references('id')->on($relatedTable);

            if ($deleteAction === 'null') {
                $foreign->nullOnDelete();
            } else {
                $foreign->restrictOnDelete();
            }
        });
    }
};
