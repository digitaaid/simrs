<?php

// Rute RILT: inacbg

use App\Http\Controllers\Rilt\InacbgRiltController;
use Illuminate\Support\Facades\Route;

Route::middleware(['can:inacbg'])->group(function () {
    Route::get('rilt/inacbg/token', [InacbgRiltController::class, 'token'])
        ->name('rilt.inacbg.token');
    Route::post('rilt/inacbg/token', [InacbgRiltController::class, 'storePengaturan'])
        ->name('rilt.inacbg.token.store');
    Route::post('rilt/inacbg/token/test-koneksi', [InacbgRiltController::class, 'testKoneksi'])
        ->name('rilt.inacbg.token.test-koneksi');
});
