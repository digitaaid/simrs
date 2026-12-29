<?php

// Rute RILT: home, antrian/display, dashboard rajal, monitoring-rajal, diagnosa, bank-darah

use App\Http\Controllers\Rilt\AnjunganAntrianRiltController;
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
    Route::prefix('rilt/anjunganantrian')->name('rilt.anjunganantrian.')->group(function () {
        Route::get('bpjs', [AnjunganAntrianRiltController::class, 'bpjs'])->name('bpjs');
        Route::get('umum', [AnjunganAntrianRiltController::class, 'umum'])->name('umum');
        Route::get('create', [AnjunganAntrianRiltController::class, 'create'])->name('create');
        Route::post('ambil', [AnjunganAntrianRiltController::class, 'ambilAntrian'])->name('ambil');
        Route::get('mandiri', [AnjunganAntrianRiltController::class, 'mandiri'])->name('mandiri');
        Route::post('mandiri/cari', [AnjunganAntrianRiltController::class, 'cariPasienMandiri'])->name('mandiri.cari');
        Route::get('mandiri/jadwal', [AnjunganAntrianRiltController::class, 'jadwalByPoli'])->name('mandiri.jadwal');
        Route::post('mandiri/daftar', [AnjunganAntrianRiltController::class, 'daftarMandiri'])->name('mandiri.daftar');
        Route::get('checkin', [AnjunganAntrianRiltController::class, 'checkin'])->name('checkin');
        Route::post('checkin', [AnjunganAntrianRiltController::class, 'prosesCheckin'])->name('checkin.proses');
        Route::get('print/{kodebooking}', [AnjunganAntrianRiltController::class, 'printKarcis'])->name('print');
        Route::get('test', [AnjunganAntrianRiltController::class, 'testPrint'])->name('test');
    });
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
