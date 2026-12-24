<?php

// Rute RILT: farmasi & apotek (13 modul)

use App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController;
use App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController;
use App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\PermissionMiddleware;

Route::middleware([PermissionMiddleware::class.':farmasi|apotek|rajal-farmasi|igd-farmasi|ranap-farmasi'])
    ->group(function () {
        Route::get('rilt/farmasi/penerimaan-resep', [FarmasiPelayananRiltController::class, 'penerimaanResep'])->name('rilt.farmasi.penerimaan-resep');
        Route::get('rilt/farmasi/penerimaan-resep/poll', [FarmasiPelayananRiltController::class, 'pollResepBaru'])->name('rilt.farmasi.penerimaan-resep.poll');
        Route::get('rilt/farmasi/penerimaan-resep/iterasi', [FarmasiPelayananRiltController::class, 'daftarIterasi'])->name('rilt.farmasi.penerimaan-resep.iterasi');
        Route::post('rilt/farmasi/penerimaan-resep/iterasi/{resep}', [FarmasiPelayananRiltController::class, 'prosesIterasi'])->whereNumber('resep')->name('rilt.farmasi.penerimaan-resep.iterasi.proses');
        Route::get('rilt/farmasi/penerimaan-resep/riwayat/{norm}', [FarmasiPelayananRiltController::class, 'riwayatResep'])->name('rilt.farmasi.penerimaan-resep.riwayat');
        Route::get('rilt/farmasi/penerimaan-resep/{resep}/detail', [FarmasiPelayananRiltController::class, 'detailResep'])->whereNumber('resep')->name('rilt.farmasi.penerimaan-resep.detail');
        Route::post('rilt/farmasi/penerimaan-resep/{resep}/proses', [FarmasiPelayananRiltController::class, 'prosesResep'])->whereNumber('resep')->name('rilt.farmasi.penerimaan-resep.proses');
        Route::post('rilt/farmasi/penerimaan-resep/{resep}/terima', [FarmasiPelayananRiltController::class, 'terimaResep'])->whereNumber('resep')->name('rilt.farmasi.penerimaan-resep.terima');
        Route::post('rilt/farmasi/penerimaan-resep/{resep}/serahkan', [FarmasiPelayananRiltController::class, 'serahkanResep'])->whereNumber('resep')->name('rilt.farmasi.penerimaan-resep.serahkan');
        Route::post('rilt/farmasi/penerimaan-resep/{resep}/panggil', [FarmasiPelayananRiltController::class, 'panggilResep'])->whereNumber('resep')->name('rilt.farmasi.penerimaan-resep.panggil');
        Route::post('rilt/farmasi/penerimaan-resep/{resep}/simpan-verifikasi', [FarmasiPelayananRiltController::class, 'simpanVerifikasi'])->whereNumber('resep')->name('rilt.farmasi.penerimaan-resep.simpan-verifikasi');
        Route::post('rilt/farmasi/penerimaan-resep/{resep}/sync-satusehat', [FarmasiPelayananRiltController::class, 'syncSatuSehatResep'])->whereNumber('resep')->name('rilt.farmasi.penerimaan-resep.sync-satusehat');
        Route::get('rilt/farmasi/penerimaan-resep/cari-kfa', [FarmasiPelayananRiltController::class, 'cariKfa'])->name('rilt.farmasi.penerimaan-resep.cari-kfa');
        Route::post('rilt/farmasi/penerimaan-resep/mapping-kfa', [FarmasiPelayananRiltController::class, 'simpanMappingKfa'])->name('rilt.farmasi.penerimaan-resep.mapping-kfa');
        Route::post('rilt/farmasi/penerimaan-resep/{resep}/telaah', [FarmasiPelayananRiltController::class, 'simpanTelaah'])->whereNumber('resep')->name('rilt.farmasi.penerimaan-resep.telaah');
        Route::post('rilt/farmasi/penerimaan-resep/kemoterapi/{kemoterapi}/aksi', [FarmasiPelayananRiltController::class, 'aksiKemoterapi'])->whereNumber('kemoterapi')->name('rilt.farmasi.penerimaan-resep.kemoterapi.aksi');
        Route::post('rilt/farmasi/penerimaan-resep/kemoterapi/{kemoterapi}/sync-satusehat', [FarmasiPelayananRiltController::class, 'syncKemoterapiSatuSehat'])->whereNumber('kemoterapi')->name('rilt.farmasi.penerimaan-resep.kemoterapi.sync-satusehat');
        Route::post('rilt/farmasi/penerimaan-resep/bmhp/{layanan}/telaah', [FarmasiPelayananRiltController::class, 'telaahBmhp'])->whereNumber('layanan')->name('rilt.farmasi.penerimaan-resep.bmhp.telaah');
        Route::get('rilt/farmasi/cari-obat', [FarmasiPelayananRiltController::class, 'cariObat'])->name('rilt.farmasi.cari-obat');
    });

Route::middleware([PermissionMiddleware::class.':farmasi|apotek'])
    ->group(function () {
        // Penjualan Obat (OTC / Resep Luar)
        Route::get('rilt/apotek/penjualan_obat', [FarmasiPelayananRiltController::class, 'penjualanObat'])->name('rilt.apotek.penjualan-obat');
        Route::post('rilt/apotek/penjualan_obat', [FarmasiPelayananRiltController::class, 'simpanPenjualanObat'])->name('rilt.apotek.penjualan-obat.save');
        Route::get('rilt/apotek/penjualan_obat/cari-pasien', [FarmasiPelayananRiltController::class, 'cariPasienOtc'])->name('rilt.apotek.penjualan-obat.cari-pasien');
        Route::get('rilt/apotek/penjualan_obat/{resep}/detail', [FarmasiPelayananRiltController::class, 'detailPenjualanObat'])->whereNumber('resep')->name('rilt.apotek.penjualan-obat.detail');
        Route::post('rilt/apotek/penjualan_obat/{resep}/status', [FarmasiPelayananRiltController::class, 'updateStatusPenjualan'])->whereNumber('resep')->name('rilt.apotek.penjualan-obat.status');
        Route::delete('rilt/apotek/penjualan_obat/{resep}', [FarmasiPelayananRiltController::class, 'hapusPenjualanObat'])->whereNumber('resep')->name('rilt.apotek.penjualan-obat.destroy');

        // Master & Inventaris Farmasi
        Route::prefix('rilt/farmasi')->name('rilt.farmasi.')->group(function () {
            Route::get('/satuan-kemasan', [FarmasiMasterRiltController::class, 'satuanKemasan'])->name('satuan-kemasan');
            Route::post('/satuan-kemasan', [FarmasiMasterRiltController::class, 'saveSatuanKemasan'])->name('satuan-kemasan.save');
            Route::delete('/satuan-kemasan/{satuan}', [FarmasiMasterRiltController::class, 'destroySatuanKemasan'])->whereNumber('satuan')->name('satuan-kemasan.destroy');
            Route::post('/satuan-kemasan/import', [FarmasiMasterRiltController::class, 'importSatuanKemasan'])->name('satuan-kemasan.import');
            Route::get('/satuan-kemasan/export', [FarmasiMasterRiltController::class, 'exportSatuanKemasan'])->name('satuan-kemasan.export');

            Route::get('/supplier-obat', [FarmasiMasterRiltController::class, 'supplierObat'])->name('supplier-obat');
            Route::post('/supplier-obat', [FarmasiMasterRiltController::class, 'saveSupplierObat'])->name('supplier-obat.save');
            Route::delete('/supplier-obat/{supplier}', [FarmasiMasterRiltController::class, 'destroySupplierObat'])->whereNumber('supplier')->name('supplier-obat.destroy');
            Route::post('/supplier-obat/import', [FarmasiMasterRiltController::class, 'importSupplierObat'])->name('supplier-obat.import');
            Route::get('/supplier-obat/export', [FarmasiMasterRiltController::class, 'exportSupplierObat'])->name('supplier-obat.export');

            Route::get('/obat', [FarmasiMasterRiltController::class, 'obat'])->name('obat');
            Route::post('/obat', [FarmasiMasterRiltController::class, 'saveObat'])->name('obat.save');
            Route::delete('/obat/{obat}', [FarmasiMasterRiltController::class, 'destroyObat'])->whereNumber('obat')->name('obat.destroy');
            Route::post('/obat/import', [FarmasiMasterRiltController::class, 'importObat'])->name('obat.import');
            Route::get('/obat/export', [FarmasiMasterRiltController::class, 'exportObat'])->name('obat.export');
            Route::get('/obat/lookup-kfa', [FarmasiMasterRiltController::class, 'lookupKfa'])->name('obat.lookup-kfa');

            Route::get('/stok-obat', [FarmasiMasterRiltController::class, 'stokObat'])->name('stok-obat');
            Route::post('/stok-obat', [FarmasiMasterRiltController::class, 'saveStokObat'])->name('stok-obat.save');

            Route::get('/pemesanan-obat', [FarmasiMasterRiltController::class, 'pemesananObat'])->name('pemesanan-obat');
            Route::post('/pemesanan-obat/{pemesanan}/terima', [FarmasiMasterRiltController::class, 'terimaPemesanan'])->whereNumber('pemesanan')->name('pemesanan-obat.terima');

            Route::get('/stok-opname', [FarmasiMasterRiltController::class, 'stokOpname'])->name('stok-opname');
            Route::post('/stok-opname', [FarmasiMasterRiltController::class, 'saveStokOpname'])->name('stok-opname.save');
            Route::post('/stok-opname/normalisasi', [FarmasiMasterRiltController::class, 'normalisasiStokMinus'])->name('stok-opname.normalisasi');

            Route::get('/mutasi-depo', [FarmasiMasterRiltController::class, 'mutasiDepo'])->name('mutasi-depo');
            Route::post('/mutasi-depo', [FarmasiMasterRiltController::class, 'requestMutasi'])->name('mutasi-depo.request');
            Route::post('/mutasi-depo/{mutasi}/approve', [FarmasiMasterRiltController::class, 'approveMutasi'])->whereNumber('mutasi')->name('mutasi-depo.approve');
            Route::post('/mutasi-depo/{mutasi}/tolak', [FarmasiMasterRiltController::class, 'tolakMutasi'])->whereNumber('mutasi')->name('mutasi-depo.tolak');

            // Monitoring ED & Stok Minimum/Buffer
            Route::get('/monitoring-stok', [FarmasiLaporanRiltController::class, 'monitoringStok'])->name('monitoring-stok');
            Route::post('/monitoring-stok/buat-po', [FarmasiLaporanRiltController::class, 'buatPoStokMin'])->name('monitoring-stok.buat-po');

            // Farmasi Klinis (Rekap Telaah/PIO & MESO)
            Route::get('/farmasi-klinis', [FarmasiPelayananRiltController::class, 'farmasiKlinis'])->name('farmasi-klinis');
            Route::post('/farmasi-klinis/meso', [FarmasiPelayananRiltController::class, 'simpanMeso'])->name('farmasi-klinis.meso.save');
            Route::delete('/farmasi-klinis/meso/{meso}', [FarmasiPelayananRiltController::class, 'hapusMeso'])->whereNumber('meso')->name('farmasi-klinis.meso.destroy');

            // Narkotika, Psikotropika, Prekursor & SIPNAP + SP Khusus
            Route::get('/narkotika-sipnap', [FarmasiLaporanRiltController::class, 'narkotikaSipnap'])->name('narkotika-sipnap');
            Route::post('/narkotika-sipnap/sp', [FarmasiLaporanRiltController::class, 'simpanSpKhusus'])->name('narkotika-sipnap.sp.save');
            Route::get('/narkotika-sipnap/sp/{pemesanan}/print', [FarmasiLaporanRiltController::class, 'printSpKhusus'])->whereNumber('pemesanan')->name('narkotika-sipnap.sp.print');

            // Laporan Farmasi
            Route::get('/laporan-pengeluaran-obat', [FarmasiLaporanRiltController::class, 'pengeluaranObat'])->name('laporan-pengeluaran-obat');
            Route::get('/laporan-pengeluaran-obat/export', [FarmasiLaporanRiltController::class, 'exportPengeluaranObat'])->name('laporan-pengeluaran-obat.export');

            Route::get('/riwayat-pengeluaran-obat', [FarmasiLaporanRiltController::class, 'riwayatPengeluaranObat'])->name('riwayat-pengeluaran-obat');
            Route::get('/riwayat-pengeluaran-obat/export', [FarmasiLaporanRiltController::class, 'exportRiwayatPengeluaranObat'])->name('riwayat-pengeluaran-obat.export');

            Route::get('/laporan-obat-pasien', [FarmasiLaporanRiltController::class, 'laporanObatPasien'])->name('laporan-obat-pasien');
            Route::get('/laporan-resep', [FarmasiLaporanRiltController::class, 'laporanResep'])->name('laporan-resep');
        });
    });
