<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class TerminologiService
{
    public const CACHE_TOKEN_KEY = 'terminologi_api_token';

    public const SUPPORTED_TYPES = ['snomed', 'kfa', 'loinc', 'kptl', 'icd10', 'icd9'];

    /**
     * Ambil base URL API terminologi tanpa trailing slash.
     */
    public function baseUrl(): string
    {
        return rtrim((string) config('services.terminologi.base_url', 'http://simrs.rsudwaled.com/api'), '/');
    }

    /**
     * Ambil bearer token dari cache atau endpoint /antrian/token.
     */
    public function getToken(bool $forceRefresh = false): ?string
    {
        if (! $forceRefresh) {
            $cached = Cache::get(self::CACHE_TOKEN_KEY);
            if (is_string($cached) && $cached !== '') {
                return $cached;
            }
        }

        $username = (string) config('services.terminologi.username', '');
        $password = (string) config('services.terminologi.password', '');

        if ($username === '' || $password === '') {
            return null;
        }

        try {
            $response = Http::acceptJson()
                ->timeout(15)
                ->withHeaders([
                    'x-username' => $username,
                    'x-password' => $password,
                ])
                ->get($this->baseUrl().'/antrian/token');

            if (! $response->successful()) {
                return null;
            }

            $json = $response->json();
            $token = $json['response']['token'] ?? $json['token'] ?? null;

            if (is_string($token) && $token !== '') {
                Cache::put(self::CACHE_TOKEN_KEY, $token, now()->addMinutes(50));

                return $token;
            }
        } catch (\Throwable) {
            return null;
        }

        return null;
    }

    /**
     * Cari terminologi berdasarkan tipe (snomed, kfa, loinc, kptl).
     *
     * @param  array<string, mixed>  $query
     * @return array{ok: bool, status: int, message: string, data: mixed}
     */
    public function search(string $type, array $query = []): array
    {
        if (! in_array($type, self::SUPPORTED_TYPES, true)) {
            return [
                'ok' => false,
                'status' => 422,
                'message' => 'Tipe terminologi tidak didukung.',
                'data' => null,
            ];
        }

        $filteredQuery = array_filter(
            $query,
            static fn ($value): bool => $value !== null && $value !== ''
        );

        return $this->requestGet("terminologi/{$type}", $filteredQuery);
    }

    /**
     * Lookup detail kode terminologi berdasarkan kode.
     *
     * @return array{ok: bool, status: int, message: string, data: mixed}
     */
    public function lookup(string $type, string $code, string $source = 'all'): array
    {
        if (! in_array($type, self::SUPPORTED_TYPES, true)) {
            return [
                'ok' => false,
                'status' => 422,
                'message' => 'Tipe terminologi tidak didukung.',
                'data' => null,
            ];
        }

        $trimmedCode = trim($code);
        if ($trimmedCode === '') {
            return [
                'ok' => false,
                'status' => 422,
                'message' => 'Kode terminologi tidak boleh kosong.',
                'data' => null,
            ];
        }

        return $this->requestGet(
            "terminologi/{$type}/".rawurlencode($trimmedCode),
            ['source' => $source !== '' ? $source : 'all']
        );
    }

    /**
     * Kirim request GET ke API Terminologi dengan auto-refresh token saat 401.
     *
     * @param  array<string, mixed>  $query
     * @return array{ok: bool, status: int, message: string, data: mixed}
     */
    public function requestGet(string $path, array $query = []): array
    {
        $token = $this->getToken();
        if (! $token) {
            return [
                'ok' => false,
                'status' => 401,
                'message' => 'Gagal mendapatkan token autentikasi API Terminologi.',
                'data' => null,
            ];
        }

        $url = $this->baseUrl().'/'.ltrim($path, '/');

        try {
            $response = $this->sendGet($url, $token, $query);

            if ($response->status() === 401) {
                Cache::forget(self::CACHE_TOKEN_KEY);
                $newToken = $this->getToken(true);
                if ($newToken) {
                    $response = $this->sendGet($url, $newToken, $query);
                }
            }

            $json = $response->json();

            if (! $response->successful()) {
                $errorMsg = $this->extractErrorMessage($json, $response->status());

                return [
                    'ok' => false,
                    'status' => $response->status(),
                    'message' => $errorMsg,
                    'data' => $json,
                ];
            }

            return [
                'ok' => true,
                'status' => $response->status(),
                'message' => (string) ($json['metadata']['message'] ?? $json['message'] ?? 'Ok'),
                'data' => $json,
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'status' => 500,
                'message' => 'Koneksi ke server Terminologi gagal: '.$e->getMessage(),
                'data' => null,
            ];
        }
    }

    /**
     * Ekstrak daftar item dari berbagai variasi struktur payload API.
     *
     * @return array<int, array<string, mixed>>
     */
    public function extractItems(mixed $payload): array
    {
        if (! is_array($payload)) {
            return [];
        }

        $candidates = [
            $payload['response']['items'] ?? null,
            $payload['response']['results'] ?? null,
            $payload['response']['data'] ?? null,
            $payload['response'] ?? null,
            $payload['data']['items'] ?? null,
            $payload['data']['results'] ?? null,
            $payload['data']['data'] ?? null,
            $payload['data'] ?? null,
            $payload['items'] ?? null,
            $payload['results'] ?? null,
            $payload['entry'] ?? null,
        ];

        foreach ($candidates as $candidate) {
            if (is_array($candidate) && array_is_list($candidate)) {
                return array_values(array_filter($candidate, 'is_array'));
            }
        }

        if (array_is_list($payload)) {
            return array_values(array_filter($payload, 'is_array'));
        }

        return [];
    }

    /**
     * Ekstrak total item dari payload API bila tersedia.
     */
    public function extractTotal(mixed $payload, int $fallback = 0): int
    {
        if (! is_array($payload)) {
            return $fallback;
        }

        $candidates = [
            $payload['response']['total'] ?? null,
            $payload['response']['count'] ?? null,
            $payload['data']['total'] ?? null,
            $payload['data']['count'] ?? null,
            $payload['meta']['total'] ?? null,
            $payload['total'] ?? null,
            $payload['count'] ?? null,
        ];

        foreach ($candidates as $val) {
            if (is_numeric($val)) {
                return (int) $val;
            }
        }

        return $fallback;
    }

    /**
     * Ekstrak detail satu entitas dari respons lookup.
     *
     * @return array<string, mixed>|null
     */
    public function extractDetail(mixed $payload): ?array
    {
        if (! is_array($payload)) {
            return null;
        }

        $candidates = [
            $payload['response']['item'] ?? null,
            $payload['response']['data'] ?? null,
            $payload['response'] ?? null,
            $payload['data'] ?? null,
            $payload['item'] ?? null,
        ];

        foreach ($candidates as $candidate) {
            if (is_array($candidate) && ! array_is_list($candidate) && $candidate !== []) {
                return $candidate;
            }
        }

        return ! array_is_list($payload) && $payload !== [] ? $payload : null;
    }

    /**
     * @param  array<string, mixed>  $query
     */
    private function sendGet(string $url, string $token, array $query): Response
    {
        $http = Http::acceptJson()
            ->timeout(20)
            ->withToken($token);

        if ($query !== []) {
            $http = $http->withQueryParameters($query);
        }

        return $http->get($url);
    }

    private function extractErrorMessage(mixed $json, int $status): string
    {
        if (is_array($json)) {
            $msg = $json['metadata']['message']
                ?? $json['message']
                ?? $json['error']
                ?? null;

            if (is_string($msg) && $msg !== '') {
                return "HTTP {$status}: {$msg}";
            }
        }

        return "Permintaan ke API Terminologi gagal (HTTP {$status}).";
    }
}
