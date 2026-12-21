<?php

// Rute RILT: bpjs (Aplicares & Antrian BPJS)

use App\Http\Controllers\Rilt\Bpjs\AntrianRiltController;
use App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController;
use Illuminate\Support\Facades\Route;

Route::middleware(['can:bpjs-antrian'])->group(function () {
    // Aplicares BPJS
    Route::get('rilt/bpjs/aplicare/refkelas', [AplicaresRiltController::class, 'refKelas'])
        ->name('rilt.aplicare.refkelas');
    Route::get('rilt/bpjs/aplicare/ketersediaankamar', [AplicaresRiltController::class, 'ketersediaanKamar'])
        ->name('rilt.aplicare.ketersediaankamar');
    Route::post('rilt/bpjs/aplicare/ketersediaankamar/save', [AplicaresRiltController::class, 'saveRuangan'])
        ->name('rilt.aplicare.ketersediaankamar.save');
    Route::delete('rilt/bpjs/aplicare/ketersediaankamar', [AplicaresRiltController::class, 'hapusRuangan'])
        ->name('rilt.aplicare.ketersediaankamar.destroy');
    Route::post('rilt/bpjs/aplicare/ketersediaankamar/sync-bed', [AplicaresRiltController::class, 'syncBed'])
        ->name('rilt.aplicare.ketersediaankamar.sync');

    // Antrian BPJS
    Route::get('rilt/bpjs/antrian/refpoliklinik', [AntrianRiltController::class, 'refPoliklinik'])
        ->name('rilt.antrian.refpoliklinik');
    Route::get('rilt/bpjs/antrian/refdokter', [AntrianRiltController::class, 'refDokter'])
        ->name('rilt.antrian.refdokter');
    Route::get('rilt/bpjs/antrian/refjadwaldokter', [AntrianRiltController::class, 'refJadwalDokter'])
        ->name('rilt.antrian.refjadwaldokter');
    Route::get('rilt/bpjs/antrian/refpoliklinik-fingerprint', [AntrianRiltController::class, 'refPoliklinikFingerprint'])
        ->name('rilt.antrian.refpoliklinik.fingerprint');
    Route::get('rilt/bpjs/antrian/refpeserta-fingerprint', [AntrianRiltController::class, 'refPesertaFingerprint'])
        ->name('rilt.antrian.refpeserta.fingerprint');
    Route::get('rilt/bpjs/antrian/listtaskid', [AntrianRiltController::class, 'listTaskid'])
        ->name('rilt.antrian.listtaskid');
    Route::get('rilt/bpjs/antrian/dashboardtanggal', [AntrianRiltController::class, 'dashboardTanggal'])
        ->name('rilt.antrian.dashboardtanggal');
    Route::get('rilt/bpjs/antrian/dashboardbulan', [AntrianRiltController::class, 'dashboardBulan'])
        ->name('rilt.antrian.dashboardbulan');
    Route::get('rilt/bpjs/antrian/antreantanggal', [AntrianRiltController::class, 'antreanTanggal'])
        ->name('rilt.antrian.antreantanggal');
    Route::get('rilt/bpjs/antrian/antreankodebooking/{kodebooking?}', [AntrianRiltController::class, 'antreanKodebooking'])
        ->name('rilt.antrian.antreankodebooking');
    Route::get('rilt/bpjs/antrian/antreanbelumlayani', [AntrianRiltController::class, 'antreanBelumLayani'])
        ->name('rilt.antrian.antreanbelumlayani');
    Route::get('rilt/bpjs/antrian/antreandokter', [AntrianRiltController::class, 'antreanDokter'])
        ->name('rilt.antrian.antreandokter');
    Route::post('rilt/bpjs/antrian/detail-kodebooking', [AntrianRiltController::class, 'detailKodebooking'])
        ->name('rilt.antrian.detail-kodebooking');
    Route::get('rilt/bpjs/antrian/pengaturan', [AntrianRiltController::class, 'pengaturan'])
        ->name('rilt.pengaturan.antrian.index');
    Route::post('rilt/bpjs/antrian/pengaturan', [AntrianRiltController::class, 'updatePengaturan'])
        ->name('rilt.pengaturan.antrian.update');
    Route::post('rilt/bpjs/antrian/pengaturan/test-koneksi', [AntrianRiltController::class, 'testKoneksi'])
        ->name('rilt.pengaturan.antrian.test-koneksi');
});
