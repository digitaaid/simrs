<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Admin\BackupManagerIndex;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class BackupManagerIndexTest extends TestCase
{
    use DatabaseTransactions;

    public function test_non_admin_user_cannot_access_backup_manager_page(): void
    {
        $user = User::factory()->create([
            'username' => 'nonadmin_backup_'.uniqid(),
            'phone' => '081234567892',
        ]);

        $this->actingAs($user)
            ->get(route('rilt.backup-sistem.index'))
            ->assertForbidden();
    }

    public function test_admin_user_can_view_backup_manager_and_delete_is_validated(): void
    {
        Storage::fake('local');

        $permission = Permission::findOrCreate('admin', 'web');

        $admin = User::factory()->create([
            'username' => 'admin_backup_'.uniqid(),
            'phone' => '081234567893',
        ]);
        $admin->givePermissionTo($permission);

        $this->actingAs($admin)
            ->get(route('rilt.backup-sistem.index'))
            ->assertOk();

        $folder = trim((string) config('backup.backup.name', 'laravel-backup'), '/');
        Storage::disk('local')->put($folder.'/test-backup.zip', 'dummy-zip-content');
        Storage::disk('local')->put('outside.zip', 'should-not-be-deleted');

        Livewire::actingAs($admin)
            ->test(BackupManagerIndex::class)
            ->assertSee('test-backup.zip')
            ->call('deleteBackup', '../outside.zip')
            ->assertDispatched('backup-toast')
            ->call('deleteBackup', $folder.'/test-backup.zip')
            ->assertDispatched('backup-toast');

        Storage::disk('local')->assertExists('outside.zip');
        Storage::disk('local')->assertMissing($folder.'/test-backup.zip');
    }

    public function test_backup_run_prevents_overlapping_execution_and_reports_errors(): void
    {
        $permission = Permission::findOrCreate('admin', 'web');

        $admin = User::factory()->create([
            'username' => 'admin_backup_run_'.uniqid(),
            'phone' => '081234567894',
        ]);
        $admin->givePermissionTo($permission);

        $lock = Cache::lock('simrs:system-backup', 600);
        $this->assertTrue($lock->get());

        try {
            $this->actingAs($admin)
                ->post(route('rilt.backup-sistem.run'), ['only_db' => true])
                ->assertRedirect()
                ->assertSessionHas('error', 'Proses backup atau pembersihan lain sedang berjalan. Silakan tunggu hingga selesai.');
        } finally {
            $lock->release();
        }

        Artisan::shouldReceive('call')
            ->once()
            ->with('backup:run', ['--disable-notifications' => true, '--only-db' => true])
            ->andReturn(1);
        Artisan::shouldReceive('output')
            ->once()
            ->andReturn('Simulated backup failure');

        $this->actingAs($admin)
            ->post(route('rilt.backup-sistem.run'), ['only_db' => true])
            ->assertRedirect()
            ->assertSessionHas('error', 'Gagal menjalankan backup: Simulated backup failure');

        Artisan::shouldReceive('call')
            ->once()
            ->with('backup:run', ['--disable-notifications' => true, '--only-db' => true])
            ->andReturn(0);

        $this->actingAs($admin)
            ->post(route('rilt.backup-sistem.run'), ['only_db' => true])
            ->assertRedirect()
            ->assertSessionHas('success', 'Backup (Database saja) berhasil dibuat.');
    }
}
