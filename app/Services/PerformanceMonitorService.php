<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\PagePerformanceLog;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PerformanceMonitorService
{
    public function warningThresholdMs(): int
    {
        return (int) config('performance.warning_threshold_ms', 500);
    }

    public function slowThresholdMs(): int
    {
        return (int) config('performance.slow_threshold_ms', 1000);
    }

    public function highQueryThreshold(): int
    {
        return (int) config('performance.high_query_threshold', 30);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function getSummary(array $filters): array
    {
        $slowThreshold = $this->slowThresholdMs();
        $highQueryThreshold = $this->highQueryThreshold();

        $stats = $this->baseQuery($filters)
            ->selectRaw('COUNT(*) as total_requests')
            ->selectRaw('COALESCE(ROUND(AVG(duration_ms)), 0) as avg_duration_ms')
            ->selectRaw('COALESCE(MAX(duration_ms), 0) as max_duration_ms')
            ->selectRaw('COALESCE(ROUND(AVG(query_count), 1), 0) as avg_query_count')
            ->selectRaw('COALESCE(ROUND(AVG(memory_mb), 1), 0) as avg_memory_mb')
            ->selectRaw('SUM(CASE WHEN duration_ms >= ? THEN 1 ELSE 0 END) as slow_count', [$slowThreshold])
            ->selectRaw('SUM(CASE WHEN query_count >= ? THEN 1 ELSE 0 END) as high_query_count', [$highQueryThreshold])
            ->first();

        $heaviest = $this->baseQuery($filters)
            ->select([
                'path',
                'request_type',
                'livewire_component',
            ])
            ->selectRaw('COUNT(*) as total_hits')
            ->selectRaw('ROUND(AVG(duration_ms)) as avg_duration_ms')
            ->groupBy('path', 'request_type', 'livewire_component')
            ->orderByDesc('avg_duration_ms')
            ->first();

        $totalRequests = (int) ($stats->total_requests ?? 0);
        $slowCount = (int) ($stats->slow_count ?? 0);

        return [
            'total_requests' => $totalRequests,
            'avg_duration_ms' => (int) ($stats->avg_duration_ms ?? 0),
            'max_duration_ms' => (int) ($stats->max_duration_ms ?? 0),
            'avg_query_count' => (float) ($stats->avg_query_count ?? 0),
            'avg_memory_mb' => (float) ($stats->avg_memory_mb ?? 0),
            'slow_count' => $slowCount,
            'slow_percentage' => $totalRequests > 0 ? round(($slowCount / $totalRequests) * 100, 1) : 0.0,
            'high_query_count' => (int) ($stats->high_query_count ?? 0),
            'heaviest_page' => $heaviest ? [
                'path' => (string) $heaviest->path,
                'request_type' => (string) $heaviest->request_type,
                'livewire_component' => $heaviest->livewire_component,
                'avg_duration_ms' => (int) $heaviest->avg_duration_ms,
                'total_hits' => (int) $heaviest->total_hits,
            ] : null,
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getHeavyPages(array $filters, string $sortBy = 'avg_duration_ms', int $perPage = 15): LengthAwarePaginator
    {
        $slowThreshold = $this->slowThresholdMs();

        $allowedSorts = [
            'avg_duration_ms',
            'max_duration_ms',
            'total_duration_ms',
            'avg_query_count',
            'total_hits',
            'slow_hits',
            'avg_memory_mb',
        ];

        $orderColumn = in_array($sortBy, $allowedSorts, true) ? $sortBy : 'avg_duration_ms';

        return $this->baseQuery($filters)
            ->select([
                'path',
                'request_type',
                'livewire_component',
            ])
            ->selectRaw('COUNT(*) as total_hits')
            ->selectRaw('ROUND(AVG(duration_ms)) as avg_duration_ms')
            ->selectRaw('MAX(duration_ms) as max_duration_ms')
            ->selectRaw('SUM(duration_ms) as total_duration_ms')
            ->selectRaw('ROUND(AVG(query_count), 1) as avg_query_count')
            ->selectRaw('MAX(query_count) as max_query_count')
            ->selectRaw('ROUND(AVG(query_time_ms)) as avg_query_time_ms')
            ->selectRaw('ROUND(AVG(memory_mb), 1) as avg_memory_mb')
            ->selectRaw('SUM(CASE WHEN duration_ms >= ? THEN 1 ELSE 0 END) as slow_hits', [$slowThreshold])
            ->selectRaw('MAX(created_at) as last_accessed_at')
            ->groupBy('path', 'request_type', 'livewire_component')
            ->orderByDesc($orderColumn)
            ->paginate($perPage, ['*'], 'pagesPage');
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getRequestLogs(array $filters, int $perPage = 20): LengthAwarePaginator
    {
        return $this->baseQuery($filters)
            ->with('user:id,name,username')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($perPage, ['*'], 'logsPage');
    }

    /**
     * @return Collection<int, User>
     */
    public function getTrackedUsers(): Collection
    {
        return User::query()
            ->whereIn('id', PagePerformanceLog::query()->whereNotNull('user_id')->select('user_id')->distinct())
            ->orderBy('name')
            ->get(['id', 'name', 'username']);
    }

    public function pruneOlderThan(int $days): int
    {
        $cutoff = Carbon::now()->subDays(max(1, $days));

        return DB::table('page_performance_logs')
            ->where('created_at', '<', $cutoff)
            ->delete();
    }

    public function clearAll(): int
    {
        return DB::table('page_performance_logs')->delete();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function getPerMinuteChartData(array $filters, int $minutes = 60): array
    {
        $minutes = max(10, min($minutes, 360));
        $anchorEnd = $this->resolveChartAnchorEnd($filters);
        $windowStart = $anchorEnd->copy()->subMinutes($minutes - 1)->startOfMinute();

        $driver = PagePerformanceLog::query()->getConnection()->getDriverName();
        $bucketExpr = $driver === 'sqlite'
            ? "strftime('%Y-%m-%d %H:%M', created_at)"
            : "DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')";

        $slowMs = $this->slowThresholdMs();

        $rowsByMinute = $this->baseQuery($filters)
            ->whereBetween('created_at', [$windowStart, $anchorEnd])
            ->selectRaw("{$bucketExpr} as minute_bucket")
            ->selectRaw('COUNT(*) as total_requests')
            ->selectRaw('COALESCE(ROUND(AVG(duration_ms)), 0) as avg_duration_ms')
            ->selectRaw('COALESCE(MAX(duration_ms), 0) as max_duration_ms')
            ->selectRaw('COALESCE(ROUND(AVG(query_count), 1), 0) as avg_query_count')
            ->selectRaw('COALESCE(SUM(CASE WHEN duration_ms >= ? THEN 1 ELSE 0 END), 0) as slow_count', [$slowMs])
            ->groupByRaw($bucketExpr)
            ->orderBy('minute_bucket')
            ->get()
            ->keyBy('minute_bucket');

        $labels = [];
        $fullTimestamps = [];
        $avgDurations = [];
        $maxDurations = [];
        $totalRequests = [];
        $slowCounts = [];
        $avgQueryCounts = [];

        $peakRpm = 0;
        $peakDurationMs = 0;
        $hasData = false;

        $cursor = $windowStart->copy();
        for ($i = 0; $i < $minutes; $i++) {
            $key = $cursor->format('Y-m-d H:i');
            $row = $rowsByMinute->get($key);

            $reqCount = $row ? (int) $row->total_requests : 0;
            $avgMs = $row ? (int) $row->avg_duration_ms : 0;
            $maxMs = $row ? (int) $row->max_duration_ms : 0;
            $slow = $row ? (int) $row->slow_count : 0;
            $avgQuery = $row ? round((float) $row->avg_query_count, 1) : 0.0;

            if ($reqCount > 0) {
                $hasData = true;
            }
            if ($reqCount > $peakRpm) {
                $peakRpm = $reqCount;
            }
            if ($maxMs > $peakDurationMs) {
                $peakDurationMs = $maxMs;
            }

            $labels[] = $cursor->format('H:i');
            $fullTimestamps[] = $cursor->format('d/m/Y H:i');
            $avgDurations[] = $avgMs;
            $maxDurations[] = $maxMs;
            $totalRequests[] = $reqCount;
            $slowCounts[] = $slow;
            $avgQueryCounts[] = $avgQuery;

            $cursor->addMinute();
        }

        return [
            'labels' => $labels,
            'full_timestamps' => $fullTimestamps,
            'avg_duration_ms' => $avgDurations,
            'max_duration_ms' => $maxDurations,
            'total_requests' => $totalRequests,
            'slow_count' => $slowCounts,
            'avg_query_count' => $avgQueryCounts,
            'window_label' => $windowStart->format('d/m/Y H:i') . ' - ' . $anchorEnd->format('H:i'),
            'has_data' => $hasData,
            'peak_rpm' => $peakRpm,
            'peak_duration_ms' => $peakDurationMs,
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function resolveChartAnchorEnd(array $filters): Carbon
    {
        $now = Carbon::now()->endOfMinute();
        $tanggalAkhir = trim((string) ($filters['tanggal_akhir'] ?? ''));

        if ($tanggalAkhir === '') {
            return $now;
        }

        try {
            $parsedEnd = Carbon::parse($tanggalAkhir)->endOfDay();
        } catch (\Throwable) {
            return $now;
        }

        if ($parsedEnd->greaterThanOrEqualTo(Carbon::today()->startOfDay())) {
            return $now;
        }

        $latest = $this->baseQuery($filters)->max('created_at');
        if ($latest) {
            return Carbon::parse($latest)->endOfMinute();
        }

        return $parsedEnd;
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Builder<PagePerformanceLog>
     */
    private function baseQuery(array $filters): Builder
    {
        $query = PagePerformanceLog::query();

        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $keyword = '%' . $search . '%';
            $query->where(function (Builder $q) use ($keyword): void {
                $q->where('path', 'like', $keyword)
                    ->orWhere('route_name', 'like', $keyword)
                    ->orWhere('livewire_component', 'like', $keyword)
                    ->orWhere('livewire_action', 'like', $keyword);
            });
        }

        $requestType = (string) ($filters['request_type'] ?? '');
        if (in_array($requestType, ['page', 'lazy', 'livewire', 'component', 'api'], true)) {
            $query->where('request_type', $requestType);
        }

        $category = (string) ($filters['category'] ?? '');
        if ($category === 'slow') {
            $query->where('duration_ms', '>=', $this->slowThresholdMs());
        } elseif ($category === 'warning') {
            $query->where('duration_ms', '>=', $this->warningThresholdMs());
        } elseif ($category === 'high_query') {
            $query->where('query_count', '>=', $this->highQueryThreshold());
        }

        $userId = (string) ($filters['user_id'] ?? '');
        if ($userId === 'guest') {
            $query->whereNull('user_id');
        } elseif ($userId !== '' && ctype_digit($userId)) {
            $query->where('user_id', (int) $userId);
        }

        $tanggalMulai = (string) ($filters['tanggal_mulai'] ?? '');
        if ($tanggalMulai !== '') {
            $query->where('created_at', '>=', Carbon::parse($tanggalMulai)->startOfDay());
        }

        $tanggalAkhir = (string) ($filters['tanggal_akhir'] ?? '');
        if ($tanggalAkhir !== '') {
            $query->where('created_at', '<=', Carbon::parse($tanggalAkhir)->endOfDay());
        }

        return $query;
    }
}
