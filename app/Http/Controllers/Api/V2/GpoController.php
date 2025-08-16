<?php

namespace App\Http\Controllers\Api\V2;

use App\Models\CustomerPackage;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerPackageController;
use App\Http\Controllers\WalletController;
use App\Models\CombinedOrder;
use App\Models\Currency;
use Illuminate\Http\Request;
use DB;

class GpoController extends Controller
{
    public function initiate(Request $request)
    {
      //dd($_SERVER['QUERY_STRING']);
        //$data['payment_type'] = $request->payment_type;
        //$data['combined_order_id'] = $request->combined_order_id;
        //$data['amount'] = $request->amount;
        //$data['user_id'] = $request->user_id;
        //$data['package_id'] = 0;


        //if(isset($request->package_id)) {
          //  $data['package_id'] = $request->package_id;
       // }
        //$data['queryString'] = $_SERVER['QUERY_STRING'];
      $callbackURL = "https://matendes.com/multicaixa/callback";

        $fields = [
            'reference' => $request->combined_order_id,
            'amount' => round($request->amount,2),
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

        $response = json_decode($response);
        //dd($response);

        $data['token'] = $response->id;
        return view('frontend.payment.gpo_app', $data);
    }

    public function payment_success(Request $request)
    {
      if($request->gpo_id == ""){
        return response()->json(['result' => false, 'message' => '1'.translate("Payment is failed")]);
      }
      $data = DB::table('gpo_payments')->where('payment_id',$request->gpo_id)->first();
      
      if($data->status != 'ACCEPTED') {
        return response()->json(['result' => false, 'message' => '2'.translate("Payment is failed")]);
      }
      
      $info = json_decode($data->response,true);

        try {

            $payment = ["status" => "Success"];

            $payment_type = $request->payment_type;

            if ($payment_type == 'cart_payment') {
                checkout_done($data->order_id, json_encode($payment));
            }

            if ($payment_type == 'wallet_payment') {
                wallet_payment_done($data->user_id, $info['amount'], 'GPO', json_encode($payment));
            }

            if ($payment_type == 'seller_package_payment') {
                seller_purchase_payment_done($data->user_id, $data->package_id, $info['amount'], 'Multicaxia', json_encode($payment));
            }
            if ($payment_type == 'customer_package_payment') {
                customer_purchase_payment_done($data->user_id, $data->package_id);
            }
          if ($payment_type == 'ads_payment') {
                        ads_payment_done(Auth::user()->id, Session::get('payment_data')['ads_payment__id'], 'ProxyPay', json_encode($payment));
                    }

            return response()->json(['result' => true, 'message' => translate("Payment is successful")]);


        } catch (\Exception $e) {
            return response()->json(['result' => false, 'message' => '3'.translate("Payment is failed")]);
       }
    }

    public function cancel(Request $request)
    {
        return response()->json(['result' => false, 'message' => translate("Payment is cancelled")]);
    }
}
