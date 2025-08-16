<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**1.	Product id
2.	Is enabled for coupon
3.	Show this seller coupon
4.	Coupon code
5.	Coupon date range
6.	Coupon amount
7.	Coupon type
8.	Coupon benefit
9.	Coupon instructions

     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('preorder_coupons', function (Blueprint $table) {
            $table->id();
            $table->integer('preorder_product_id');
            $table->tinyInteger('show_seller_coupon')->default(0);
            $table->tinyInteger('is_advance_coupon')->default(0);
            $table->string('coupon_code')->nullable();
            $table->integer('coupon_start_date')->nullable();
            $table->integer('coupon_end_date')->nullable();
            $table->double('coupon_amount')->nullable();
            $table->string('coupon_type')->nullable();
            $table->string('coupon_benefits')->nullable();
            $table->string('coupon_instructions')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preorder_coupons');
    }
};
