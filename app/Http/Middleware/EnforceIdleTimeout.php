<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Services\IdleTimeoutService;
use Closure;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnforceIdleTimeout
{
    public function __construct(private readonly IdleTimeoutService $idle) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user || ! $this->idle->isEnabled()) {
            return $next($request);
        }

        if ($request->routeIs('idle.*', 'logout', 'two-factor.*', 'login', 'register', 'password.*', 'verification.*')) {
            return $next($request);
        }

        if ($this->idle->isExcludedRoute($request)) {
            return $next($request);
        }

        if ($this->idle->isLocked($request)) {
            return $this->handleLocked($request, $user);
        }

        if ($this->idle->isStale($request, $user)) {
            $this->idle->lock($request, $user, 'server');

            return $this->handleLocked($request, $user);
        }

        $this->idle->touch($request);

        return $next($request);
    }

    private function handleLocked(Request $request, Authenticatable $user): Response
    {
        if ($this->idle->isLockExpired($request)) {
            $this->idle->logoutExpired($request, $user);

            if ($request->expectsJson() || $request->header('X-Livewire')) {
                return response()->json([
                    'message' => 'Sesi berakhir karena layar terkunci terlalu lama.',
                    'redirect' => route('login'),
                ], 401);
            }

            return redirect()->route('login')->with('status', 'Sesi Anda berakhir karena layar terkunci terlalu lama.');
        }

        if ($request->expectsJson() || $request->header('X-Livewire')) {
            return response()->json([
                'locked' => true,
                'message' => 'Layar terkunci karena tidak ada aktivitas.',
                'lock_url' => route('idle.lock-screen'),
            ], 423);
        }

        if ($request->isMethod('GET') && ! $request->session()->has(IdleTimeoutService::SESSION_INTENDED)) {
            $request->session()->put(IdleTimeoutService::SESSION_INTENDED, $request->fullUrl());
        }

        return redirect()->route('idle.lock-screen');
    }
}
