<?php

namespace App\Http\Controllers;

use App\Models\PengaturanVclaim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class AplicaresController extends Controller
{
    public $baseurl = "https://apijkn.bpjs-kesehatan.go.id/";
    // API VCLAIM
    public function api()
    {
        $api = PengaturanVclaim::first();
        $data['base_url'] =  $api->baseUrl ?? null;
        $data['user_id'] = $api->kode ?? null;
        $data['user_key'] = $api->userKey ?? null;
        $data['secret_key'] = $api->secretKey ?? null;
        return json_decode(json_encode($data));
    }
    public function signature()
    {
        $cons_id =  $this->api()->user_id;
        $secretKey = $this->api()->secret_key;
        $userkey = $this->api()->user_key;

        date_default_timezone_set('UTC');
        $tStamp = strval(time() - strtotime('1970-01-01 00:00:00'));
        $signature = hash_hmac('sha256', $cons_id . "&" . $tStamp, $secretKey, true);
        $encodedSignature = base64_encode($signature);

        $response = array(
            'user_key' => $userkey,
            'x-cons-id' => $cons_id,
            'x-timestamp' => $tStamp,
            'x-signature' => $encodedSignature,
            'decrypt_key' => $cons_id . $secretKey . $tStamp,
        );
        return $response;
    }
    public function stringDecrypt($key, $string)
    {
        $encrypt_method = 'AES-256-CBC';
        $key_hash = hex2bin(hash('sha256', $key));
        $iv = substr(hex2bin(hash('sha256', $key)), 0, 16);
        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key_hash, OPENSSL_RAW_DATA, $iv);
        $output = \LZCompressor\LZString::decompressFromEncodedURIComponent($output);
        return $output;
    }
    public function response_decrypt($response, $signature)
    {
        $code = json_decode($response->body())->metadata->code;
        $message = json_decode($response->body())->metadata->message;
        if ($code == 200 || $code == 1) {
            $response = json_decode($response->body())->response ?? null;
            $decrypt = $this->stringDecrypt($signature['decrypt_key'], $response);
            $data = json_decode($decrypt);
            if ($code == 1)
                $code = 200;
            return $this->sendResponse($data, $code);
        } else {
            return $this->sendError($message, $code);
        }
    }
    public function response_no_decrypt($response)
    {
        $code = json_decode($response->body())->metadata->code;
        $message = json_decode($response->body())->metadata->message;
        $response = json_decode($response->body())->response ?? null;
        $response = [
            'response' => $response,
            'metadata' => [
                'message' => $message,
                'code' => $code,
            ],
        ];
        return json_decode(json_encode($response));
    }
    public function referensi_kamar()
    {
        $url = $this->baseurl . "aplicaresws/rest/ref/kelas";
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->get($url);
        return $this->response_no_decrypt($response);
    }
    public function update_ketersediaan_kamar(Request $request)
    {
        $url = $this->baseurl . "aplicaresws/rest/bed/update/0125S007";
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->post($url, $request->data);
        // dd($response->body(), $url, $request->data);
        return $this->response_no_decrypt($response);
    }
    public function ruangan_baru(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "kodekelas" => "required",
            "koderuang" => "required",
            "namaruang" => "required",
            "kapasitas" => "required",
            "tersedia" => "required",
            "tersediapria" => "required",
            "tersediawanita" => "required",
            "tersediapriawanita" => "required",
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->baseurl . "aplicaresws/rest/bed/create/0125S007";
        $signature = $this->signature();
        $data = [
            "kodekelas" => $request->kodekelas,
            "koderuang" => $request->koderuang,
            "namaruang" => $request->namaruang,
            "kapasitas" => $request->kapasitas,
            "tersedia" => $request->tersedia,
            "tersediapria" => $request->tersediapria,
            "tersediawanita" => $request->tersediawanita,
            "tersediapriawanita" => $request->tersediapriawanita
        ];
        $response = Http::withHeaders($signature)->post($url, $data);
        return $this->response_no_decrypt($response);
    }
    public function ketersediaan_kamar()
    {
        $url = $this->baseurl . "aplicaresws/rest/bed/read/0125S007/1/200";
        $signature = $this->signature();
        $response = Http::withHeaders($signature)->get($url);
        return $this->response_no_decrypt($response);
    }
    public function hapus_ruangan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "kodekelas" => "required",
            "koderuang" => "required",
        ]);
        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }
        $url = $this->baseurl . "aplicaresws/rest/bed/delete/1018R001";
        $signature = $this->signature();
        $data = [
            "kodekelas" => $request->kodekelas,
            "koderuang" => $request->koderuang,
        ];
        $response = Http::withHeaders($signature)->post($url, $data);
        return $this->response_no_decrypt($response);
    }
}
