<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\IpUtils;
use Symfony\Component\HttpFoundation\Response;

class IpAllowlistMiddleware
{
    public function handle(Request $request, Closure $next, string $scope = 'global'): Response
    {
        $isAdminScope = $scope === 'admin';
        $enabled = $isAdminScope
            ? (bool) config('security.ip_allowlist.admin_enabled', false)
            : (bool) config('security.ip_allowlist.enabled', false);

        if (! $enabled) {
            return $next($request);
        }

        $allowedIps = $isAdminScope
            ? (array) config('security.ip_allowlist.admin_allowed_ips', [])
            : (array) config('security.ip_allowlist.allowed_ips', []);

        $clientIp = (string) $request->ip();

        if ($allowedIps !== [] && ! IpUtils::checkIp($clientIp, $allowedIps)) {
            Log::channel('security')->warning('SECURITY_ALERT: IP tidak diizinkan (Allowlist)', [
                'timestamp' => now()->toIso8601String(),
                'scope' => $scope,
                'ip' => $clientIp,
                'path' => $request->path(),
                'user_id' => auth()->id(),
            ]);

            try {
                $logger = activity('Security Alert - IP Diblokir');
                if (auth()->check()) {
                    $logger->causedBy(auth()->user());
                } else {
                    $logger->causedByAnonymous();
                }
                $logger->log("Akses dari IP {$clientIp} ditolak oleh IP allowlist (scope: {$scope}, path: {$request->path()})");
            } catch (\Throwable) {
                // Tetap lanjutkan blokir HTTP 403 meskipun koneksi DB belum tersedia
            }

            abort(403, 'Akses ditolak: Alamat IP Anda tidak terdaftar dalam IP allowlist.');
        }

        return $next($request);
    }
}
