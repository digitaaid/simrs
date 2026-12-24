<?php

// Rute RILT: profil (di-require dari routes/web.php di dalam group auth+verified)

use App\Http\Controllers\Rilt\Admin\ProfilController;
use Illuminate\Support\Facades\Route;

Route::get('profil', [ProfilController::class, 'index'])->name('profil');
Route::put('profil', [ProfilController::class, 'update'])->name('profil.update');
Route::post('profil/2fa/start', [ProfilController::class, 'startTwoFactor'])->name('profil.2fa.start');
Route::post('profil/2fa/confirm', [ProfilController::class, 'confirmTwoFactor'])->name('profil.2fa.confirm');
Route::post('profil/2fa/cancel', [ProfilController::class, 'cancelTwoFactor'])->name('profil.2fa.cancel');
Route::post('profil/2fa/disable', [ProfilController::class, 'disableTwoFactor'])->name('profil.2fa.disable');

Route::redirect('rilt/profil', '/profil');
