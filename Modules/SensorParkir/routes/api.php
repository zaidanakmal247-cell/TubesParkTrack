<?php

use Illuminate\Support\Facades\Route;
use Modules\SensorParkir\Http\Controllers\SensorApiController;

Route::prefix('sensor')->group(function () {
    Route::post('update', [SensorApiController::class, 'updateStatus'])->name('sensor.update');
    Route::post('report-error', [SensorApiController::class, 'reportError'])->name('sensor.report-error');
});
