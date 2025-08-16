<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Ad;
use App\Models\Product;
use App\Models\Seller;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ad>
 */
class AdFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::inRandomOrder()->first()->id ?? 1,
            'seller_id' => Seller::inRandomOrder()->first()->id ?? 1,
            'type' => $this->faker->randomElement(['CPM', 'CPC']),
            'bid_amount' => $this->faker->randomFloat(2, 0.01, 0.5),
            'credit_balance' => $this->faker->randomFloat(2, 5, 50),
            'starts_at' => now(),
            'ends_at' => now()->addDays(7),
            'is_active' => true,
        ];
    }
}
