<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\Backup\SystemBackupService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Throwable;

class RunSystemBackupCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'simrs:backup-run
        {--only-db : Hanya backup database tanpa file lampiran}
        {--pure-php : Paksa gunakan metode dump pure PHP tanpa proc_open}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Jalankan backup sistem (otomatis fallback ke pure PHP jika proc_open dinonaktifkan)';

    public function handle(SystemBackupService $backupService): int
    {
        $lock = Cache::lock('simrs:system-backup', 600);
        if (! $lock->get()) {
            $this->warn('Proses backup atau pembersihan lain sedang berjalan.');

            return self::FAILURE;
        }

        try {
            $onlyDb = (bool) $this->option('only-db');
            $forcePurePhp = (bool) $this->option('pure-php');

            $result = $backupService->run($onlyDb, $forcePurePhp);

            $methodLabel = $result['method'] === 'pure_php' ? 'PHP native' : 'spatie/laravel-backup';
            $pathInfo = $result['path'] ? " ({$result['path']})" : '';
            $this->info("Backup berhasil menggunakan {$methodLabel}{$pathInfo}.");

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error('Gagal menjalankan backup: '.$e->getMessage());

            return self::FAILURE;
        } finally {
            $lock->release();
        }
    }
}
