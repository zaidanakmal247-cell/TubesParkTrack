<?php

use Illuminate\Support\Facades\Route;
use Modules\KelolaDenda\Http\Controllers\JenisPelanggaranController;

Route::middleware(['auth', 'role:petugas'])
    ->prefix('kelola-denda')
    ->name('kelola-denda.')
    ->group(function () {
        Route::get('/', [JenisPelanggaranController::class, 'index'])->name('index');
        Route::get('/create', [JenisPelanggaranController::class, 'create'])->name('create');
        Route::post('/', [JenisPelanggaranController::class, 'store'])->name('store');
        Route::get('/{jenisPelanggaran}/edit', [JenisPelanggaranController::class, 'edit'])
            ->whereNumber('jenisPelanggaran')
            ->name('edit');
        Route::put('/{jenisPelanggaran}', [JenisPelanggaranController::class, 'update'])
            ->whereNumber('jenisPelanggaran')
            ->name('update');
        Route::patch('/{jenisPelanggaran}/status', [JenisPelanggaranController::class, 'updateStatus'])
            ->whereNumber('jenisPelanggaran')
            ->name('status');
    });
