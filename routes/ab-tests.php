<?php

use App\Http\Controllers\AbTests\AbTestController;
use App\Livewire\AbTests\AbTestManager;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    // Livewire Routes
    Route::get('/ab-tests', AbTestManager::class)->name('ab-tests.index');

    // API Routes
    Route::post('/ab-tests', [AbTestController::class, 'store'])->name('ab-tests.store');
    Route::put('/ab-tests/{abTest}', [AbTestController::class, 'update'])->name('ab-tests.update');
    Route::delete('/ab-tests/{abTest}', [AbTestController::class, 'destroy'])->name('ab-tests.destroy');
    
    // State Management Routes
    Route::post('/ab-tests/{abTest}/start', [AbTestController::class, 'start'])->name('ab-tests.start');
    Route::post('/ab-tests/{abTest}/stop', [AbTestController::class, 'stop'])->name('ab-tests.stop');
    Route::post('/ab-tests/{abTest}/pause', [AbTestController::class, 'pause'])->name('ab-tests.pause');
    Route::post('/ab-tests/{abTest}/resume', [AbTestController::class, 'resume'])->name('ab-tests.resume');
});
