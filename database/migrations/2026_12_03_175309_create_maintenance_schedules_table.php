<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_schedules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('asset_id')
                ->constrained('assets')
                ->restrictOnDelete();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('assigned_technician_id')
                ->nullable()
                ->constrained('technicians')
                ->nullOnDelete();

            $table->string('title');
            $table->text('description')->nullable();

            $table->string('frequency')->default('monthly');

            $table->date('start_date');
            $table->date('next_due_date');
            $table->date('last_completed_at')->nullable();

            $table->string('status')->default('active');
            $table->unsignedTinyInteger('reminder_days')->default(7);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'next_due_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_schedules');
    }
};