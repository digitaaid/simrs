<?php

// Rute RILT: absensi (6 modul aktif: Proses, Lokasi Saya, Lokasi Absensi, Shift Absensi, Shift Pegawai, Laporan Absensi)

use App\Http\Controllers\Rilt\Absensi\AbsensiController;
use App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController;
use Illuminate\Support\Facades\Route;

Route::middleware(['can:data-absensi'])->group(function () {
    Route::get('rilt/absensi-proses', [AbsensiController::class, 'proses'])->name('rilt.absensi.proses');
    Route::post('rilt/absensi-proses/{shiftPegawai}/masuk', [AbsensiController::class, 'absenMasuk'])->whereNumber('shiftPegawai')->name('rilt.absensi.proses.masuk');
    Route::post('rilt/absensi-proses/{shiftPegawai}/pulang', [AbsensiController::class, 'absenPulang'])->whereNumber('shiftPegawai')->name('rilt.absensi.proses.pulang');

    Route::get('rilt/lokasi-saya', [AbsensiController::class, 'lokasiSaya'])->name('rilt.lokasi.saya');

    Route::get('rilt/lokasi-absensi', [AbsensiController::class, 'lokasiAbsensi'])->name('rilt.lokasi.absensi');
    Route::post('rilt/lokasi-absensi', [AbsensiController::class, 'saveLokasiAbsensi'])->name('rilt.lokasi.absensi.save');

    Route::get('rilt/shift-absensi', [AbsensiController::class, 'shiftAbsensi'])->name('rilt.shift.absensi');
    Route::post('rilt/shift-absensi', [AbsensiController::class, 'saveShiftAbsensi'])->name('rilt.shift.absensi.save');
    Route::delete('rilt/shift-absensi/{shift}', [AbsensiController::class, 'destroyShiftAbsensi'])->whereNumber('shift')->name('rilt.shift.absensi.destroy');
    Route::post('rilt/shift-absensi/import', [AbsensiController::class, 'importShiftAbsensi'])->name('rilt.shift.absensi.import');
    Route::get('rilt/shift-absensi/export', [AbsensiController::class, 'exportShiftAbsensi'])->name('rilt.shift.absensi.export');

    Route::get('rilt/shift-pegawai', [AbsensiController::class, 'shiftPegawai'])->name('rilt.shift.pegawai');
    Route::post('rilt/shift-pegawai', [AbsensiController::class, 'saveShiftPegawai'])->name('rilt.shift.pegawai.save');

    Route::get('rilt/shift-pegawai-edit', [AbsensiController::class, 'shiftPegawaiEdit'])->name('rilt.shift.pegawai.edit');
    Route::post('rilt/shift-pegawai-edit/bulk', [AbsensiController::class, 'saveShiftPegawaiBulk'])->name('rilt.shift.pegawai.bulk');
    Route::post('rilt/shift-pegawai-edit/{shiftPegawai}/reset-masuk', [AbsensiController::class, 'resetMasuk'])->whereNumber('shiftPegawai')->name('rilt.shift.pegawai.reset-masuk');
    Route::post('rilt/shift-pegawai-edit/{shiftPegawai}/reset-pulang', [AbsensiController::class, 'resetPulang'])->whereNumber('shiftPegawai')->name('rilt.shift.pegawai.reset-pulang');
    Route::delete('rilt/shift-pegawai-edit/{shiftPegawai}', [AbsensiController::class, 'destroyShiftPegawai'])->whereNumber('shiftPegawai')->name('rilt.shift.pegawai.destroy');

    Route::get('rilt/laporan-absensi', [AbsensiController::class, 'laporan'])->name('rilt.laporan.absensi');
    Route::get('rilt/print-laporan-absensi', [AbsensiController::class, 'printLaporan'])->name('rilt.print.laporan.absensi');

    Route::get('rilt/lokasi-pegawai', [AbsensiExtraRiltController::class, 'lokasiPegawai'])->name('rilt.lokasi.pegawai');
});

Route::get('rilt/lembur-index', [AbsensiExtraRiltController::class, 'lembur'])->name('rilt.lembur.index');
Route::get('rilt/lokasi-index', [AbsensiExtraRiltController::class, 'cuti'])->name('rilt.lokasi.index');
