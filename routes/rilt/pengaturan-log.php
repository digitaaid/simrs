<?php

// Rute RILT: pengaturan-log (di-require dari routes/web.php di dalam group auth+verified)

use App\Http\Controllers\Rilt\Admin\IpAllowlistController;
use App\Http\Controllers\Rilt\Admin\LogAktifitasController;
use App\Http\Controllers\Rilt\Admin\LogViewerController;
use App\Http\Controllers\Rilt\Admin\PengaturanAplikasiController;
use App\Http\Controllers\Rilt\Admin\SbomController;
use Illuminate\Support\Facades\Route;

Route::get('pengaturan-aplikasi', [PengaturanAplikasiController::class, 'index'])->name('rilt.pengaturan-aplikasi.index');
Route::post('pengaturan-aplikasi', [PengaturanAplikasiController::class, 'update'])->name('rilt.pengaturan-aplikasi.update');
Route::post('pengaturan-aplikasi/settings', [PengaturanAplikasiController::class, 'updateSettings'])->name('rilt.pengaturan-aplikasi.settings.update');
Route::post('pengaturan-aplikasi/import', [PengaturanAplikasiController::class, 'import'])->name('rilt.pengaturan-aplikasi.import');
Route::get('pengaturan-aplikasi/export', [PengaturanAplikasiController::class, 'export'])->name('rilt.pengaturan-aplikasi.export');

Route::get('ip-allowlist', [IpAllowlistController::class, 'index'])->name('rilt.ip-allowlist.index');

Route::get('sbom', [SbomController::class, 'index'])->name('rilt.sbom.index');

Route::get('log-aktifitas', [LogAktifitasController::class, 'index'])->name('rilt.log-aktifitas.index');
Route::get('log-aktifitas/export', [LogAktifitasController::class, 'export'])->name('rilt.log-aktifitas.export');

Route::get('log-viewer', [LogViewerController::class, 'index'])->name('rilt.log-viewer.index');
Route::get('log-viewer/download', [LogViewerController::class, 'download'])->name('rilt.log-viewer.download');

Route::redirect('rilt/pengaturan-aplikasi', '/pengaturan-aplikasi');
Route::redirect('rilt/ip-allowlist', '/ip-allowlist');
Route::redirect('rilt/sbom', '/sbom');
Route::redirect('rilt/log-aktifitas', '/log-aktifitas');
Route::redirect('rilt/log-viewer', '/log-viewer');
