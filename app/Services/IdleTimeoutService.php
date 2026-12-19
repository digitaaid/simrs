<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Kunci layar otomatis & logout karena idle pada workstation (Roadmap 1.3).
 *
 * State disimpan di session:
 *  - idle.last_activity : timestamp aktivitas terakhir yang diketahui server
 *  - idle.locked_at     : timestamp saat layar dikunci (null bila tidak terkunci)
 */
class IdleTimeoutService
{
    public const SESSION_LAST_ACTIVITY = 'idle.last_activity';

    public const SESSION_LOCKED_AT = 'idle.locked_at';

    public const SESSION_INTENDED = 'idle.intended';

    /**
     * Toleransi tambahan sisi server (detik) agar tidak mendahului timer klien.
     */
    private const SERVER_BUFFER_SECONDS = 15;

    public function isEnabled(): bool
    {
        return (bool) config('security.idle_timeout.enabled', true);
    }

    public function timeoutSeconds(Authenticatable $user): int
    {
        $default = max(1, (int) config('security.idle_timeout.default_minutes', 30));
        $clinical = max(1, (int) config('security.idle_timeout.clinical_minutes', 15));
        $clinicalRoles = (array) config('security.idle_timeout.clinical_roles', []);

        $minutes = $default;
        if ($clinicalRoles !== [] && $user instanceof User && $user->hasAnyRole($clinicalRoles)) {
            $minutes = min($default, $clinical);
        }

        return $minutes * 60;
    }

    public function warningSeconds(Authenticatable $user): int
    {
        $warning = max(0, (int) config('security.idle_timeout.warning_seconds', 60));

        return min($warning, max(0, $this->timeoutSeconds($user) - 5));
    }

    public function graceSeconds(): int
    {
        return max(1, (int) config('security.idle_timeout.lock_grace_minutes', 15)) * 60;
    }

    public function heartbeatSeconds(): int
    {
        return max(15, (int) config('security.idle_timeout.heartbeat_seconds', 60));
    }

    /**
     * Batas idle versi server: lebih longgar dari klien (heartbeat + buffer).
     */
    public function serverTimeoutSeconds(Authenticatable $user): int
    {
        return $this->timeoutSeconds($user) + $this->heartbeatSeconds() + self::SERVER_BUFFER_SECONDS;
    }

    public function isExcludedRoute(Request $request): bool
    {
        $except = (array) config('security.idle_timeout.except_routes', []);

        return $except !== [] && $request->routeIs(...$except);
    }

    public function touch(Request $request): void
    {
        $request->session()->put(self::SESSION_LAST_ACTIVITY, now()->getTimestamp());
    }

    public function lastActivity(Request $request): ?int
    {
        $value = $request->session()->get(self::SESSION_LAST_ACTIVITY);

        return is_numeric($value) ? (int) $value : null;
    }

    public function isStale(Request $request, Authenticatable $user): bool
    {
        $last = $this->lastActivity($request);

        return $last !== null && (now()->getTimestamp() - $last) >= $this->serverTimeoutSeconds($user);
    }

    public function lockedAt(Request $request): ?int
    {
        $value = $request->session()->get(self::SESSION_LOCKED_AT);

        return is_numeric($value) ? (int) $value : null;
    }

    public function isLocked(Request $request): bool
    {
        return $this->lockedAt($request) !== null;
    }

    public function isLockExpired(Request $request): bool
    {
        $lockedAt = $this->lockedAt($request);

        return $lockedAt !== null && (now()->getTimestamp() - $lockedAt) >= $this->graceSeconds();
    }

    /**
     * Kunci layar. Mengembalikan true bila baru dikunci (bukan sudah terkunci sebelumnya).
     */
    public function lock(Request $request, Authenticatable $user, string $source): bool
    {
        if ($this->isLocked($request)) {
            return false;
        }

        $request->session()->put(self::SESSION_LOCKED_AT, now()->getTimestamp());

        $minutes = intdiv($this->timeoutSeconds($user), 60);
        $this->record($request, $user, 'idle_lock', "Layar dikunci otomatis karena tidak ada aktivitas selama {$minutes} menit ({$source}).");

        return true;
    }

    public function unlock(Request $request, Authenticatable $user): void
    {
        $request->session()->forget(self::SESSION_LOCKED_AT);
        $this->touch($request);

        $this->record($request, $user, 'idle_unlock', 'Kunci layar berhasil dibuka kembali dengan password.');
    }

    public function recordFailedUnlock(Request $request, Authenticatable $user): void
    {
        $this->record($request, $user, 'idle_unlock_failed', 'Gagal membuka kunci layar: password salah.', 'warning');
        SecurityMonitorService::recordFailedLogin($request, 'Gagal membuka kunci layar (idle lock)');
    }

    /**
     * Logout penuh karena kunci layar tidak dibuka melewati masa tenggang.
     */
    public function logoutExpired(Request $request, Authenticatable $user): void
    {
        $minutes = intdiv($this->graceSeconds(), 60);
        $this->record($request, $user, 'idle_logout', "Logout otomatis: kunci layar tidak dibuka dalam {$minutes} menit.");

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    /**
     * Konfigurasi untuk skrip klien (overlay kunci layar).
     *
     * @return array<string, mixed>
     */
    public function clientConfig(Request $request, Authenticatable $user): array
    {
        return [
            'timeout' => $this->timeoutSeconds($user),
            'warning' => $this->warningSeconds($user),
            'grace' => $this->graceSeconds(),
            'heartbeat' => $this->heartbeatSeconds(),
            'locked' => $this->isLocked($request),
            'lockedAt' => $this->lockedAt($request),
            'serverNow' => now()->getTimestamp(),
            'userKey' => sha1((string) $user->getAuthIdentifier()),
            'urls' => [
                'heartbeat' => route('idle.heartbeat'),
                'lock' => route('idle.lock'),
                'unlock' => route('idle.unlock'),
                'logout' => route('logout'),
                'login' => route('login'),
            ],
        ];
    }

    private function record(Request $request, Authenticatable $user, string $event, string $description, string $level = 'info'): void
    {
        Log::channel('security')->{$level}('Idle session event', [
            'timestamp' => now()->toIso8601String(),
            'event' => $event,
            'user_id' => $user->getAuthIdentifier(),
            'ip' => $request->ip(),
        ]);

        try {
            activity('Security - Sesi Idle')
                ->causedBy($user)
                ->event($event)
                ->withProperties(['event' => $event, 'ip' => $request->ip()])
                ->log(Str::limit($description, 250));
        } catch (\Throwable) {
            // Log channel security sudah tercatat
        }
    }
}
