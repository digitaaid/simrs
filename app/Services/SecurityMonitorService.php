<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SecurityMonitorService
{
    public static function recordFailedLogin(Request $request, string $reason): void
    {
        $ip = (string) $request->ip();
        $windowMinutes = max(1, (int) config('security.monitoring.anomaly_failed_login_window_minutes', 10));
        $threshold = max(1, (int) config('security.monitoring.anomaly_failed_login_threshold', 5));

        $cacheKey = 'sec_failed_login:'.sha1($ip);
        $attempts = (int) Cache::get($cacheKey, 0) + 1;
        Cache::put($cacheKey, $attempts, now()->addMinutes($windowMinutes));

        Log::channel('security')->warning('Failed login attempt', [
            'timestamp' => now()->toIso8601String(),
            'ip' => $ip,
            'attempts_in_window' => $attempts,
            'reason' => $reason,
        ]);

        if ($attempts >= $threshold) {
            Log::channel('security')->alert('SECURITY_ALERT: Anomaly Failed Login / Potensi Brute Force', [
                'timestamp' => now()->toIso8601String(),
                'ip' => $ip,
                'attempts' => $attempts,
                'window_minutes' => $windowMinutes,
            ]);

            try {
                activity('Security Alert - Anomali Login')
                    ->causedByAnonymous()
                    ->log("Terdeteksi {$attempts} kali gagal login dari IP {$ip} dalam {$windowMinutes} menit.");
            } catch (\Throwable) {
                // Log channel security sudah tercatat
            }
        }
    }

    public static function recordSensitiveAccess(Request $request): void
    {
        $user = $request->user();
        if (! $user) {
            return;
        }

        $ip = (string) $request->ip();
        $routeName = $request->route()?->getName() ?: $request->path();

        Log::channel('security')->info('Sensitive Resource Access', [
            'timestamp' => now()->toIso8601String(),
            'user_id' => $user->id,
            'ip' => $ip,
            'method' => $request->method(),
            'route' => $routeName,
        ]);

        $threshold = max(10, (int) config('security.monitoring.anomaly_sensitive_read_threshold', 60));
        $rateKey = 'sec_sensitive_rate:'.$user->id.':'.sha1($ip);
        $count = (int) Cache::get($rateKey, 0) + 1;
        Cache::put($rateKey, $count, now()->addMinute());

        if ($count === $threshold) {
            Log::channel('security')->alert('SECURITY_ALERT: Anomaly High-Frequency Sensitive Data Access', [
                'timestamp' => now()->toIso8601String(),
                'user_id' => $user->id,
                'ip' => $ip,
                'requests_per_minute' => $count,
                'last_route' => $routeName,
            ]);

            try {
                activity('Security Alert - Anomali Akses Data')
                    ->causedBy($user)
                    ->log("Terdeteksi akses data sensitif frekuensi tinggi ({$count} req/menit) oleh user ID {$user->id} dari IP {$ip}.");
            } catch (\Throwable) {
                // Log channel security sudah tercatat
            }
        }
    }
}
