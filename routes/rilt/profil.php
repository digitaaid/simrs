<?php

// Rute RILT: profil (di-require dari routes/web.php di dalam group auth+verified)

use App\Http\Controllers\Rilt\Admin\ProfilController;
use Illuminate\Support\Facades\Route;

Route::get('rilt/profil', [ProfilController::class, 'index'])->name('rilt.profil');
Route::put('rilt/profil', [ProfilController::class, 'update'])->name('rilt.profil.update');
Route::post('rilt/profil/2fa/start', [ProfilController::class, 'startTwoFactor'])->name('rilt.profil.2fa.start');
Route::post('rilt/profil/2fa/confirm', [ProfilController::class, 'confirmTwoFactor'])->name('rilt.profil.2fa.confirm');
Route::post('rilt/profil/2fa/cancel', [ProfilController::class, 'cancelTwoFactor'])->name('rilt.profil.2fa.cancel');
Route::post('rilt/profil/2fa/disable', [ProfilController::class, 'disableTwoFactor'])->name('rilt.profil.2fa.disable');
