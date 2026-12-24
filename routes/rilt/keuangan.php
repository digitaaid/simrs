<?php

// Rute RILT: keuangan, kasir, tindakan, jaminan

use App\Http\Controllers\Rilt\Keuangan\AkuntansiRiltController;
use App\Http\Controllers\Rilt\Keuangan\HutangSupplierController;
use App\Http\Controllers\Rilt\Keuangan\KasirRiltController;
use App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController;
use App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\PermissionMiddleware;

Route::middleware([PermissionMiddleware::class.':kasir|rajal-kasir|ranap-kasir|igd-kasir|keuangan'])
    ->prefix('rilt/pelayanan-kasir')
    ->name('rilt.pelayanan-kasir.')
    ->group(function () {
        Route::get('/', [KasirRiltController::class, 'index'])->name('index');
        Route::post('/open', [KasirRiltController::class, 'openShift'])->name('open');
        Route::post('/close', [KasirRiltController::class, 'closeShift'])->name('close');
        Route::get('/proses/{kodebooking}', [KasirRiltController::class, 'proses'])->name('proses');
        Route::post('/proses/{kodebooking}/verifikasi', [KasirRiltController::class, 'verifikasi'])->name('verifikasi');
    });

Route::middleware([PermissionMiddleware::class.':keuangan|keuangan-dashboard|keuangan-transaksi|keuangan-jurnal|keuangan-coa|keuangan-void|keuangan-payroll|keuangan-payroll-approve|keuangan-laporan'])
    ->prefix('rilt/keuangan')
    ->name('rilt.keuangan.')
    ->group(function () {
        Route::get('/dashboard', [KeuanganRiltController::class, 'dashboard'])
            ->middleware(PermissionMiddleware::class.':keuangan|keuangan-dashboard')
            ->name('dashboard');

        Route::middleware(PermissionMiddleware::class.':keuangan|keuangan-transaksi')->group(function () {
            Route::get('/transaksi-kasir', [KeuanganRiltController::class, 'transaksiKasir'])->name('transaksi-kasir');
            Route::post('/transaksi-kasir/bayar', [KeuanganRiltController::class, 'simpanPembayaran'])->name('transaksi-kasir.bayar');
            Route::post('/transaksi-kasir/{pembayaran}/pelunasan', [KeuanganRiltController::class, 'simpanPelunasan'])->whereNumber('pembayaran')->name('transaksi-kasir.pelunasan');
        });

        Route::post('/transaksi-kasir/{pembayaran}/batal', [KeuanganRiltController::class, 'batalPembayaran'])
            ->middleware(PermissionMiddleware::class.':keuangan|keuangan-void')
            ->whereNumber('pembayaran')
            ->name('transaksi-kasir.batal');

        Route::middleware(PermissionMiddleware::class.':keuangan|keuangan-jurnal|keuangan-coa')->group(function () {
            Route::get('/manajemen', [KeuanganRiltController::class, 'manajemen'])->name('manajemen');
        });
        Route::post('/manajemen/tx', [KeuanganRiltController::class, 'simpanTx'])
            ->middleware(PermissionMiddleware::class.':keuangan|keuangan-jurnal')
            ->name('manajemen.tx');
        Route::post('/manajemen/tx/{tx}/batal', [KeuanganRiltController::class, 'batalTx'])
            ->middleware(PermissionMiddleware::class.':keuangan|keuangan-void')
            ->whereNumber('tx')
            ->name('manajemen.tx.batal');
        Route::post('/manajemen/coa', [KeuanganRiltController::class, 'simpanCoa'])
            ->middleware(PermissionMiddleware::class.':keuangan|keuangan-coa')
            ->name('manajemen.coa');

        Route::middleware(PermissionMiddleware::class.':keuangan|keuangan-payroll|keuangan-payroll-approve')->group(function () {
            Route::get('/kepegawaian', [KeuanganRiltController::class, 'payroll'])->name('kepegawaian');
        });
        Route::middleware(PermissionMiddleware::class.':keuangan|keuangan-payroll')->group(function () {
            Route::post('/kepegawaian/generate', [KeuanganRiltController::class, 'generatePayroll'])->name('kepegawaian.generate');
            Route::post('/kepegawaian/slip', [KeuanganRiltController::class, 'simpanSlip'])->name('kepegawaian.slip');
            Route::delete('/kepegawaian/{payroll}', [KeuanganRiltController::class, 'hapusSlip'])->whereNumber('payroll')->name('kepegawaian.destroy');
        });
        Route::middleware(PermissionMiddleware::class.':keuangan|keuangan-payroll-approve')->group(function () {
            Route::post('/kepegawaian/{payroll}/setujui', [KeuanganRiltController::class, 'setujuiSlip'])->whereNumber('payroll')->name('kepegawaian.setujui');
            Route::post('/kepegawaian/{payroll}/bayar', [KeuanganRiltController::class, 'bayarSlip'])->whereNumber('payroll')->name('kepegawaian.bayar');
        });

        Route::get('/laporan', [KeuanganRiltController::class, 'laporan'])
            ->middleware(PermissionMiddleware::class.':keuangan|keuangan-laporan')
            ->name('laporan');

        Route::get('/akuntansi', [AkuntansiRiltController::class, 'index'])
            ->middleware(PermissionMiddleware::class.':keuangan|keuangan-jurnal|keuangan-laporan')
            ->name('akuntansi');
        Route::post('/akuntansi/jurnal/{jurnal}/reverse', [AkuntansiRiltController::class, 'reverseJurnal'])
            ->middleware(PermissionMiddleware::class.':keuangan|keuangan-void')
            ->whereNumber('jurnal')
            ->name('akuntansi.reverse');
        Route::post('/akuntansi/tutup-buku', [AkuntansiRiltController::class, 'closePeriode'])
            ->middleware(PermissionMiddleware::class.':keuangan|keuangan-void')
            ->name('akuntansi.tutup-buku');

        Route::middleware(PermissionMiddleware::class.':keuangan|keuangan-jurnal')->group(function () {
            Route::get('/hutang-supplier', [HutangSupplierController::class, 'index'])->name('hutang-supplier');
            Route::post('/hutang-supplier', [HutangSupplierController::class, 'store'])->name('hutang-supplier.store');
            Route::post('/hutang-supplier/{hutang}/bayar', [HutangSupplierController::class, 'bayar'])->whereNumber('hutang')->name('hutang-supplier.bayar');
        });
        Route::post('/hutang-supplier/{hutang}/batal', [HutangSupplierController::class, 'batal'])
            ->middleware(PermissionMiddleware::class.':keuangan|keuangan-void')
            ->whereNumber('hutang')
            ->name('hutang-supplier.batal');
    });

Route::middleware(['can:data-tindakan'])->prefix('rilt/tindakan')->name('rilt.tindakan.')->group(function () {
    Route::get('/', [MasterKeuanganRiltController::class, 'tindakan'])->name('index');
    Route::post('/', [MasterKeuanganRiltController::class, 'saveTindakan'])->name('save');
    Route::post('/import', [MasterKeuanganRiltController::class, 'importTindakan'])->name('import');
    Route::get('/export', [MasterKeuanganRiltController::class, 'exportTindakan'])->name('export');
    Route::delete('/{tindakan}', [MasterKeuanganRiltController::class, 'destroyTindakan'])->whereNumber('tindakan')->name('destroy');
});

Route::middleware(['can:data-jaminan'])->prefix('rilt/jaminan')->name('rilt.jaminan.')->group(function () {
    Route::get('/', [MasterKeuanganRiltController::class, 'jaminan'])->name('index');
    Route::post('/', [MasterKeuanganRiltController::class, 'saveJaminan'])->name('save');
    Route::post('/import', [MasterKeuanganRiltController::class, 'importJaminan'])->name('import');
    Route::get('/export', [MasterKeuanganRiltController::class, 'exportJaminan'])->name('export');
    Route::delete('/{jaminan}', [MasterKeuanganRiltController::class, 'destroyJaminan'])->whereNumber('jaminan')->name('destroy');
});
