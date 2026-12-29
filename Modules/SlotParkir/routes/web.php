<?php

use Illuminate\Support\Facades\Route;
use Modules\SlotParkir\Http\Controllers\DenahSlotController;
use Modules\SlotParkir\Http\Controllers\SlotParkirController;

Route::middleware('auth')->group(function () {
    Route::get('denah-slot', [DenahSlotController::class, 'index'])->name('denah-slot.index');
    Route::get('slot-parkir/realtime', [DenahSlotController::class, 'realtime'])->name('slot-parkir.realtime');
    Route::get('slot-parkir/{slotParkir}/detail', [DenahSlotController::class, 'show'])
        ->whereNumber('slotParkir')
        ->name('slot-parkir.detail');
});

Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('slot-parkir', [SlotParkirController::class, 'index'])->name('slot-parkir.index');
    Route::get('slot-parkir/create', [SlotParkirController::class, 'create'])->name('slot-parkir.create');
    Route::post('slot-parkir', [SlotParkirController::class, 'store'])->name('slot-parkir.store');
    Route::get('slot-parkir/{slotParkir}/edit', [SlotParkirController::class, 'edit'])
        ->whereNumber('slotParkir')
        ->name('slot-parkir.edit');
    Route::put('slot-parkir/{slotParkir}', [SlotParkirController::class, 'update'])
        ->whereNumber('slotParkir')
        ->name('slot-parkir.update');
    Route::delete('slot-parkir/{slotParkir}', [SlotParkirController::class, 'destroy'])
        ->whereNumber('slotParkir')
        ->name('slot-parkir.destroy');
    Route::patch('slot-parkir/{slotParkir}/cek-sensor', [SlotParkirController::class, 'selesaiCekSensor'])
        ->whereNumber('slotParkir')
        ->name('slot-parkir.cek-sensor');
});
