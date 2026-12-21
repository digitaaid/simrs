<?php

// Rute RILT: vclaim BPJS

use App\Http\Controllers\Rilt\Bpjs\VclaimRiltController;
use Illuminate\Support\Facades\Route;

Route::middleware(['can:bpjs-vclaim'])->group(function () {
    Route::get('rilt/lpk', [VclaimRiltController::class, 'lpk'])
        ->name('rilt.vclaim.lpk');
    Route::get('rilt/bpjs/vclaim/monitoring-data-kunjungan', [VclaimRiltController::class, 'monitoringDataKunjungan'])
        ->name('rilt.vclaim.monitoring.kunjungan');
    Route::get('rilt/bpjs/vclaim/monitoring-data-klaim', [VclaimRiltController::class, 'monitoringDataKlaim'])
        ->name('rilt.vclaim.monitoring.klaim');
    Route::get('rilt/bpjs/vclaim/monitoring-pelayanan-peserta', [VclaimRiltController::class, 'monitoringPelayananPeserta'])
        ->name('rilt.vclaim.monitoring.peserta');
    Route::get('rilt/bpjs/vclaim/monitoring-klaim-jasa-raharja', [VclaimRiltController::class, 'monitoringKlaimJasaRaharja'])
        ->name('rilt.vclaim.monitoring.jasaraharja');
    Route::get('rilt/bpjs/vclaim/peserta-bpjs', [VclaimRiltController::class, 'pesertaBpjs'])
        ->name('rilt.vclaim.peserta');
    Route::get('rilt/vclaim/prb', [VclaimRiltController::class, 'prb'])
        ->name('rilt.vclaim.prb');
    Route::post('rilt/vclaim/prb/action', [VclaimRiltController::class, 'prbAction'])
        ->name('rilt.vclaim.prb.action');
    Route::get('rilt/bpjs/vclaim/referensi', [VclaimRiltController::class, 'referensi'])
        ->name('rilt.vclaim.referensi');
    Route::post('rilt/bpjs/vclaim/referensi/search', [VclaimRiltController::class, 'referensiSearch'])
        ->name('rilt.vclaim.referensi.search');
    Route::get('rilt/bpjs/vclaim/surat-kontrol', [VclaimRiltController::class, 'suratKontrol'])
        ->name('rilt.vclaim.suratkontrol');
    Route::delete('rilt/bpjs/vclaim/surat-kontrol', [VclaimRiltController::class, 'suratKontrolDelete'])
        ->name('rilt.vclaim.suratkontrol.delete');
    Route::get('rilt/bpjs/vclaim/rujukan', [VclaimRiltController::class, 'rujukan'])
        ->name('rilt.vclaim.rujukan');
    Route::get('rilt/bpjs/vclaim/sep', [VclaimRiltController::class, 'sep'])
        ->name('rilt.vclaim.sep');
    Route::post('rilt/bpjs/vclaim/sep/detail', [VclaimRiltController::class, 'sepDetail'])
        ->name('rilt.vclaim.sep.detail');
    Route::post('rilt/bpjs/vclaim/sep/update-pulang', [VclaimRiltController::class, 'sepUpdatePulang'])
        ->name('rilt.vclaim.sep.update-pulang');
    Route::delete('rilt/bpjs/vclaim/sep', [VclaimRiltController::class, 'sepDelete'])
        ->name('rilt.vclaim.sep.delete');
    Route::get('rilt/bpjs/vclaim/pengaturan', [VclaimRiltController::class, 'pengaturan'])
        ->name('rilt.vclaim.pengaturan');
    Route::post('rilt/bpjs/vclaim/pengaturan', [VclaimRiltController::class, 'updatePengaturan'])
        ->name('rilt.vclaim.pengaturan.update');
    Route::post('rilt/bpjs/vclaim/pengaturan/test-koneksi', [VclaimRiltController::class, 'testKoneksi'])
        ->name('rilt.vclaim.pengaturan.test-koneksi');
});
