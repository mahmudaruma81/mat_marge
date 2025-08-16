<?php

namespace App\Http\Controllers\Api\V2;

use App\Models\CustomerPackage;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerPackageController;
use App\Http\Controllers\WalletController;
use App\Models\CombinedOrder;
use App\Models\Currency;
use Illuminate\Http\Request;
use App\Models\ProxyPayment;
use Session;
use DB;
use Carbon\Carbon;

class ProxypayController extends Controller
{
  	private $apikey = 'k2h3akifqbutk5kidexuxmnbpfddhjob';
    public function initiate(Request $request)
    {
        //$amounts = round(100,2);
		//$reff_id = "4235452452";
        // return view('frontend.payment.proxypay_app', compact('reff_id','amounts'));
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
       $package_id = ""; 
      $reff_id = $this->getReferences();
      
        $callbackURL = "https://matendes.com/proxypay/callback";

      $expire_date = Carbon::now()->addDays(1)->toDateString();

      $curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://api.proxypay.co.ao/references/'.$reff_id,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'PUT',
  CURLOPT_POSTFIELDS =>'{
	"amount": "'.round($request->amount,2).'",
	"end_datetime": "'.$expire_date.'",
	"custom_fields":
	{
		"invoice": "'.$request->combined_order_id.'",
        "callback_url": "'.$callbackURL.'"
	}
}',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
            'Authorization: Token '.$this->apikey
  ),
));

$response = curl_exec($curl);
        curl_close($curl);

        $response = json_decode($response);
         if(isset($request->package_id)) {
          $package_id = $request->package_id;
        }
        if(!DB::table('proxypay_payments')->where('reference_id',$reff_id)->exists()){
              DB::table('proxypay_payments')->insert(
                  [
                   'order_id' => $request->combined_order_id,
                   'payment_type' => $request->payment_type,
                   'reference_id' => $reff_id,
                   'package_id' => $package_id,
                   'amount' => round($request->amount,2),
                   'user_id' => $request->user_id
                  ]
              );
        }
      $amounts = round($request->amount,2);

         return view('frontend.payment.proxypay_app', compact('reff_id','amounts'));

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
            'Authorization: Token '.$this->apikey
          ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
      
      	return $response;
    }

    public function payment_success(Request $request)
    {
      $data = ProxyPayment::where('reference_id',$request->reference_id)->first();
      
      if($data){
         if($data->status == 0) {
            return response()->json(['result' => true, 'message' => translate("Payment is successful")]);
      } else {
            return response()->json(['result' => false, 'message' => translate("Payment is processing")]);
            }

      }else{
  
            return response()->json(['result' => false, 'message' => translate("Payment is Failed")]);
      }
    }

    public function payment_callback(Request $request)
    {
            $data = ProxyPayment::where('reference_id',$request->reference_id)->first();
      
      if($data){
      $payment = ["status" => "Success","reference_id" => $request->reference_id];


            if($data->status == 1) {
              $data->status = 0;
              $data->webhook_data = json_encode($request->all());
              $data->save();

        try {
            $payment_type = $data->payment_type;
            $combined_order_id = $data->order_id;
          
            if ($payment_type == 'cart_payment') {
                checkout_done($combined_order_id, json_encode($payment));
            }

            if ($payment_type == 'wallet_payment') {
                wallet_payment_done($data->user_id, $request->amount, 'ProxyPay', json_encode($payment));
            }

            if ($payment_type == 'seller_package_payment') {
                seller_purchase_payment_done($data->user_id, $data->package_id, $request->amount, 'ProxyPay', json_encode($payment));
            }
            if ($payment_type == 'customer_package_payment') {
                customer_purchase_payment_done($data->user_id, $data->package_id);
            }

            return response()->json(['result' => true, 'message' => translate("Payment is successful")]);


        } catch (\Exception $e) {
            return response()->json(['result' => false, 'message' => translate("Payment is failed")]);
        }
      } else {
                
            return response()->json(['result' => false, 'message' => translate("Payment is failed")]);
            }

      }else{
  
            return response()->json(['result' => false, 'message' => translate("Payment is failed")]);
      }
    }

    public function cancel(Request $request)
    {
        return response()->json(['result' => false, 'message' => translate("Payment is cancelled")]);
    }
}
