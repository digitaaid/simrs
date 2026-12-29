<?php

// Rute RILT: Pelayanan Penunjang (Laboratorium, Radiologi, Penunjang Lainnya, Upload Berkas, Kemoterapi)

use App\Http\Controllers\Rilt\Penunjang\BankDarahRiltController;
use App\Http\Controllers\Rilt\Penunjang\FileUploadPasienRiltController;
use App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController;
use App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\PermissionMiddleware;

$penunjangPermissions = PermissionMiddleware::class.':laboratorium|radiologi|rekam-medis|rajal-keperawatan|rajal-pemeriksaan|igd-keperawatan|igd-pemeriksaan|ranap-keperawatan|ranap-pemeriksaan|kemoterapi';
$uploadBerkasPermissions = PermissionMiddleware::class.':laboratorium|radiologi|rekam-medis|rajal-pendaftaran|igd-pendaftaran|ranap-pendaftaran|rajal-keperawatan|rajal-pemeriksaan|igd-keperawatan|igd-pemeriksaan|ranap-keperawatan|ranap-pemeriksaan|kemoterapi';

// Shared API pencarian pasien untuk Hasil Penunjang
Route::middleware([$penunjangPermissions])
    ->get('rilt/penunjang/api/pasien', [HasilPenunjangRiltController::class, 'cariPasien'])
    ->name('rilt.penunjang.api.pasien');

$registerHasilRoutes = static function (string $type): void {
    Route::get('/', [HasilPenunjangRiltController::class, 'index'])->name('index')->defaults('type', $type);
    Route::post('/', [HasilPenunjangRiltController::class, 'store'])->name('store')->defaults('type', $type);
    Route::get('/export', [HasilPenunjangRiltController::class, 'export'])->name('export')->defaults('type', $type);
    Route::post('/import', [HasilPenunjangRiltController::class, 'import'])->name('import')->defaults('type', $type);
    Route::post('/{id}', [HasilPenunjangRiltController::class, 'update'])->whereNumber('id')->name('update')->defaults('type', $type);
    Route::delete('/{id}', [HasilPenunjangRiltController::class, 'destroy'])->whereNumber('id')->name('destroy')->defaults('type', $type);
};

// Laboratorium
Route::middleware(['can:laboratorium'])
    ->prefix('rilt/laboratorium')
    ->name('rilt.laboratorium.')
    ->group(fn () => $registerHasilRoutes('laboratorium'));

// Radiologi
Route::middleware(['can:radiologi'])
    ->prefix('rilt/radiologi')
    ->name('rilt.radiologi.')
    ->group(fn () => $registerHasilRoutes('radiologi'));

// Penunjang Lainnya
Route::middleware([$penunjangPermissions])
    ->prefix('rilt/penunjang-lainnya')
    ->name('rilt.penunjang-lainnya.')
    ->group(fn () => $registerHasilRoutes('penunjang-lainnya'));

// Upload Berkas Pasien
Route::middleware([$uploadBerkasPermissions])
    ->prefix('rilt/upload-berkas')
    ->name('rilt.upload-berkas.')
    ->group(function () {
        Route::get('/', [FileUploadPasienRiltController::class, 'index'])->name('index');
        Route::post('/', [FileUploadPasienRiltController::class, 'store'])->name('store');
        Route::get('/api/kunjungan', [FileUploadPasienRiltController::class, 'cariKunjungan'])->name('api.kunjungan');
        Route::post('/{id}', [FileUploadPasienRiltController::class, 'update'])->whereNumber('id')->name('update');
        Route::delete('/{id}', [FileUploadPasienRiltController::class, 'destroy'])->whereNumber('id')->name('destroy');
    });

// Kemoterapi
Route::middleware(['can:kemoterapi'])
    ->prefix('rilt/kemoterapi')
    ->name('rilt.kemoterapi.')
    ->group(function () {
        Route::get('/', [KemoterapiRiltController::class, 'index'])->name('index');
        Route::post('/', [KemoterapiRiltController::class, 'store'])->name('store');
        Route::post('/{id}', [KemoterapiRiltController::class, 'update'])->whereNumber('id')->name('update');
        Route::patch('/{id}/status', [KemoterapiRiltController::class, 'updateStatus'])->whereNumber('id')->name('status');
        Route::post('/{id}/serahkan-obat', [KemoterapiRiltController::class, 'serahkanObat'])->whereNumber('id')->name('serahkan-obat');
        Route::post('/{id}/sync-satusehat', [KemoterapiRiltController::class, 'syncSatuSehat'])->whereNumber('id')->name('sync-satusehat');
        Route::delete('/{id}', [KemoterapiRiltController::class, 'destroy'])->whereNumber('id')->name('destroy');

        Route::get('/api/kunjungan', [KemoterapiRiltController::class, 'cariKunjungan'])->name('api.kunjungan');
        Route::get('/api/pasien', [KemoterapiRiltController::class, 'cariPasien'])->name('api.pasien');
        Route::get('/api/icd10', [KemoterapiRiltController::class, 'cariIcd10'])->name('api.icd10');
        Route::get('/api/obat', [KemoterapiRiltController::class, 'cariObat'])->name('api.obat');
    });

// Bank Darah
Route::middleware(['can:bank-darah'])
    ->get('rilt/bank-darah', [BankDarahRiltController::class, 'index'])
    ->name('rilt.bank-darah.index');
