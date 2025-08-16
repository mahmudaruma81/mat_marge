<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\Category;
use App\Models\Product;
use App\Services\AdService;
use Illuminate\Http\Request;

class AdController extends Controller
{
    protected $adService;

    public function __construct(AdService $adService)
    {
        $this->adService = $adService;
    }

    // Display a listing of the ads
    public function index(Request $request)
    {
        $col_name = null;
        $query = null;
        $sort_search = $request->search;
        $ads = Ad::query()
            ->where('seller_id', auth()->id())
            ->with(['products', 'clicks', 'impressions']);

        if ($request->type != null) {
            $var = explode(",", $request->type);
            $col_name = $var[0];
            $query = $var[1];
            $ads = $ads->orderBy($col_name, $query);
        }
        if ($sort_search != null) {
            $ads = $ads->where('name', 'like', '%' . $sort_search . '%');
        }
        $ads = $ads->orderBy('created_at', 'desc')->paginate(15);
        return view('seller.ads.ad.index', compact('ads', 'col_name', 'query', 'sort_search'));
    }

    // Ad create page
    public function create()
    {
        $products = Product::where('user_id',auth()->user()->id)->get();
        $categories = Category::where('parent_id', 0)
            ->with('childrenCategories')
            ->get();
        return view('seller.ads.ad.create', compact('products', 'categories'));
    }

    // Create an ad campaign
    public function store(Request $request)
    {
        $request->validate([
            'name'                   => 'required|string',
            "product_id"             => "required|array",
            'type'                   => 'required|in:CPM,CPC',
            'bid_amount'             => 'required|numeric|min:0',
            'is_active'              => 'required',
            'advertisement_duration' => 'required',
        ],[
           'is_active.required'      => 'Ads Status field is required'
        ]);

        $user = auth()->user();
        // Check if balance is sufficient
        if ($user->balance < $request->bid_amount) {
            return redirect()->back()->withErrors([
                'message' => 'Insufficient balance to create this ad.',
            ]);
        }

        $ad = new Ad();
        $ad->seller_id = $user->id;
        $ad->name = $request->name;
        $ad->description = $request->description;
        $ad->type = $request->type;
        $ad->bid_amount = $request->bid_amount;
        $ad->total_spent = $request->bid_amount;
        $ad->banner_size = $request->banner_size;
        $ad->banner = $request->banner;
        $ad->is_active = $request->is_active;

        if ($request->advertisement_duration != null) {
            $date_var      = explode(" to ", $request->advertisement_duration);
            $ad->starts_at = date('Y-m-d H:m:s', strtotime($date_var[0]));
            $ad->ends_at   =  date('Y-m-d H:m:s', strtotime($date_var[1]));
        }

        if($ad->save()){
            $ad->products()->attach($request->product_id);
            $ad->categories()->attach($request->category_id);
        }

        flash(translate('Ad created successfully'))->success();
        return redirect()->route('seller.ads.index');
    }

    // Get ad details
    public function show($id)
    {
        $ad = Ad::findOrFail($id);
        $last_12_months = [];
        $clicks = [];
        $impressions = [];
        if (count($ad->clicks) > 0) {
            $clicks_data = $ad->clicks->toQuery()
                        ->groupByRaw('DATE_FORMAT(created_at,\'%Y-%m\')')
                        ->selectRaw('DATE_FORMAT(created_at,\'%Y-%m\') as month, count(DATE_FORMAT(created_at,\'%M %Y\')) as click_count')
                        ->where('created_at', '>=', now()->subMonths(12))
                        ->get();
        }
        if (count($ad->impressions) > 0) {
            $impressions_data = $ad->impressions->toQuery()
                        ->groupByRaw('DATE_FORMAT(created_at,\'%Y-%m\')')
                        ->selectRaw('DATE_FORMAT(created_at,\'%Y-%m\') as month, count(DATE_FORMAT(created_at,\'%M %Y\')) as impression_count')
                        ->where('created_at', '>=', now()->subMonths(12))
                        ->get();
        }

        for ($i = 1; $i <= 12; $i++)
        {
            $month = date('Y-m', strtotime(date('Y-m-01') . " $i months". " -12 months"));
            $last_12_months[] = date('M Y', strtotime($month));
            if (count($ad->clicks) > 0) {
                $clicks[] = in_array($month, $clicks_data->pluck('month')->toArray()) ? $clicks_data->where('month', $month)->first()->click_count : 0;
            }
            if (count($ad->impressions) > 0) {
                $impressions[] = in_array($month, $impressions_data->pluck('month')->toArray()) ? $impressions_data->where('month', $month)->first()->impression_count : 0;
            }
        }
        return view('seller.ads.ad.show', compact('ad', 'last_12_months','clicks', 'impressions'));
    }

    // edit ad
    public function edit($id)
    {
        $ad = Ad::findOrFail($id);
        $products = Product::where('user_id',auth()->user()->id)->get();
        $categories = Category::where('parent_id', 0)
            ->with('childrenCategories')
            ->get();
        return view('seller.ads.ad.edit', compact('ad', 'products', 'categories'));
    }

    // Update an ad
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'                   => 'required|string',
            "product_id"             => "required|array",
            'type'                   => 'required|in:CPM,CPC',
            'bid_amount'             => 'required|numeric|min:0',
            'is_active'              => 'required',
            'advertisement_duration' => 'required',
        ],[
           'is_active.required'      => 'Ads Status field is required'
        ]);

        $user = auth()->user();
        // Check if balance is sufficient
        // if ($user->balance < $request->bid_amount) {
        //     return redirect()->back()->withErrors([
        //         'message' => 'Insufficient balance to create this ad.',
        //     ]);
        // }

        $ad = Ad::findOrFail($id);
        $ad->seller_id = $user->id;
        $ad->name = $request->name;
        $ad->description = $request->description;
        $ad->type = $request->type;
        $ad->bid_amount = $request->bid_amount;
        $ad->total_spent += $request->bid_amount;
        $ad->banner_size = $request->banner_size;
        $ad->banner = $request->banner;
        $ad->is_active = $request->is_active;

        if ($request->advertisement_duration != null) {
            $date_var      = explode(" to ", $request->advertisement_duration);
            $ad->starts_at = date('Y-m-d H:m:s', strtotime($date_var[0]));
            $ad->ends_at   =  date('Y-m-d H:m:s', strtotime($date_var[1]));
        }

        if($ad->save()){
            $ad->products()->sync($request->product_id);
            $ad->categories()->sync($request->category_id);
        }

        flash(translate('Ad updated successfully'))->success();
        return redirect()->route('seller.ads.index');
    }
    // Delete an ad
    public function destroy($id)
    {
        $ad = Ad::findOrFail($id);
        $ad->products()->detach();
        $ad->delete();

        flash(translate('Ads deleted successfully'))->success();
        return back();
    }
    // Bulk delete the ads
    public function bulk_product_delete(Request $request)
    {
        if ($request->id) {
            foreach ($request->id as $ad_id) {
                $this->destroy($ad_id);
            }
        }
        return 1;
    }
    // Pause an ad
    public function pause($id)
    {
        $ad = Ad::findOrFail($id);
        $ad->update(['is_active' => false]);

        return response()->json(['message' => 'Ad paused successfully'], 200);
    }
    // Resume an ad
    public function resume($id)
    {
        $ad = Ad::findOrFail($id);
        $ad->update(['is_active' => true]);

        return response()->json(['message' => 'Ad resumed successfully'], 200);
    }
    // Get ad statistics
    public function statistics($id)
    {
        // $ad = Ad::findOrFail($id);
        // $statistics = $this->adService->getAdStatistics($ad);

        // return response()->json($statistics);
    }
    // Get ad performance
    public function performance($id)
    {
        // $ad = Ad::findOrFail($id);
        // $performance = $this->adService->getAdPerformance($ad);

        // return response()->json($performance);
    }

    // Log an impression (CPM)
    public function logImpression($id, Request $request)
    {
        $ad = Ad::findOrFail($id);
        $this->adService->trackImpression($ad, $request);

        return response()->json(['message' => 'Impression logged'], 200);
    }

    // Log a click (CPC)
    public function logClick($id, Request $request)
    {
        $ad = Ad::findOrFail($id);
        $this->adService->trackClick($ad, $request);

        return response()->json(['message' => 'Click logged'], 200);
    }
}
