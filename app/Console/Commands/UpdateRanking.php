<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Seller;
use App\Models\Product;

class UpdateRanking extends Command
{
    protected $signature = 'ranking:update';
    protected $description = 'Update ranking scores for sellers and products';

    public function handle()
    {
        $this->updateSellerRanking();
        $this->updateProductRanking();
        $this->info('Ranking updated successfully.');
    }

    private function updateSellerRanking()
    {
        Seller::with(['orders', 'reviews'])->chunk(100, function ($sellers) {
            foreach ($sellers as $seller) {
                $ranking = $this->calculateSellerScore($seller);
                $seller->update(['ranking_score' => $ranking]);
            }
        });
    }

    private function updateProductRanking()
    {
        Product::with(['sales', 'reviews'])->chunk(100, function ($products) {
            foreach ($products as $product) {
                $ranking = $this->calculateProductScore($product);
                $product->update(['ranking_score' => $ranking]);
            }
        });
    }

    private function calculateSellerScore($seller)
    {
        $rating = $seller->reviews()->avg('rating') ?? 0;
        $sales = $seller->orders()->count();
        $responseTime = max(1, $seller->average_response_time);
        $cancellationRate = $seller->canceled_orders / max(1, $seller->orders()->count());

        return ($rating * 40) + ($sales * 30) - ($cancellationRate * 20) - ($responseTime * 10);
    }

    private function calculateProductScore($product)
    {
        $popularity = $product->sales()->count();
        $reviews = $product->reviews()->avg('rating') ?? 0;
        $conversionRate = ($product->clicks > 0) ? ($product->sales()->count() / $product->clicks) : 0;
        $descriptionQuality = strlen($product->description) > 500 ? 10 : 5;

        return ($reviews * 40) + ($popularity * 30) + ($conversionRate * 20) + $descriptionQuality;
    }
}
