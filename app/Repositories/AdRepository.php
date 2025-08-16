<?php

namespace App\Repositories;


namespace App\Repositories;

use App\Models\Ad;
use App\Models\AdTarget;
use App\Models\AdImpression;
use App\Models\AdClick;
use App\Models\AdTransaction;

class AdRepository
{

    public function create(array $data)
    {
        $ad = Ad::create([
            'product_id'   => $data['product_id'],
            'seller_id'    => $data['seller_id'],
            'type'         => $data['type'],
            'bid_amount'   => $data['bid_amount'],
            'total_spent'  => $data['total_spent'],
            'is_active'    => $data['is_active'],
            'status'       => $data['status'],
            'starts_at'    => $data['starts_at'],
            'ends_at'      => $data['ends_at'],
        ]);
    
        // Store ad target keywords (ad_targets table)
        if (!empty($data['keywords'])) {
            foreach ($data['keywords'] as $keyword) {
                $ad->targets()->create(['keyword' => $keyword]);
            }
        }
    
        return $ad->load('targets'); // if you have the relationship
    }

    public function updateCredit(Ad $ad, $amount, $type, $note = null)
    {
        if ($type === 'DEBIT') {
            $ad->decrement('credit_balance', $amount);
        } else {
            $ad->increment('credit_balance', $amount);
        }

        return AdTransaction::create([
            'ad_id' => $ad->id,
            'type' => $type,
            'amount' => $amount,
            'note' => $note,
        ]);
    }

    public function logImpression(Ad $ad, $ip, $userAgent)
    {
        AdImpression::create([
            'ad_id' => $ad->id,
            'viewer_ip' => $ip,
            'user_agent' => $userAgent
        ]);

        return $this->updateCredit($ad, 0.01, 'DEBIT', 'CPM Impression');
    }

    public function logClick(Ad $ad, $ip, $userAgent)
    {
        AdClick::create([
            'ad_id' => $ad->id,
            'viewer_ip' => $ip,
            'user_agent' => $userAgent
        ]);

        return $this->updateCredit($ad, 0.20, 'DEBIT', 'CPC Click');
    }

    public function pauseIfOutOfCredit(Ad $ad)
    {
        if ($ad->credit_balance <= 0 && $ad->is_active) {
            $ad->update(['is_active' => false]);
        }
    }
}
