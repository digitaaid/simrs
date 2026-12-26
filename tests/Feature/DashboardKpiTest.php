<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Services\DashboardKpiService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class DashboardKpiTest extends TestCase
{
    public function test_dashboard_kpi_route_requires_auth_verified_and_permission(): void
    {
        $route = Route::getRoutes()->getByName('rilt.dashboard-kpi');
        $this->assertNotNull($route, 'Route rilt.dashboard-kpi tidak ditemukan.');

        $middleware = $route->gatherMiddleware();
        $this->assertContains('auth', $middleware);
        $this->assertContains('verified', $middleware);

        $hasPermission = collect($middleware)->contains(
            static fn (string $m): bool => str_contains($m, 'PermissionMiddleware:')
        );
        $this->assertTrue($hasPermission, 'Route rilt.dashboard-kpi wajib memiliki PermissionMiddleware.');
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/rilt/dashboard-kpi')->assertRedirect(route('login'));
    }

    public function test_service_returns_complete_structure_even_with_empty_tables(): void
    {
        $service = app(DashboardKpiService::class);
        $result = $service->build(Carbon::parse('2026-12-01'), Carbon::parse('2026-12-26'));

        $this->assertSame('2026-12-01', $result['period']['start_date']);
        $this->assertSame('2026-12-26', $result['period']['end_date']);
        $this->assertSame(26, $result['period']['days']);

        $this->assertArrayHasKey('bor', $result['ranap_kpi']);
        $this->assertArrayHasKey('alos', $result['ranap_kpi']);
        $this->assertArrayHasKey('toi', $result['ranap_kpi']);
        $this->assertArrayHasKey('bto', $result['ranap_kpi']);
        $this->assertArrayHasKey('ndr', $result['ranap_kpi']);
        $this->assertArrayHasKey('gdr', $result['ranap_kpi']);

        $this->assertArrayHasKey('avg_admisi_menit', $result['waiting_time']);
        $this->assertArrayHasKey('avg_tunggu_poli_menit', $result['waiting_time']);
        $this->assertArrayHasKey('avg_layanan_dokter_menit', $result['waiting_time']);
        $this->assertArrayHasKey('avg_tunggu_farmasi_menit', $result['waiting_time']);

        $this->assertArrayHasKey('total', $result['kunjungan_summary']);
        $this->assertArrayHasKey('satusehat_pct', $result['kunjungan_summary']);
        $this->assertArrayHasKey('total_sep', $result['kunjungan_summary']);
        $this->assertArrayHasKey('surplus', $result['keuangan_summary']);
    }

    public function test_service_swaps_inverted_dates_and_caps_range(): void
    {
        $service = app(DashboardKpiService::class);
        $result = $service->build(Carbon::parse('2026-12-26'), Carbon::parse('2025-01-01'));

        $this->assertSame(366, $result['period']['days']);
        $this->assertSame('2026-12-26', $result['period']['end_date']);
    }
}
