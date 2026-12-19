<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\IdleTimeoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class IdleTimeoutController extends Controller
{
    public function __construct(private readonly IdleTimeoutService $idle) {}

    public function showLockScreen(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->route('login');
        }

        if (! $this->idle->isLocked($request)) {
            $intended = $request->session()->pull(IdleTimeoutService::SESSION_INTENDED, route('home'));

            return redirect()->to($intended);
        }

        if ($this->idle->isLockExpired($request)) {
            $this->idle->logoutExpired($request, $user);

            return redirect()->route('login')->with('status', 'Sesi Anda berakhir karena layar terkunci terlalu lama.');
        }

        $lockedAt = $this->idle->lockedAt($request) ?? now()->getTimestamp();
        $remainingSeconds = max(0, $this->idle->graceSeconds() - (now()->getTimestamp() - $lockedAt));

        return view('auth.idle-lock', [
            'user' => $user,
            'remainingSeconds' => $remainingSeconds,
            'loginUrl' => route('login'),
        ]);
    }

    public function heartbeat(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        if ($this->idle->isLocked($request)) {
            if ($this->idle->isLockExpired($request)) {
                $this->idle->logoutExpired($request, $user);

                return response()->json([
                    'expired' => true,
                    'redirect' => route('login'),
                ], 401);
            }

            return response()->json([
                'locked' => true,
                'lockedAt' => $this->idle->lockedAt($request),
                'serverNow' => now()->getTimestamp(),
            ], 423);
        }

        $this->idle->touch($request);

        return response()->json([
            'ok' => true,
            'serverNow' => now()->getTimestamp(),
        ]);
    }

    public function lock(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $this->idle->lock($request, $user, 'client');

        return response()->json([
            'locked' => true,
            'lockedAt' => $this->idle->lockedAt($request),
            'serverNow' => now()->getTimestamp(),
        ]);
    }

    public function unlock(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'string', 'max:255'],
        ], [
            'password.required' => 'Password wajib diisi untuk membuka kunci layar.',
        ]);

        $user = $request->user();
        if (! $user) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Unauthenticated.', 'redirect' => route('login')], 401)
                : redirect()->route('login');
        }

        if ($this->idle->isLockExpired($request)) {
            $this->idle->logoutExpired($request, $user);

            if ($request->expectsJson()) {
                return response()->json([
                    'expired' => true,
                    'message' => 'Masa tenggang kunci layar telah habis. Silakan login kembali.',
                    'redirect' => route('login'),
                ], 401);
            }

            return redirect()->route('login')->with('status', 'Masa tenggang kunci layar telah habis. Silakan login kembali.');
        }

        if (! Hash::check((string) $request->input('password'), (string) $user->getAuthPassword())) {
            $this->idle->recordFailedUnlock($request, $user);

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Password tidak sesuai.',
                    'errors' => ['password' => ['Password tidak sesuai.']],
                ], 422);
            }

            return back()->withErrors(['password' => 'Password tidak sesuai.']);
        }

        $this->idle->unlock($request, $user);
        $intended = $request->session()->pull(IdleTimeoutService::SESSION_INTENDED, route('home'));

        if ($request->expectsJson()) {
            return response()->json([
                'unlocked' => true,
                'serverNow' => now()->getTimestamp(),
            ]);
        }

        return redirect()->to($intended);
    }
}
