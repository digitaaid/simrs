<?php

// Rute RILT: home, antrian/display, dashboard rajal, monitoring-rajal, diagnosa, bank-darah

use App\Http\Controllers\Rilt\DashboardKpiController;
use App\Http\Controllers\Rilt\PortalRiltController;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\PermissionMiddleware;

Route::get('rilt/home', [PortalRiltController::class, 'home'])->name('rilt.home');

Route::middleware([PermissionMiddleware::class.':admin|rekam-medis|keuangan|keuangan-dashboard|rajal-casemix|rajal-pendaftaran|ranap-pendaftaran'])
    ->get('rilt/dashboard-kpi', [DashboardKpiController::class, 'index'])
    ->name('rilt.dashboard-kpi');

Route::middleware(['can:rajal-pendaftaran'])->group(function () {
    Route::get('rilt/anjunganantrian', [PortalRiltController::class, 'anjungan'])->name('rilt.anjunganantrian');
    Route::get('rilt/displayantrian', [PortalRiltController::class, 'displayAntrian'])->name('rilt.displayantrian');
    Route::get('rilt/displayantrianfarmasi', [PortalRiltController::class, 'displayAntrianFarmasi'])->name('rilt.displayantrianfarmasi');
    Route::get('rilt/dashboard', [PortalRiltController::class, 'dashboard'])->name('rilt.dashboard');
    Route::get('rilt/monitoring-rajal', [PortalRiltController::class, 'monitoringRajal'])->name('rilt.monitoring-rajal');
});

Route::middleware(['can:data-diagnosa'])->prefix('rilt/diagnosa')->name('rilt.diagnosa.')->group(function () {
    Route::get('/', [PortalRiltController::class, 'diagnosa'])->name('index');
    Route::post('/', [PortalRiltController::class, 'saveDiagnosa'])->name('save');
    Route::delete('/{diagnosa}', [PortalRiltController::class, 'destroyDiagnosa'])->whereNumber('diagnosa')->name('destroy');
});

Route::middleware(['can:bank-darah'])->get('rilt/bank-darah', [PortalRiltController::class, 'bankDarah'])->name('rilt.bank-darah');
