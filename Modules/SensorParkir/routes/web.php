<?php

use Illuminate\Support\Facades\Route;
use Modules\SensorParkir\Http\Controllers\SensorSimulatorController;

Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('sensor-parkir', [SensorSimulatorController::class, 'index'])->name('sensor-parkir.index');
    Route::post('sensor-parkir/simulasi', [SensorSimulatorController::class, 'kirimSinyal'])->name('sensor-parkir.simulasi');
});
