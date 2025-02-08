<?php

use App\Http\Controllers\Payment\PaymentController;
use App\Http\Controllers\Payment\VerificationController;
use App\Http\Controllers\Payment\WebhookController;
use Illuminate\Support\Facades\Route;

Route::prefix('payments')->group(function () {
    // Payment routes
    Route::post('/', [PaymentController::class, 'createPayment']);
    Route::get('/transactions', [PaymentController::class, 'listTransactions']);
    Route::get('/transactions/{transaction}', [PaymentController::class, 'getTransaction']);
    Route::post('/transactions/{transaction}/refund', [PaymentController::class, 'refundTransaction']);

    // Verification routes
    Route::prefix('verifications')->group(function () {
        Route::get('/', [VerificationController::class, 'listPendingVerifications']);
        Route::get('/{verification}', [VerificationController::class, 'getVerification']);
        Route::post('/{verification}/approve', [VerificationController::class, 'approve']);
        Route::post('/{verification}/reject', [VerificationController::class, 'reject']);
    });

    // Webhook routes
    Route::prefix('webhooks')->group(function () {
        Route::post('/instapay', [WebhookController::class, 'handleInstapay'])->name('webhooks.instapay');
        Route::post('/bank-transfer', [WebhookController::class, 'handleBankTransfer'])->name('webhooks.bank_transfer');
        Route::post('/fawry', [WebhookController::class, 'handleFawry'])->name('webhooks.fawry');
        Route::post('/vodafone-cash', [WebhookController::class, 'handleVodafoneCash'])->name('webhooks.vodafone_cash');
        Route::post('/orange-money', [WebhookController::class, 'handleOrangeMoney'])->name('webhooks.orange_money');
        Route::post('/etisalat-cash', [WebhookController::class, 'handleEtisalatCash'])->name('webhooks.etisalat_cash');
        Route::post('/meeza', [WebhookController::class, 'handleMeeza'])->name('webhooks.meeza');
    });
});
