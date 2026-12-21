<?php

// Rute RILT: pengetesan (di-require dari routes/web.php di dalam group auth+verified)

use App\Http\Controllers\Rilt\Admin\PengetesanAplikasiController;
use App\Http\Controllers\Rilt\Admin\PengetesanDatabaseController;
use Illuminate\Support\Facades\Route;

Route::get('pengetesan-aplikasi', [PengetesanAplikasiController::class, 'index'])
    ->name('rilt.pengetesan-aplikasi.index');
Route::post('pengetesan-aplikasi/sync-permissions', [PengetesanAplikasiController::class, 'syncSidebarPermissions'])
    ->name('rilt.pengetesan-aplikasi.sync-permissions');
Route::post('pengetesan-aplikasi/test-bridging', [PengetesanAplikasiController::class, 'testBridging'])
    ->name('rilt.pengetesan-aplikasi.test-bridging');
Route::post('pengetesan-aplikasi/test-pdf', [PengetesanAplikasiController::class, 'testPdf'])
    ->name('rilt.pengetesan-aplikasi.test-pdf');

Route::get('pengetesan-database', [PengetesanDatabaseController::class, 'index'])
    ->name('rilt.pengetesan-database.index');
Route::post('pengetesan-database/test-rollback', [PengetesanDatabaseController::class, 'testTransactionRollback'])
    ->name('rilt.pengetesan-database.test-rollback');

Route::redirect('rilt/pengetesan-aplikasi', '/pengetesan-aplikasi');
Route::redirect('rilt/pengetesan-database', '/pengetesan-database');
