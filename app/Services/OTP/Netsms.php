<?php

namespace App\Services\OTP;

use App\Contracts\SendSms;

class Netsms implements SendSms {
    public function send($to, $from, $text, $template_id)
    {
        	// $api_key = "s2S6Heg5Kde2dEY6sc5FJ6655Tf";
            $api_key = env("NET_SMS_API_KEY");

            $params = [
                "accao" => "enviar_sms",
                "chave_entidade" => $api_key,
                "destinatario" => str_replace(' ', '', $to),
                "descricao_sms" => $text
            ];

            $params = http_build_query($params);

            $apiurl = "https://netsms.co.ao/app/appi/?".$params;
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $apiurl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            $response = curl_exec($ch);
            curl_close($ch);


            return $response;
    }
}
