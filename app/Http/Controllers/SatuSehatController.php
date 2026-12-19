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
        $credentials = PengaturanSatuSehat::resolveCredentials();
        if (empty($credentials['auth_url']) || empty($credentials['client_id']) || empty($credentials['client_secret'])) {
            return response()->json([
                'error' => 'Pengaturan Satu Sehat belum dikonfigurasi.',
            ], 500);
        }

        $url = rtrim($credentials['auth_url'], '/') . '/accesstoken?grant_type=client_credentials';
        $startedAt = microtime(true);
        $response = Http::timeout(15)->asForm()->post($url, [
            'client_id' => $credentials['client_id'],
            'client_secret' => $credentials['client_secret'],
        ]);
        $durationMs = (int) round((microtime(true) - $startedAt) * 1000);

        $clientId = $credentials['client_id'];
        $maskedClientId = strlen($clientId) > 6
            ? substr($clientId, 0, 3) . str_repeat('*', max(1, strlen($clientId) - 6)) . substr($clientId, -3)
            : '***';

        if ($response->successful()) {
            $json = $response->json();
            $expiresIn = max(60, ((int) ($json['expires_in'] ?? 3600)) - 60);
            Cache::put('satusehat_access_token', $json['access_token'], $expiresIn);
            Cache::put('satusehat_client_id', $json['client_id'] ?? $credentials['client_id'], $expiresIn);
            Cache::put('satusehat_application_name', $json['application_name'] ?? null, $expiresIn);
        }

        Log::channel('security')->info('SATUSEHAT API OAuth2 Token Request', [
            'timestamp' => now()->toIso8601String(),
            'method' => 'POST',
            'endpoint' => '/accesstoken',
            'client_id' => $maskedClientId,
            'status_code' => $response->status(),
            'duration_ms' => $durationMs,
        ]);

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
        $credentials = PengaturanSatuSehat::resolveCredentials();

        if (str_starts_with($urlOrEndpoint, 'http://') || str_starts_with($urlOrEndpoint, 'https://')) {
            $url = $urlOrEndpoint;
        } else {
            if (empty($credentials['base_url'])) {
                throw new \RuntimeException('Base URL Satu Sehat belum dikonfigurasi.');
            }
            $endpoint = ltrim($urlOrEndpoint, '/');
            $url = $endpoint === '' ? rtrim($credentials['base_url'], '/') : rtrim($credentials['base_url'], '/') . '/' . $endpoint;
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

        $startedAt = microtime(true);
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
        $durationMs = (int) round((microtime(true) - $startedAt) * 1000);

        $clientId = (string) (Cache::get('satusehat_client_id') ?: ($credentials['client_id'] ?? ''));
        $maskedClientId = strlen($clientId) > 6
            ? substr($clientId, 0, 3) . str_repeat('*', max(1, strlen($clientId) - 6)) . substr($clientId, -3)
            : ($clientId !== '' ? '***' : 'unknown');

        $parsedPath = parse_url($url, PHP_URL_PATH) ?: '/';
        Log::channel('security')->info('SATUSEHAT API Transaction', [
            'timestamp' => now()->toIso8601String(),
            'method' => strtoupper($method),
            'endpoint' => $parsedPath,
            'client_id' => $maskedClientId,
            'status_code' => $response->status(),
            'duration_ms' => $durationMs,
        ]);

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
