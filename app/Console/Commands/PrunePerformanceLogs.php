<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\PerformanceMonitorService;
use Illuminate\Console\Command;

class PrunePerformanceLogs extends Command
{
    protected $signature = 'performance:prune {--days= : Hapus log performa lebih lama dari N hari}';

    protected $description = 'Menghapus log performa halaman lama agar tabel tetap ringan';

    public function handle(PerformanceMonitorService $service): int
    {
        $daysOption = $this->option('days');
        $days = $daysOption !== null && is_numeric($daysOption)
            ? max(1, (int) $daysOption)
            : (int) config('performance.retention_days', 14);

        $deleted = $service->pruneOlderThan($days);

        $this->info("Berhasil menghapus {$deleted} baris log performa yang lebih lama dari {$days} hari.");

        return self::SUCCESS;
    }
}
