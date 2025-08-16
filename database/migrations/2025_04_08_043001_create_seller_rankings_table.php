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
        Schema::create('seller_rankings', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seller_rankings');
    }
};

// CREATE TABLE seller_rankings (
//     id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
//     seller_id BIGINT UNSIGNED,
//     customer_rating DECIMAL(5,2) DEFAULT 0,
//     sales_volume INT DEFAULT 0,
//     response_time DECIMAL(5,2) DEFAULT 0,
//     cancellation_rate DECIMAL(5,2) DEFAULT 0,
//     popularity_score INT DEFAULT 0,
//     engagement_score DECIMAL(5,2) DEFAULT 0,
//     ad_score DECIMAL(5,2) DEFAULT 0,
//     total_score DECIMAL(6,2) DEFAULT 0,
//     created_at TIMESTAMP NULL,
//     updated_at TIMESTAMP NULL
// );
