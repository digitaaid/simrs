<?php

// Rute RILT: rekam-medis & casemix

use App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\PermissionMiddleware;

Route::middleware(['can:rekam-medis'])->prefix('rilt/rekam-medis')->name('rilt.rekammedis.')->group(function () {
    // IGD
    Route::get('/igd', [RekamMedisRiltController::class, 'igd'])->name('igd');
    Route::get('/igd/{kodebooking}', [RekamMedisRiltController::class, 'igdDetail'])->name('igd.detail');
    Route::post('/igd/{kodebooking}', [RekamMedisRiltController::class, 'igdSave'])->name('igd.save');

    // Rawat Jalan
    Route::get('/rajal', [RekamMedisRiltController::class, 'rajal'])->name('rajal');
    Route::get('/rajal/edit/{kodebooking}', [RekamMedisRiltController::class, 'rajalEdit'])->name('rajal.edit');
    Route::post('/rajal/{kodebooking}/taskid', [RekamMedisRiltController::class, 'rajalSaveTaskId'])->name('rajal.taskid');
    Route::post('/rajal/{kodebooking}/sync', [RekamMedisRiltController::class, 'syncAntrian'])->name('rajal.sync');
    Route::post('/rajal/{kodebooking}/action', [RekamMedisRiltController::class, 'rajalAction'])->name('rajal.action');

    // Rawat Inap
    Route::get('/ranap', [RekamMedisRiltController::class, 'ranap'])->name('ranap');
    Route::get('/ranap/edit/{kodebooking}', [RekamMedisRiltController::class, 'ranapEdit'])->name('ranap.edit');
    Route::post('/ranap/{kodebooking}/batal', [RekamMedisRiltController::class, 'ranapBatal'])->name('ranap.batal');
});

Route::middleware([PermissionMiddleware::class.':casemix|rajal-casemix'])->group(function () {
    Route::get('rilt/casemix', [RekamMedisRiltController::class, 'casemix'])->name('rilt.casemix');
    Route::post('rilt/casemix/{kodebooking}/sync', [RekamMedisRiltController::class, 'syncAntrian'])->name('rilt.casemix.sync');
});
