<?php

// Rute RILT: user (di-require dari routes/web.php di dalam group auth+verified)

use App\Http\Controllers\Rilt\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('user', [UserController::class, 'index'])->name('rilt.user.index');
Route::post('user', [UserController::class, 'save'])->name('rilt.user.save');
Route::post('user/import', [UserController::class, 'import'])->name('rilt.user.import');
Route::get('user/export', [UserController::class, 'export'])->name('rilt.user.export');
Route::post('user/{user}/verify', [UserController::class, 'toggleVerify'])->name('rilt.user.verify');
Route::delete('user/{user}', [UserController::class, 'destroy'])->name('rilt.user.destroy');

Route::post('role', [UserController::class, 'saveRole'])->name('rilt.role.save');
Route::delete('role/{role}', [UserController::class, 'destroyRole'])->name('rilt.role.destroy');
Route::get('role/export', [UserController::class, 'exportRole'])->name('rilt.role.export');
Route::post('role/import', [UserController::class, 'importRole'])->name('rilt.role.import');

Route::post('permission', [UserController::class, 'savePermission'])->name('rilt.permission.save');
Route::delete('permission/{permission}', [UserController::class, 'destroyPermission'])->name('rilt.permission.destroy');
Route::get('permission/export', [UserController::class, 'exportPermission'])->name('rilt.permission.export');
Route::post('permission/import', [UserController::class, 'importPermission'])->name('rilt.permission.import');

Route::redirect('rilt/user', '/user');
