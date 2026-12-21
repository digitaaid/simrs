<?php

// Rute RILT: kodemedis

use App\Http\Controllers\Rilt\KodemedisRiltController;
use Illuminate\Support\Facades\Route;

Route::middleware(['can:inacbg'])->group(function () {
    Route::get('rilt/kodemedis/referensi', [KodemedisRiltController::class, 'referensi'])
        ->name('rilt.kodemedis.referensi.index');
    Route::post('rilt/kodemedis/referensi/search', [KodemedisRiltController::class, 'search'])
        ->name('rilt.kodemedis.referensi.search');
    Route::post('rilt/kodemedis/referensi/kptl-detail', [KodemedisRiltController::class, 'kptlDetail'])
        ->name('rilt.kodemedis.referensi.kptl-detail');

    Route::get('rilt/kodemedis/pengaturan', [KodemedisRiltController::class, 'pengaturan'])
        ->name('rilt.kodemedis.pengaturan.index');
    Route::post('rilt/kodemedis/pengaturan', [KodemedisRiltController::class, 'updatePengaturan'])
        ->name('rilt.kodemedis.pengaturan.update');
    Route::post('rilt/kodemedis/pengaturan/test-koneksi', [KodemedisRiltController::class, 'testKoneksi'])
        ->name('rilt.kodemedis.pengaturan.test-koneksi');
});
