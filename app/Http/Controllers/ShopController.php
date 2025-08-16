<?php

namespace App\Http\Controllers;

use App\Http\Requests\SellerRegistrationRequest;
use Illuminate\Http\Request;
use App\Models\Shop;
use App\Models\User;
use App\Models\BusinessSetting;
use App\Models\RegistrationVerificationCode;
use App\Models\SmsTemplate;
use App\Services\SendSmsService;
use Auth;
use Hash;
use App\Notifications\EmailVerificationNotification;
use App\Http\Controllers\OTPVerificationController;
use App\Models\AffiliateConfig;
use Carbon\Carbon;
use App\Utility\EmailUtility;
use Illuminate\Support\Facades\Notification;
use App\Traits\IdentityVerification;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;

class ShopController extends Controller
{

    public function __construct()
    {
        $this->middleware('user', ['only' => ['index']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $shop = Auth::user()->shop;
        return view('seller.shop', compact('shop'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        // check if the seller verification enable
        if(get_setting('seller_registration_verify') === '1' ){
            abort(404);
        }

        // default registration page
        $email = null;
        $phone = null;
        if (Auth::check()) {
            if ((Auth::user()->user_type == 'admin' || Auth::user()->user_type == 'customer')) {
                flash(translate('Admin or Customer cannot be a seller'))->error();
                return back();
            }
            if (Auth::user()->user_type == 'seller') {
                flash(translate('This user already a seller'))->error();
                return back();
            }
        } else {
            if ($request->has('referral_code') && addon_is_activated('affiliate_system')) {
                try {
                    $affiliate_validation_time = AffiliateConfig::where('type', 'validation_time')->first();
                    $cookie_minute = 30 * 24;
                    if ($affiliate_validation_time) {
                        $cookie_minute = $affiliate_validation_time->value * 60;
                    }

                    Cookie::queue('referral_code', $request->referral_code, $cookie_minute);
                } catch (\Exception $e) {
                }
            }
            return view('auth.'.get_setting('authentication_layout_select').'.seller_registration', compact('email','phone'));
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SellerRegistrationRequest $request)
    {
        if( $request->bi_number != null){
            $is_bi_number_verified = IdentityVerification::bi_number_verify($request->bi_number);
            if (!$is_bi_number_verified) {
                flash(translate('Sorry! Your BI Number is not verified.'))->error();
                return back();
            }
        }

        if($request->phone == null){
            return $this->failed(translate('Phone number is required'));
        }

        $user = new User;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = "+{$request['country_code']}{$request['phone']}";
        $user->user_type = "seller";
        $user->password = Hash::make($request->password);

        if (addon_is_activated('affiliate_system')){
            if(Cookie::has('referral_code')){
                $referral_code = Cookie::get('referral_code');
                $referred_by_user = User::where('referral_code', $referral_code)->first();
                if($referred_by_user != null){
                    $user->referred_by = $referred_by_user->id;
                }
            }
        }

        if ($user->save()) {
            $shop = new Shop;
            $shop->user_id = $user->id;
            $shop->name = $request->shop_name;
            $shop->phone = $request->phone;
            $shop->vendor_type = $request->vendor_type;
            if ($request->vendor_type == 'individual') {
                $nif = $request->nif_individual;
                $shop->bi_number = $request->bi_number;
                if(isset($is_bi_number_verified) && $is_bi_number_verified){
                    $shop->is_vendor_verified = 1;
                    $shop->verification_status = 1;
                }
            }else if ($request->vendor_type == 'company') {
                $nif = $request->nif_company;
                $shop->company_name = $request->company_name;
            }else if ($request->vendor_type == 'foreigner') {
                $nif = $request->nif_foreigner;
                if ($request->hasFile('passport_document')) {
                    $file = $request->file('passport_document');
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $file->storeAs('uploads/vendor_documents', $filename);
                    $shop->passport_document = $filename;
                }
                if ($request->hasFile('address_document')) {
                    $file = $request->file('address_document');
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $file->storeAs('uploads/vendor_documents', $filename);
                    $shop->address_document = $filename;
                }
            }
            $shop->nif = $nif;
            $shop->address = $request->address;
            $shop->slug = preg_replace('/\s+/', '-', str_replace("/", " ", $request->shop_name));
            $shop->save();

            flash(translate('Your Shop has been created successfully!'))->success();
            $data['phone']        = "+{$request['country_code']}{$request['phone']}";
            return view('auth.' . get_setting('authentication_layout_select') . '.verify', $data);

            // flash(translate('Your Shop has been created successfully!'))->success();
            // return redirect()->route('seller.shop.index');
        }

        flash(translate('Sorry! Something went wrong.'))->error();
        return back();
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

    public function destroy($id)
    {
        //
    }


    public function phone_verify(Request $request)
    {
        $otp_code = $request->otp;
        $result = IdentityVerification::phone_verify($request->all());
        if ($result) {
            $user = User::where('verification_code', $otp_code)->first();
            auth()->login($user, true);
            flash(translate('Your account has been verified successfully'))->success();
            return redirect()->route('seller.dashboard');
        } else {
            flash(translate('Sorry, we could not verifiy you. Please try again'))->error();
            return redirect()->back();
        }
    }

    public function verifyRegEmailorPhone(){
        $type = 'seller';
        if (Auth::check()) {
            if ((Auth::user()->user_type == 'admin' || Auth::user()->user_type == 'customer')) {
                flash(translate('Admin or Customer cannot be a seller'))->error();
                return back();
            }
            if (Auth::user()->user_type == 'seller') {
                flash(translate('This user already a seller'))->error();
                return back();
            }
        } else {
            return view('auth.'.get_setting('authentication_layout_select').'.reg_verification', compact('type'));
        }
    }

    public function sendRegVerificationCode(Request $request){
        $email = $request->email ?? null;
        $phone = $request->phone != null ? '+'.$request->country_code.$request->phone : null;

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            if(User::where('email', $email)->first() != null){
                flash(translate('Email already exists.'))->error();
                return back();
            }
        }
        elseif (User::where('phone', $phone)->first() != null) {
            flash(translate('Phone already exists.'))->error();
            return back();
        }

        $verificationCode = rand(100000, 999999);
        $sellerVerification = RegistrationVerificationCode::updateOrCreate(
            ['email' => $email, 'phone' => $phone],
            ['code' => $verificationCode]
        );
        $success = 1;

        if ($email) {
            try {
                EmailUtility::email_verification_for_registration_seller('email_verification_for_registration_seller', $email, $verificationCode);
            } catch (\Exception $e) {
                $success = 0;
            }
        }
        else {
            if (addon_is_activated('otp_system')){
                $sms_template   = SmsTemplate::where('identifier', 'phone_number_verification')->first();
                $sms_body       = $sms_template->sms_body;
                $sms_body       = str_replace('[[code]]', $verificationCode, $sms_body);
                $sms_body       = str_replace('[[site_name]]', env('APP_NAME'), $sms_body);
                $template_id    = $sms_template->template_id;

                (new SendSmsService())->sendSMS($phone, env('APP_NAME'), $sms_body, $template_id);
            }
        }

        if($success){
            return redirect()->route('shop-reg.verify_code', encrypt($sellerVerification->id));
        }
        else {
            flash(translate('Something went wrong!'))->error();
            return back();
        }
    }

    public function regVerifyCode($id){
        // $sellerVerification = $id;
        $sellerVerification = RegistrationVerificationCode::whereId(decrypt($id))->first();
        return view('auth.'.get_setting('authentication_layout_select').'.seller_verify_confirmation', compact('sellerVerification'));
    }

    public function regVerifyCodeConfirmation(Request $request){
        $email = isset($request->email) ? $request->email : null;
        $phone = isset($request->phone) ? $request->phone  : null;

        $sellerVerification = RegistrationVerificationCode::where('code', $request->verification_code);
        $sellerVerification = $request->email != null ?
                                $sellerVerification->where('email', $email) :
                                $sellerVerification->where('phone', $phone);
        $sellerVerification = $sellerVerification->first();
        if($sellerVerification == null){
            flash(translate('Verification code do not matched'))->error();
            return back();
        }
        else {
            $sellerVerification->is_verified = 1;
            $sellerVerification->save();
                return view('auth.'.get_setting('authentication_layout_select').'.seller_registration', compact('sellerVerification','email','phone'));
        }
    }
}
