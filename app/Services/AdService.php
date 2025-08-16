<?php 


namespace App\Services;

use App\Models\Ad;
use App\Repositories\AdRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AdService
{
    protected $repo;

    public function __construct(AdRepository $repo)
    {
        $this->repo = $repo;
    }

    public function createAd(Request $request)
    {
        return DB::transaction(function () use ($request) {
            $user = auth()->user();
    
            // Check if seller_id matches the authenticated user
            if ((int) $request->seller_id !== $user->id) {
                return redirect()->back()->withErrors([
                    'message' => 'You are not authorized to create an ad for this seller.',
                ]);
            }
    
            // Check if balance is sufficient
            if ($user->balance < $request->bid_amount) {
                return redirect()->back()->withErrors([
                    'message' => 'Insufficient balance to create this ad.',
                ]);
            }
    
            $data = $request->only([
                'product_id',
                'seller_id',
                'type',
                'bid_amount',
                'starts_at',
                'ends_at',
            ]);
    
            $data['is_active'] = true;
            $data['status'] = true;
            $data['total_spent'] = 0;
            $data['keywords'] = $request->keywords ?? [];
    
            $ad = $this->repo->create($data);
    
            return $ad;
        });
    }

    public function trackImpression(Ad $ad, Request $request)
    {
        if ($ad->type === 'CPM' && $ad->is_active) {
            $this->repo->logImpression($ad, $request->ip(), $request->userAgent());
            $this->repo->pauseIfOutOfCredit($ad);
        }
    }

    public function trackClick(Ad $ad, Request $request)
    {
        if ($ad->type === 'CPC' && $ad->is_active) {
            $this->repo->logClick($ad, $request->ip(), $request->userAgent());
            $this->repo->pauseIfOutOfCredit($ad);
        }
    }
}
