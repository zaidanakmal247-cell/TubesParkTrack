<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Http\Controllers\AuthController;
use Modules\Auth\Http\Controllers\ProfileController;

Route::middleware('guest')->group(function () {
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register'])->name('register.store');
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('profil', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::post('profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::delete('profil/foto', [ProfileController::class, 'hapusFoto'])->name('profil.foto.destroy');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});
