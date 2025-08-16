<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdController extends Controller
{
    public function index(Request $request)
    {
        $col_name = null;
        $query = null;
        $sort_search = $request->search;
        $ads = Ad::with(['products', 'seller', 'clicks', 'impressions']);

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
        return view('backend.ads.ad.index', compact('ads', 'col_name', 'query', 'sort_search'));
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

        for ($i = 1; $i <= 12; $i++) {
            $month = date('Y-m', strtotime(date('Y-m-01') . " $i months" . " -12 months"));
            $last_12_months[] = date('M Y', strtotime($month));
            if (count($ad->clicks) > 0) {
                $clicks[] = in_array($month, $clicks_data->pluck('month')->toArray()) ? $clicks_data->where('month', $month)->first()->click_count : 0;
            }
            if (count($ad->impressions) > 0) {
                $impressions[] = in_array($month, $impressions_data->pluck('month')->toArray()) ? $impressions_data->where('month', $month)->first()->impression_count : 0;
            }
        }

        // ======================================================
        $ad = Ad::findOrFail($id);

        // Initialize empty collections to avoid undefined variable errors
        $clicks_data = collect();
        $impressions_data = collect();
        $order_data = collect();

        $last_12_months = [];
        $clicks = [];
        $impressions = [];
        $orders = [];
        $revenue = [];
        $quantities = [];

        // Clicks
        if ($ad->clicks->isNotEmpty()) {
            $clicks_data = $ad->clicks->toQuery()
                ->where('created_at', '>=', now()->subMonths(12))
                ->groupByRaw('DATE_FORMAT(created_at, "%Y-%m")')
                ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as click_count')
                ->get();
        }

        // Impressions
        if ($ad->impressions->isNotEmpty()) {
            $impressions_data = $ad->impressions->toQuery()
                ->where('created_at', '>=', now()->subMonths(12))
                ->groupByRaw('DATE_FORMAT(created_at, "%Y-%m")')
                ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as impression_count')
                ->get();
        }

        // Orders and Revenue from order_details
        $order_data = DB::table('order_details')
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month')
            ->selectRaw('COUNT(*) as order_count')
            ->selectRaw('SUM(quantity) as total_quantity')
            ->selectRaw('SUM(price * quantity) as revenue')
            ->where('ad_id', $ad->id)
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupByRaw('DATE_FORMAT(created_at, "%Y-%m")')
            ->get();

        // Generate past 12 months with fallback values
        for ($i = 1; $i <= 12; $i++) {
            $month = date('Y-m', strtotime(date('Y-m-01') . " $i months -12 months"));
            $last_12_months[] = date('M Y', strtotime($month));

            $clicks[] = $clicks_data->firstWhere('month', $month)->click_count ?? 0;
            $impressions[] = $impressions_data->firstWhere('month', $month)->impression_count ?? 0;
            $orders[] = $order_data->firstWhere('month', $month)->order_count ?? 0;
            $revenue[] = (float) ($order_data->firstWhere('month', $month)->revenue ?? 0);
            $quantities[] = (int) ($order_data->firstWhere('month', $month)->total_quantity ?? 0);
        }



        return view('backend.ads.ad.show', compact('ad', 'last_12_months', 'clicks', 'impressions', 'orders', 'revenue' , 'quantities'));
    }

    // update approval
    public function approval(Request $request)
    {
        Ad::findOrFail($request->id)->update(['status' => $request->status]);
        return 1;
    }

    // update featured
    public function featured(Request $request)
    {
        Ad::findOrFail($request->id)->update(['featured' => $request->status]);
        return 1;
    }

    // give feedback
    public function give_feedback(Request $request, $id)
    {
        $request->validate([
            'feedback' => 'required|string|max:255',
        ]);

        $ad = Ad::findOrFail($id);
        if ($ad->feedback != null) {
            flash(translate('Feedback already given!'))->error();
            return back();
        }

        $ad->note = $request->feedback;
        $ad->save();

        flash(translate('Feedback submitted successfully'))->success();
        return back();
    }
}
