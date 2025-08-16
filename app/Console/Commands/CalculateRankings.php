<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\RankingService;

class CalculateRankings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rankings:calculate';


    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate product and seller rankings';


    /**
     * Execute the console command.
     */

    public function handle(RankingService $rankingService)
    {
        $this->info('Calculating rankings...');
        $rankingService->calculateProductRankings();
        $rankingService->calculateSellerRankings();
        $this->info('Rankings calculated successfully.');
    }
}
