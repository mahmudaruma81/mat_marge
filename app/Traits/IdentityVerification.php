<?php

namespace App\Traits;

use App\Models\User;
use App\Models\BusinessSetting;
use App\Models\Shop;
use Carbon\Carbon;
use Illuminate\Http\Request;

trait IdentityVerification
{

    public static function bi_number_verify($number)
    {
        // dd($number);
        // $number = '001849559BA035';
        // Angola API URL
        $apiUrl = "https://angolaapi.onrender.com/api/v1/validate/bi/{$number}";

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $data = json_decode($response, true);

        curl_close($ch);

        if ($httpCode == 200 && $response) {
            if (!empty($data['sucess']) && $data['sucess'] === true) {
                return true;
            }
        }
        return false;
    }

    public static function phone_verify($data)
    {

        $user = User::where('phone', $data['phone'])->where('verification_code', $data['otp'])->first();
        // $user = User::where('verification_code', $otp)->first();
        if ($user != null) {
            $user->email_verified_at = Carbon::now();
            $user->save();
            auth()->login($user, true);
            return $user;
        }
        return false;
    }

    function validateNIF($nif)
    {
        // Angola-Api NIF validation endpoint
        $apiUrl = "https://angolaapi.onrender.com/api/v1/validate/nif/{$nif}";

        // Initialize cURL session
        $ch = curl_init();

        // Set cURL options
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        // Execute cURL request
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        // Close cURL session
        curl_close($ch);

        // Decode JSON response
        $data = json_decode($response, true);

        // Check if the request was successful and the NIF is valid
        if ($httpCode == 200 && !empty($data['success']) && $data['success'] === true) {
            return true;
        }

        return false;
    }

    // Example usage
    // $nif = '1234567890';
    // if (validateNIF($nif)) {
    //     echo "The NIF {$nif} is valid.";
    // } else {
    //     echo "The NIF {$nif} is invalid.";
    // }


    // Validate_NIF
    public static function validate_NIF($nif)
    {

        // NIF to validate
        $nif = '5417559814';

        // API endpoint
        $apiUrl = 'https://api.tin-check.com/api.php';

        // Prepare the data
        $data = [
            'nif' => $nif, // NIF (Tax ID number)
            'country' => 'AO'  // Country code for Angola (AO)
        ];

        // Initialize cURL session
        $ch = curl_init();

        // Set cURL options
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));  // Send data in POST request

        // Execute cURL request and get the response
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        // Close cURL session
        curl_close($ch);

        dd($response);

        // Decode the response
        $data = json_decode($response, true);

        // Check if the response is valid
        if ($httpCode == 200 && isset($data['valid']) && $data['valid'] === true) {
            echo "The NIF {$nif} is valid.";
        } else {
            echo "The NIF {$nif} is invalid.";
        }
    }
}
