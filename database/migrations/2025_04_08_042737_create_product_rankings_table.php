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
        Schema::create('product_rankings', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_rankings');
    }
};


// CREATE TABLE product_rankings (
//     id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
//     product_id BIGINT UNSIGNED,
//     customer_rating DECIMAL(5,2) DEFAULT 0,
//     sales_volume INT DEFAULT 0,
//     popularity_score INT DEFAULT 0,
//     description_quality_score DECIMAL(5,2) DEFAULT 0,
//     smart_pricing_score DECIMAL(5,2) DEFAULT 0,
//     seller_engagement_score DECIMAL(5,2) DEFAULT 0,
//     ad_score DECIMAL(5,2) DEFAULT 0,
//     total_score DECIMAL(6,2) DEFAULT 0,
//     created_at TIMESTAMP NULL,
//     updated_at TIMESTAMP NULL
// );
