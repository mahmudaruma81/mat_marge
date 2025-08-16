<?php

namespace App\Http\Controllers;

use App\Models\AffiliateLog;
use Illuminate\Http\Request;
use App\Models\SellerPackagePayment;
use App\Models\SellerPackage;
use App\Models\User;

class SellerPackagePaymentController extends Controller
{
    public function __construct() {
        // Staff Permission Check
        $this->middleware(['permission:view_all_offline_seller_package_payments'])->only('offline_payment_request');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    public function offline_payment_request(){
        $package_payment_requests = SellerPackagePayment::where('offline_payment',1)->orderBy('id', 'desc')->paginate(10);
        return view('manual_payment_methods.seller_package_payment_request', compact('package_payment_requests'));
    }

    public function offline_payment_approval(Request $request)
    {
        $package_payment    = SellerPackagePayment::findOrFail($request->id);
        $package_details    = SellerPackage::findOrFail($package_payment->seller_package_id);
        $package_payment->approval      = $request->status;
        if($package_payment->save()){
            $seller                                 = $package_payment->user->shop;
            $seller->seller_package_id              = $package_payment->seller_package_id;
            $seller->product_upload_limit           = $package_details->product_upload_limit;
            $seller->package_invalid_at             = date('Y-m-d', strtotime( $seller->package_invalid_at. ' +'. $package_details->duration .'days'));
            if($seller->save()){
                if (addon_is_activated('affiliate_system')){
                    $user = $package_payment->user;
                    if ($user->referred_by != null) {
                        if(AffiliateLog::where('user_id', $user->id)->where('referred_by_user', $user->referred_by)->first() == null){
                            $amount = 0;
                            $affiliate_user_info = User::findOrFail($user->referred_by)->shop;
                            if (get_setting('seller_affiliation') == 'global'){
                                $amount = get_setting('seller_affiliate_amount') != null ? get_setting('seller_affiliate_amount') : $amount ;
                            }else if (get_setting('seller_affiliation') == 'specific'){
                                $amount = $affiliate_user_info->affiliate_amount;
                            }

                            $affiliate_log                      = new AffiliateLog();
                            $affiliate_log->user_id             = $user->id;
                            $affiliate_log->referred_by_user    = $user->referred_by;
                            $affiliate_log->amount              = $amount;
                            $affiliate_log->affiliate_type      = 'seller_first_package_purchase';
                            $affiliate_log->save();

                            $affiliate_user_info->affiliate_balance = $affiliate_user_info->affiliate_balance + $amount;
                            $affiliate_user_info->save();
                        }
                    }
                }
                return 1;
            }
        }
        return 0;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
