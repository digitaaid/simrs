<?php

// Rute RILT: kepegawaian (Pegawai, Dokter, Perawat, Apoteker)

use App\Http\Controllers\Rilt\Kepegawaian\PegawaiController;
use App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController;
use Illuminate\Support\Facades\Route;

Route::middleware(['can:data-pegawai'])->prefix('rilt/pegawai')->name('rilt.pegawai.')->group(function () {
    Route::get('/', [PegawaiController::class, 'index'])->name('index');
    Route::get('/create', [PegawaiController::class, 'create'])->name('create');
    Route::get('/edit/{user}', [PegawaiController::class, 'edit'])->whereNumber('user')->name('edit');
    Route::post('/', [PegawaiController::class, 'save'])->name('save');
    Route::delete('/{user}', [PegawaiController::class, 'destroy'])->whereNumber('user')->name('destroy');
});

Route::middleware(['can:data-dokter'])->prefix('rilt/dokter')->name('rilt.dokter.')->group(function () {
    Route::get('/', [TenagaMedisController::class, 'dokter'])->name('index');
    Route::post('/', [TenagaMedisController::class, 'saveDokter'])->name('save');
    Route::post('/{dokter}/toggle-status', [TenagaMedisController::class, 'toggleDokterStatus'])->whereNumber('dokter')->name('toggle');
    Route::post('/sync-satusehat', [TenagaMedisController::class, 'syncDokterSatuSehat'])->name('sync');
    Route::post('/lookup-practitioner', [TenagaMedisController::class, 'lookupPractitioner'])->name('lookup');
    Route::post('/import', [TenagaMedisController::class, 'importDokter'])->name('import');
    Route::get('/export', [TenagaMedisController::class, 'exportDokter'])->name('export');
    Route::delete('/{dokter}', [TenagaMedisController::class, 'destroyDokter'])->whereNumber('dokter')->name('destroy');
});

Route::middleware(['can:data-perawat'])->prefix('rilt/perawat')->name('rilt.perawat.')->group(function () {
    Route::get('/', [TenagaMedisController::class, 'perawat'])->name('index');
    Route::post('/', [TenagaMedisController::class, 'savePerawat'])->name('save');
    Route::post('/{perawat}/toggle-status', [TenagaMedisController::class, 'togglePerawatStatus'])->whereNumber('perawat')->name('toggle');
    Route::post('/sync-satusehat', [TenagaMedisController::class, 'syncPerawatSatuSehat'])->name('sync');
    Route::post('/lookup-practitioner', [TenagaMedisController::class, 'lookupPractitioner'])->name('lookup');
    Route::delete('/{perawat}', [TenagaMedisController::class, 'destroyPerawat'])->whereNumber('perawat')->name('destroy');
});

Route::middleware(['can:data-apoteker'])->prefix('rilt/apoteker')->name('rilt.apoteker.')->group(function () {
    Route::get('/', [TenagaMedisController::class, 'apoteker'])->name('index');
    Route::post('/', [TenagaMedisController::class, 'saveApoteker'])->name('save');
    Route::post('/{apoteker}/toggle-status', [TenagaMedisController::class, 'toggleApotekerStatus'])->whereNumber('apoteker')->name('toggle');
    Route::post('/sync-satusehat', [TenagaMedisController::class, 'syncApotekerSatuSehat'])->name('sync');
    Route::post('/lookup-practitioner', [TenagaMedisController::class, 'lookupPractitioner'])->name('lookup');
    Route::delete('/{apoteker}', [TenagaMedisController::class, 'destroyApoteker'])->whereNumber('apoteker')->name('destroy');
});
