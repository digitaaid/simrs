<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use App\Services\IdleTimeoutService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class IdleTimeoutTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        config()->set('security.idle_timeout.enabled', true);
        config()->set('security.idle_timeout.default_minutes', 30);
        config()->set('security.idle_timeout.clinical_minutes', 15);
        config()->set('security.idle_timeout.warning_seconds', 60);
        config()->set('security.idle_timeout.lock_grace_minutes', 15);
    }

    private function createUserWithRole(?string $roleName = null): User
    {
        $user = User::factory()->create([
            'username' => 'idle_'.uniqid(),
            'phone' => '08120000'.random_int(1000, 9999),
            'password' => Hash::make('secret123'),
        ]);

        if ($roleName !== null) {
            $role = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
            $user->assignRole($role);
        }

        return $user;
    }

    public function test_clinical_roles_use_shorter_idle_timeout_than_non_clinical_roles(): void
    {
        $service = app(IdleTimeoutService::class);

        $doctor = $this->createUserWithRole('Dokter');
        $pharmacist = $this->createUserWithRole('Apoteker');
        $admin = $this->createUserWithRole('Admin');

        $this->assertSame(15 * 60, $service->timeoutSeconds($doctor));
        $this->assertSame(15 * 60, $service->timeoutSeconds($pharmacist));
        $this->assertSame(30 * 60, $service->timeoutSeconds($admin));
        $this->assertSame(60, $service->warningSeconds($doctor));
    }

    public function test_active_user_touches_last_activity_and_renders_idle_overlay_script(): void
    {
        $user = $this->createUserWithRole('Perawat');

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertOk();
        $response->assertSee('simrs-idle-lock-overlay', false);
        $this->assertNotNull(session(IdleTimeoutService::SESSION_LAST_ACTIVITY));
        $this->assertNull(session(IdleTimeoutService::SESSION_LOCKED_AT));
    }

    public function test_stale_session_locks_screen_and_logs_activity(): void
    {
        $user = $this->createUserWithRole('Dokter');
        $staleAt = now()->subMinutes(20)->getTimestamp();

        $response = $this->actingAs($user)
            ->withSession([
                IdleTimeoutService::SESSION_LAST_ACTIVITY => $staleAt,
            ])
            ->get(route('home'));

        $response->assertRedirect(route('idle.lock-screen'));
        $this->assertNotNull(session(IdleTimeoutService::SESSION_LOCKED_AT));

        $log = ActivityLog::query()
            ->where('causer_id', $user->id)
            ->where('log_name', 'Security - Sesi Idle')
            ->where('event', 'idle_lock')
            ->latest('id')
            ->first();

        $this->assertNotNull($log);
    }

    public function test_locked_json_or_livewire_request_returns_423_locked(): void
    {
        $user = $this->createUserWithRole('Farmasi');

        $response = $this->actingAs($user)
            ->withSession([
                IdleTimeoutService::SESSION_LOCKED_AT => now()->subMinutes(2)->getTimestamp(),
            ])
            ->getJson(route('home'));

        $response->assertStatus(423)
            ->assertJson(['locked' => true]);
    }

    public function test_unlock_fails_with_wrong_password_and_succeeds_with_correct_password(): void
    {
        $user = $this->createUserWithRole('Kasir');

        $this->actingAs($user)
            ->withSession([
                IdleTimeoutService::SESSION_LOCKED_AT => now()->subMinutes(1)->getTimestamp(),
            ])
            ->postJson(route('idle.unlock'), [
                'password' => 'salah-password',
            ])
            ->assertStatus(422);

        $this->assertNotNull(session(IdleTimeoutService::SESSION_LOCKED_AT));

        $failedLog = ActivityLog::query()
            ->where('causer_id', $user->id)
            ->where('event', 'idle_unlock_failed')
            ->latest('id')
            ->first();
        $this->assertNotNull($failedLog);

        $this->postJson(route('idle.unlock'), [
            'password' => 'secret123',
        ])->assertOk()->assertJson(['unlocked' => true]);

        $this->assertNull(session(IdleTimeoutService::SESSION_LOCKED_AT));

        $unlockLog = ActivityLog::query()
            ->where('causer_id', $user->id)
            ->where('event', 'idle_unlock')
            ->latest('id')
            ->first();
        $this->assertNotNull($unlockLog);
    }

    public function test_expired_lock_logs_out_user_and_records_idle_logout(): void
    {
        $user = $this->createUserWithRole('Pendaftaran');

        $response = $this->actingAs($user)
            ->withSession([
                IdleTimeoutService::SESSION_LOCKED_AT => now()->subMinutes(20)->getTimestamp(),
            ])
            ->get(route('home'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();

        $logoutLog = ActivityLog::query()
            ->where('causer_id', $user->id)
            ->where('log_name', 'Security - Sesi Idle')
            ->where('event', 'idle_logout')
            ->latest('id')
            ->first();

        $this->assertNotNull($logoutLog);
    }

    public function test_heartbeat_updates_activity_when_unlocked_and_returns_423_when_locked(): void
    {
        $user = $this->createUserWithRole('Perawat');

        $this->actingAs($user)
            ->postJson(route('idle.heartbeat'))
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->actingAs($user)
            ->postJson(route('idle.lock'))
            ->assertOk()
            ->assertJson(['locked' => true]);

        $this->actingAs($user)
            ->postJson(route('idle.heartbeat'))
            ->assertStatus(423)
            ->assertJson(['locked' => true]);
    }
}
