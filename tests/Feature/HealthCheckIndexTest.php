<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Admin\HealthCheckIndex;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Spatie\Health\Models\HealthCheckResultHistoryItem;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class HealthCheckIndexTest extends TestCase
{
    use DatabaseTransactions;

    public function test_non_admin_user_cannot_access_health_check_page(): void
    {
        $user = User::factory()->create([
            'username' => 'nonadmin_health_'.uniqid(),
            'phone' => '081234567890',
        ]);

        $this->actingAs($user)
            ->get(route('health-check'))
            ->assertForbidden();
    }

    public function test_admin_user_can_view_health_check_page_and_run_checks(): void
    {
        $permission = Permission::findOrCreate('admin', 'web');

        $admin = User::factory()->create([
            'username' => 'admin_health_'.uniqid(),
            'phone' => '081234567891',
        ]);
        $admin->givePermissionTo($permission);

        $this->actingAs($admin)
            ->get(route('health-check'))
            ->assertOk()
            ->assertSee('Status Kesehatan Sistem Saat Ini');

        $initialCount = HealthCheckResultHistoryItem::count();

        Livewire::actingAs($admin)
            ->test(HealthCheckIndex::class)
            ->call('runChecksNow')
            ->assertDispatched('health-toast');

        $this->assertGreaterThan($initialCount, HealthCheckResultHistoryItem::count());
    }
}
