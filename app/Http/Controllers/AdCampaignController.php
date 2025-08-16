<?php

namespace App\Http\Controllers;

use App\Models\AdCampaign;
use Illuminate\Http\Request;

class AdCampaignController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
    $validated = $request->validate([
        'product_id' => 'required|exists:products,id',
        'campaign_name' => 'required|string',
        'type' => 'required|in:CPM,CPC',
        'bid_amount' => 'required|numeric|min:0.01',
        'target_keyword' => 'nullable|string',
    ]);

    $sellerId = auth()->id();

    $campaign = AdCampaign::create([
        'seller_id' => $sellerId,
        ...$validated
    ]);

    return response()->json(['message' => 'Campaign created', 'data' => $campaign], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(AdCampaign $adCampaign)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AdCampaign $adCampaign)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AdCampaign $adCampaign)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AdCampaign $adCampaign)
    {
        //
    }
}
