<?php

use Illuminate\Support\Facades\Route;
use Modules\CekDenda\Http\Controllers\CekDendaController;

Route::middleware(['auth', 'role:pengendara'])->group(function () {
    Route::get('denda-pelanggaran', [CekDendaController::class, 'index'])
        ->name('cek-denda.index');
});
