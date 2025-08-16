<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class ProductAd extends Model
{
    use HasFactory;
    protected $fillable = ['seller_id', 'product_id', 'currency_id', 'price','banner','status'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
