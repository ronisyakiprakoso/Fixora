<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spare_part_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('spare_part_id')
                ->constrained('spare_parts')
                ->restrictOnDelete();

            $table->foreignId('work_order_id')
                ->nullable()
                ->constrained('work_orders')
                ->nullOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('transaction_type');
            $table->unsignedInteger('quantity');

            $table->decimal('unit_cost', 15, 2)->nullable();

            $table->string('reference')->nullable();
            $table->text('notes')->nullable();

            $table->dateTime('occurred_at');

            $table->timestamps();

            $table->index(['spare_part_id', 'transaction_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spare_part_transactions');
    }
};
