<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Services\SecurityMonitorService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MonitorSensitiveAccessMiddleware
{
    /**
     * Prefix path sensitif (ERM, pasien, user, log, satusehat, klaim).
     */
    private const SENSITIVE_PREFIXES = [
        'pasien',
        'erm',
        'rajal',
        'ranap',
        'igd',
        'rekammedis',
        'satusehat',
        'user',
        'role',
        'log-aktifitas',
        'log-viewer',
        'casemix',
        'eklaim',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            $path = ltrim($request->path(), '/');
            foreach (self::SENSITIVE_PREFIXES as $prefix) {
                if ($path === $prefix || str_starts_with($path, $prefix . '/')) {
                    SecurityMonitorService::recordSensitiveAccess($request);
                    break;
                }
            }
        }

        return $next($request);
    }
}
