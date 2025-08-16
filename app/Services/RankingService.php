<?php 

namespace App\Services;

use App\Models\Product;
use App\Models\Order;
use App\Models\Seller;
use App\Models\Conversation;
use App\Models\ProductQuery;
use App\Models\ProductRanking;
use App\Models\SellerRanking;
use Carbon\Carbon;
use DB;

class RankingService
{
    public function calculateProductRankings()
    {
        $products = Product::with(['reviews', 'orderDetails'])->get();

        foreach ($products as $product) {
            $rating = $product->reviews()->avg('rating') ?? 0;
            $sales = $product->orderDetails()->where('delivery_status', 'delivered')->count();
            $popularity = $product->views ?? 0;
            $descScore = $this->evaluateDescriptionQuality($product);
            $pricingScore = $this->evaluateSmartPricing($product);
            $engagementScore = $this->calculateSellerEngagement($product->user_id); // seller_id

            $total = (
                $rating * 0.40 +
                $sales * 0.20 +
                $popularity * 0.15 +
                $descScore * 0.05 +
                $pricingScore * 0.05 +
                $engagementScore * 0.05
            );

            ProductRanking::updateOrCreate(
                ['product_id' => $product->id],
                [
                    'customer_rating' => $rating,
                    'sales_volume' => $sales,
                    'popularity_score' => $popularity,
                    'description_quality_score' => $descScore,
                    'smart_pricing_score' => $pricingScore,
                    'seller_engagement_score' => $engagementScore,
                    'total_score' => $total
                ]
            );
        }
    }

    public function calculateSellerRankings()
    {
        $sellers = Seller::all();

        foreach ($sellers as $seller) {
            $rating = $seller->products()->with('reviews')->get()->pluck('reviews')->flatten()->avg('rating') ?? 0;
            $sales = Order::where('seller_id', $seller->id)->where('delivery_status', 'delivered')->count();
            $responseTime = $this->calculateResponseTime($seller->id);
            $cancelRate = $this->calculateCancellationRate($seller->id);
            $popularity = $seller->followers_count ?? 0;
            $engagement = $this->calculateSellerEngagement($seller->id);

            $total = (
                $rating * 0.40 +
                $sales * 0.20 +
                $responseTime * 0.10 +
                (100 - $cancelRate) * 0.10 +
                $popularity * 0.15 +
                $engagement * 0.05
            );

            SellerRanking::updateOrCreate(
                ['seller_id' => $seller->id],
                [
                    'customer_rating' => $rating,
                    'sales_volume' => $sales,
                    'response_time' => $responseTime,
                    'cancellation_rate' => $cancelRate,
                    'popularity_score' => $popularity,
                    'engagement_score' => $engagement,
                    'total_score' => $total
                ]
            );
        }
    }

    private function evaluateDescriptionQuality($product)
    {
        $descLength = strlen(strip_tags($product->description));
        $imageCount = count( explode(',', $product->photos) ?? []);
        return min(($descLength / 500 + $imageCount / 3), 1) * 100;
    }

    private function evaluateSmartPricing($product)
    {
        // Placeholder logic: compares to average category price
        $avg = Product::where('category_id', $product->category_id)->avg('unit_price');
        if (!$avg || $avg == 0) return 100;
        return 100 - min(abs($product->unit_price - $avg) / $avg * 100, 100);
    }

    private function calculateSellerEngagement($sellerId)
    {
        $messageCount = Conversation::where('receiver_id', $sellerId)->count();
        $queryCount = ProductQuery::where('seller_id', $sellerId)->whereNotNull('reply')->count();
        return min(($messageCount + $queryCount) / 10, 1) * 100;
    }

    private function calculateResponseTime($sellerId)
    {
        $conversations = Conversation::where('receiver_id', $sellerId)->get();
        $responseTimes = [];

        foreach ($conversations as $conv) {
            $time = $conv->updated_at->diffInMinutes($conv->created_at);
            $responseTimes[] = $time;
        }

        $avg = count($responseTimes) ? array_sum($responseTimes) / count($responseTimes) : 0;
        return max(0, 100 - min($avg, 100)); // inverse logic: lower time is better
    }

    private function calculateCancellationRate($sellerId)
    {
        $total = Order::where('seller_id', $sellerId)->count();
        $cancelled = Order::where('seller_id', $sellerId)->where('delivery_status', 'cancelled')->count();
        return $total ? ($cancelled / $total * 100) : 0;
    }
}
