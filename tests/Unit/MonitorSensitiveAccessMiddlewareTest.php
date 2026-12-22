<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Http\Middleware\MonitorSensitiveAccessMiddleware;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class MonitorSensitiveAccessMiddlewareTest extends TestCase
{
    public function test_logs_sensitive_module_access_for_authenticated_user(): void
    {
        Cache::flush();

        $user = new User;
        $user->id = 999999;

        $channel = \Mockery::mock();
        $channel->shouldReceive('info')
            ->with('Sensitive Resource Access', \Mockery::on(fn (array $ctx): bool => $ctx['user_id'] === 999999 && $ctx['route'] === 'farmasi/obat'))
            ->once();
        $channel->shouldReceive('alert')->never();

        Log::shouldReceive('channel')
            ->with('security')
            ->andReturn($channel);

        $request = Request::create('/farmasi/obat', 'GET');
        $request->setUserResolver(fn (): User => $user);

        $middleware = new MonitorSensitiveAccessMiddleware;
        $response = $middleware->handle($request, fn (): Response => new Response('OK', 200));

        $this->assertSame(200, $response->getStatusCode());
    }

    public function test_logs_kasir_keuangan_penunjang_and_rilt_prefixes(): void
    {
        $prefixes = ['kasir', 'keuangan/laporan', 'laboratorium', 'radiologi', 'rilt/monitoring-rajal', 'bpjs/vclaim', 'pegawai'];

        $user = new User;
        $user->id = 999998;

        $channel = \Mockery::mock();
        $channel->shouldReceive('info')
            ->with('Sensitive Resource Access', \Mockery::type('array'))
            ->times(count($prefixes));
        $channel->shouldReceive('alert')->never();

        Log::shouldReceive('channel')
            ->with('security')
            ->andReturn($channel);

        $middleware = new MonitorSensitiveAccessMiddleware;

        foreach ($prefixes as $path) {
            $request = Request::create('/'.$path, 'GET');
            $request->setUserResolver(fn (): User => $user);
            $response = $middleware->handle($request, fn (): Response => new Response('OK', 200));
            $this->assertSame(200, $response->getStatusCode());
        }
    }

    public function test_does_not_log_unauthenticated_or_non_sensitive_requests(): void
    {
        Log::shouldReceive('channel')->with('security')->never();

        $middleware = new MonitorSensitiveAccessMiddleware;

        $guestRequest = Request::create('/farmasi/obat', 'GET');
        $guestResponse = $middleware->handle($guestRequest, fn (): Response => new Response('OK', 200));
        $this->assertSame(200, $guestResponse->getStatusCode());

        $user = new User;
        $user->id = 999997;

        $homeRequest = Request::create('/home', 'GET');
        $homeRequest->setUserResolver(fn (): User => $user);
        $homeResponse = $middleware->handle($homeRequest, fn (): Response => new Response('OK', 200));
        $this->assertSame(200, $homeResponse->getStatusCode());
    }
}
