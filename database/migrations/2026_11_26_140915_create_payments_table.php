<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id')->unique();
            $table->enum('payment_method', ['TUNAI', 'QRIS']);

            $table->enum('payment_status', [
                'PENDING',
                'PAID',
                'EXPIRED',
                'CANCELLED'
            ])->default('PENDING');

            $table->decimal('amount_due', 12, 2);
            $table->decimal('cash_received', 12, 2)->nullable();
            $table->decimal('cash_change', 12, 2)->nullable();
            $table->string('qris_reference', 100)->nullable();
            $table->timestamp('paid_at')->nullable();

            $table->timestamp('created_at')
                ->nullable()
                ->useCurrent();

            $table->foreign('order_id', 'fk_payments_order')
                ->references('id')
                ->on('orders')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
