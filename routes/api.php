<?php

use App\Http\Controllers\AntrianController;
use App\Http\Controllers\JadwalOperasiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
// ANTRIAN (MJKN)
Route::prefix('antrian')->group(function () {
    Route::get('token', [AntrianController::class, 'token'])->name('token');
    Route::middleware('mjkn.token')->group(function () {
        Route::post('statusantrean', [AntrianController::class, 'status_antrian'])->name('statusantrean');
        Route::post('ambilantrean', [AntrianController::class, 'ambil_antrian_mjkn'])->name('ambilantrean');
        Route::post('sisaantrean', [AntrianController::class, 'sisa_antrian'])->name('sisaantrean');
        Route::post('batalantrean', [AntrianController::class, 'batal_antrian'])->name('batalantrean');
        Route::post('checkin', [AntrianController::class, 'checkin_antrian'])->name('checkin');
        Route::post('infopasienbaru', [AntrianController::class, 'info_pasien_baru'])->name('infopasienbaru');
        Route::post('jadwaloperasi', [JadwalOperasiController::class, 'jadwal_operasi_rs'])->name('jadwaloperasi');
        Route::post('jadwaloperasipasien', [JadwalOperasiController::class, 'jadwal_operasi_pasien'])->name('jadwaloperasipasien');
        Route::post('ambilantreanfarmasi', [AntrianController::class, 'ambil_antrian_farmasi'])->name('ambilantreanfarmasi');
        Route::post('statusantreanfarmasi', [AntrianController::class, 'status_antrian_farmasi'])->name('statusantreanfarmasi');
    });
});
