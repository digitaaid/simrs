<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ApiAuditLogger
{
    /**
     * Catat transaksi API tersanitasi sesuai standar SATUSEHAT API Security (#14 On-Premises / #15 SaaS).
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
    ): void {
        $context = array_merge($extra, [
            'event' => 'api_transaction',
            'timestamp' => now()->toIso8601String(),
            'provider' => $provider,
            'method' => strtoupper($method),
            'endpoint' => $endpoint,
            'client_id' => $clientId ?? 'system',
            'status_response' => $statusCode,
            'duration_ms' => $durationMs !== null ? round($durationMs, 2) : null,
            'actor_id' => Auth::id(),
        ]);

        if ($statusCode >= 500) {
            Log::channel('api_audit')->error('API transaction failed', $context);

            return;
        }

        if ($statusCode >= 400) {
            Log::channel('api_audit')->warning('API transaction client error', $context);

            return;
        }

        Log::channel('api_audit')->info('API transaction recorded', $context);
    }
}
