<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use App\Services\Backup\SystemBackupService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Mockery;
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

        $folder = trim((string) config('backup.backup.name', 'laravel-backup'), '/');
        Storage::disk('local')->put($folder.'/test-backup.zip', 'dummy-zip-content');
        Storage::disk('local')->put('outside.zip', 'should-not-be-deleted');

        $this->actingAs($admin)
            ->get(route('rilt.backup-sistem.index'))
            ->assertOk()
            ->assertSee('test-backup.zip');

        $this->actingAs($admin)
            ->delete(route('rilt.backup-sistem.destroy'), ['path' => '../outside.zip'])
            ->assertRedirect()
            ->assertSessionHas('error', 'File backup tidak ditemukan.');

        $this->actingAs($admin)
            ->delete(route('rilt.backup-sistem.destroy'), ['path' => $folder.'/test-backup.zip'])
            ->assertRedirect()
            ->assertSessionHas('success', 'File backup berhasil dihapus.');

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

    public function test_backup_falls_back_to_pure_php_when_proc_open_is_unavailable(): void
    {
        $permission = Permission::findOrCreate('admin', 'web');

        $admin = User::factory()->create([
            'username' => 'admin_backup_fallback_'.uniqid(),
            'phone' => '081234567895',
        ]);
        $admin->givePermissionTo($permission);

        $service = Mockery::mock(SystemBackupService::class)->makePartial();
        $service->shouldReceive('canUseProcOpen')
            ->once()
            ->andReturn(false);
        $service->shouldReceive('runPurePhpBackup')
            ->once()
            ->with(true)
            ->andReturn('SIMRS/2026-12-22-08-00-00.zip');

        $this->app->instance(SystemBackupService::class, $service);

        $this->actingAs($admin)
            ->post(route('rilt.backup-sistem.run'), ['only_db' => true])
            ->assertRedirect()
            ->assertSessionHas('success', 'Backup (Database saja) (PHP native) berhasil dibuat.');

        $serviceWithError = Mockery::mock(SystemBackupService::class)->makePartial();
        $serviceWithError->shouldReceive('canUseProcOpen')
            ->once()
            ->andReturn(true);
        $serviceWithError->shouldReceive('runPurePhpBackup')
            ->once()
            ->with(true)
            ->andReturn('SIMRS/2026-12-22-08-05-00.zip');

        Artisan::shouldReceive('call')
            ->once()
            ->with('backup:run', ['--disable-notifications' => true, '--only-db' => true])
            ->andReturn(1);
        Artisan::shouldReceive('output')
            ->once()
            ->andReturn('The Process class relies on proc_open, which is not available on your PHP installation.');

        $result = $serviceWithError->run(true);

        $this->assertSame('pure_php', $result['method']);
        $this->assertSame('SIMRS/2026-12-22-08-05-00.zip', $result['path']);
    }
}
