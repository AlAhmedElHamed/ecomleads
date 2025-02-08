<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SearchController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make sure to keep
| your route files modular and organized!
|
*/

// Include modular route files
require __DIR__ . '/api/creative.php';
require __DIR__ . '/api/payment.php';

// Search routes
Route::prefix('search')->group(function () {
    Route::post('leads', [SearchController::class, 'searchLeads']);
    Route::post('campaigns', [SearchController::class, 'searchCampaigns']);
});
