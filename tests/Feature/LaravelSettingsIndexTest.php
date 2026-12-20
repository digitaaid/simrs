<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Admin\LaravelSettingsIndex;
use App\Models\User;
use App\Settings\SistemSettings;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class LaravelSettingsIndexTest extends TestCase
{
    use DatabaseTransactions;

    public function test_non_admin_user_cannot_access_laravel_settings_page(): void
    {
        $user = User::factory()->create([
            'username' => 'nonadmin_settings_'.uniqid(),
            'phone' => '081234567894',
        ]);

        $this->actingAs($user)
            ->get(route('pengaturan.spatie.index'))
            ->assertForbidden();
    }

    public function test_admin_user_can_view_and_update_sistem_settings(): void
    {
        $permission = Permission::findOrCreate('admin', 'web');

        $admin = User::factory()->create([
            'username' => 'admin_settings_'.uniqid(),
            'phone' => '081234567895',
        ]);
        $admin->givePermissionTo($permission);

        $this->actingAs($admin)
            ->get(route('pengaturan.spatie.index'))
            ->assertOk()
            ->assertSee('Pengaturan Sistem (Spatie Laravel Settings)')
            ->assertSee('Sistem Settings');

        Livewire::actingAs($admin)
            ->test(LaravelSettingsIndex::class)
            ->set('form.sistem.pesan_pengumuman', 'Pemeliharaan malam ini pukul 23:00')
            ->set('form.sistem.retensi_log_hari', 45)
            ->call('saveGroup', 'sistem')
            ->assertDispatched('settings-toast');

        $settings = app(SistemSettings::class);
        $this->assertSame('Pemeliharaan malam ini pukul 23:00', $settings->pesan_pengumuman);
        $this->assertSame(45, $settings->retensi_log_hari);
    }
}
