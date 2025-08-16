<?php

namespace App\Http\Requests;

use App\Rules\Recaptcha;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\ValidationException;

class SellerRegistrationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $rules = [];

        $rules['name']               = 'required|string|max:255';
        $rules['phone']              = ['required_if:'.addon_is_activated('otp_system').','.true, 'max:255'];
        $rules['email']              = 'required|email|unique:users|max:255';
        $rules['password' ]          = 'required|string|min:6|confirmed';
        $rules['vendor_type' ]       = 'required|string|max:255';
        $rules['bi_number' ]         = 'required_if:vendor_type,==,individual|max:14';
        $rules['nif_individual' ]    = 'required_if:vendor_type,==,individual|max:9';
        $rules['nif_company' ]       = 'required_if:vendor_type,==,company|max:9';
        $rules['nif_foreigner' ]     = 'required_if:vendor_type,==,foreigner|max:9';
        $rules['company_name' ]      = 'required_if:vendor_type,==,company';
        $rules['country_id' ]        = 'required_if:vendor_type,==,foreigner';
        $rules['passport' ]          = 'required_if:vendor_type,==,foreigner';
        $rules['passport_document' ] = 'required_if:vendor_type,==,foreigner|mimes:jpeg,bmp,png,gif,svg,pdf';
        $rules['shop_name' ]         = 'required_if:vendor_type,individual,foreigner|max:255';
        $rules['address']            = 'required';
        $rules['g-recaptcha-response'] = [
                Rule::when(get_setting('google_recaptcha') == 1 &&
                get_setting('recaptcha_seller_register') == 1 ,
                ['required', new Recaptcha()],
                ['sometimes'])
            ];
        return $rules;
    }

    public function messages()
    {
        return [
            'name.required'                  => translate('Name is required'),
            'name.string'                    => translate('Name should be string type'),
            'name.max'                       => translate('Max 255 characters'),
            'phone.required_if'              => translate('Phone number is required'),
            'email.required'                 => translate('Email is required'),
            'email.email'                    => translate('Please type a valid email'),
            'email.unique'                   => translate('Email should be unique'),
            'email.max'                      => translate('Max 255 characters'),
            'password.required'              => translate('Password is required'),
            'password.string'                => translate('Password should be string type'),
            'password.min'                   => translate('Min 6 characters'),
            'password.confirmed'             => translate('Confirm password do not matched'),
            'vendor_type.required_if'        => translate('Vendor Type is required'),
            'bi_number.required_if'          => translate('BI Number is required'),
            'bi_number.max'                  => translate('BI Number must be 14 digits'),
            'nif_individual.required_if'     => translate('NIF is required'),
            'nif_company.required_if'        => translate('NIF is required'),
            'nif_foreigner.required_if'      => translate('NIF is required'),
            'nif_individual.max'             => translate('NIF must be within 9 characters'),
            'nif_company.max'                => translate('NIF must be within 9 characters'),
            'nif_foreigner.max'              => translate('NIF must be within 9 characters'),
            'company_name.required_if'       => translate('Company Legal Name is required'),
            'country_id.required_if'         => translate('Country of Origin is required'),
            'passport.required_if'           => translate('Passport Number or Foreign ID is required'),
            'passport_document.required_if'  => translate('Passport or Foreign National ID document is required'),
            'shop_name.required_if'          => translate('Shop Name is required'),
            'shop_name.max'                  => translate('Max 255 characters'),
            'address.required'               => translate('Address is required'),
        ];
    }

    public function failedValidation(Validator $validator)
    {
        if ($this->expectsJson()) {
            throw new HttpResponseException(response()->json([
                'message' => $validator->errors()->all(),
                'result' => false
            ], 422));
        } else {
            throw (new ValidationException($validator))
                    ->errorBag($this->errorBag)
                    ->redirectTo($this->getRedirectUrl());
        }
    }
}
