<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**4.	Product id
5.	Stock visibility
6.	Stock visibility state
7.	Current stock
8.	Low stock
9.	Low stock warning
10.	Custom order display
11.	Preorder quantity
12.	Final order quantity

     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('preorder_stocks', function (Blueprint $table) {
            $table->id();
            $table->integer('preorder_product_id');
            $table->string('stock_visibility_state')->nullable();
            $table->integer('current_stock')->nullable();
            $table->integer('low_stock_stock')->nullable();
            $table->tinyInteger('is_low_stock_warning')->nullable();
            $table->tinyInteger('is_custom_order_show')->nullable();
            $table->integer('preorder_quantity')->nullable();
            $table->integer('final_order_quantity')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preorder_stocks');
    }
};
