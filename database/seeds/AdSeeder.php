<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Ad;
use App\Models\AdTarget;
use App\Models\AdImpression;
use App\Models\AdClick;

class AdSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Ad::factory()
        ->count(10)
        ->create()
        ->each(function ($ad) {
            // Create random keywords
            AdTarget::factory()->count(rand(1, 3))->create(['ad_id' => $ad->id]);

            // Simulate impressions (only for CPM)
            if ($ad->type === 'CPM') {
                AdImpression::factory()->count(rand(500, 1000))->create(['ad_id' => $ad->id]);
            }

            // Simulate clicks (only for CPC)
            if ($ad->type === 'CPC') {
                AdClick::factory()->count(rand(10, 50))->create(['ad_id' => $ad->id]);
            }
        });
    }
}
