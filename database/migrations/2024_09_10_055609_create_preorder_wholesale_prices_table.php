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
        Schema::create('preorder_wholesale_prices', function (Blueprint $table) {
            $table->id();
            $table->integer('preorder_product_id');
            $table->integer('wholesale_min_qty')->nullable();
            $table->integer('wholesale_max_qty')->nullable();
            $table->double('wholesale_price')->nullable();
            $table->integer('wholesale_lead_time')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preorder_wholesale_prices');
    }
};
