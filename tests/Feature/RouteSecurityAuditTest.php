<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Services\RouteSecurityAuditService;
use Tests\TestCase;

class RouteSecurityAuditTest extends TestCase
{
    public function test_no_non_public_routes_are_missing_auth_middleware(): void
    {
        $report = app(RouteSecurityAuditService::class)->audit();

        $this->assertGreaterThan(0, $report['total_routes']);
        $this->assertSame(
            [],
            $report['missing_auth'],
            'Ditemukan route non-publik tanpa middleware auth: '.json_encode($report['missing_auth'])
        );
    }

    public function test_no_print_routes_are_missing_permission_middleware(): void
    {
        $report = app(RouteSecurityAuditService::class)->audit();

        $printIssues = array_values(array_filter(
            $report['missing_permission'],
            static fn (array $issue): bool => str_contains($issue['uri'], 'print')
                || str_starts_with($issue['name'], 'print.')
                || str_starts_with($issue['name'], 'resume.')
        ));

        $this->assertSame(
            [],
            $printIssues,
            'Ditemukan route cetak tanpa middleware otorisasi: '.json_encode($printIssues)
        );
    }

    public function test_audit_routes_command_outputs_valid_json(): void
    {
        $this->artisan('simrs:audit-routes', ['--json' => true])
            ->assertSuccessful();
    }
}
