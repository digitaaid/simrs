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
    Route::get('/rajal/{kodebooking}/resep-preview', [RekamMedisRiltController::class, 'rajalResepPreview'])->name('rajal.resep-preview');
    Route::get('/rajal/{kodebooking}/task-monitor', [RekamMedisRiltController::class, 'rajalTaskMonitor'])->name('rajal.task-monitor');
    Route::post('/rajal/{kodebooking}/taskid', [RekamMedisRiltController::class, 'rajalSaveTaskId'])->name('rajal.taskid');
    Route::post('/rajal/{kodebooking}/taskid/cek-bpjs', [RekamMedisRiltController::class, 'rajalCekListTaskIdBpjs'])->name('rajal.taskid.cek-bpjs');
    Route::post('/rajal/{kodebooking}/sync', [RekamMedisRiltController::class, 'syncAntrian'])->name('rajal.sync');
    Route::post('/rajal/{kodebooking}/action', [RekamMedisRiltController::class, 'rajalAction'])->name('rajal.action');
    Route::post('/rajal/{kodebooking}/asesmen', [RekamMedisRiltController::class, 'rajalSaveAsesmen'])->name('rajal.asesmen.save');
    Route::post('/rajal/{kodebooking}/sync-patient-ihs', [RekamMedisRiltController::class, 'rajalSyncPatientIhs'])->name('rajal.sync-patient-ihs');
    Route::post('/rajal/{kodebooking}/register-patient-satusehat', [RekamMedisRiltController::class, 'rajalRegisterPatientSatusehat'])->name('rajal.register-patient-satusehat');
    Route::get('/rajal/wilayah', [RekamMedisRiltController::class, 'rajalWilayah'])->name('rajal.wilayah');
    Route::post('/rajal/{kodebooking}/kirim-bundle-satusehat', [RekamMedisRiltController::class, 'rajalKirimBundleSatusehat'])->name('rajal.kirim-bundle-satusehat');
    Route::get('/rajal/{kodebooking}/cari-icd9', [RekamMedisRiltController::class, 'rajalCariIcd9'])->name('rajal.cari-icd9');
    Route::get('/rajal/{kodebooking}/cari-icd10', [RekamMedisRiltController::class, 'rajalCariIcd10'])->name('rajal.cari-icd10');
    Route::get('/rajal/{kodebooking}/cari-terminologi', [RekamMedisRiltController::class, 'rajalCariTerminologi'])->name('rajal.cari-terminologi');

    // Rawat Inap
    Route::get('/ranap', [RekamMedisRiltController::class, 'ranap'])->name('ranap');
    Route::get('/ranap/edit/{kodebooking}', [RekamMedisRiltController::class, 'ranapEdit'])->name('ranap.edit');
    Route::post('/ranap/{kodebooking}/batal', [RekamMedisRiltController::class, 'ranapBatal'])->name('ranap.batal');
});

Route::middleware([PermissionMiddleware::class.':casemix|rajal-casemix'])->group(function () {
    Route::get('rilt/casemix', [RekamMedisRiltController::class, 'casemix'])->name('rilt.casemix');
    Route::post('rilt/casemix/{kodebooking}/sync', [RekamMedisRiltController::class, 'syncAntrian'])->name('rilt.casemix.sync');
});
