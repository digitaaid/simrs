<?php

// Rute RILT: vclaim BPJS (mode RILT tanpa prefix /rilt/)

use App\Http\Controllers\Rilt\Bpjs\VclaimRiltController;
use Illuminate\Support\Facades\Route;

Route::middleware(['can:bpjs-vclaim'])->group(function () {
    Route::get('lpk', [VclaimRiltController::class, 'lpk'])
        ->name('vclaim.lpk');
    Route::post('lpk/insert', [VclaimRiltController::class, 'lpkInsert'])
        ->name('vclaim.lpk.insert');
    Route::post('lpk/update', [VclaimRiltController::class, 'lpkUpdate'])
        ->name('vclaim.lpk.update');
    Route::delete('lpk', [VclaimRiltController::class, 'lpkDelete'])
        ->name('vclaim.lpk.delete');
    Route::get('bpjs/vclaim/monitoring-data-kunjungan', [VclaimRiltController::class, 'monitoringDataKunjungan'])
        ->name('vclaim.monitoring.datakunjungan');
    Route::get('bpjs/vclaim/monitoring-data-klaim', [VclaimRiltController::class, 'monitoringDataKlaim'])
        ->name('vclaim.monitoring.dataklaim');
    Route::get('bpjs/vclaim/monitoring-pelayanan-peserta', [VclaimRiltController::class, 'monitoringPelayananPeserta'])
        ->name('vclaim.monitoring.pelayananpeserta');
    Route::get('bpjs/vclaim/monitoring-klaim-jasa-raharja', [VclaimRiltController::class, 'monitoringKlaimJasaRaharja'])
        ->name('vclaim.monitoring.klaimjasaraharja');
    Route::get('bpjs/vclaim/peserta-bpjs', [VclaimRiltController::class, 'pesertaBpjs'])
        ->name('vclaim.peserta.bpjs');
    Route::get('vclaim/prb', [VclaimRiltController::class, 'prb'])
        ->name('vclaim.prb');
    Route::post('vclaim/prb/action', [VclaimRiltController::class, 'prbAction'])
        ->name('vclaim.prb.action');
    Route::get('bpjs/vclaim/referensi', [VclaimRiltController::class, 'referensi'])
        ->name('vclaim.referensi');
    Route::post('bpjs/vclaim/referensi/search', [VclaimRiltController::class, 'referensiSearch'])
        ->name('vclaim.referensi.search');
    Route::get('bpjs/vclaim/surat-kontrol', [VclaimRiltController::class, 'suratKontrol'])
        ->name('vclaim.suratkontrol');
    Route::post('bpjs/vclaim/surat-kontrol/detail', [VclaimRiltController::class, 'suratKontrolDetail'])
        ->name('vclaim.suratkontrol.detail');
    Route::post('bpjs/vclaim/surat-kontrol/cari-sep', [VclaimRiltController::class, 'suratKontrolCariSep'])
        ->name('vclaim.suratkontrol.cari-sep');
    Route::post('bpjs/vclaim/surat-kontrol/by-noka', [VclaimRiltController::class, 'suratKontrolByNoka'])
        ->name('vclaim.suratkontrol.by-noka');
    Route::post('bpjs/vclaim/surat-kontrol/poli', [VclaimRiltController::class, 'suratKontrolPoli'])
        ->name('vclaim.suratkontrol.poli');
    Route::post('bpjs/vclaim/surat-kontrol/dokter', [VclaimRiltController::class, 'suratKontrolDokter'])
        ->name('vclaim.suratkontrol.dokter');
    Route::post('bpjs/vclaim/surat-kontrol/insert', [VclaimRiltController::class, 'suratKontrolInsert'])
        ->name('vclaim.suratkontrol.insert');
    Route::post('bpjs/vclaim/surat-kontrol/update', [VclaimRiltController::class, 'suratKontrolUpdate'])
        ->name('vclaim.suratkontrol.update');
    Route::post('bpjs/vclaim/surat-kontrol/spri/insert', [VclaimRiltController::class, 'spriInsert'])
        ->name('vclaim.suratkontrol.spri.insert');
    Route::post('bpjs/vclaim/surat-kontrol/spri/update', [VclaimRiltController::class, 'spriUpdate'])
        ->name('vclaim.suratkontrol.spri.update');
    Route::delete('bpjs/vclaim/surat-kontrol', [VclaimRiltController::class, 'suratKontrolDelete'])
        ->name('vclaim.suratkontrol.delete');
    Route::get('bpjs/vclaim/rujukan', [VclaimRiltController::class, 'rujukan'])
        ->name('vclaim.rujukan');
    Route::post('bpjs/vclaim/rujukan/insert', [VclaimRiltController::class, 'rujukanInsert'])
        ->name('vclaim.rujukan.insert');
    Route::post('bpjs/vclaim/rujukan/update', [VclaimRiltController::class, 'rujukanUpdate'])
        ->name('vclaim.rujukan.update');
    Route::delete('bpjs/vclaim/rujukan', [VclaimRiltController::class, 'rujukanDelete'])
        ->name('vclaim.rujukan.delete');
    Route::post('bpjs/vclaim/rujukan/keluar/detail', [VclaimRiltController::class, 'rujukanKeluarDetail'])
        ->name('vclaim.rujukan.keluar.detail');
    Route::get('bpjs/vclaim/rujukan/keluar/{noRujukan}/print', [VclaimRiltController::class, 'rujukanKeluarPrint'])
        ->name('vclaim.rujukan.keluar.print');
    Route::post('bpjs/vclaim/rujukan/jumlah-sep', [VclaimRiltController::class, 'rujukanJumlahSep'])
        ->name('vclaim.rujukan.jumlah-sep');
    Route::post('bpjs/vclaim/rujukan/khusus/list', [VclaimRiltController::class, 'rujukanKhususList'])
        ->name('vclaim.rujukan.khusus.list');
    Route::post('bpjs/vclaim/rujukan/khusus/insert', [VclaimRiltController::class, 'rujukanKhususInsert'])
        ->name('vclaim.rujukan.khusus.insert');
    Route::delete('bpjs/vclaim/rujukan/khusus', [VclaimRiltController::class, 'rujukanKhususDelete'])
        ->name('vclaim.rujukan.khusus.delete');
    Route::post('bpjs/vclaim/rujukan/spesialistik', [VclaimRiltController::class, 'rujukanListSpesialistik'])
        ->name('vclaim.rujukan.spesialistik');
    Route::post('bpjs/vclaim/rujukan/sarana', [VclaimRiltController::class, 'rujukanListSarana'])
        ->name('vclaim.rujukan.sarana');
    Route::get('bpjs/vclaim/sep', [VclaimRiltController::class, 'sep'])
        ->name('vclaim.sep');
    Route::post('bpjs/vclaim/sep/detail', [VclaimRiltController::class, 'sepDetail'])
        ->name('vclaim.sep.detail');
    Route::post('bpjs/vclaim/sep/last-by-rujukan', [VclaimRiltController::class, 'sepLastByRujukan'])
        ->name('vclaim.sep.last-by-rujukan');
    Route::post('bpjs/vclaim/sep/insert', [VclaimRiltController::class, 'sepInsert'])
        ->name('vclaim.sep.insert');
    Route::post('bpjs/vclaim/sep/update', [VclaimRiltController::class, 'sepUpdate'])
        ->name('vclaim.sep.update');
    Route::post('bpjs/vclaim/sep/update-pulang', [VclaimRiltController::class, 'sepUpdatePulang'])
        ->name('vclaim.sep.update-pulang');
    Route::post('bpjs/vclaim/sep/update-pulang/list', [VclaimRiltController::class, 'sepListUpdatePulang'])
        ->name('vclaim.sep.update-pulang.list');
    Route::delete('bpjs/vclaim/sep', [VclaimRiltController::class, 'sepDelete'])
        ->name('vclaim.sep.delete');
    Route::post('bpjs/vclaim/sep/internal', [VclaimRiltController::class, 'sepInternal'])
        ->name('vclaim.sep.internal');
    Route::delete('bpjs/vclaim/sep/internal', [VclaimRiltController::class, 'sepInternalDelete'])
        ->name('vclaim.sep.internal.delete');
    Route::post('bpjs/vclaim/sep/inacbg', [VclaimRiltController::class, 'sepInacbg'])
        ->name('vclaim.sep.inacbg');
    Route::post('bpjs/vclaim/sep/suplesi-jr', [VclaimRiltController::class, 'sepSuplesiJr'])
        ->name('vclaim.sep.suplesi-jr');
    Route::post('bpjs/vclaim/sep/kll-induk', [VclaimRiltController::class, 'sepKllInduk'])
        ->name('vclaim.sep.kll-induk');
    Route::post('bpjs/vclaim/sep/persetujuan/list', [VclaimRiltController::class, 'sepListPersetujuan'])
        ->name('vclaim.sep.persetujuan.list');
    Route::post('bpjs/vclaim/sep/persetujuan/pengajuan', [VclaimRiltController::class, 'sepPengajuan'])
        ->name('vclaim.sep.persetujuan.pengajuan');
    Route::post('bpjs/vclaim/sep/persetujuan/approval', [VclaimRiltController::class, 'sepApproval'])
        ->name('vclaim.sep.persetujuan.approval');
    Route::post('bpjs/vclaim/sep/fingerprint/status', [VclaimRiltController::class, 'sepFingerprintStatus'])
        ->name('vclaim.sep.fingerprint.status');
    Route::post('bpjs/vclaim/sep/fingerprint/list', [VclaimRiltController::class, 'sepFingerprintList'])
        ->name('vclaim.sep.fingerprint.list');
    Route::post('bpjs/vclaim/sep/fingerprint/random-question', [VclaimRiltController::class, 'sepRandomQuestion'])
        ->name('vclaim.sep.fingerprint.random-question');
    Route::post('bpjs/vclaim/sep/fingerprint/random-answer', [VclaimRiltController::class, 'sepRandomAnswer'])
        ->name('vclaim.sep.fingerprint.random-answer');
    Route::get('bpjs/vclaim/pengaturan', [VclaimRiltController::class, 'pengaturan'])
        ->name('pengaturan.vclaim.index');
    Route::post('bpjs/vclaim/pengaturan', [VclaimRiltController::class, 'updatePengaturan'])
        ->name('pengaturan.vclaim.update');
    Route::post('bpjs/vclaim/pengaturan/test-koneksi', [VclaimRiltController::class, 'testKoneksi'])
        ->name('pengaturan.vclaim.test-koneksi');

    Route::redirect('rilt/lpk', '/lpk');
    Route::redirect('rilt/vclaim/prb', '/vclaim/prb');
    Route::redirect('rilt/bpjs/vclaim/monitoring-data-kunjungan', '/bpjs/vclaim/monitoring-data-kunjungan');
    Route::redirect('rilt/bpjs/vclaim/monitoring-data-klaim', '/bpjs/vclaim/monitoring-data-klaim');
    Route::redirect('rilt/bpjs/vclaim/monitoring-pelayanan-peserta', '/bpjs/vclaim/monitoring-pelayanan-peserta');
    Route::redirect('rilt/bpjs/vclaim/monitoring-klaim-jasa-raharja', '/bpjs/vclaim/monitoring-klaim-jasa-raharja');
    Route::redirect('rilt/bpjs/vclaim/peserta-bpjs', '/bpjs/vclaim/peserta-bpjs');
    Route::redirect('rilt/bpjs/vclaim/referensi', '/bpjs/vclaim/referensi');
    Route::redirect('rilt/bpjs/vclaim/surat-kontrol', '/bpjs/vclaim/surat-kontrol');
    Route::redirect('rilt/bpjs/vclaim/rujukan', '/bpjs/vclaim/rujukan');
    Route::redirect('rilt/bpjs/vclaim/sep', '/bpjs/vclaim/sep');
    Route::redirect('rilt/bpjs/vclaim/pengaturan', '/bpjs/vclaim/pengaturan');
});
