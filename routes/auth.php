<?php

use App\Http\Controllers\Auth\TwoFactorAuthController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    // 2FA Routes
    Route::get('2fa/verify', [TwoFactorAuthController::class, 'show'])
        ->name('2fa.verify');
    
    Route::post('2fa/verify', [TwoFactorAuthController::class, 'verify']);
    
    Route::post('2fa/enable', [TwoFactorAuthController::class, 'enable'])
        ->name('2fa.enable');
    
    Route::post('2fa/confirm', [TwoFactorAuthController::class, 'confirm'])
        ->name('2fa.confirm');
    
    Route::post('2fa/disable', [TwoFactorAuthController::class, 'disable'])
        ->name('2fa.disable');
    
    Route::post('2fa/recovery-codes', [TwoFactorAuthController::class, 'regenerateRecoveryCodes'])
        ->name('2fa.recovery-codes');

    // Social Media Auth Routes
    Route::prefix('auth')->name('auth.')->group(function () {
        Route::get('{platform}/redirect', [\App\Http\Controllers\Auth\SocialAuthController::class, 'redirect'])
            ->name('social.redirect');
        Route::get('{platform}/callback', [\App\Http\Controllers\Auth\SocialAuthController::class, 'callback'])
            ->name('social.callback');
    });
});
