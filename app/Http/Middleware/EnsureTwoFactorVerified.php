<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user) {
            return $next($request);
        }

        if ($request->routeIs('two-factor.*') || $request->routeIs('logout')) {
            return $next($request);
        }

        if (method_exists($user, 'hasTwoFactorEnabled') && $user->hasTwoFactorEnabled()) {
            if (! $request->session()->get('auth.two_factor_verified', false)) {
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Verifikasi 2FA diperlukan.'], 403);
                }

                return redirect()->route('two-factor.challenge');
            }

            return $next($request);
        }

        $enforceAdmin = (bool) config('security.mfa.enforce_for_privileged_roles', false);
        if (
            $enforceAdmin
            && method_exists($user, 'isPrivilegedForMfa')
            && $user->isPrivilegedForMfa()
            && ! $request->routeIs('profil')
            && ! $request->is('livewire/*')
        ) {
            flash('Akun administrator wajib mengaktifkan Autentikasi Dua Faktor (2FA) pada tab Keamanan & 2FA.', 'warning');

            return redirect()->route('profil');
        }

        return $next($request);
    }
}
