<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\ProductAd;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AdsController extends Controller
{
    public function index()
    {
        $ads = ProductAd::with('product')->get();
        return view('backend.ads.index', compact('ads'));
    }

    public function create()
    {
        //dd(get_active_ads());
        return view('backend.ads.create');
    }

    public function store(Request $request)
    {

        //      $validated= $request->validate([
        //         'product_id' => 'required|integer',
        //         'price' => 'required|numeric|min:0',
        //         'banner' => 'required',
        //         'status' => 'required',
        //     ]);
        //    dd($validated);
        // dd($request->all());
        $ad = new ProductAd();
        $ad->seller_id = Auth::user()->id;
        $ad->product_id = $request->product_id;
        $ad->currency_id = $request->currency_id;

        if ($request->advertisement_duration != null) {
            $date_var               = explode(" to ", $request->advertisement_duration);
            $ad->ad_start_date = strtotime($date_var[0]);
            $ad->ad_end_date   = strtotime($date_var[1]);
        }

        //dd($ad->ad_start_date.' '.$ad->ad_end_date.' '.time());


        // Convert timestamps to Carbon instances
        $startDate = Carbon::createFromTimestamp($ad->ad_start_date);
        $endDate = Carbon::createFromTimestamp($ad->ad_end_date);
        //dd($startDate.' '.$endDate);
        // Calculate the difference in days
        $numberOfDays = $endDate->diffInDays($startDate) + 1;

        //dd($numberOfDays * get_setting('ads_cost_per_day', 5));

        $ad->price = $numberOfDays * get_setting('ads_cost_per_day', 5);
        $ad->payment_method = $request->payment_option;
        $ad->banner = $request->banner;
        $ad->status = $request->status;
        $ad->save();
        // flash(translate('Ads Payment successful'))->success();
        // return redirect()->route('seller.ads.index');
        $data['ads_payment_id'] = $ad->id;
        $data['payment_method'] = $request->payment_option;

        $request->session()->put('payment_type', 'ads_payment');
        $request->session()->put('payment_data', $data);

        if ($ad->amount == 0) {
            return $this->ads_payment_done(Session::get('payment_data'), null);
        }

        $decorator = __NAMESPACE__ . '\\Payment\\' . str_replace(' ', '', ucwords(str_replace('_', ' ', $request->payment_option))) . "Controller";
        if (class_exists($decorator)) {
            return (new $decorator)->pay($request);
        }
    }


    public function ads_payment_done($payment_data, $payment)
    {
        $user = auth()->user();
        $seller = $user->shop;
        $ads_id = Session::get('payment_data')['ads_payment_id'];
        $ads = ProductAd::findOrFail($ads_id);
        $ads->status = 1;
        $ads->save();

        // $seller_package_payment = new SellerPackagePayment;
        // $seller_package_payment->user_id = $user->id;
        // $seller_package_payment->seller_package_id = $seller_package->id;
        // $seller_package_payment->amount = $seller_package->amount;
        // $seller_package_payment->payment_method = Session::get('payment_data')['payment_method'];
        // $seller_package_payment->payment_details = $payment;
        // $seller_package_payment->approval = 1;
        // $seller_package_payment->offline_payment = 2;
        // $seller_package_payment->save();

        flash(translate('Ads Payment successful'))->success();
        return redirect()->route('admin.dashboard');
    }

    public function show($id)
    {
        return view('backend.ads.show');
    }

    public function edit($id)
    {
        $ad = ProductAd::find($id);
        return view('backend.ads.edit', compact('ad'));
    }

    public function update(Request $request, $id)
    {
        $ad = ProductAd::find($id);
        $ad->product_id = $request->product_id;
        //$ad->currency_id = $request->currency_id;
        // if ($request->advertisement_duration != null) {
        //     $date_var               = explode(" to ", $request->advertisement_duration);
        //     $ad->ad_start_date = strtotime($date_var[0]);
        //     $ad->ad_end_date   = strtotime($date_var[1]);
        // }

        //$ad->price = $request->price;
        $ad->banner = $request->banner;
        $ad->status = $request->status;
        $ad->update();
        flash(translate('Addvertisment Updated successfully!'))->success();
        return back();
    }
    public function delete($id)
    {
        $ad = ProductAd::find($id);
        $ad->delete();
        flash(translate('Addvertisment Deleted successfully!'))->success();
        return back();
    }

    public function config()
    {
        return view('backend.ads.config');
    }
}
