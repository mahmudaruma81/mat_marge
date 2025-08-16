<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SellerRanking extends Model
{
    use HasFactory;
    protected $fillable = [
        'seller_id',
        'customer_rating',
        'sales_volume',
        'popularity_score',
        'description_quality_score',
        'smart_pricing_score',
        'seller_engagement_score',
        'ad_score',
        'total_score'
    ];
}
