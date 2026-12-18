<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $request_type
 * @property string $method
 * @property string|null $route_name
 * @property string $path
 * @property string|null $livewire_component
 * @property string|null $livewire_action
 * @property int $status_code
 * @property int $duration_ms
 * @property int $query_count
 * @property int $query_time_ms
 * @property int $slowest_query_ms
 * @property string|null $slowest_query_sql
 * @property float $memory_mb
 * @property string|null $ip_address
 * @property \Illuminate\Support\Carbon|null $created_at
 */
#[Table('page_performance_logs')]
#[Fillable([
    'user_id',
    'request_type',
    'method',
    'route_name',
    'path',
    'livewire_component',
    'livewire_action',
    'status_code',
    'duration_ms',
    'query_count',
    'query_time_ms',
    'slowest_query_ms',
    'slowest_query_sql',
    'memory_mb',
    'ip_address',
    'created_at',
])]
class PagePerformanceLog extends Model
{
    public const UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'status_code' => 'integer',
            'duration_ms' => 'integer',
            'query_count' => 'integer',
            'query_time_ms' => 'integer',
            'slowest_query_ms' => 'integer',
            'memory_mb' => 'float',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
