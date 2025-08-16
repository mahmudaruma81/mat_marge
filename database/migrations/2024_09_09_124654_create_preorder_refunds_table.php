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
        Schema::create('preorder_refunds', function (Blueprint $table) {
            $table->id();
            $table->integer('preorder_product_id');
            $table->tinyInteger('show_refund_note')->nullable();
            $table->integer('note_id')->nullable()->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preorder_refunds');
    }
};
