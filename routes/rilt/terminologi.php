<?php

// Rute RILT: terminologi (client API ke server Siramah)

use App\Http\Controllers\Rilt\TerminologiController;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\PermissionMiddleware;

Route::middleware([PermissionMiddleware::class.':inacbg|satusehat|rekam-medis'])->group(function () {
    Route::get('rilt/terminologi', [TerminologiController::class, 'index'])
        ->name('rilt.terminologi.index');
    Route::post('rilt/terminologi/test-koneksi', [TerminologiController::class, 'testKoneksi'])
        ->name('rilt.terminologi.test-koneksi');
    Route::post('rilt/terminologi/search', [TerminologiController::class, 'search'])
        ->name('rilt.terminologi.search');
    Route::post('rilt/terminologi/lookup', [TerminologiController::class, 'lookup'])
        ->name('rilt.terminologi.lookup');
});
