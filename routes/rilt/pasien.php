<?php

// Rute RILT: pasien (Data Pasien, Label Pasien, Kunjungan Pasien)

use App\Http\Controllers\Rilt\Pasien\KunjunganRiltController;
use App\Http\Controllers\Rilt\Pasien\PasienRiltController;
use Illuminate\Support\Facades\Route;

Route::middleware(['can:data-pasien'])->group(function () {
    Route::prefix('rilt/pasien')->name('rilt.pasien.')->group(function () {
        Route::get('/', [PasienRiltController::class, 'index'])->name('index');
        Route::get('/create', [PasienRiltController::class, 'create'])->name('create');
        Route::get('/edit/{norm}', [PasienRiltController::class, 'edit'])->name('edit');
        Route::post('/', [PasienRiltController::class, 'save'])->name('save');
        Route::delete('/{pasien}', [PasienRiltController::class, 'destroy'])->whereNumber('pasien')->name('destroy');
        Route::post('/lookup-bpjs', [PasienRiltController::class, 'lookupBpjs'])->name('lookup-bpjs');
        Route::post('/lookup-satusehat', [PasienRiltController::class, 'lookupSatuSehat'])->name('lookup-satusehat');
        Route::get('/wilayah', [PasienRiltController::class, 'wilayah'])->name('wilayah');
        Route::post('/import', [PasienRiltController::class, 'import'])->name('import');
        Route::get('/export', [PasienRiltController::class, 'export'])->name('export');
        Route::get('/print-label', [PasienRiltController::class, 'printLabel'])->name('print-label');
    });

    Route::get('rilt/label-pasien', [PasienRiltController::class, 'label'])->name('rilt.pasien.label');

    Route::prefix('rilt/kunjungan-pasien')->name('rilt.kunjungan-pasien.')->group(function () {
        Route::get('/', [KunjunganRiltController::class, 'index'])->name('index');
        Route::get('/create', [KunjunganRiltController::class, 'create'])->name('create');
        Route::get('/edit/{kunjungan}', [KunjunganRiltController::class, 'edit'])->whereNumber('kunjungan')->name('edit');
        Route::post('/', [KunjunganRiltController::class, 'save'])->name('save');
        Route::delete('/{kunjungan}', [KunjunganRiltController::class, 'destroy'])->whereNumber('kunjungan')->name('destroy');
        Route::get('/cari-pasien', [KunjunganRiltController::class, 'cariPasien'])->name('cari-pasien');
    });
});
