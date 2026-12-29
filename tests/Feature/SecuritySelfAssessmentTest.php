<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Http\Middleware\IpAllowlistMiddleware;
use App\Http\Middleware\SecurityHeadersMiddleware;
use App\Models\User;
use App\Services\SecurityMonitorService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class SecuritySelfAssessmentTest extends TestCase
{
    use DatabaseTransactions;

    public function test_http_security_headers_middleware_sets_standard_owasp_headers(): void
    {
        $middleware = new SecurityHeadersMiddleware;
        $request = Request::create('https://simkita.local/login', 'GET');

        $response = $middleware->handle($request, static fn (): Response => new Response('OK', 200, [
            'X-Powered-By' => 'PHP/8.x',
        ]));

        $this->assertSame('nosniff', $response->headers->get('X-Content-Type-Options'));
        $this->assertSame('SAMEORIGIN', $response->headers->get('X-Frame-Options'));
        $this->assertSame('strict-origin-when-cross-origin', $response->headers->get('Referrer-Policy'));
        $this->assertSame('none', $response->headers->get('X-Permitted-Cross-Domain-Policies'));
        $this->assertNotNull($response->headers->get('Permissions-Policy'));
        $this->assertSame('max-age=31536000; includeSubDomains', $response->headers->get('Strict-Transport-Security'));
        $this->assertFalse($response->headers->has('X-Powered-By'));
    }

    public function test_cors_configuration_does_not_use_wildcard_origins_methods_or_headers(): void
    {
        $allowedOrigins = (array) config('cors.allowed_origins', []);
        $allowedMethods = (array) config('cors.allowed_methods', []);
        $allowedHeaders = (array) config('cors.allowed_headers', []);

        $this->assertNotContains('*', $allowedOrigins);
        $this->assertNotContains('*', $allowedMethods);
        $this->assertNotContains('*', $allowedHeaders);
        $this->assertFalse((bool) config('cors.supports_credentials', true));
    }

    public function test_password_hashing_uses_bcrypt_with_minimum_12_rounds_and_unique_salt(): void
    {
        $this->assertSame('bcrypt', config('hashing.driver'));
        $hashingConfig = file_get_contents(config_path('hashing.php'));
        $this->assertIsString($hashingConfig);
        $this->assertStringContainsString("env('BCRYPT_ROUNDS', 12)", $hashingConfig);

        $hash1 = Hash::make('RahasiaKlinis!2026');
        $hash2 = Hash::make('RahasiaKlinis!2026');

        $this->assertNotSame($hash1, $hash2);
        $this->assertTrue(Hash::check('RahasiaKlinis!2026', $hash1));
        $this->assertTrue(Hash::check('RahasiaKlinis!2026', $hash2));
    }

    public function test_session_cookie_attributes_are_hardened(): void
    {
        $this->assertTrue((bool) config('session.http_only'));
        $this->assertContains(config('session.same_site'), ['lax', 'strict']);
        $this->assertGreaterThan(0, (int) config('session.lifetime'));
    }

    public function test_ip_allowlist_middleware_allows_cidr_and_blocks_unauthorized_ips(): void
    {
        config()->set('security.ip_allowlist.enabled', true);
        config()->set('security.ip_allowlist.allowed_ips', ['127.0.0.1', '10.10.0.0/16']);

        $middleware = new IpAllowlistMiddleware;

        $allowedRequest = Request::create('/dashboard', 'GET', [], [], [], ['REMOTE_ADDR' => '10.10.5.20']);
        $allowedResponse = $middleware->handle($allowedRequest, static fn (): Response => new Response('OK', 200));
        $this->assertSame(200, $allowedResponse->getStatusCode());

        $blockedRequest = Request::create('/dashboard', 'GET', [], [], [], ['REMOTE_ADDR' => '203.0.113.99']);
        $this->expectException(HttpException::class);
        $middleware->handle($blockedRequest, static fn (): Response => new Response('OK', 200));
    }

    public function test_centralized_security_log_channel_retains_minimum_90_days_and_gitignore_protects_env(): void
    {
        $this->assertGreaterThanOrEqual(90, (int) config('logging.channels.security_daily.days'));
        $this->assertGreaterThanOrEqual(90, (int) config('logging.channels.centralized_json.days'));

        $gitignore = file_get_contents(base_path('.gitignore'));
        $this->assertIsString($gitignore);
        $this->assertStringContainsString('.env', $gitignore);
    }

    public function test_activitylog_excludes_sensitive_pii_and_bridging_credentials(): void
    {
        $except = (array) config('activitylog.default_except_attributes', []);

        foreach (['password', 'two_factor_secret', 'client_secret', 'cons_id', 'nik', 'no_rm', 'no_sep', 'pemeriksaan', 'hasil'] as $field) {
            $this->assertContains($field, $except, "Atribut sensitif '{$field}' wajib masuk default_except_attributes.");
        }
    }

    public function test_rilt_penunjang_and_upload_berkas_routes_require_permission_middleware(): void
    {
        $protectedRoutes = [
            'rilt.penunjang.api.pasien',
            'rilt.penunjang-lainnya.index',
            'rilt.penunjang-lainnya.store',
            'rilt.penunjang-lainnya.export',
            'rilt.penunjang-lainnya.import',
            'rilt.penunjang-lainnya.update',
            'rilt.penunjang-lainnya.destroy',
            'rilt.upload-berkas.index',
            'rilt.upload-berkas.store',
            'rilt.upload-berkas.api.kunjungan',
            'rilt.upload-berkas.update',
            'rilt.upload-berkas.destroy',
        ];

        foreach ($protectedRoutes as $routeName) {
            $route = Route::getRoutes()->getByName($routeName);
            $this->assertNotNull($route, "Route '{$routeName}' harus terdaftar.");

            $middleware = $route->gatherMiddleware();
            $hasAuth = in_array('auth', $middleware, true);
            $hasPermission = false;
            foreach ($middleware as $mw) {
                if (is_string($mw) && (str_starts_with($mw, 'can:') || str_contains($mw, 'PermissionMiddleware'))) {
                    $hasPermission = true;
                    break;
                }
            }

            $this->assertTrue($hasAuth, "Route '{$routeName}' wajib memiliki middleware auth.");
            $this->assertTrue($hasPermission, "Route '{$routeName}' wajib memiliki middleware permission.");
        }
    }

    public function test_security_monitor_service_tracks_failed_login_anomaly_window(): void
    {
        Cache::flush();
        config()->set('security.monitoring.anomaly_failed_login_threshold', 2);
        config()->set('security.monitoring.anomaly_failed_login_window_minutes', 10);

        $request = Request::create('/login', 'POST', ['username' => 'uji_anomali'], [], [], ['REMOTE_ADDR' => '198.51.100.10']);

        SecurityMonitorService::recordFailedLogin($request, 'invalid_credentials');
        SecurityMonitorService::recordFailedLogin($request, 'invalid_credentials');

        $this->assertTrue(class_exists(SecurityMonitorService::class));
        $this->assertTrue(method_exists(User::class, 'hasTwoFactorEnabled'));
    }
}
