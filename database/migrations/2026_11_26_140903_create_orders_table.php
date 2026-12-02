<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 50)->unique();
            $table->string('queue_number', 10)->nullable();
            $table->enum('order_source', ['APP', 'POS']);
            $table->enum('customer_type', ['MEMBER', 'WALK_IN']);
            $table->unsignedBigInteger('member_id')->nullable();
            $table->unsignedBigInteger('cashier_user_id')->nullable();

            $table->enum('pickup_time', [
                'ISTIRAHAT_1',
                'ISTIRAHAT_2'
            ])->nullable();

            $table->enum('fulfillment_status', [
                'MENUNGGU_PEMBAYARAN',
                'MENUNGGU_ANTREAN',
                'SEDANG_DISIAPKAN',
                'SIAP_DIAMBIL',
                'SELESAI',
                'DIBATALKAN'
            ])->default('MENUNGGU_PEMBAYARAN');

            $table->decimal('total_amount', 12, 2)->default(0);
            $table->text('notes')->nullable();

            $table->timestamp('created_at')
                ->nullable()
                ->useCurrent();

            $table->timestamp('updated_at')
                ->nullable()
                ->useCurrent()
                ->useCurrentOnUpdate();

            $table->index('queue_number', 'idx_orders_queue_number');
            $table->index('member_id', 'idx_orders_member_id');
            $table->index('cashier_user_id', 'idx_orders_cashier_user_id');

            $table->foreign('member_id', 'fk_orders_member')
                ->references('id')
                ->on('members')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->foreign('cashier_user_id', 'fk_orders_cashier')
                ->references('id')
                ->on('users')
                ->cascadeOnUpdate()
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
