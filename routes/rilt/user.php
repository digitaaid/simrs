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

Route::post('rilt/role', [UserController::class, 'saveRole'])->name('rilt.role.save');
Route::delete('rilt/role/{role}', [UserController::class, 'destroyRole'])->name('rilt.role.destroy');
Route::get('rilt/role/export', [UserController::class, 'exportRole'])->name('rilt.role.export');
Route::post('rilt/role/import', [UserController::class, 'importRole'])->name('rilt.role.import');

Route::post('rilt/permission', [UserController::class, 'savePermission'])->name('rilt.permission.save');
Route::delete('rilt/permission/{permission}', [UserController::class, 'destroyPermission'])->name('rilt.permission.destroy');
Route::get('rilt/permission/export', [UserController::class, 'exportPermission'])->name('rilt.permission.export');
Route::post('rilt/permission/import', [UserController::class, 'importPermission'])->name('rilt.permission.import');
