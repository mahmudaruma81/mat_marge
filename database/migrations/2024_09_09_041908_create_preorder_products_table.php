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
        Schema::create('preorder_products', function (Blueprint $table) {
            $table->id();
            $table->string('product_name');
            $table->string('product_slug');
            $table->string('added_by');
            $table->integer('user_id')->nullable();
            $table->integer('category_id');
            $table->integer('brand_id')->nullable();
            $table->string('unit');
            $table->float('weight')->default(0);
            $table->integer('min_qty')->default(1);
            $table->string('tags')->nullable();
            $table->string('barcode')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('images')->nullable();
            $table->string('video_provider')->nullable();
            $table->string('video_link')->nullable();
            $table->string('pdf_specification')->nullable();
            $table->longText('description')->nullable();
            $table->string('price_type')->nullable();
            $table->double('unit_price');
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->string('meta_image')->nullable();
            $table->tinyInteger('is_published')->default(1);
            $table->tinyInteger('is_featured')->default(0);
            $table->tinyInteger('is_show_on_homepage')->default(0);
            $table->string('campaign')->nullable();
            $table->integer('club_point')->default(0);
            $table->string('tax_type')->nullable();
            $table->integer('tax_amount')->default(0);
            $table->string('more_products')->nullable();
            $table->string('frequently_bought_type')->nullable();
            $table->string('frequently_bought_product')->nullable();
            $table->string('frequently_bought_category')->nullable();
            $table->integer('discount_start_date')->nullable();
            $table->integer('discount_end_date')->nullable();
            $table->integer('availability_start_date')->nullable();
            $table->integer('availability_end_date')->nullable();
            $table->string('discount_type')->nullable();
            $table->integer('discount')->default(0);
            $table->tinyInteger('add_wholesale_price')->default(0);
            $table->tinyInteger('show_lead_time')->default(0);
            $table->tinyInteger('is_prepayment')->default(0);
            $table->integer('preorder_prepayment_id')->nullable();
            $table->integer('preorder_sample_order_id')->nullable();
            $table->integer('preorder_coupon_id')->nullable();
            $table->integer('preorder_refund_id')->nullable();
            $table->integer('preorder_cashondelivery_id')->nullable();
            $table->integer('preorder_discount_id')->nullable();
            $table->integer('preorder_shipping_id')->nullable();
            $table->integer('preorder_product_tax_id')->nullable();
            $table->integer('preorder_stock_id')->nullable();
            $table->tinyInteger('is_sample_order')->default(0);
            $table->tinyInteger('is_coupon')->default(0);
            $table->tinyInteger('is_Advance_discount')->default(0);
            $table->tinyInteger('is_refundable')->default(0);
            $table->tinyInteger('is_cod')->default(0);
            $table->tinyInteger('is_stock_visibility')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preorder_products');
    }
};
