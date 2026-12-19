<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Models\PengaturanVclaim;
use App\Support\BpjsTimestamp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class AplicaresController extends ApiController
{
    public $baseurl = 'https://apijkn.bpjs-kesehatan.go.id/';

    /**
     * Ambil konfigurasi API BPJS dari PengaturanVclaim.
     */
    public function api()
    {
        $api = PengaturanVclaim::first();
        $data = [
            'base_url' => $this->resolveBaseUrl($api->baseUrl ?? null),
            'user_id' => $api->kode ?? null,
            'user_key' => $api->userKey ?? null,
            'secret_key' => $api->secretKey ?? null,
            'kode_ppk' => Pengaturan::current()->kodeFaskes(),
        ];

        return json_decode(json_encode($data));
    }

    /**
     * Tentukan Base URL Aplicares sesuai Trustmark BPJS: {Base URL}/aplicaresws/rest/...
     */
    protected function resolveBaseUrl(?string $vclaimBaseUrl): string
    {
        $configured = config('bpjs.aplicares_base_url');
        if (!empty($configured)) {
            return rtrim($configured, '/') . '/';
        }

        if (!empty($vclaimBaseUrl)) {
            $parsed = parse_url($vclaimBaseUrl);
            if (!empty($parsed['scheme']) && !empty($parsed['host'])) {
                $port = isset($parsed['port']) ? ':' . $parsed['port'] : '';
                return $parsed['scheme'] . '://' . $parsed['host'] . $port . '/';
            }
        }

        return rtrim($this->baseurl, '/') . '/';
    }

    /**
     * Tentukan kode PPK faskes.
     */
    protected function resolveKodePpk(?string $kodeppk = null): string
    {
        $kode = trim((string) ($kodeppk ?? ''));
        if ($kode !== '') {
            return $kode;
        }

        return Pengaturan::current()->kodeFaskes();
    }

    /**
     * Generate signature & header autentikasi BPJS Aplicares.
     */
    public function signature(): array
    {
        $api = $this->api();
        $cons_id = (string) ($api->user_id ?? '');
        $secretKey = (string) ($api->secret_key ?? '');
        $userkey = (string) ($api->user_key ?? '');

        $tStamp = strval(BpjsTimestamp::nowTimestamp($api->base_url ?? null));
        $signature = hash_hmac('sha256', $cons_id . '&' . $tStamp, $secretKey, true);
        $encodedSignature = base64_encode($signature);

        return [
            'user_key' => $userkey,
            'X-cons-id' => $cons_id,
            'X-timestamp' => $tStamp,
            'X-signature' => $encodedSignature,
            'decrypt_key' => $cons_id . $secretKey . $tStamp,
        ];
    }

    /**
     * Header HTTP standar untuk request ke Aplicares.
     */
    protected function requestHeaders(array $extra = []): array
    {
        $sig = $this->signature();

        return array_merge([
            'user_key' => $sig['user_key'],
            'X-cons-id' => $sig['X-cons-id'],
            'X-timestamp' => $sig['X-timestamp'],
            'X-signature' => $sig['X-signature'],
            'Accept' => 'application/json',
        ], $extra);
    }

    /**
     * Validasi apakah kredensial BPJS sudah dikonfigurasi.
     */
    protected function ensureCredentials(): ?object
    {
        $api = $this->api();
        if (empty($api->user_id) || empty($api->secret_key) || empty($api->user_key)) {
            return $this->sendError('Konfigurasi BPJS (Cons ID, Secret Key, User Key) belum diisi pada Pengaturan VClaim.', 400);
        }

        return null;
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
        BpjsTimestamp::syncFromResponse($response);
        $body = json_decode($response->body());
        $meta = $body->metadata ?? ($body->metaData ?? null);
        if (!$body || !$meta) {
            return $this->sendError('Response dari server BPJS Aplicares tidak valid (HTTP ' . $response->status() . ')', $response->status() ?: 500);
        }

        $code = $meta->code ?? 500;
        $message = $meta->message ?? 'Terjadi kesalahan';
        if ($code == 200 || $code == 1) {
            $encrypted = $body->response ?? null;
            $data = $encrypted ? json_decode($this->stringDecrypt($signature['decrypt_key'], $encrypted)) : null;
            if ($code == 1) {
                $code = 200;
            }
            return $this->sendResponse($data, $code);
        }

        return $this->sendError($message, $code);
    }

    public function response_no_decrypt($response)
    {
        $body = json_decode($response->body());
        $meta = $body->metadata ?? ($body->metaData ?? null);

        if (!$body || !$meta) {
            return $this->sendError(
                'Response dari server BPJS Aplicares tidak valid (HTTP ' . $response->status() . ')',
                $response->status() ?: 500
            );
        }

        $metadata = [
            'message' => $meta->message ?? 'Terjadi kesalahan',
            'code' => $meta->code ?? ($response->status() ?: 500),
        ];

        if (isset($meta->totalitems)) {
            $metadata['totalitems'] = $meta->totalitems;
        }

        $result = [
            'response' => $body->response ?? null,
            'metadata' => $metadata,
        ];

        return json_decode(json_encode($result));
    }

    /**
     * Ekstrak payload kamar dari Request (mendukung format langsung maupun wrapped di key 'data').
     */
    protected function extractBedPayload(Request $request): array
    {
        $input = $request->input('data');
        if (is_array($input)) {
            return $input;
        }

        return $request->only([
            'kodekelas',
            'koderuang',
            'namaruang',
            'kapasitas',
            'tersedia',
            'tersediapria',
            'tersediawanita',
            'tersediapriawanita',
        ]);
    }

    /**
     * Normalisasi payload kamar sesuai format JSON Trustmark BPJS Aplicares.
     */
    protected function formatBedPayload(array $payload): array
    {
        return [
            'kodekelas' => (string) $payload['kodekelas'],
            'koderuang' => (string) $payload['koderuang'],
            'namaruang' => (string) $payload['namaruang'],
            'kapasitas' => (string) $payload['kapasitas'],
            'tersedia' => (string) $payload['tersedia'],
            'tersediapria' => (string) ($payload['tersediapria'] ?? '0'),
            'tersediawanita' => (string) ($payload['tersediawanita'] ?? '0'),
            'tersediapriawanita' => (string) ($payload['tersediapriawanita'] ?? '0'),
        ];
    }

    /**
     * Referensi Kamar: GET {Base URL}/aplicaresws/rest/ref/kelas
     */
    public function referensi_kamar()
    {
        if ($err = $this->ensureCredentials()) {
            return $err;
        }

        try {
            $url = $this->api()->base_url . 'aplicaresws/rest/ref/kelas';
            $headers = $this->requestHeaders(['Content-Type' => 'application/json']);
            $response = Http::withHeaders($headers)->timeout(15)->get($url);
            return $this->response_no_decrypt($response);
        } catch (\Throwable $th) {
            return $this->sendError('Gagal menghubungi server Aplicares BPJS: ' . $th->getMessage(), 500);
        }
    }

    /**
     * Update Ketersediaan Tempat Tidur: POST {Base URL}/aplicaresws/rest/bed/update/{kodeppk}
     */
    public function update_ketersediaan_kamar(Request $request)
    {
        if ($err = $this->ensureCredentials()) {
            return $err;
        }

        $payload = $this->extractBedPayload($request);
        $validator = Validator::make($payload, [
            'kodekelas' => 'required|string',
            'koderuang' => 'required|string',
            'namaruang' => 'required|string',
            'kapasitas' => 'required|numeric|min:0',
            'tersedia' => 'required|numeric|min:0',
            'tersediapria' => 'nullable|numeric|min:0',
            'tersediawanita' => 'nullable|numeric|min:0',
            'tersediapriawanita' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }

        try {
            $kodeppk = $this->resolveKodePpk($request->input('kodeppk'));
            $url = $this->api()->base_url . 'aplicaresws/rest/bed/update/' . $kodeppk;
            $headers = $this->requestHeaders(['Content-Type' => 'application/json']);
            $data = $this->formatBedPayload($payload);

            $response = Http::withHeaders($headers)->timeout(15)->post($url, $data);

            return $this->response_no_decrypt($response);
        } catch (\Throwable $th) {
            return $this->sendError('Gagal mengupdate ketersediaan kamar ke Aplicares: ' . $th->getMessage(), 500);
        }
    }

    /**
     * Insert Ruangan Baru: POST {Base URL}/aplicaresws/rest/bed/create/{kodeppk}
     */
    public function ruangan_baru(Request $request)
    {
        if ($err = $this->ensureCredentials()) {
            return $err;
        }

        $payload = $this->extractBedPayload($request);
        $validator = Validator::make($payload, [
            'kodekelas' => 'required|string',
            'koderuang' => 'required|string',
            'namaruang' => 'required|string',
            'kapasitas' => 'required|numeric|min:0',
            'tersedia' => 'required|numeric|min:0',
            'tersediapria' => 'nullable|numeric|min:0',
            'tersediawanita' => 'nullable|numeric|min:0',
            'tersediapriawanita' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }

        try {
            $kodeppk = $this->resolveKodePpk($request->input('kodeppk'));
            $url = $this->api()->base_url . 'aplicaresws/rest/bed/create/' . $kodeppk;
            $headers = $this->requestHeaders(['Content-Type' => 'application/json']);
            $data = $this->formatBedPayload($payload);

            $response = Http::withHeaders($headers)->timeout(15)->post($url, $data);

            return $this->response_no_decrypt($response);
        } catch (\Throwable $th) {
            return $this->sendError('Gagal menambahkan ruangan baru ke Aplicares: ' . $th->getMessage(), 500);
        }
    }

    /**
     * Melihat Data Ketersediaan Kamar RS: GET {Base URL}/aplicaresws/rest/bed/read/{kodeppk}/{start}/{limit}
     */
    public function ketersediaan_kamar(?Request $request = null, int $start = 1, int $limit = 200, ?string $kodeppk = null)
    {
        if ($err = $this->ensureCredentials()) {
            return $err;
        }

        $start = max(1, (int) ($request?->input('start') ?? $start));
        $limit = max(1, (int) ($request?->input('limit') ?? $limit));
        $kodeppk = $this->resolveKodePpk($request?->input('kodeppk') ?? $kodeppk);

        try {
            $url = $this->api()->base_url . "aplicaresws/rest/bed/read/{$kodeppk}/{$start}/{$limit}";
            $headers = $this->requestHeaders();
            $response = Http::withHeaders($headers)->timeout(15)->get($url);

            return $this->response_no_decrypt($response);
        } catch (\Throwable $th) {
            return $this->sendError('Gagal mengambil data ketersediaan kamar dari Aplicares: ' . $th->getMessage(), 500);
        }
    }

    /**
     * Hapus Ruangan: POST {Base URL}/aplicaresws/rest/bed/delete/{kodeppk}
     */
    public function hapus_ruangan(Request $request)
    {
        if ($err = $this->ensureCredentials()) {
            return $err;
        }

        $validator = Validator::make($request->all(), [
            'kodekelas' => 'required|string',
            'koderuang' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 400);
        }

        try {
            $kodeppk = $this->resolveKodePpk($request->input('kodeppk'));
            $url = $this->api()->base_url . 'aplicaresws/rest/bed/delete/' . $kodeppk;
            $headers = $this->requestHeaders(['Content-Type' => 'application/json']);
            $data = [
                'kodekelas' => (string) $request->kodekelas,
                'koderuang' => (string) $request->koderuang,
            ];

            $response = Http::withHeaders($headers)->timeout(15)->post($url, $data);

            return $this->response_no_decrypt($response);
        } catch (\Throwable $th) {
            return $this->sendError('Gagal menghapus ruangan di Aplicares: ' . $th->getMessage(), 500);
        }
    }
}
