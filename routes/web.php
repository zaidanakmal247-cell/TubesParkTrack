<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Modules\SlotParkir\Models\SlotParkir;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'summary' => SlotParkir::ringkasan(),
    ]);
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
});
