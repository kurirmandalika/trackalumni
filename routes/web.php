<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AlumniController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (GUEST ONLY)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/login', [AuthController::class, 'showLogin']);
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

/*
|--------------------------------------------------------------------------
| LOGOUT (BUTUH LOGIN)
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (HARUS LOGIN)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AlumniController::class, 'dashboard'])->name('dashboard');

    // Statistik
    Route::get('/statistik', [AlumniController::class, 'statistik'])->name('statistik');

    /*
    |----------------------------------------------------------------------
    | ALUMNI — URUTAN ROUTE PENTING!
    | Route statis (create, data) HARUS DI ATAS route dinamis ({id})
    |----------------------------------------------------------------------
    */

    // API (JSON) — khusus AJAX datatable
    Route::get('/alumni/data', [AlumniController::class, 'api'])->name('alumni.api');

    // CRUD — admin only
    Route::middleware('admin')->group(function () {
        Route::get('/alumni/export', [AlumniController::class, 'export'])->name('alumni.export');
        Route::get('/alumni/create', [AlumniController::class, 'create'])->name('alumni.create');
        Route::post('/alumni', [AlumniController::class, 'store'])->name('alumni.store');
        Route::get('/alumni/{id}/edit', [AlumniController::class, 'edit'])
            ->whereNumber('id')->name('alumni.edit');
        Route::patch('/alumni/{id}', [AlumniController::class, 'update'])
            ->whereNumber('id')->name('alumni.update');
        Route::delete('/alumni/{id}', [AlumniController::class, 'destroy'])
            ->whereNumber('id')->name('alumni.destroy');
    });

    // Read-only — semua user bisa akses
    Route::get('/alumni', [AlumniController::class, 'index'])->name('alumni.index');
    Route::get('/alumni/{id}', [AlumniController::class, 'show'])
        ->whereNumber('id')->name('alumni.show');
});
