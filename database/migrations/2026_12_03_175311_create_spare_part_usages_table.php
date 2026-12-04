<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spare_part_usages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('work_order_id')
                ->constrained('work_orders')
                ->cascadeOnDelete();

            $table->foreignId('spare_part_id')
                ->constrained('spare_parts')
                ->restrictOnDelete();

            $table->unsignedInteger('quantity');
            $table->decimal('unit_cost', 15, 2);

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique(['work_order_id', 'spare_part_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spare_part_usages');
    }
};