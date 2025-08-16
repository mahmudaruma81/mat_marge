<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('preorder_discounts', function (Blueprint $table) {
            $table->id();
            $table->integer('preorder_product_id');
            $table->string('after_preorder_discount_type')->nullable();
            $table->double('after_preorder_discount_amount')->nullable();
            $table->string('direct_purchase_discount_type')->nullable();
            $table->double('direct_purchase_discount_amount')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preorder_discounts');
    }
};
