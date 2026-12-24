<?php

namespace App\Http\Controllers;

use App\Models\PengaturanVclaim;
use Illuminate\Support\Facades\Http;
use LZCompressor\LZString;

class PcareController extends ApiController
{
    // API PCARE (kredensial dari PengaturanVclaim)
    public function api()
    {
        $api = PengaturanVclaim::first();

        $data = [
            'base_url' => $api->baseUrl ?? null,
            'user_id' => $api->kode ?? null,
            'user_key' => $api->userKey ?? null,
            'secret_key' => $api->secretKey ?? null,
        ];

        return json_decode(json_encode($data));
    }

    public function signature()
    {
        $cons_id = $this->api()->user_id;
        $secretKey = $this->api()->secret_key;
        $userkey = $this->api()->user_key;
        date_default_timezone_set('UTC');
        $tStamp = strval(time() - strtotime('1970-01-01 00:00:00'));
        $signature = hash_hmac('sha256', $cons_id.'&'.$tStamp, $secretKey, true);
        $encodedSignature = base64_encode($signature);
        $data['user_key'] = $userkey;
        $data['x-cons-id'] = $cons_id;
        $data['x-timestamp'] = $tStamp;
        $data['x-signature'] = $encodedSignature;
        $data['decrypt_key'] = $cons_id.$secretKey.$tStamp;

        return $data;
    }

    public static function stringDecrypt($key, $string)
    {
        $encrypt_method = 'AES-256-CBC';
        $key_hash = hex2bin(hash('sha256', $key));
        $iv = substr(hex2bin(hash('sha256', $key)), 0, 16);
        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key_hash, OPENSSL_RAW_DATA, $iv);
        $output = LZString::decompressFromEncodedURIComponent($output);

        return $output;
    }

    public function response_decrypt($response, $signature)
    {
        $code = json_decode($response->body())->metaData->code;
        $message = json_decode($response->body())->metaData->message;
        if ($code == 200 || $code == 1) {
            $response = json_decode($response->body())->response ?? null;
            $decrypt = $this->stringDecrypt($signature['decrypt_key'], $response);
            $data = json_decode($decrypt);
            if ($code == 1) {
                $code = 200;
            }

            return $this->sendResponse($data, $code);
        } else {
            return $this->sendError($message, $code);
        }
    }

    public function response_no_decrypt($response)
    {
        $code = json_decode($response->body())->metaData->code;
        $message = json_decode($response->body())->metaData->message;
        $response = json_decode($response->body())->metaData->response;
        $response = [
            'response' => $response,
            'metadata' => [
                'message' => $message,
                'code' => $code,
            ],
        ];

        return json_decode(json_encode($response));
    }

    // MONITORING
    public function refspesialis()
    {
        $api = $this->api();
        if (empty($api->base_url) || empty($api->user_id) || empty($api->user_key) || empty($api->secret_key)) {
            return $this->sendError('Konfigurasi BPJS PCare belum lengkap.', 503);
        }

        $url = rtrim((string) $api->base_url, '/').'/spesialis';
        $signature = $this->signature();
        $response = Http::timeout(15)->withHeaders($signature)->get($url);

        return $this->response_decrypt($response, $signature);
    }
}
