<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('preorder_sample_orders', function (Blueprint $table) {
            $table->id();
            $table->integer('preorder_product_id');
            $table->string('sample_price_type')->nullable();
            $table->double('sample_price')->nullable();
            $table->integer('delivery_day')->nullable();
            $table->tinyInteger('is_prepayment_nedded')->default(0);
            $table->double('sample_order_prepayment_amount')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preorder_sample_orders');
    }
};
