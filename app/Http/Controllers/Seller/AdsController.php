<?php

namespace App\Http\Controllers\Seller;

use Carbon\Carbon;
use App\Models\Ad;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AdsController extends Controller
{
    public function index()
    {

        $ads = Ad::where('seller_id',Auth::user()->id)->with('products')->get();
        return view('seller.ads.ad.index',compact('ads'));
    }

    public function create()
    {
        $products = Product::where('user_id',auth()->user()->id)->get();
        return view('seller.ads.ad.create', compact('products'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'name'                   => 'required|string',
            "product_id"             => "required|array",
            'type'                   => 'required|string',
            'bid_amount'             => 'required|numeric|min:0',
            'banner_size'            => 'required',
            'banner'                 => 'required',
            'is_active'              => 'required',
            'advertisement_duration' => 'required',
        ],[
           'is_active.required'      => 'Ads Status field is required'
        ]);

        $ad = new Ad();
        $ad->seller_id = Auth::user()->id;
        $ad->name = $request->name;
        $ad->type = $request->type;
        $ad->bid_amount = $request->bid_amount;
        $ad->banner_size = $request->banner_size;
        $ad->banner = $request->banner;
        $ad->is_active = $request->is_active;

        if ($request->advertisement_duration != null) {
            $date_var      = explode(" to ", $request->advertisement_duration);
            $ad->starts_at = date('Y-m-d H:m:s', strtotime($date_var[0]));
            $ad->ends_at   =  date('Y-m-d H:m:s', strtotime($date_var[1]));
        }

        if($ad->save()){
            foreach ($request->product_id as $value) {
                $ad->products()->attach($value);
            }
        }

        flash(translate('Ads Payment successful'))->success();
        return redirect()->route('seller.ads.index');
    }


    public function ads_payment_done($payment_data, $payment)
    {
        $user = auth()->user();
        $seller = $user->shop;
        $ads_id = Session::get('payment_data')['ads_payment_id'];
        $ads = Ad::findOrFail($ads_id);
        $ads->status = 1;
        $ads->payment_status = 1;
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
        return redirect()->route('seller.dashboard');
    }

    public function show($id)
    {
        return view('seller.ads.ad.show');
    }

    public function edit($id)
    {
        $ad = Ad::find($id);
        return view('seller.ads.ad.edit',compact('ad'));
    }

    public function update(Request $request,$id)
    {
        $ad = Ad::find($id);
        $ad->product_id = $request->product_id;
        //$ad->currency_id = $request->currency_id;
        // if ($request->advertisement_duration != null) {
        //     $date_var               = explode(" to ", $request->advertisement_duration);
        //     $ad->ad_start_date = strtotime($date_var[0]);
        //     $ad->ad_end_date   = strtotime($date_var[1]);
        // }

        //$ad->price = $request->price;
        $ad->banner = $request->banner;
        //$ad->status = $request->status;
        $ad->banner_size = $request->banner_size;
        $ad->update();
        flash(translate('Addvertisment Updated successfully!'))->success();
        return back();
    }
    public function delete($id)
    {
        $ad = Ad::find($id);
        $ad->delete();
        flash(translate('Addvertisment Deleted successfully!'))->success();
        return back();
    }

}
