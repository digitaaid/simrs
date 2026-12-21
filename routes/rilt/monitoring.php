<?php

// Rute RILT: monitoring (di-require dari routes/web.php di dalam group auth+verified)

use App\Http\Controllers\Rilt\Admin\BackupManagerController;
use App\Http\Controllers\Rilt\Admin\HealthCheckController;
use App\Http\Controllers\Rilt\Admin\MonitoringPerformaController;
use Illuminate\Support\Facades\Route;

Route::get('monitoring-performa', [MonitoringPerformaController::class, 'index'])->name('rilt.monitoring-performa.index');
Route::get('monitoring-performa/log/{log}', [MonitoringPerformaController::class, 'show'])->whereNumber('log')->name('rilt.monitoring-performa.show');
Route::post('monitoring-performa/prune', [MonitoringPerformaController::class, 'prune'])->name('rilt.monitoring-performa.prune');
Route::delete('monitoring-performa/clear', [MonitoringPerformaController::class, 'clear'])->name('rilt.monitoring-performa.clear');

Route::get('health-check', [HealthCheckController::class, 'index'])->name('rilt.health-check.index');
Route::post('health-check/run', [HealthCheckController::class, 'run'])->name('rilt.health-check.run');

Route::get('backup-sistem', [BackupManagerController::class, 'index'])->name('rilt.backup-sistem.index');
Route::post('backup-sistem/run', [BackupManagerController::class, 'run'])->name('rilt.backup-sistem.run');
Route::post('backup-sistem/cleanup', [BackupManagerController::class, 'cleanup'])->name('rilt.backup-sistem.cleanup');
Route::get('backup-sistem/download', [BackupManagerController::class, 'download'])->name('rilt.backup-sistem.download');
Route::delete('backup-sistem', [BackupManagerController::class, 'destroy'])->name('rilt.backup-sistem.destroy');

Route::redirect('rilt/monitoring-performa', '/monitoring-performa');
Route::redirect('rilt/health-check', '/health-check');
Route::redirect('rilt/backup-sistem', '/backup-sistem');
