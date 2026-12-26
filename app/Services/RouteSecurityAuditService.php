<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Routing\RedirectController;
use Illuminate\Routing\Route;
use Illuminate\Routing\Router;

class RouteSecurityAuditService
{
    /**
     * Prefix route internal/vendor yang dikecualikan dari audit.
     *
     * @var list<string>
     */
    private const IGNORED_PREFIXES = [
        '_ignition',
        '_debugbar',
        '_inertia',
        '_boost',
        'livewire',
        'sanctum/',
        'captcha/',
        'log-viewer-opcodes/',
    ];

    /**
     * Route publik yang memang sengaja tidak memerlukan middleware auth.
     *
     * @var list<string>
     */
    private const PUBLIC_ROUTE_URIS = [
        '/',
        'login',
        'register',
        'logout',
        'refresh-captcha',
        'password/reset',
        'password/email',
        'password/reset/{token}',
        'adminlte/darkmode/toggle',
        'storage/{path}',
        'anjunganantrian',
        'daftarantrian',
        'antrianonline/{kodebooking}',
        'displayantrian',
        'displayantrianfarmasi',
        'displaynomor',
        'displaynomorfarmasi',
        'displayranap',
        'getdisplayantrian',
        'updatenomorantrean',
        'api/antrian/token',
        'rilt',
        'rilt/check',
        'rilt/adminlte-components',
    ];

    /**
     * Pola URI sensitif yang wajib memiliki middleware otorisasi selain auth.
     *
     * @var list<string>
     */
    private const SENSITIVE_PATTERNS = [
        'print',
        'export',
        'download',
        'pdf',
        'csv',
        'backup',
        'penunjang',
        'upload-berkas',
        'kamar-bed',
        'kemoterapi',
        'farmasi',
        'apotek',
        'kasir',
        'keuangan',
        'rekam-medis',
        'pasien',
        'vclaim',
        'satusehat',
        'inacbg',
        'bpjs',
        'pengaturan',
        'log-aktifitas',
        'log-viewer',
        'health',
        'sbom',
    ];

    public function __construct(private readonly Router $router) {}

    /**
     * @return array{
     *     total_routes: int,
     *     missing_auth: list<array{method: string, uri: string, name: string, action: string}>,
     *     missing_permission: list<array{method: string, uri: string, name: string, action: string}>
     * }
     */
    public function audit(): array
    {
        $missingAuth = [];
        $missingPermission = [];
        $totalRoutes = 0;

        foreach ($this->router->getRoutes() as $route) {
            if ($this->shouldIgnore($route)) {
                continue;
            }

            $totalRoutes++;
            $uri = $route->uri();
            $middleware = $this->normalizeMiddleware($route);

            $hasAuth = $this->hasAuthMiddleware($middleware);
            $hasPermission = $this->hasPermissionMiddleware($middleware);

            if (! $hasAuth && ! $this->isPublicRoute($uri)) {
                $missingAuth[] = $this->formatIssue($route);

                continue;
            }

            if ($hasAuth && ! $hasPermission && ! str_starts_with($uri, 'api/antrian/') && $this->isSensitiveUri($uri)) {
                $missingPermission[] = $this->formatIssue($route);
            }
        }

        return [
            'total_routes' => $totalRoutes,
            'missing_auth' => $missingAuth,
            'missing_permission' => $missingPermission,
        ];
    }

    private function shouldIgnore(Route $route): bool
    {
        $uri = ltrim($route->uri(), '/');

        foreach (self::IGNORED_PREFIXES as $prefix) {
            if (str_starts_with($uri, $prefix)) {
                return true;
            }
        }

        $action = ltrim($route->getActionName(), '\\');

        return $action === RedirectController::class
            || str_starts_with($action, RedirectController::class.'@');
    }

    /**
     * @return list<string>
     */
    private function normalizeMiddleware(Route $route): array
    {
        $result = [];

        foreach ($route->gatherMiddleware() as $item) {
            if (is_string($item)) {
                $result[] = $item;
            }
        }

        return $result;
    }

    /**
     * @param  list<string>  $middleware
     */
    private function hasAuthMiddleware(array $middleware): bool
    {
        foreach ($middleware as $item) {
            if (
                $item === 'auth'
                || str_starts_with($item, 'auth:')
                || str_starts_with($item, 'Illuminate\\Auth\\Middleware\\Authenticate')
                || $item === 'mjkn.token'
                || str_contains($item, 'VerifyMjknToken')
                || str_contains($item, 'EnsureApiAntrianToken')
            ) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  list<string>  $middleware
     */
    private function hasPermissionMiddleware(array $middleware): bool
    {
        foreach ($middleware as $item) {
            if (
                str_starts_with($item, 'can:')
                || str_starts_with($item, 'Illuminate\\Auth\\Middleware\\Authorize:')
                || str_starts_with($item, 'permission:')
                || str_starts_with($item, 'role:')
                || str_contains($item, 'PermissionMiddleware:')
                || str_contains($item, 'RoleMiddleware:')
            ) {
                return true;
            }
        }

        return false;
    }

    private function isPublicRoute(string $uri): bool
    {
        return in_array($uri, self::PUBLIC_ROUTE_URIS, true);
    }

    private function isSensitiveUri(string $uri): bool
    {
        foreach (self::SENSITIVE_PATTERNS as $pattern) {
            if (str_contains($uri, $pattern)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array{method: string, uri: string, name: string, action: string}
     */
    private function formatIssue(Route $route): array
    {
        return [
            'method' => implode('|', $route->methods()),
            'uri' => $route->uri(),
            'name' => $route->getName() ?? '-',
            'action' => $route->getActionName(),
        ];
    }
}
