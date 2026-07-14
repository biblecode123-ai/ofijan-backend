<?php

use App\Http\Controllers\Api\V1\Ad\AdController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Ad Routes - V1
|--------------------------------------------------------------------------
*/

Route::get('/ads/active/{placement}', [AdController::class, 'getActiveAds']);

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('ads', AdController::class);
    Route::post('/ads/{id}/toggle-active', [AdController::class, 'toggleActive']);
    Route::get('/ads/statistics', [AdController::class, 'statistics']);
});
