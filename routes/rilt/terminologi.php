<?php

// Rute RILT: terminologi (client API ke server Siramah)

use App\Http\Controllers\Rilt\TerminologiController;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\PermissionMiddleware;

Route::middleware([PermissionMiddleware::class.':inacbg|satusehat|rekam-medis'])->group(function () {
    Route::redirect('terminologi', '/terminologi/snomed')
        ->name('terminologi.index');
    Route::get('terminologi/snomed', [TerminologiController::class, 'index'])
        ->defaults('type', 'snomed')
        ->name('terminologi.snomed');
    Route::get('terminologi/kfa', [TerminologiController::class, 'index'])
        ->defaults('type', 'kfa')
        ->name('terminologi.kfa');
    Route::get('terminologi/loinc', [TerminologiController::class, 'index'])
        ->defaults('type', 'loinc')
        ->name('terminologi.loinc');
    Route::get('terminologi/kptl', [TerminologiController::class, 'index'])
        ->defaults('type', 'kptl')
        ->name('terminologi.kptl');
    Route::get('terminologi/icd-10', [TerminologiController::class, 'index'])
        ->defaults('type', 'icd10')
        ->name('terminologi.icd10');
    Route::get('terminologi/icd-9', [TerminologiController::class, 'index'])
        ->defaults('type', 'icd9')
        ->name('terminologi.icd9');
    Route::post('terminologi/test-koneksi', [TerminologiController::class, 'testKoneksi'])
        ->name('terminologi.test-koneksi');
    Route::post('terminologi/search', [TerminologiController::class, 'search'])
        ->name('terminologi.search');
    Route::post('terminologi/lookup', [TerminologiController::class, 'lookup'])
        ->name('terminologi.lookup');
});
