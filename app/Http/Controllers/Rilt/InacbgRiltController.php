<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt;

use App\Http\Controllers\Controller;
use App\Models\PengaturanEklaim;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

class InacbgRiltController extends Controller
{
    public function token(): Response
    {
        $this->authorize('inacbg');

        $pengaturan = Schema::hasTable('pengaturan_eklaims')
            ? PengaturanEklaim::query()->first()
            : null;

        return Inertia::render('inacbg/TokenIndex', [
            'pengaturan' => [
                'nama' => (string) ($pengaturan->nama ?? ''),
                'kode' => (string) ($pengaturan->kode ?? ''),
                'baseUrl' => (string) ($pengaturan?->baseUrl ?: 'http://192.168.2.210/E-Klaim/ws.php'),
                'authUrl' => (string) ($pengaturan->authUrl ?? ''),
                'userKey' => (string) ($pengaturan->userKey ?? ''),
                'secretKey' => (string) ($pengaturan->secretKey ?? ''),
            ],
            'tableReady' => Schema::hasTable('pengaturan_eklaims'),
        ]);
    }

    public function storePengaturan(Request $request): RedirectResponse
    {
        $this->authorize('inacbg');

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kode' => ['required', 'string', 'max:100'],
            'baseUrl' => ['required', 'url', 'max:255'],
            'authUrl' => ['nullable', 'url', 'max:255'],
            'userKey' => ['nullable', 'string', 'max:255'],
            'secretKey' => ['required', 'string', 'max:255'],
        ]);

        if (! Schema::hasTable('pengaturan_eklaims')) {
            return back()->with('error', 'Tabel pengaturan_eklaims belum tersedia. Jalankan php artisan migrate terlebih dahulu.');
        }

        $pengaturan = PengaturanEklaim::query()->first() ?? new PengaturanEklaim;
        $pengaturan->nama = trim($validated['nama']);
        $pengaturan->kode = trim($validated['kode']);
        $pengaturan->baseUrl = trim($validated['baseUrl']);
        $pengaturan->authUrl = trim((string) ($validated['authUrl'] ?? '')) ?: null;
        $pengaturan->userKey = trim((string) ($validated['userKey'] ?? '')) ?: null;
        $pengaturan->secretKey = trim($validated['secretKey']);
        $pengaturan->save();

        return back()->with('success', 'Pengaturan INACBG / E-Klaim berhasil disimpan!');
    }

    public function testKoneksi(): JsonResponse
    {
        $this->authorize('inacbg');
        $start = microtime(true);

        $pengaturan = Schema::hasTable('pengaturan_eklaims')
            ? PengaturanEklaim::query()->first()
            : null;

        if (! $pengaturan || empty($pengaturan->baseUrl) || empty($pengaturan->secretKey)) {
            return response()->json([
                'ok' => false,
                'code' => 422,
                'message' => 'Konfigurasi Base URL dan Secret Key (AES-256) E-Klaim belum lengkap.',
                'latency_ms' => 0,
                'checked_at' => now()->format('Y-m-d H:i:s'),
            ]);
        }

        try {
            $payload = json_encode([
                'metadata' => ['method' => 'search_diagnosis'],
                'data' => ['keyword' => 'A00'],
            ], JSON_THROW_ON_ERROR);

            $encrypted = $this->encryptPayload($payload, trim((string) $pengaturan->secretKey));
            $httpResponse = Http::connectTimeout(5)
                ->timeout(10)
                ->withBody($encrypted, 'application/x-www-form-urlencoded')
                ->post(trim((string) $pengaturan->baseUrl));

            $latency = round((microtime(true) - $start) * 1000, 1);

            if (! $httpResponse->successful()) {
                return response()->json([
                    'ok' => false,
                    'code' => $httpResponse->status(),
                    'message' => 'Server E-Klaim merespons HTTP '.$httpResponse->status(),
                    'latency_ms' => $latency,
                    'checked_at' => now()->format('Y-m-d H:i:s'),
                ]);
            }

            $body = trim($httpResponse->body());
            $body = preg_replace('/^----BEGIN ENCRYPTED DATA----\R?|\R?----END ENCRYPTED DATA----$/m', '', $body) ?? $body;
            $decrypted = $this->decryptPayload($body, trim((string) $pengaturan->secretKey));

            if ($decrypted === 'SIGNATURE_NOT_MATCH' || $decrypted === false) {
                return response()->json([
                    'ok' => false,
                    'code' => 401,
                    'message' => 'Koneksi berhasil, tetapi Key Enkripsi AES-256 tidak cocok.',
                    'latency_ms' => $latency,
                    'checked_at' => now()->format('Y-m-d H:i:s'),
                ]);
            }

            $decoded = json_decode($decrypted, true);
            $metaCode = (int) ($decoded['metadata']['code'] ?? 200);
            $metaMsg = (string) ($decoded['metadata']['message'] ?? 'Terhubung ke Web Service E-Klaim INACBG.');

            return response()->json([
                'ok' => $metaCode === 200,
                'code' => $metaCode,
                'message' => $metaMsg,
                'latency_ms' => $latency,
                'checked_at' => now()->format('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'code' => 500,
                'message' => 'Gagal menghubungi server E-Klaim: '.$e->getMessage(),
                'latency_ms' => round((microtime(true) - $start) * 1000, 1),
                'checked_at' => now()->format('Y-m-d H:i:s'),
            ]);
        }
    }

    private function encryptPayload(string $data, string $hexKey): string
    {
        $key = @hex2bin($hexKey);
        if ($key === false || mb_strlen($key, '8bit') !== 32) {
            throw new \InvalidArgumentException('Secret Key harus berupa 64 karakter hex (256-bit).');
        }

        $ivSize = openssl_cipher_iv_length('aes-256-cbc');
        $iv = openssl_random_pseudo_bytes($ivSize);
        $encrypted = openssl_encrypt($data, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);
        if ($encrypted === false) {
            throw new \RuntimeException('Gagal mengenkripsi payload E-Klaim.');
        }

        $signature = mb_substr(hash_hmac('sha256', $encrypted, $key, true), 0, 10, '8bit');

        return chunk_split(base64_encode($signature.$iv.$encrypted));
    }

    private function decryptPayload(string $str, string $hexKey): string|false
    {
        $key = @hex2bin($hexKey);
        if ($key === false || mb_strlen($key, '8bit') !== 32) {
            return false;
        }

        $ivSize = openssl_cipher_iv_length('aes-256-cbc');
        $decoded = base64_decode($str, true);
        if ($decoded === false || mb_strlen($decoded, '8bit') <= $ivSize + 10) {
            return false;
        }

        $signature = mb_substr($decoded, 0, 10, '8bit');
        $iv = mb_substr($decoded, 10, $ivSize, '8bit');
        $encrypted = mb_substr($decoded, $ivSize + 10, null, '8bit');
        $calcSignature = mb_substr(hash_hmac('sha256', $encrypted, $key, true), 0, 10, '8bit');

        if (! hash_equals($signature, $calcSignature)) {
            return 'SIGNATURE_NOT_MATCH';
        }

        return openssl_decrypt($encrypted, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);
    }
}
