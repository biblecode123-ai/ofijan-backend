<?php

use App\Http\Controllers\Api\V1\AI\AIExplanationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| AI Routes - V1
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/ai/explain-question', [AIExplanationController::class, 'explainQuestion']);
});
