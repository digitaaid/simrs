<?php

namespace App\Http\Controllers;

use App\Models\PengaturanKodemedis;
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

    public function api()
    {
        $api = PengaturanKodemedis::first();
        $data['base_url'] = $api->baseUrl ?? $this->baseurl;
        $data['auth_url'] = $api->authUrl ?? null;
        $data['tenant_code'] = $api->kode ?? $this->tenantCode;
        $data['api_key_faskes'] = $api->apiKeyFaskes ?? $this->apiKeyFaskes;
        $data['email'] = $api->email ?? $this->email;
        $data['api_key_email'] = $api->apiKeyEmail ?? $this->apiKeyEmail;

        return json_decode(json_encode($data));
    }

    public function getTokenFaskes()
    {
        $api = $this->api();
        $authBase = rtrim((string) ($api->auth_url ?: $api->base_url), '/') . '/';
        $url = $authBase . "api/v1/auth/token";

        $credentials = (!empty($api->tenant_code) && !empty($api->api_key_faskes))
            ? ['tenantCode' => $api->tenant_code, 'apiKey' => $api->api_key_faskes]
            : ['email' => $api->email, 'apiKey' => $api->api_key_email];

        $response = Http::acceptJson()->timeout(15)->post($url, $credentials);
        if ($response->successful()) {
            $json = $response->json();
            if (!empty($json['token'])) {
                Cache::put('kodemedis_token', $json['token'], now()->addHours(3));
            }
            if (!empty($json['username'])) {
                Cache::put('kodemedis_username', $json['username'], now()->addHours(3));
            }
            if (isset($json['searchQuota'])) {
                Cache::put('kodemedis_quota', [
                    'searchQuota' => $json['searchQuota'],
                    'searchUsed' => $json['searchUsed'] ?? 0,
                ], now()->addHours(3));
            }
            Log::notice('Auth Token Kodemedis : ' . ($json['token'] ?? '-'));
        }
        return json_decode(json_encode($response->json()));
    }

    public function requestApi(string $method, string $path, array $payload = [], array $query = []): array
    {
        $api = $this->api();
        $baseUrl = rtrim((string) $api->base_url, '/') . '/';
        $url = $baseUrl . ltrim($path, '/');

        $token = Cache::get('kodemedis_token');
        if (!$token) {
            $this->getTokenFaskes();
            $token = Cache::get('kodemedis_token');
            if (!$token) {
                return [
                    'ok' => false,
                    'status' => 401,
                    'data' => null,
                    'message' => 'Token Kode Medis belum tersedia. Periksa konfigurasi di Pengaturan Kode Medis.',
                ];
            }
        }

        $send = function (string $bearer) use ($method, $url, $payload, $query) {
            $http = Http::acceptJson()->timeout(20)->withToken($bearer);
            if (!empty($query)) {
                $http = $http->withQueryParameters($query);
            }
            return strtoupper($method) === 'GET'
                ? $http->get($url)
                : $http->post($url, $payload);
        };

        $response = $send($token);

        if ($response->status() === 401) {
            Cache::forget('kodemedis_token');
            $this->getTokenFaskes();
            $newToken = Cache::get('kodemedis_token');
            if ($newToken) {
                $response = $send($newToken);
            }
        }

        $json = $response->json();
        if (is_array($json) && isset($json['searchQuota'])) {
            Cache::put('kodemedis_quota', [
                'searchQuota' => $json['searchQuota'],
                'searchUsed' => $json['searchUsed'] ?? 0,
            ], now()->addHours(3));
        }

        if ($response->successful()) {
            return [
                'ok' => true,
                'status' => $response->status(),
                'data' => $json,
                'message' => null,
            ];
        }

        $message = is_array($json)
            ? ($json['message'] ?? $json['error'] ?? ('HTTP ' . $response->status()))
            : ('HTTP ' . $response->status());

        return [
            'ok' => false,
            'status' => $response->status(),
            'data' => is_array($json) ? $json : null,
            'message' => $message,
        ];
    }

    public function cariSnomedCt(Request $request)
    {
        $res = $this->requestApi('POST', 'api/v1/snomed/semantic-search', [
            'text' => $request->input('text'),
        ]);
        if (!$res['ok']) {
            return $this->sendError($res['message'] ?? 'Gagal mengambil data SNOMED CT.', $res['status']);
        }
        return $this->sendResponse(json_decode(json_encode($res['data'])), $res['status']);
    }

    public function cariKfa(Request $request)
    {
        $res = $this->requestApi('POST', 'api/v1/kfa/semantic-search', [
            'text' => $request->input('text'),
        ]);
        if (!$res['ok']) {
            return $this->sendError($res['message'] ?? 'Gagal mengambil data KFA.', $res['status']);
        }
        return $this->sendResponse(json_decode(json_encode($res['data'])), $res['status']);
    }
}
