<?php

use Illuminate\Support\Facades\Route;
use Modules\CheckoutParkir\Http\Controllers\CheckoutParkirController;

Route::middleware(['auth', 'role:pengendara'])->group(function () {
    Route::get('checkout-parkir', [CheckoutParkirController::class, 'index'])
        ->name('checkout-parkir.index');
    Route::post('checkout-parkir/{tiketParkir}/bayar', [CheckoutParkirController::class, 'bayar'])
        ->whereNumber('tiketParkir')
        ->name('checkout-parkir.bayar');
});
