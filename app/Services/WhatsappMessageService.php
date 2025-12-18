<?php
namespace App\Services;

use Illuminate\Support\Facades\Log;

class  WhatsappMessageService{

    public function sendMessage($phone, $msg)
    {
        $token = config('whats_app.token');
        $url = config('whats_app.url');
//        $instance = config('whats_app.instance');
        $params=array(
            'token' => $token,
            'to' => $phone,
            'body' => $msg
        );
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url."messages/chat",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => http_build_query($params),
            CURLOPT_HTTPHEADER => array(
                "content-type: application/x-www-form-urlencoded"
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        Log::error("cURL Error #:" . $err);

    }

    public function sendDocument($phone, $file_url, $original_name, $ext, $file_name = null) {

        $token = config('whats_app.token');
        $url = config('whats_app.url');
        $file = $file_url;
        $file_ext = $ext;
        $full_name = $original_name;

        $file_name = $file_name != null ? "{$file_name}.{$file_ext}" : $full_name;

        $params=array(
            'token' => $token,
            'to' => $phone,
            'filename' => $file_name,
            'document' => $file,
            'caption' => ''
        );
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url."messages/document",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => http_build_query($params),
            CURLOPT_HTTPHEADER => array(
                "content-type: application/x-www-form-urlencoded"
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);
        Log::error("cURL Error #:" . $err);

    }

}
