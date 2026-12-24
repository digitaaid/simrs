<?php

// Rute RILT: absensi (Proses, Lokasi Saya, Lokasi Absensi, Shift Absensi, Shift Pegawai, Laporan Absensi, Lembur, Cuti)

use App\Http\Controllers\Rilt\Absensi\AbsensiController;
use App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController;
use Illuminate\Support\Facades\Route;

Route::middleware(['can:data-absensi'])->group(function () {
    Route::get('absensi-proses', [AbsensiController::class, 'proses'])->name('rilt.absensi.proses');
    Route::post('absensi-proses/{shiftPegawai}/masuk', [AbsensiController::class, 'absenMasuk'])->whereNumber('shiftPegawai')->name('rilt.absensi.proses.masuk');
    Route::post('absensi-proses/{shiftPegawai}/pulang', [AbsensiController::class, 'absenPulang'])->whereNumber('shiftPegawai')->name('rilt.absensi.proses.pulang');

    Route::get('lokasi-saya', [AbsensiController::class, 'lokasiSaya'])->name('rilt.lokasi.saya');

    Route::get('lokasi-absensi', [AbsensiController::class, 'lokasiAbsensi'])->name('rilt.lokasi.absensi');
    Route::post('lokasi-absensi', [AbsensiController::class, 'saveLokasiAbsensi'])->name('rilt.lokasi.absensi.save');

    Route::get('shift-absensi', [AbsensiController::class, 'shiftAbsensi'])->name('rilt.shift.absensi');
    Route::post('shift-absensi', [AbsensiController::class, 'saveShiftAbsensi'])->name('rilt.shift.absensi.save');
    Route::delete('shift-absensi/{shift}', [AbsensiController::class, 'destroyShiftAbsensi'])->whereNumber('shift')->name('rilt.shift.absensi.destroy');
    Route::post('shift-absensi/import', [AbsensiController::class, 'importShiftAbsensi'])->name('rilt.shift.absensi.import');
    Route::get('shift-absensi/export', [AbsensiController::class, 'exportShiftAbsensi'])->name('rilt.shift.absensi.export');

    Route::get('shift-pegawai', [AbsensiController::class, 'shiftPegawai'])->name('rilt.shift.pegawai');
    Route::post('shift-pegawai', [AbsensiController::class, 'saveShiftPegawai'])->name('rilt.shift.pegawai.save');

    Route::get('shift-pegawai-edit', [AbsensiController::class, 'shiftPegawaiEdit'])->name('rilt.shift.pegawai.edit');
    Route::post('shift-pegawai-edit/bulk', [AbsensiController::class, 'saveShiftPegawaiBulk'])->name('rilt.shift.pegawai.bulk');
    Route::post('shift-pegawai-edit/{shiftPegawai}/reset-masuk', [AbsensiController::class, 'resetMasuk'])->whereNumber('shiftPegawai')->name('rilt.shift.pegawai.reset-masuk');
    Route::post('shift-pegawai-edit/{shiftPegawai}/reset-pulang', [AbsensiController::class, 'resetPulang'])->whereNumber('shiftPegawai')->name('rilt.shift.pegawai.reset-pulang');
    Route::delete('shift-pegawai-edit/{shiftPegawai}', [AbsensiController::class, 'destroyShiftPegawai'])->whereNumber('shiftPegawai')->name('rilt.shift.pegawai.destroy');

    Route::get('laporan-absensi', [AbsensiController::class, 'laporan'])->name('rilt.laporan.absensi');

    Route::get('lembur-pegawai', [AbsensiExtraRiltController::class, 'lemburPegawai'])->name('rilt.lembur.pegawai');
    Route::post('lembur-pegawai/{lembur}/approve', [AbsensiExtraRiltController::class, 'approveLembur'])->whereNumber('lembur')->name('rilt.lembur.approve');
    Route::post('lembur-pegawai/{lembur}/reject', [AbsensiExtraRiltController::class, 'rejectLembur'])->whereNumber('lembur')->name('rilt.lembur.reject');

    Route::get('cuti-pegawai', [AbsensiExtraRiltController::class, 'cutiPegawai'])->name('rilt.cuti.pegawai');
    Route::post('cuti-pegawai/{cuti}/approve', [AbsensiExtraRiltController::class, 'approveCuti'])->whereNumber('cuti')->name('rilt.cuti.approve');
    Route::post('cuti-pegawai/{cuti}/reject', [AbsensiExtraRiltController::class, 'rejectCuti'])->whereNumber('cuti')->name('rilt.cuti.reject');

    Route::redirect('lokasi-pegawai', '/lembur-pegawai');
    Route::redirect('rilt/lokasi-pegawai', '/lembur-pegawai');
});

Route::get('lembur-index', [AbsensiExtraRiltController::class, 'lembur'])->name('rilt.lembur.index');
Route::post('lembur-index', [AbsensiExtraRiltController::class, 'storeLembur'])->name('rilt.lembur.store');
Route::delete('lembur-index/{lembur}', [AbsensiExtraRiltController::class, 'destroyLembur'])->whereNumber('lembur')->name('rilt.lembur.destroy');

Route::get('cuti-index', [AbsensiExtraRiltController::class, 'cuti'])->name('rilt.cuti.index');
Route::post('cuti-index', [AbsensiExtraRiltController::class, 'storeCuti'])->name('rilt.cuti.store');
Route::delete('cuti-index/{cuti}', [AbsensiExtraRiltController::class, 'destroyCuti'])->whereNumber('cuti')->name('rilt.cuti.destroy');

Route::redirect('lokasi-index', '/cuti-index');
Route::redirect('rilt/lokasi-index', '/cuti-index');
