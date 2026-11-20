<?php

namespace App\Http\Controllers;

use App\Models\PengaturanSatuSehat;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SatuSehatController extends ApiController
{
    public function token_generate()
    {
        $api = PengaturanSatuSehat::first();
        if (!$api) {
            return response()->json([
                'error' => 'Pengaturan Satu Sehat belum dikonfigurasi.',
            ], 500);
        }

        $url = rtrim($api->authUrl, '/') . '/accesstoken?grant_type=client_credentials';
        $response = Http::timeout(15)->asForm()->post($url, [
            'client_id' => $api->userKey,
            'client_secret' => $api->secretKey,
        ]);

        if ($response->successful()) {
            $json = $response->json();
            $expiresIn = max(60, ((int) ($json['expires_in'] ?? 3600)) - 60);
            Cache::put('satusehat_access_token', $json['access_token'], $expiresIn);
            Cache::put('satusehat_client_id', $json['client_id'] ?? $api->userKey, $expiresIn);
            Cache::put('satusehat_application_name', $json['application_name'] ?? null, $expiresIn);
            Log::notice('Auth Token Satu Sehat (auto/manual) : ' . $json['access_token']);
        }

        return response()->json($response->json(), $response->status());
    }

    /**
     * Ambil access token dari cache, atau otomatis generate baru jika belum ada.
     */
    public function getAccessToken(): ?string
    {
        $token = Cache::get('satusehat_access_token');
        if (!$token) {
            $this->token_generate();
            $token = Cache::get('satusehat_access_token');
        }
        return $token;
    }

    /**
     * Cek apakah response dari Satu Sehat menandakan token invalid / expired.
     */
    protected function isInvalidTokenResponse($httpResponse, $json = null): bool
    {
        if ($httpResponse->status() === 401) {
            return true;
        }

        if (!is_array($json)) {
            $json = $httpResponse->json();
        }

        if (
            is_array($json)
            && ($json['resourceType'] ?? null) === 'OperationOutcome'
            && (($json['issue'][0]['code'] ?? null) === 'invalid-access-token')
        ) {
            return true;
        }

        $faultString = $json['fault']['faultstring'] ?? '';
        if (is_string($faultString) && stripos($faultString, 'access token') !== false) {
            return true;
        }

        return false;
    }

    /**
     * Kirim HTTP request ke Satu Sehat dengan auto-generate token & retry otomatis
     * saat token kosong, HTTP 401, atau OperationOutcome invalid-access-token.
     */
    public function sendSatuSehatRequest(string $method, string $urlOrEndpoint, $payload = null, array $headers = [])
    {
        if (str_starts_with($urlOrEndpoint, 'http://') || str_starts_with($urlOrEndpoint, 'https://')) {
            $url = $urlOrEndpoint;
        } else {
            $api = PengaturanSatuSehat::firstOrFail();
            $endpoint = ltrim($urlOrEndpoint, '/');
            $url = $endpoint === '' ? rtrim($api->baseUrl, '/') : rtrim($api->baseUrl, '/') . '/' . $endpoint;
        }

        $execute = function (?string $token) use ($method, $url, $payload, $headers) {
            $http = Http::timeout(15)->withToken($token);
            if (!empty($headers)) {
                $http = $http->withHeaders($headers);
            }

            return match (strtoupper($method)) {
                'PATCH' => $http->withBody(
                    is_string($payload) ? $payload : json_encode($payload),
                    $headers['Content-Type'] ?? 'application/json-patch+json'
                )->patch($url),
                'POST' => $http->post($url, $payload ?? []),
                'PUT' => $http->put($url, $payload ?? []),
                'DELETE' => $http->delete($url, is_array($payload) ? $payload : []),
                default => is_array($payload) && !empty($payload) ? $http->get($url, $payload) : $http->get($url),
            };
        };

        $token = $this->getAccessToken();
        $response = $execute($token);

        if ($this->isInvalidTokenResponse($response)) {
            Cache::forget('satusehat_access_token');
            $this->token_generate();
            $newToken = Cache::get('satusehat_access_token');
            if ($newToken) {
                $response = $execute($newToken);
            }
        }

        return $response;
    }

    public function responseSatuSehat($data)
    {
        if (!is_array($data) || !isset($data['resourceType'])) {
            $response = [
                'response' => $data,
                'metadata' => [
                    'message' => $data['fault']['faultstring'] ?? 'Response tidak valid dari server Satu Sehat',
                    'code' => 500,
                ],
            ];
            return json_decode(json_encode($response));
        }

        if ($data['resourceType'] == 'OperationOutcome') {
            if (($data['issue'][0]['code'] ?? null) == 'invalid-access-token') {
                Cache::forget('satusehat_access_token');
                $this->token_generate();
            }
            $message = $data['issue'][0]['diagnostics']
                ?? $data['issue'][0]['details']['text']
                ?? $data['issue'][0]['code']
                ?? 'OperationOutcome error';
            $response = [
                'response' => $data,
                'metadata' => [
                    'message' => $message,
                    'code' => 500,
                ],
            ];
        } else {
            $response = [
                'response' => $data,
                'metadata' => [
                    'message' => 'Ok',
                    'code' => 200,
                ],
            ];
        }

        return json_decode(json_encode($response));
    }
}
