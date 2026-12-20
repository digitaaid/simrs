<?php

// Rute RILT: pengaturan-log (di-require dari routes/web.php di dalam group auth+verified)

use App\Http\Controllers\Rilt\Admin\LogAktifitasController;
use App\Http\Controllers\Rilt\Admin\LogViewerController;
use App\Http\Controllers\Rilt\Admin\PengaturanAplikasiController;
use Illuminate\Support\Facades\Route;

Route::get('rilt/pengaturan-aplikasi', [PengaturanAplikasiController::class, 'index'])->name('rilt.pengaturan-aplikasi.index');
Route::post('rilt/pengaturan-aplikasi', [PengaturanAplikasiController::class, 'update'])->name('rilt.pengaturan-aplikasi.update');
Route::post('rilt/pengaturan-aplikasi/settings', [PengaturanAplikasiController::class, 'updateSettings'])->name('rilt.pengaturan-aplikasi.settings.update');
Route::post('rilt/pengaturan-aplikasi/import', [PengaturanAplikasiController::class, 'import'])->name('rilt.pengaturan-aplikasi.import');
Route::get('rilt/pengaturan-aplikasi/export', [PengaturanAplikasiController::class, 'export'])->name('rilt.pengaturan-aplikasi.export');

Route::get('rilt/log-aktifitas', [LogAktifitasController::class, 'index'])->name('rilt.log-aktifitas.index');

Route::get('rilt/log-viewer', [LogViewerController::class, 'index'])->name('rilt.log-viewer.index');
Route::get('rilt/log-viewer/download', [LogViewerController::class, 'download'])->name('rilt.log-viewer.download');
