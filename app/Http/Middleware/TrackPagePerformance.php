<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Services\LivewirePerformanceTracker;
use Closure;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class TrackPagePerformance
{
    private const ATTR_KEY = '_page_performance_metrics';

    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->shouldTrack($request)) {
            return $next($request);
        }

        $tracker = app(LivewirePerformanceTracker::class);
        $tracker->start();

        $startTime = microtime(true);
        $active = true;
        $queryCount = 0;
        $queryTimeMs = 0.0;
        $slowestQueryMs = 0.0;
        $slowestQuerySql = null;

        DB::listen(static function (QueryExecuted $query) use (
            $tracker,
            &$active,
            &$queryCount,
            &$queryTimeMs,
            &$slowestQueryMs,
            &$slowestQuerySql
        ): void {
            if (! $active) {
                return;
            }

            // Abaikan query ke tabel log performa sendiri
            if (str_contains($query->sql, 'page_performance_logs')) {
                return;
            }

            $queryCount++;
            $time = (float) $query->time;
            $queryTimeMs += $time;

            if ($time > $slowestQueryMs) {
                $slowestQueryMs = $time;
                // Hanya simpan template SQL ber-placeholder (?) tanpa binding agar tidak mencatat data pasien
                $slowestQuerySql = Str::limit(preg_replace('/\s+/', ' ', trim($query->sql)) ?? $query->sql, 1000);
            }

            $tracker->recordQuery($query);
        });

        try {
            $response = $next($request);
        } finally {
            $active = false;
            $completedComponents = $tracker->consumeCompleted();
        }

        $durationMs = (int) round((microtime(true) - $startTime) * 1000);
        $minDurationMs = (int) config('performance.min_duration_ms', 0);

        $isLivewire = $this->isLivewireRequest($request);
        $isApi = ! $isLivewire && ($request->is('api') || $request->is('api/*'));
        $normalizedPath = $this->resolveNormalizedPath($request, $isLivewire);

        if ($this->isIgnoredPath($normalizedPath)) {
            return $response;
        }

        $route = $request->route();
        $routeName = $route?->getName();
        $userId = auth()->id();
        $method = strtoupper($request->method());
        $statusCode = $response->getStatusCode();
        $memoryMb = round(memory_get_peak_usage(true) / 1048576, 2);
        $ipAddress = $request->ip();
        $now = now();

        $rows = [];

        if ($isLivewire && $completedComponents !== []) {
            foreach ($completedComponents as $comp) {
                $compName = (string) ($comp['component'] ?? '');
                if ($compName !== '' && str_contains(strtolower($compName), 'monitoring-performa')) {
                    continue;
                }

                $compDuration = (int) ($comp['duration_ms'] ?? 0);
                if ($compDuration < $minDurationMs) {
                    continue;
                }

                $compType = (string) ($comp['request_type'] ?? 'livewire');
                if ($compType === 'page_component') {
                    $compType = 'component';
                }

                $rows[] = [
                    'user_id' => $userId,
                    'request_type' => $compType,
                    'method' => $method,
                    'route_name' => $routeName ? Str::limit($routeName, 150, '') : null,
                    'path' => Str::limit($normalizedPath, 255, ''),
                    'livewire_component' => $compName !== '' ? Str::limit($compName, 150, '') : null,
                    'livewire_action' => isset($comp['action']) && is_string($comp['action'])
                        ? Str::limit($comp['action'], 100, '')
                        : null,
                    'status_code' => $statusCode,
                    'duration_ms' => max(0, $compDuration),
                    'query_count' => (int) ($comp['query_count'] ?? 0),
                    'query_time_ms' => (int) ($comp['query_time_ms'] ?? 0),
                    'slowest_query_ms' => (int) ($comp['slowest_query_ms'] ?? 0),
                    'slowest_query_sql' => $comp['slowest_query_sql'] ?? null,
                    'memory_mb' => $memoryMb,
                    'ip_address' => $ipAddress,
                    'created_at' => $now,
                ];
            }
        } else {
            [$livewireComponent, $livewireAction] = $isLivewire
                ? $this->extractLivewireMeta($request)
                : [null, null];

            if ($livewireComponent !== null && str_contains(strtolower($livewireComponent), 'monitoring-performa')) {
                return $response;
            }

            if ($durationMs >= $minDurationMs) {
                $fallbackType = $isLivewire
                    ? ($livewireAction === '__lazyLoad' ? 'lazy' : 'livewire')
                    : ($isApi ? 'api' : 'page');

                $rows[] = [
                    'user_id' => $userId,
                    'request_type' => $fallbackType,
                    'method' => $method,
                    'route_name' => $routeName ? Str::limit($routeName, 150, '') : null,
                    'path' => Str::limit($normalizedPath, 255, ''),
                    'livewire_component' => $livewireComponent ? Str::limit($livewireComponent, 150, '') : null,
                    'livewire_action' => $livewireAction ? Str::limit($livewireAction, 100, '') : null,
                    'status_code' => $statusCode,
                    'duration_ms' => max(0, $durationMs),
                    'query_count' => $queryCount,
                    'query_time_ms' => (int) round($queryTimeMs),
                    'slowest_query_ms' => (int) round($slowestQueryMs),
                    'slowest_query_sql' => $slowestQuerySql,
                    'memory_mb' => $memoryMb,
                    'ip_address' => $ipAddress,
                    'created_at' => $now,
                ];
            }

            // Pada Page Load biasa, catat juga child component non-lazy yang ikut di-render di dalamnya
            if (! $isLivewire && $completedComponents !== []) {
                foreach ($completedComponents as $comp) {
                    if (empty($comp['is_child'])) {
                        continue;
                    }

                    $compName = (string) ($comp['component'] ?? '');
                    if ($compName === '' || str_contains(strtolower($compName), 'monitoring-performa')) {
                        continue;
                    }

                    $compDuration = (int) ($comp['duration_ms'] ?? 0);
                    if ($compDuration < $minDurationMs) {
                        continue;
                    }

                    $rows[] = [
                        'user_id' => $userId,
                        'request_type' => 'component',
                        'method' => $method,
                        'route_name' => $routeName ? Str::limit($routeName, 150, '') : null,
                        'path' => Str::limit($normalizedPath, 255, ''),
                        'livewire_component' => Str::limit($compName, 150, ''),
                        'livewire_action' => 'mount',
                        'status_code' => $statusCode,
                        'duration_ms' => max(0, $compDuration),
                        'query_count' => (int) ($comp['query_count'] ?? 0),
                        'query_time_ms' => (int) ($comp['query_time_ms'] ?? 0),
                        'slowest_query_ms' => (int) ($comp['slowest_query_ms'] ?? 0),
                        'slowest_query_sql' => $comp['slowest_query_sql'] ?? null,
                        'memory_mb' => $memoryMb,
                        'ip_address' => $ipAddress,
                        'created_at' => $now,
                    ];
                }
            }
        }

        if ($rows !== []) {
            $request->attributes->set(self::ATTR_KEY, $rows);
        }

        return $response;
    }

    public function terminate(Request $request, Response $response): void
    {
        $rows = $request->attributes->get(self::ATTR_KEY);

        if (! is_array($rows) || $rows === []) {
            return;
        }

        try {
            DB::table('page_performance_logs')->insert($rows);
        } catch (\Throwable) {
            // Jangan mengganggu respons pengguna apabila tabel belum dimigrasi atau DB sibuk
        }
    }

    private function shouldTrack(Request $request): bool
    {
        if (! config('performance.enabled', true)) {
            return false;
        }

        if ($this->isIgnoredPath($request->path())) {
            return false;
        }

        return true;
    }

    private function isIgnoredPath(string $path): bool
    {
        $cleanPath = ltrim($path, '/');
        $ignored = (array) config('performance.ignored_paths', []);

        foreach ($ignored as $pattern) {
            if (Str::is(ltrim((string) $pattern, '/'), $cleanPath)) {
                return true;
            }
        }

        return false;
    }

    private function isLivewireRequest(Request $request): bool
    {
        return $request->hasHeader('X-Livewire')
            || Str::contains($request->path(), 'livewire/update');
    }

    /**
     * @return array{0: string|null, 1: string|null}
     */
    private function extractLivewireMeta(Request $request): array
    {
        $components = $request->input('components');
        if (! is_array($components) || $components === []) {
            return [null, null];
        }

        $first = $components[0] ?? null;
        if (! is_array($first)) {
            return [null, null];
        }

        $componentName = null;
        if (isset($first['snapshot']) && is_string($first['snapshot'])) {
            $decoded = json_decode($first['snapshot'], true);
            if (is_array($decoded) && isset($decoded['memo']['name']) && is_string($decoded['memo']['name'])) {
                $componentName = $decoded['memo']['name'];
            }
        }

        $actionName = null;
        if (isset($first['calls']) && is_array($first['calls']) && isset($first['calls'][0]['method'])) {
            $method = $first['calls'][0]['method'];
            if (is_string($method) && $method !== '') {
                $actionName = $method;
            }
        } elseif (isset($first['updates']) && is_array($first['updates']) && $first['updates'] !== []) {
            $keys = array_keys($first['updates']);
            $actionName = 'update:' . Str::limit(implode(',', array_slice($keys, 0, 3)), 80, '');
        }

        return [$componentName, $actionName];
    }

    /**
     * Normalisasi path agar tidak menyimpan ID/No RM/parameter sensitif pasien dan mudah diagregasi.
     */
    private function resolveNormalizedPath(Request $request, bool $isLivewire): string
    {
        if (! $isLivewire) {
            $route = $request->route();
            if ($route !== null && is_string($route->uri()) && $route->uri() !== '') {
                return '/' . ltrim($route->uri(), '/');
            }

            return $this->sanitizePath($request->path());
        }

        // Untuk Livewire update, ambil path halaman asal dari header Referer
        $referer = $request->headers->get('referer');
        if (is_string($referer) && $referer !== '') {
            $refererPath = parse_url($referer, PHP_URL_PATH);
            if (is_string($refererPath) && $refererPath !== '') {
                return $this->sanitizePath($refererPath);
            }
        }

        return '/livewire/update';
    }

    private function sanitizePath(string $path): string
    {
        $segments = array_values(array_filter(explode('/', trim($path, '/')), static fn (string $s): bool => $s !== ''));

        if ($segments === []) {
            return '/';
        }

        $normalized = array_map(static function (string $segment): string {
            // Ganti angka murni, UUID, atau kode booking/kunjungan panjang dengan {param}
            if (
                ctype_digit($segment)
                || Str::isUuid($segment)
                || (strlen($segment) >= 8 && preg_match('/\d/', $segment) === 1 && preg_match('/^[A-Za-z0-9\-_]+$/', $segment) === 1)
            ) {
                return '{param}';
            }

            return $segment;
        }, $segments);

        return '/' . implode('/', $normalized);
    }
}
