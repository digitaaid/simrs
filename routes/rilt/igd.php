<?php

// Rute RILT: igd (Pendaftaran IGD, Keperawatan IGD, Pemakaian BMHP IGD, Pemeriksaan IGD)

use App\Http\Controllers\Rilt\Igd\IgdRiltController;
use Illuminate\Support\Facades\Route;

Route::middleware(['can:igd-pendaftaran'])->prefix('rilt/igd/pendaftaran')->name('rilt.igd.pendaftaran.')->group(function () {
    Route::get('/', [IgdRiltController::class, 'pendaftaran'])->name('index');
    Route::get('/proses/{kodebooking}', [IgdRiltController::class, 'pendaftaranProses'])->name('proses');
    Route::post('/proses/{kodebooking}/batal', [IgdRiltController::class, 'batalPendaftaran'])->name('batal');
});

Route::middleware(['can:igd-keperawatan'])->group(function () {
    Route::prefix('rilt/igd/keperawatan')->name('rilt.igd.keperawatan.')->group(function () {
        Route::get('/', [IgdRiltController::class, 'keperawatan'])->name('index');
        Route::get('/proses/{kodebooking}', [IgdRiltController::class, 'keperawatanProses'])->name('proses');
        Route::post('/proses/{kodebooking}', [IgdRiltController::class, 'saveKeperawatan'])->name('save');
    });

    Route::prefix('rilt/igd/pemakaian-bmhp')->name('rilt.igd.bmhp.')->group(function () {
        Route::get('/', [IgdRiltController::class, 'bmhp'])->name('index');
        Route::post('/', [IgdRiltController::class, 'storeBmhp'])->name('store');
        Route::delete('/{id}', [IgdRiltController::class, 'destroyBmhp'])->whereNumber('id')->name('destroy');
    });
});

Route::middleware(['can:igd-pemeriksaan'])->prefix('rilt/igd/pemeriksaan')->name('rilt.igd.pemeriksaan.')->group(function () {
    Route::get('/', [IgdRiltController::class, 'pemeriksaan'])->name('index');
    Route::get('/proses/{kodebooking}', [IgdRiltController::class, 'pemeriksaanProses'])->name('proses');
    Route::post('/proses/{kodebooking}', [IgdRiltController::class, 'savePemeriksaan'])->name('save');
});
