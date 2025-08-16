<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\PreventDemoModeChanges;

class Shop extends Model
{
    use PreventDemoModeChanges;

    protected $with = ['user'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function seller_package(){
        return $this->belongsTo(SellerPackage::class);
    }
    public function followers(){
        return $this->hasMany(FollowSeller::class);
    }

    public function scopeRanked($query)
    {
        return $query->select('shops.*', 'seller_rankings.total_score')
        ->join('seller_rankings', 'shops.id', '=', 'seller_rankings.seller_id')
        ->where('shops.verification_status', 1)
        ->orderByDesc('seller_rankings.total_score');
    }
}
