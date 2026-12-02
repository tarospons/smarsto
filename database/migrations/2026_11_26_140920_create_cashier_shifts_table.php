<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cashier_shifts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cashier_user_id');
            $table->string('shift_name', 50);
            $table->timestamp('start_time');
            $table->timestamp('end_time')->nullable();
            $table->decimal('initial_cash', 12, 2)->default(0);
            $table->decimal('total_cash_sales', 12, 2)->default(0);
            $table->decimal('total_qris_sales', 12, 2)->default(0);
            $table->decimal('actual_cash_end', 12, 2)->nullable();
            $table->enum('status', ['ACTIVE', 'CLOSED'])->default('ACTIVE');

            $table->foreign('cashier_user_id', 'fk_cashier_shifts_user')
                ->references('id')
                ->on('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cashier_shifts');
    }
};
