<?php

// Rute RILT: pengetesan (di-require dari routes/web.php di dalam group auth+verified)

use App\Http\Controllers\Rilt\Admin\PengetesanAplikasiController;
use App\Http\Controllers\Rilt\Admin\PengetesanDatabaseController;
use Illuminate\Support\Facades\Route;

Route::get('rilt/pengetesan-aplikasi', [PengetesanAplikasiController::class, 'index'])
    ->name('rilt.pengetesan-aplikasi.index');
Route::post('rilt/pengetesan-aplikasi/sync-permissions', [PengetesanAplikasiController::class, 'syncSidebarPermissions'])
    ->name('rilt.pengetesan-aplikasi.sync-permissions');
Route::post('rilt/pengetesan-aplikasi/test-bridging', [PengetesanAplikasiController::class, 'testBridging'])
    ->name('rilt.pengetesan-aplikasi.test-bridging');
Route::post('rilt/pengetesan-aplikasi/test-pdf', [PengetesanAplikasiController::class, 'testPdf'])
    ->name('rilt.pengetesan-aplikasi.test-pdf');

Route::get('rilt/pengetesan-database', [PengetesanDatabaseController::class, 'index'])
    ->name('rilt.pengetesan-database.index');
Route::post('rilt/pengetesan-database/test-rollback', [PengetesanDatabaseController::class, 'testTransactionRollback'])
    ->name('rilt.pengetesan-database.test-rollback');
