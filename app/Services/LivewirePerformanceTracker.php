<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Str;

class LivewirePerformanceTracker
{
    private bool $active = false;

    /** @var array<int, array<string, mixed>> */
    private array $stack = [];

    /** @var array<int, array<string, mixed>> */
    private array $completed = [];

    public function start(): void
    {
        $this->active = true;
        $this->stack = [];
        $this->completed = [];
    }

    public function stop(): void
    {
        $this->active = false;
        $this->stack = [];
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function beginMount(string $componentId, string $componentName): void
    {
        if (! $this->active) {
            return;
        }

        $this->stack[] = [
            'id' => $componentId,
            'name' => $componentName,
            'mode' => 'mount',
            'action' => 'mount',
            'is_child' => count($this->stack) > 0,
            'start_time' => microtime(true),
            'query_count' => 0,
            'query_time_ms' => 0.0,
            'slowest_query_ms' => 0.0,
            'slowest_query_sql' => null,
        ];
    }

    /**
     * @param  array<string, mixed>  $memo
     */
    public function beginHydrate(string $componentId, string $componentName, array $memo = []): void
    {
        if (! $this->active) {
            return;
        }

        $isLazyLoad = array_key_exists('lazyLoaded', $memo) && $memo['lazyLoaded'] === false;

        $this->stack[] = [
            'id' => $componentId,
            'name' => $componentName,
            'mode' => $isLazyLoad ? 'lazy' : 'livewire',
            'action' => $isLazyLoad ? '__lazyLoad' : null,
            'is_child' => count($this->stack) > 0,
            'start_time' => microtime(true),
            'query_count' => 0,
            'query_time_ms' => 0.0,
            'slowest_query_ms' => 0.0,
            'slowest_query_sql' => null,
        ];
    }

    public function recordCall(string $componentId, string $method): void
    {
        if (! $this->active || $this->stack === []) {
            return;
        }

        for ($i = count($this->stack) - 1; $i >= 0; $i--) {
            if ($this->stack[$i]['id'] === $componentId) {
                if ($method === '__lazyLoad') {
                    $this->stack[$i]['mode'] = 'lazy';
                }

                if ($this->stack[$i]['action'] === null || $this->stack[$i]['action'] === 'mount') {
                    $this->stack[$i]['action'] = $method;
                }
                break;
            }
        }
    }

    public function recordQuery(QueryExecuted $query): void
    {
        if (! $this->active || $this->stack === []) {
            return;
        }

        if (str_contains($query->sql, 'page_performance_logs')) {
            return;
        }

        $topIndex = count($this->stack) - 1;
        $this->stack[$topIndex]['query_count']++;
        $time = (float) $query->time;
        $this->stack[$topIndex]['query_time_ms'] += $time;

        if ($time > $this->stack[$topIndex]['slowest_query_ms']) {
            $this->stack[$topIndex]['slowest_query_ms'] = $time;
            $this->stack[$topIndex]['slowest_query_sql'] = Str::limit(
                preg_replace('/\s+/', ' ', trim($query->sql)) ?? $query->sql,
                1000
            );
        }
    }

    /**
     * @param  array<string, mixed>  $memo
     */
    public function endComponent(string $componentId, array $memo = []): void
    {
        if (! $this->active || $this->stack === []) {
            return;
        }

        $frameIndex = null;
        for ($i = count($this->stack) - 1; $i >= 0; $i--) {
            if ($this->stack[$i]['id'] === $componentId) {
                $frameIndex = $i;
                break;
            }
        }

        if ($frameIndex === null) {
            return;
        }

        $frame = $this->stack[$frameIndex];
        array_splice($this->stack, $frameIndex, 1);

        // Lewati placeholder lazy pada initial mount (belum menjalankan mount/render asli)
        if ($frame['mode'] === 'mount' && array_key_exists('lazyLoaded', $memo) && $memo['lazyLoaded'] === false) {
            return;
        }

        $durationMs = (int) round((microtime(true) - $frame['start_time']) * 1000);

        $requestType = match (true) {
            $frame['mode'] === 'lazy' => 'lazy',
            $frame['mode'] === 'mount' && $frame['is_child'] => 'component',
            $frame['mode'] === 'livewire' => 'livewire',
            default => 'page_component',
        };

        $this->completed[] = [
            'component' => (string) $frame['name'],
            'action' => $frame['action'],
            'request_type' => $requestType,
            'is_child' => (bool) $frame['is_child'],
            'duration_ms' => max(0, $durationMs),
            'query_count' => (int) $frame['query_count'],
            'query_time_ms' => (int) round((float) $frame['query_time_ms']),
            'slowest_query_ms' => (int) round((float) $frame['slowest_query_ms']),
            'slowest_query_sql' => $frame['slowest_query_sql'],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function consumeCompleted(): array
    {
        $items = $this->completed;
        $this->completed = [];
        $this->stack = [];
        $this->active = false;

        return $items;
    }
}
