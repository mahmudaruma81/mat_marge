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
use Session;
use DB;
use Auth;


class MulticaixaController extends Controller
{
    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function pay(Request $request)
    {
        //dd(substr(time(), -4).bin2hex(random_bytes(3)));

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
                $combined_order_id = rand(10000,99999);
            } elseif ($request->session()->get('payment_type') == 'customer_package_payment') {
                $customer_package = CustomerPackage::findOrFail(Session::get('payment_data')['customer_package_id']);
                $amount = round($customer_package->amount);
                $client_reference_id = auth()->id();
                $combined_order_id = rand(10000,99999);
                $package_id = $customer_package->id;
            } elseif ($request->session()->get('payment_type') == 'seller_package_payment') {
                $seller_package = SellerPackage::findOrFail(Session::get('payment_data')['seller_package_id']);
                $amount = round($seller_package->amount);
                $client_reference_id = auth()->id();
                $combined_order_id = rand(10000,99999);
                $package_id = $seller_package->id;
            } elseif ($request->session()->get('payment_type') == 'ads_payment') {
                $ads = ProductAd::findOrFail(Session::get('payment_data')['ads_payment_id']);
                $amount = round($ads->price);
                $client_reference_id = auth()->id();
                $combined_order_id = rand(10000, 99999);
                $package_id = $ads->id;
            }
        }
      
		//dd($combined_order);
        //$callbackURL = route('gpo.callback');
        //$callbackURL = "https://webhook.site/cb4f7552-5206-4b37-a487-339e2c4512ab";
        $callbackURL = "https://matendes.com/multicaixa/callback";

        $fields = [
            'reference' => Session::get('combined_order_id')??substr(time(), -4).bin2hex(random_bytes(3)),
            'amount' => round($amount,2),
            'token' => env('MULTICAIXA_TOKEN'),
    		'mobile' => 'PAYMENT',
    		'qrCode' => 'PAYMENT',
            'callbackUrl' => $callbackURL,
            'card' => 'DISABLED',
            'terminal' => '407328',

        ];

        $fields = json_encode($fields);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://pagamentonline.emis.co.ao/online-payment-gateway/portal/frameToken');
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json; charset=utf-8']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        curl_close($ch);
		//dd($response);
        $response = json_decode($response);
//dd($response);

        $p_token = $response->id;
        //$p_token = "86b282dd-a6bf-4dfb-9ae3-9c4a396de80c";

        //return redirect()->to("https://cerpagamentonline.emis.co.ao/online-payment-gateway/portal/frame?token=".$response->id);
session(['gpo_amount' => $amount]);
         return redirect()->route('gpo.payment', encrypt($p_token));

    }


    public function multicaixaPayment($token){
        return view('frontend.payment.gpo', compact('token'));
    }

    public function multicaixaCallback(Request $request)
    {
		//dd($request->reference['id']);

        if(!DB::table('gpo_payments')->where('payment_id',$request->id)->exists()){

              DB::table('gpo_payments')->insert(
                  [
                    'order_id' => $request->reference['id'],
                   'payment_id' => $request->id,
                   'status' => $request->status,
                   'response' => json_encode($request->all())
                  ]
              );

        }

        return "sss";
    }


    public function success(Request $request)
    {
  
      if($request->gpo_id == ""){
        flash(translate('Payment failed'))->error();
                  return redirect()->route('home');
      }

      $data = DB::table('gpo_payments')->where('payment_id',$request->gpo_id)->first();

        try {
            //$session = $stripe->checkout->sessions->retrieve($request->session_id);
            $payment = ["status" => "Success", "reference_id" => json_decode($data->response)->merchantReferenceNumber];
            $payment_type = Session::get('payment_type');

            if($data->status == 'ACCEPTED') {
                if ($payment_type == 'cart_payment') {
                    return (new CheckoutController)->checkout_done(session()->get('combined_order_id'), json_encode($payment));
                }
                else if ($payment_type == 'wallet_payment') {
                    return (new WalletController)->wallet_payment_done(session()->get('payment_data'), json_encode($payment));
                }
                else if ($payment_type == 'customer_package_payment') {
                    return (new CustomerPackageController)->purchase_payment_done(session()->get('payment_data'), json_encode($payment));
                }
                else if ($payment_type == 'seller_package_payment') {
                    return (new SellerPackageController)->purchase_payment_done(session()->get('payment_data'), json_encode($payment));
                }else if ($payment_type == 'ads_payment') {
                        ads_payment_done(Auth::user()->id, Session::get('payment_data')['ads_payment__id'], 'ProxyPay', json_encode($payment));
                    }
            } else {
                flash(translate('Payment failed'))->error();
                return redirect()->route('home');
            }
        } catch (\Exception $e) {
            flash(translate('Payment failed'))->error();
            return redirect()->route('home');
        }
    }

    public function cancel(Request $request)
    {
        flash(translate('Payment is cancelled'))->error();
        return redirect()->route('home');
    }
}
