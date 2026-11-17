<?php

namespace App\Http\Controllers;

use App\Models\Token;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KodemedisController extends APIController
{
    public $baseurl = "https://kodemedis.com/";
    public $tenantCode = "3209014";
    public $apiKeyFaskes = "km_yWTIYsWIQ0gksAxmMsj0upy15YvSzI_K";
    public $email = "8c4bf16aee4629511617bd55de88b4fe";
    public $apiKeyEmail = "8c4bf16aee4629511617bd55de88b4fe";

    public function getTokenFaskes()
    {
        $url = $this->baseurl . "api/v1/auth/token";
        $response = Http::acceptJson()->post($url, [
            'tenantCode' => $this->tenantCode,
            'apiKey' => $this->apiKeyFaskes,
        ]);
        if ($response->successful()) {
            $json = $response->json();
            Cache::put('kodemedis_token', $json['token'], now()->addHours(3));
            Cache::put('kodemedis_username', $json['username'],  now()->addHours(3));
            Log::notice('Auth Token Kodemedis : ' . $json['token']);
        }
        $token = Cache::get('kodemedis_token');
        return json_decode(json_encode($response->json()));
    }

    public function cariSnomedCt(Request $request)
    {
        $url = $this->baseurl . "api/v1/snomed/semantic-search";
        $token = Cache::get('kodemedis_token');
        if (!$token) {
            $this->getTokenFaskes();
            $token = Cache::get('kodemedis_token');
            if (!$token) {
                return $this->sendError('Token Kodemedis belum tersedia.', 401);
            }
        }
        $response = Http::acceptJson()
            ->withToken($token)->post($url, [
                'text' => $request->input('text'),
            ]);
        return $this->sendResponse(json_decode(json_encode($response->json())), $response->status());
    }
    public function cariKfa(Request $request)
    {
        $url = $this->baseurl . "api/v1/snomed/semantic-search";
        $token = Cache::get('kodemedis_token');
        if (!$token) {
            $this->getTokenFaskes();
            $token = Cache::get('kodemedis_token');
            if (!$token) {
                return $this->sendError('Token Kodemedis belum tersedia.', 401);
            }
        }
        $response = Http::acceptJson()
            ->withToken($token)->post($url, [
                'text' => $request->input('text'),
            ]);
        return $this->sendResponse(json_decode(json_encode($response->json())), $response->status());
    }
}
