<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Admin\BackupManagerIndex;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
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
            ->get(route('backup-sistem'))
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
            ->get(route('backup-sistem'))
            ->assertOk()
            ->assertSee('Manajemen Backup Sistem');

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
}
