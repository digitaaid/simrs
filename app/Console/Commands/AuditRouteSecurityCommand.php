<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\RouteSecurityAuditService;
use Illuminate\Console\Command;

class AuditRouteSecurityCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'simrs:audit-routes
        {--fail-on-issue : Kembalikan exit code gagal jika ditemukan celah route}
        {--json : Tampilkan hasil audit dalam format JSON}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Audit otomatis keamanan & otorisasi seluruh route aplikasi SIMRS';

    public function handle(RouteSecurityAuditService $auditService): int
    {
        $report = $auditService->audit();
        $totalIssues = count($report['missing_auth']) + count($report['missing_permission']);

        if ($this->option('json')) {
            $this->line(json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) ?: '{}');

            return ($this->option('fail-on-issue') && $totalIssues > 0)
                ? self::FAILURE
                : self::SUCCESS;
        }

        $this->info("Total route diaudit: {$report['total_routes']}");

        if (! empty($report['missing_auth'])) {
            $this->warn('Route non-publik tanpa middleware auth ('.count($report['missing_auth']).'):');
            $this->table(
                ['Method', 'URI', 'Name', 'Action'],
                array_map(
                    static fn (array $row): array => [$row['method'], $row['uri'], $row['name'], $row['action']],
                    $report['missing_auth']
                )
            );
        } else {
            $this->info('OK: Tidak ada route non-publik yang kehilangan middleware auth.');
        }

        if (! empty($report['missing_permission'])) {
            $this->warn('Route sensitif (auth) tanpa middleware otorisasi ('.count($report['missing_permission']).'):');
            $this->table(
                ['Method', 'URI', 'Name', 'Action'],
                array_map(
                    static fn (array $row): array => [$row['method'], $row['uri'], $row['name'], $row['action']],
                    $report['missing_permission']
                )
            );
        } else {
            $this->info('OK: Tidak ada route sensitif yang kehilangan middleware otorisasi.');
        }

        return ($this->option('fail-on-issue') && $totalIssues > 0)
            ? self::FAILURE
            : self::SUCCESS;
    }
}
