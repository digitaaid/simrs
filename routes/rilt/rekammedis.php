<?php

// Rute RILT: rekam-medis & casemix (URL utama tanpa prefix /rilt/)

use App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\PermissionMiddleware;

Route::middleware(['can:rekam-medis'])->prefix('rekam-medis')->name('rilt.rekammedis.')->group(function () {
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

    // I-Care JKN
    Route::post('/rajal/{kodebooking}/icare', [RekamMedisRiltController::class, 'rajalIcare'])->name('rajal.icare');

    // Layanan & Tindakan (+ BMHP)
    Route::get('/rajal/{kodebooking}/layanan', [RekamMedisRiltController::class, 'rajalLayananList'])->name('rajal.layanan.index');
    Route::get('/rajal/{kodebooking}/layanan/cari-tindakan', [RekamMedisRiltController::class, 'rajalCariTindakan'])->name('rajal.layanan.cari-tindakan');
    Route::get('/rajal/{kodebooking}/layanan/cari-bmhp', [RekamMedisRiltController::class, 'rajalCariBmhp'])->name('rajal.layanan.cari-bmhp');
    Route::post('/rajal/{kodebooking}/layanan', [RekamMedisRiltController::class, 'rajalLayananStore'])->name('rajal.layanan.store');
    Route::patch('/rajal/{kodebooking}/layanan/{layanan}', [RekamMedisRiltController::class, 'rajalLayananUpdate'])->whereNumber('layanan')->name('rajal.layanan.update');
    Route::delete('/rajal/{kodebooking}/layanan/{layanan}', [RekamMedisRiltController::class, 'rajalLayananDestroy'])->whereNumber('layanan')->name('rajal.layanan.destroy');

    // Berkas BPJS Kunjungan (VClaim)
    Route::get('/rajal/{kodebooking}/berkas-bpjs', [RekamMedisRiltController::class, 'rajalBerkasBpjsDetail'])->name('rajal.berkas-bpjs.detail');
    Route::post('/rajal/{kodebooking}/berkas-bpjs/peserta', [RekamMedisRiltController::class, 'rajalBpjsPeserta'])->name('rajal.berkas-bpjs.peserta');
    Route::post('/rajal/{kodebooking}/berkas-bpjs/rujukan', [RekamMedisRiltController::class, 'rajalBpjsRujukan'])->name('rajal.berkas-bpjs.rujukan');
    Route::post('/rajal/{kodebooking}/berkas-bpjs/sep-histori', [RekamMedisRiltController::class, 'rajalBpjsSepHistori'])->name('rajal.berkas-bpjs.sep-histori');
    Route::delete('/rajal/{kodebooking}/berkas-bpjs/sep', [RekamMedisRiltController::class, 'rajalBpjsHapusSep'])->name('rajal.berkas-bpjs.sep.destroy');

    // Pemeriksaan Penunjang (Berkas, Lab, Rad, Penunjang Lainnya, Expertise)
    Route::get('/rajal/{kodebooking}/penunjang', [RekamMedisRiltController::class, 'rajalPenunjangShow'])->name('rajal.penunjang.show');
    Route::post('/rajal/{kodebooking}/penunjang/expertise', [RekamMedisRiltController::class, 'rajalPenunjangSaveExpertise'])->name('rajal.penunjang.expertise.save');
    Route::post('/rajal/{kodebooking}/penunjang/berkas', [RekamMedisRiltController::class, 'rajalPenunjangUploadBerkas'])->name('rajal.penunjang.berkas.store');
    Route::delete('/rajal/{kodebooking}/penunjang/berkas/{berkas}', [RekamMedisRiltController::class, 'rajalPenunjangDeleteBerkas'])->whereNumber('berkas')->name('rajal.penunjang.berkas.destroy');
    Route::get('/rajal/{kodebooking}/penunjang/hasil/{jenis}', [RekamMedisRiltController::class, 'rajalPenunjangHasilIndex'])->whereIn('jenis', ['laboratorium', 'radiologi', 'penunjang'])->name('rajal.penunjang.hasil.index');
    Route::post('/rajal/{kodebooking}/penunjang/hasil/{jenis}', [RekamMedisRiltController::class, 'rajalPenunjangHasilStore'])->whereIn('jenis', ['laboratorium', 'radiologi', 'penunjang'])->name('rajal.penunjang.hasil.store');
    Route::delete('/rajal/{kodebooking}/penunjang/hasil/{jenis}/{id}', [RekamMedisRiltController::class, 'rajalPenunjangHasilDestroy'])->whereIn('jenis', ['laboratorium', 'radiologi', 'penunjang'])->whereNumber('id')->name('rajal.penunjang.hasil.destroy');

    // Rawat Inap
    Route::get('/ranap', [RekamMedisRiltController::class, 'ranap'])->name('ranap');
    Route::get('/ranap/edit/{kodebooking}', [RekamMedisRiltController::class, 'ranapEdit'])->name('ranap.edit');
    Route::post('/ranap/{kodebooking}/batal', [RekamMedisRiltController::class, 'ranapBatal'])->name('ranap.batal');
});

Route::middleware([PermissionMiddleware::class.':casemix|rajal-casemix'])->group(function () {
    Route::get('casemix', [RekamMedisRiltController::class, 'casemix'])->name('rilt.casemix');
    Route::post('casemix/{kodebooking}/sync', [RekamMedisRiltController::class, 'syncAntrian'])->name('rilt.casemix.sync');
});

// Redirect URL lama ber-prefix /rilt/ ke URL utama
Route::redirect('rilt/rekam-medis/igd', '/rekam-medis/igd');
Route::redirect('rilt/rekam-medis/igd/{kodebooking}', '/rekam-medis/igd/{kodebooking}');
Route::redirect('rilt/rekam-medis/rajal', '/rekam-medis/rajal');
Route::redirect('rilt/rekam-medis/rajal/edit/{kodebooking}', '/rekam-medis/rajal/edit/{kodebooking}');
Route::redirect('rilt/rekam-medis/ranap', '/rekam-medis/ranap');
Route::redirect('rilt/rekam-medis/ranap/edit/{kodebooking}', '/rekam-medis/ranap/edit/{kodebooking}');
Route::redirect('rilt/casemix', '/casemix');
