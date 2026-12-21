<?php

// Rute RILT: terminologi (client API ke server Siramah)

use App\Http\Controllers\Rilt\TerminologiController;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\PermissionMiddleware;

Route::middleware([PermissionMiddleware::class.':inacbg|satusehat|rekam-medis'])->group(function () {
    Route::redirect('rilt/terminologi', '/rilt/terminologi/snomed')
        ->name('rilt.terminologi.index');
    Route::get('rilt/terminologi/snomed', [TerminologiController::class, 'index'])
        ->defaults('type', 'snomed')
        ->name('rilt.terminologi.snomed');
    Route::get('rilt/terminologi/kfa', [TerminologiController::class, 'index'])
        ->defaults('type', 'kfa')
        ->name('rilt.terminologi.kfa');
    Route::get('rilt/terminologi/loinc', [TerminologiController::class, 'index'])
        ->defaults('type', 'loinc')
        ->name('rilt.terminologi.loinc');
    Route::get('rilt/terminologi/kptl', [TerminologiController::class, 'index'])
        ->defaults('type', 'kptl')
        ->name('rilt.terminologi.kptl');
    Route::get('rilt/terminologi/icd-10', [TerminologiController::class, 'index'])
        ->defaults('type', 'icd10')
        ->name('rilt.terminologi.icd10');
    Route::get('rilt/terminologi/icd-9', [TerminologiController::class, 'index'])
        ->defaults('type', 'icd9')
        ->name('rilt.terminologi.icd9');
    Route::post('rilt/terminologi/test-koneksi', [TerminologiController::class, 'testKoneksi'])
        ->name('rilt.terminologi.test-koneksi');
    Route::post('rilt/terminologi/search', [TerminologiController::class, 'search'])
        ->name('rilt.terminologi.search');
    Route::post('rilt/terminologi/lookup', [TerminologiController::class, 'lookup'])
        ->name('rilt.terminologi.lookup');
});
