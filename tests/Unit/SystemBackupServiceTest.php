<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\Backup\SystemBackupService;
use Illuminate\Support\Facades\Artisan;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class SystemBackupServiceTest extends TestCase
{
    public function test_uses_spatie_backup_when_proc_open_is_available(): void
    {
        $service = Mockery::mock(SystemBackupService::class)->makePartial();
        $service->shouldReceive('canUseProcOpen')->once()->andReturn(true);
        $service->shouldNotReceive('runPurePhpBackup');

        Artisan::shouldReceive('call')
            ->once()
            ->with('backup:run', ['--disable-notifications' => true, '--only-db' => true])
            ->andReturn(0);

        $result = $service->run(true);

        $this->assertSame('spatie', $result['method']);
        $this->assertNull($result['path']);
    }

    public function test_falls_back_to_pure_php_when_proc_open_is_disabled(): void
    {
        $service = Mockery::mock(SystemBackupService::class)->makePartial();
        $service->shouldReceive('canUseProcOpen')->once()->andReturn(false);
        $service->shouldReceive('runPurePhpBackup')
            ->once()
            ->with(true)
            ->andReturn('SIMRS/2026-12-22-08-00-00.zip');

        Artisan::shouldReceive('call')->never();

        $result = $service->run(true);

        $this->assertSame('pure_php', $result['method']);
        $this->assertSame('SIMRS/2026-12-22-08-00-00.zip', $result['path']);
    }

    public function test_falls_back_to_pure_php_when_spatie_reports_proc_open_error(): void
    {
        $service = Mockery::mock(SystemBackupService::class)->makePartial();
        $service->shouldReceive('canUseProcOpen')->once()->andReturn(true);
        $service->shouldReceive('runPurePhpBackup')
            ->once()
            ->with(false)
            ->andReturn('SIMRS/2026-12-22-08-05-00.zip');

        Artisan::shouldReceive('call')
            ->once()
            ->with('backup:run', ['--disable-notifications' => true])
            ->andReturn(1);
        Artisan::shouldReceive('output')
            ->once()
            ->andReturn('The Process class relies on proc_open, which is not available on your PHP installation.');

        $result = $service->run(false);

        $this->assertSame('pure_php', $result['method']);
        $this->assertSame('SIMRS/2026-12-22-08-05-00.zip', $result['path']);
    }

    public function test_rethrows_non_proc_open_backup_errors(): void
    {
        $service = Mockery::mock(SystemBackupService::class)->makePartial();
        $service->shouldReceive('canUseProcOpen')->once()->andReturn(true);
        $service->shouldNotReceive('runPurePhpBackup');

        Artisan::shouldReceive('call')
            ->once()
            ->with('backup:run', ['--disable-notifications' => true, '--only-db' => true])
            ->andReturn(1);
        Artisan::shouldReceive('output')
            ->once()
            ->andReturn('Disk full while writing archive');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Disk full while writing archive');

        $service->run(true);
    }
}
