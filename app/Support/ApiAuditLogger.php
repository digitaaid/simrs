<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ApiAuditLogger
{
    /**
     * Catat transaksi API tersanitasi ke file audit (api_audit) dan ActivityLog database
     * sesuai standar SATUSEHAT API Security (#14 On-Premises / #15 SaaS).
     *
     * @param  array<string, mixed>  $extra
     */
    public static function log(
        string $provider,
        string $method,
        string $endpoint,
        int $statusCode,
        ?string $clientId = null,
        ?float $durationMs = null,
        array $extra = [],
        bool $logActivity = true,
    ): void {
        $safeMethod = strtoupper($method);
        $safeEndpoint = self::sanitizeEndpoint($endpoint);
        $safeClientId = self::maskIdentifier($clientId);
        $roundedDuration = $durationMs !== null ? round($durationMs, 2) : null;

        $context = array_merge($extra, [
            'event' => 'api_transaction',
            'timestamp' => now()->toIso8601String(),
            'provider' => $provider,
            'method' => $safeMethod,
            'endpoint' => $safeEndpoint,
            'client_id' => $safeClientId,
            'status_response' => $statusCode,
            'duration_ms' => $roundedDuration,
            'actor_id' => Auth::id(),
        ]);

        if ($statusCode >= 500) {
            Log::channel('api_audit')->error('API transaction failed', $context);
        } elseif ($statusCode >= 400) {
            Log::channel('api_audit')->warning('API transaction client error', $context);
        } else {
            Log::channel('api_audit')->info('API transaction recorded', $context);
        }

        if ($logActivity) {
            self::logToActivity($provider, $safeMethod, $safeEndpoint, $statusCode, $safeClientId, $roundedDuration);
        }
    }

    /**
     * Sanitasi URL menjadi path saja tanpa query string, serta samarkan ID/NIK/No Kartu/SEP/UUID.
     */
    public static function sanitizeEndpoint(string $url): string
    {
        $path = parse_url($url, PHP_URL_PATH);
        $cleanPath = is_string($path) && $path !== '' ? $path : '/';

        $segments = array_values(array_filter(
            explode('/', trim($cleanPath, '/')),
            static fn (string $segment): bool => $segment !== ''
        ));

        if ($segments === []) {
            return '/';
        }

        $normalized = array_map(static function (string $segment): string {
            if (
                ctype_digit($segment)
                || Str::isUuid($segment)
                || (strlen($segment) >= 8 && preg_match('/\d/', $segment) === 1 && preg_match('/^[A-Za-z0-9\-_]+$/', $segment) === 1)
            ) {
                return '{param}';
            }

            return $segment;
        }, $segments);

        return '/'.implode('/', $normalized);
    }

    /**
     * Masking identitas client agar tidak menampilkan ID/username penuh di log.
     */
    public static function maskIdentifier(?string $value): string
    {
        $trimmed = trim((string) ($value ?? ''));
        if ($trimmed === '') {
            return 'system';
        }

        $length = strlen($trimmed);
        if ($length <= 6) {
            return '***';
        }

        return substr($trimmed, 0, 3).str_repeat('*', max(1, $length - 6)).substr($trimmed, -3);
    }

    /**
     * Deteksi nama provider API berdasarkan URL tujuan.
     *
     * @return array{key: string, label: string}
     */
    public static function resolveProvider(string $url): array
    {
        $haystack = strtolower($url);

        if (str_contains($haystack, 'satusehat') || str_contains($haystack, 'kemkes.go.id')) {
            return ['key' => 'satusehat', 'label' => 'SATUSEHAT'];
        }

        if (str_contains($haystack, 'aplicares')) {
            return ['key' => 'bpjs_aplicares', 'label' => 'BPJS Aplicares'];
        }

        if (str_contains($haystack, 'wsihs')) {
            return ['key' => 'bpjs_icare', 'label' => 'BPJS ICare'];
        }

        if (str_contains($haystack, 'pcare')) {
            return ['key' => 'bpjs_pcare', 'label' => 'BPJS PCare'];
        }

        if (str_contains($haystack, 'antrean')) {
            return ['key' => 'bpjs_antrian', 'label' => 'BPJS Antrian'];
        }

        if (str_contains($haystack, 'vclaim') || str_contains($haystack, 'bpjs-kesehatan.go.id')) {
            return ['key' => 'bpjs_vclaim', 'label' => 'BPJS VClaim'];
        }

        if (str_contains($haystack, 'terminologi') || str_contains($haystack, '/antrian/token')) {
            return ['key' => 'terminologi', 'label' => 'Terminologi'];
        }

        if (str_contains($haystack, 'whatsapp') || str_contains($haystack, 'wa.')) {
            return ['key' => 'whatsapp', 'label' => 'WhatsApp'];
        }

        return ['key' => 'external_api', 'label' => 'External API'];
    }

    private static function logToActivity(
        string $provider,
        string $method,
        string $endpoint,
        int $statusCode,
        string $clientId,
        ?float $durationMs,
    ): void {
        try {
            if (! Schema::hasTable('activity_log')) {
                return;
            }

            $user = Auth::user();
            $label = self::formatProviderLabel($provider);
            $description = Str::limit(
                "{$method} {$endpoint} (HTTP {$statusCode})",
                250
            );

            $logger = activity("API - {$label}")
                ->withProperties([
                    'provider' => $provider,
                    'method' => $method,
                    'endpoint' => $endpoint,
                    'client_id' => $clientId,
                    'status_response' => $statusCode,
                    'duration_ms' => $durationMs,
                ]);

            if ($user) {
                $logger->causedBy($user);
            } else {
                $logger->causedByAnonymous();
            }

            $logger->log($description);
        } catch (\Throwable) {
            // Jangan mengganggu transaksi API utama apabila penulisan ActivityLog gagal
        }
    }

    private static function formatProviderLabel(string $provider): string
    {
        return match (strtolower($provider)) {
            'satusehat' => 'SATUSEHAT',
            'bpjs_vclaim' => 'BPJS VClaim',
            'bpjs_antrian' => 'BPJS Antrian',
            'bpjs_aplicares' => 'BPJS Aplicares',
            'bpjs_pcare' => 'BPJS PCare',
            'bpjs_icare' => 'BPJS ICare',
            'terminologi' => 'Terminologi',
            'whatsapp' => 'WhatsApp',
            default => Str::headline($provider),
        };
    }
}
