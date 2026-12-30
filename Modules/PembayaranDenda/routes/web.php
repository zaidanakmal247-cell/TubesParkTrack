<?php

use Illuminate\Support\Facades\Route;
use Modules\PembayaranDenda\Http\Controllers\PembayaranDendaController;

Route::middleware(['auth', 'role:pengendara'])->group(function () {
    Route::get('pembayaran-denda/{denda}', [PembayaranDendaController::class, 'show'])
        ->whereNumber('denda')
        ->name('pembayaran-denda.show');
    Route::post('pembayaran-denda/{denda}/bayar', [PembayaranDendaController::class, 'bayar'])
        ->whereNumber('denda')
        ->name('pembayaran-denda.bayar');
});
