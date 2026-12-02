<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('menu_id');
            $table->string('menu_name', 100);
            $table->decimal('price', 12, 2);
            $table->integer('quantity');
            $table->string('item_notes', 255)->nullable();
            $table->decimal('subtotal', 12, 2);

            $table->foreign('order_id', 'fk_order_items_order')
                ->references('id')
                ->on('orders')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('menu_id', 'fk_order_items_menu')
                ->references('id')
                ->on('menus')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
