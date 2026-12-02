<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MesinController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check()
    ? redirect()->route('mesin.index')
    : redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:20,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/mesin/create', [MesinController::class, 'create'])->name('mesin.create');
    Route::post('/mesin', [MesinController::class, 'store'])->name('mesin.store');
    Route::get('/mesin/{mesin}/edit', [MesinController::class, 'edit'])->name('mesin.edit');
    Route::match(['put', 'patch'], '/mesin/{mesin}', [MesinController::class, 'update'])->name('mesin.update');
    Route::delete('/mesin/{mesin}', [MesinController::class, 'destroy'])->name('mesin.destroy');
});

Route::middleware(['auth', 'role:admin,user'])->group(function () {
    Route::get('/mesin', [MesinController::class, 'index'])->name('mesin.index');
    Route::get('/mesin/{mesin}', [MesinController::class, 'show'])->name('mesin.show');
});
