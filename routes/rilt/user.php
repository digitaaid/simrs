<?php

// Rute RILT: user (di-require dari routes/web.php di dalam group auth+verified)

use App\Http\Controllers\Rilt\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('rilt/user', [UserController::class, 'index'])->name('rilt.user.index');
Route::post('rilt/user', [UserController::class, 'save'])->name('rilt.user.save');
Route::post('rilt/user/import', [UserController::class, 'import'])->name('rilt.user.import');
Route::get('rilt/user/export', [UserController::class, 'export'])->name('rilt.user.export');
Route::post('rilt/user/{user}/verify', [UserController::class, 'toggleVerify'])->name('rilt.user.verify');
Route::delete('rilt/user/{user}', [UserController::class, 'destroy'])->name('rilt.user.destroy');
