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
        Route::post('rilt/farmasi/penerimaan-resep/{resep}/proses', [FarmasiPelayananRiltController::class, 'prosesResep'])->whereNumber('resep')->name('rilt.farmasi.penerimaan-resep.proses');
        Route::get('rilt/farmasi/cari-obat', [FarmasiPelayananRiltController::class, 'cariObat'])->name('rilt.farmasi.cari-obat');
    });

Route::middleware([PermissionMiddleware::class.':farmasi|apotek'])
    ->group(function () {
        // Penjualan Obat (OTC)
        Route::get('rilt/apotek/penjualan_obat', [FarmasiPelayananRiltController::class, 'penjualanObat'])->name('rilt.apotek.penjualan-obat');
        Route::post('rilt/apotek/penjualan_obat', [FarmasiPelayananRiltController::class, 'simpanPenjualanObat'])->name('rilt.apotek.penjualan-obat.save');
        Route::post('rilt/apotek/penjualan_obat/{resep}/status', [FarmasiPelayananRiltController::class, 'updateStatusPenjualan'])->whereNumber('resep')->name('rilt.apotek.penjualan-obat.status');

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

            // Laporan Farmasi
            Route::get('/laporan-pengeluaran-obat', [FarmasiLaporanRiltController::class, 'pengeluaranObat'])->name('laporan-pengeluaran-obat');
            Route::get('/laporan-pengeluaran-obat/export', [FarmasiLaporanRiltController::class, 'exportPengeluaranObat'])->name('laporan-pengeluaran-obat.export');

            Route::get('/riwayat-pengeluaran-obat', [FarmasiLaporanRiltController::class, 'riwayatPengeluaranObat'])->name('riwayat-pengeluaran-obat');
            Route::get('/riwayat-pengeluaran-obat/export', [FarmasiLaporanRiltController::class, 'exportRiwayatPengeluaranObat'])->name('riwayat-pengeluaran-obat.export');

            Route::get('/laporan-obat-pasien', [FarmasiLaporanRiltController::class, 'laporanObatPasien'])->name('laporan-obat-pasien');
            Route::get('/laporan-resep', [FarmasiLaporanRiltController::class, 'laporanResep'])->name('laporan-resep');
        });
    });
