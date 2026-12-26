<?php

// Rute RILT: bpjs (Aplicares & Antrian BPJS)

use App\Http\Controllers\Rilt\Bpjs\AntrianRiltController;
use App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController;
use Illuminate\Support\Facades\Route;

Route::middleware(['can:bpjs-antrian'])->group(function () {
    // Aplicares BPJS (mode RILT tanpa prefix /rilt/)
    Route::get('bpjs/aplicare/refkelas', [AplicaresRiltController::class, 'refKelas'])
        ->name('aplicare.refkelas');
    Route::get('bpjs/aplicare/ketersediaankamar', [AplicaresRiltController::class, 'ketersediaanKamar'])
        ->name('aplicare.ketersediaankamar');
    Route::post('bpjs/aplicare/ketersediaankamar/save', [AplicaresRiltController::class, 'saveRuangan'])
        ->name('aplicare.ketersediaankamar.save');
    Route::delete('bpjs/aplicare/ketersediaankamar', [AplicaresRiltController::class, 'hapusRuangan'])
        ->name('aplicare.ketersediaankamar.destroy');
    Route::post('bpjs/aplicare/ketersediaankamar/sync-bed', [AplicaresRiltController::class, 'syncBed'])
        ->name('aplicare.ketersediaankamar.sync');

    Route::redirect('rilt/bpjs/aplicare/refkelas', '/bpjs/aplicare/refkelas');
    Route::redirect('rilt/bpjs/aplicare/ketersediaankamar', '/bpjs/aplicare/ketersediaankamar');

    // Antrian BPJS (mode RILT tanpa prefix /rilt/)
    Route::get('bpjs/antrian/refpoliklinik', [AntrianRiltController::class, 'refPoliklinik'])
        ->name('antrian.refpoliklinik');
    Route::get('bpjs/antrian/refdokter', [AntrianRiltController::class, 'refDokter'])
        ->name('antrian.refdokter');
    Route::get('bpjs/antrian/refjadwaldokter', [AntrianRiltController::class, 'refJadwalDokter'])
        ->name('antrian.refjadwaldokter');
    Route::post('bpjs/antrian/refjadwaldokter/update', [AntrianRiltController::class, 'updateJadwalDokter'])
        ->name('antrian.refjadwaldokter.update');
    Route::get('bpjs/antrian/refpoliklinik-fingerprint', [AntrianRiltController::class, 'refPoliklinikFingerprint'])
        ->name('antrian.refpoliklinik.fingerprint');
    Route::get('bpjs/antrian/refpeserta-fingerprint', [AntrianRiltController::class, 'refPesertaFingerprint'])
        ->name('antrian.refpeserta.fingerprint');
    Route::get('bpjs/antrian/listtaskid', [AntrianRiltController::class, 'listTaskid'])
        ->name('antrian.listtaskid');
    Route::post('bpjs/antrian/listtaskid/kirim', [AntrianRiltController::class, 'kirimTaskid'])
        ->name('antrian.listtaskid.kirim');
    Route::post('bpjs/antrian/batal', [AntrianRiltController::class, 'batalAntrean'])
        ->name('antrian.batal');
    Route::get('bpjs/antrian/dashboardtanggal', [AntrianRiltController::class, 'dashboardTanggal'])
        ->name('antrian.dashboardtanggal');
    Route::get('bpjs/antrian/dashboardbulan', [AntrianRiltController::class, 'dashboardBulan'])
        ->name('antrian.dashboardbulan');
    Route::get('bpjs/antrian/antreantanggal', [AntrianRiltController::class, 'antreanTanggal'])
        ->name('antrian.antreantanggal');
    Route::get('bpjs/antrian/antreankodebooking/{kodebooking?}', [AntrianRiltController::class, 'antreanKodebooking'])
        ->name('antrian.antreankodebooking');
    Route::get('bpjs/antrian/antreanbelumlayani', [AntrianRiltController::class, 'antreanBelumLayani'])
        ->name('antrian.antreanbelumlayani');
    Route::get('bpjs/antrian/antreandokter', [AntrianRiltController::class, 'antreanDokter'])
        ->name('antrian.antreandokter');
    Route::post('bpjs/antrian/detail-kodebooking', [AntrianRiltController::class, 'detailKodebooking'])
        ->name('antrian.detail-kodebooking');
    Route::get('bpjs/antrian/pengaturan', [AntrianRiltController::class, 'pengaturan'])
        ->name('pengaturan.antrian.index');
    Route::post('bpjs/antrian/pengaturan', [AntrianRiltController::class, 'updatePengaturan'])
        ->name('pengaturan.antrian.update');
    Route::post('bpjs/antrian/pengaturan/test-koneksi', [AntrianRiltController::class, 'testKoneksi'])
        ->name('pengaturan.antrian.test-koneksi');
    Route::post('bpjs/antrian/pengaturan/log-kredensial', [AntrianRiltController::class, 'logAksesKredensial'])
        ->name('pengaturan.antrian.log-kredensial');
    Route::post('bpjs/antrian/pengaturan/reveal-kredensial', [AntrianRiltController::class, 'revealKredensial'])
        ->name('pengaturan.antrian.reveal-kredensial');
});
