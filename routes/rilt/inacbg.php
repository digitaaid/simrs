<?php

// Rute RILT: inacbg (mode RILT tanpa prefix /rilt/)

use App\Http\Controllers\Rilt\InacbgRiltController;
use Illuminate\Support\Facades\Route;

Route::middleware(['can:inacbg'])->group(function () {
    Route::get('inacbg/token', [InacbgRiltController::class, 'token'])
        ->name('inacbg.token');
    Route::post('inacbg/token', [InacbgRiltController::class, 'storePengaturan'])
        ->name('inacbg.token.store');
    Route::post('inacbg/token/test-koneksi', [InacbgRiltController::class, 'testKoneksi'])
        ->name('inacbg.token.test-koneksi');

    Route::redirect('rilt/inacbg/token', '/inacbg/token');
});
