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
        Schema::create('ads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('seller_id');
            $table->enum('type', ['CPM', 'CPC']);
            $table->decimal('bid_amount', 10, 2); // per click or per 1000 impressions
            $table->decimal('total_spent', 10, 2)->default(0);
            $table->integer('total_clicks')->default(0);
            $table->integer('total_impressions')->default(0);
            $table->enum('banner_size', ['970x250', '320x580'])->nullable();
            $table->string('banner')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('status')->default(false);
            $table->boolean('featured')->default(false);
            $table->text('note')->nullable();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ads');
    }
};
