<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerPackageController;
use App\Http\Controllers\SellerPackageController;
use App\Http\Controllers\WalletController;
use Illuminate\Http\Request;
use App\Models\CombinedOrder;
use App\Models\CustomerPackage;
use App\Models\SellerPackage;
use App\Models\User;
use App\Models\GpoPayment;
use App\Models\ProductAd;
use App\Models\ProxyPayment;
use Session;
use DB;
use Carbon\Carbon;


class ProxypayController extends Controller
{
  
    private $apikey = 'k2h3akifqbutk5kidexuxmnbpfddhjob';
    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function pay(Request $request)
    {

        //dd($this->getReferences());
        //dd("Still Working On it...");

        $package_id = "";

        $amount = 0;
        if ($request->session()->has('payment_type')) {
            if ($request->session()->get('payment_type') == 'cart_payment') {
                $combined_order = CombinedOrder::findOrFail(Session::get('combined_order_id'));
                $client_reference_id = $combined_order->id;
                $combined_order_id = $combined_order->id;
                $amount = round($combined_order->grand_total);
            } elseif ($request->session()->get('payment_type') == 'wallet_payment') {
                $amount = round($request->session()->get('payment_data')['amount']);
                $client_reference_id = auth()->id();
                $combined_order_id = rand(10000, 99999);
            } elseif ($request->session()->get('payment_type') == 'customer_package_payment') {
                $customer_package = CustomerPackage::findOrFail(Session::get('payment_data')['customer_package_id']);
                $amount = round($customer_package->amount);
                $client_reference_id = auth()->id();
                $combined_order_id = rand(10000, 99999);
                $package_id = $customer_package->id;
            } elseif ($request->session()->get('payment_type') == 'seller_package_payment') {
                $seller_package = SellerPackage::findOrFail(Session::get('payment_data')['seller_package_id']);
                $amount = round($seller_package->amount);
                $client_reference_id = auth()->id();
                $combined_order_id = rand(10000, 99999);
                $package_id = $seller_package->id;
            } elseif ($request->session()->get('payment_type') == 'ads_payment') {
                $ads = ProductAd::findOrFail(Session::get('payment_data')['ads_payment__id']);
                $amount = round($ads->price);
                $client_reference_id = auth()->id();
                $combined_order_id = rand(10000, 99999);
                $package_id = $ads->id;
            }
        }
        //dd($combined_order);
        //$callbackURL = route('gpo.callback');
        //$callbackURL = "https://webhook.site/5892bfea-f26a-47a7-b5a1-0c37f086d026";

        $reff_id = $this->getReferences();

        $callbackURL = "https://matendes.com/proxypay/callback";

        $expire_date = Carbon::now()->addDays(1)->toDateString();

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.proxypay.co.ao/references/' . $reff_id,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'PUT',
            CURLOPT_POSTFIELDS => '{
                "amount": "' . round($amount, 2) . '",
                "end_datetime": "' . $expire_date . '",
                "custom_fields":
                {
                    "invoice": "' . Session::get('combined_order_id') . '",
                    "callback_url": "' . $callbackURL . '"
                }
            }',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: Token ' . $this->apikey
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);

        $response = json_decode($response);

        if (!DB::table('proxypay_payments')->where('reference_id', $reff_id)->exists()) {
            DB::table('proxypay_payments')->insert(
                [
                    'order_id' => session()->get('combined_order_id'),
                    'payment_type' => Session::get('payment_type'),
                    'package_id' => $package_id,
                    'reference_id' => $reff_id,
                    'amount' => round($amount, 2),
                    'user_id' => auth()->id()
                ]
            );
        }
        $amounts = round($amount, 2);

        return view('frontend.payment.proxypay', compact('reff_id', 'amounts'));
    }



    public function proxyData($request)
    {
        //        dd($request->reference['id']);

        if (!DB::table('proxypay_payments')->where('reference_id', $reff_id)->exists()) {

            DB::table('proxypay_payments')->insert(
                [
                    'order_id' => session()->get('combined_order_id'),
                    'payment_type' => Session::get('payment_type'),
                    'reference_id' => $reff_id,
                    'amount' => round($amount, 2)
                ]
            );
        }

        return "";
    }

    public function getReferences()
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.proxypay.co.ao/reference_ids',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => array(
                'Accept: application/vnd.proxypay.v2+json',
                'Authorization: Token ' . $this->apikey
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        return $response;
    }

    public function completed()
    {
        $data = ProxyPayment::where('reference_id', request()->reference_id)->first();

        if ($data && $data->status == 0) {
            flash(translate('Thank you for the payment! Your request has been confirmed.'))->success();
            return redirect()->route('home');
        }

        flash(translate('Payment is not Completed, Please complete the payment.'))->error();
        return redirect()->route('home');
    }


    public function success(Request $request)
    {

        $data = ProxyPayment::where('reference_id', $request->reference_id)->first();


        if ($data) {

            $payment = ["status" => "Success", "reference_id" => $request->reference_id];

            $payment_type = $data->payment_type;
            $combined_order_id = $data->order_id;

            if ($data->status == 1) {
                $data->status = 0;
                $data->webhook_data = json_encode($request->all());
                $data->save();


                try {

                    if ($payment_type == 'cart_payment') {
                        checkout_done($combined_order_id, json_encode($payment));
                    }

                    if ($payment_type == 'wallet_payment') {
                        wallet_payment_done($data->user_id, $request->amount, 'ProxyPay', json_encode($payment));
                    }

                    if ($payment_type == 'seller_package_payment') {
                        seller_purchase_payment_done($data->user_id, $data->package_id, 'ProxyPay', json_encode($payment));
                    }
                    if ($payment_type == 'customer_package_payment') {
                        customer_purchase_payment_done($data->user_id, $data->package_id, 'ProxyPay', json_encode($payment));
                    }
                    if ($payment_type == 'ads_payment') {
                        ads_payment_done($data->user_id, $data->package_id, 'ProxyPay', json_encode($payment));
                    }

                    return response()->json(['result' => true, 'message' => translate("Payment is successful")]);
                } catch (\Exception $e) {
                    return response()->json(['result' => false, 'message' => translate("Payment is failed")], 400);
                }


                //  if ($payment_type == 'cart_payment') {
                //      return (new CheckoutController)->checkout_done($combined_order_id, json_encode($payment));
                //  }
                //  else if ($payment_type == 'wallet_payment') {
                //      return (new WalletController)->wallet_payment_done($combined_order_id, json_encode($payment));
                //  }
                //  else if ($payment_type == 'customer_package_payment') {
                //       return (new CustomerPackageController)->purchase_payment_done($combined_order_id, json_encode($payment));
                //  }
                //  else if ($payment_type == 'seller_package_payment') {
                //    return (new SellerPackageController)->purchase_payment_done($combined_order_id, json_encode($payment));
                //}

            } else {

                return response()->json(['result' => false, 'message' => translate("Payment is failed")], 400);
            }
        } else {

            return response()->json(['result' => false, 'message' => translate("Payment is failed")], 400);
        }
    }

    public function cancel(Request $request)
    {
        flash(translate('Payment is cancelled'))->error();
        return redirect()->route('home');
    }
}
