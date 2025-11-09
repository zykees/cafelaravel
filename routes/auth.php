<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\LineController;

// LINE Login Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/auth/line/connect', [LineController::class, 'connect'])->name('line.connect');
    Route::get('/auth/line/callback', [LineController::class, 'callback'])->name('line.callback');
    Route::post('/auth/line/disconnect', [LineController::class, 'disconnect'])->name('line.disconnect');
});
