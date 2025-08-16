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
        Schema::create('preorders', function (Blueprint $table) {
            $table->id();
            $table->integer('product_id');
            $table->integer('user_id');
            $table->integer('address_id')->nullable();
            $table->string('order_code');
            $table->string('user_type')->nullable();
            $table->float('subtotal');
            $table->float('tax');
            $table->float('shipping_cost')->nullable();
            $table->float('shipping_discount')->nullable();
            $table->float('prepayment')->nullable();
            $table->integer('quantity')->nullable();
            $table->string('status')->nullable();
            $table->longText('refund_note')->nullable();
            $table->longText('request_note')->nullable();
            $table->longText('delivery_note')->nullable();
            $table->longText('confirm_note')->nullable();
            $table->string('payment_proof')->nullable();
            $table->string('reference_no')->nullable();
            $table->string('delivery_type')->nullable();
            $table->integer('pickup_point_id')->nullable();
            $table->boolean('request_preorder')->default(0);
            $table->timestamp('request_preorder_time')->default(null);
            $table->boolean('request_preorder_accepted')->default(0);
            $table->timestamp('request_preorder_accepted_time')->default(null);
            $table->boolean('prepayment_confirmation')->default(0);
            $table->timestamp('prepayment_confirmation_time')->default(null);
            $table->boolean('prepayment_confirmation_accepted')->default(0);
            $table->timestamp('prepayment_confirmation_accepted_time')->default(null);
            $table->boolean('final_order')->default(0);
            $table->boolean('in_shipping')->default(0);
            $table->boolean('is_delivered')->default(0);
            $table->boolean('is_refund')->default(0);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preorders');
    }
};
