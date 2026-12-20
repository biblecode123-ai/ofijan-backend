<?php

use App\Http\Controllers\Api\V1\LiveQuiz\AdminLiveQuizController;
use App\Http\Controllers\Api\V1\LiveQuiz\LiveQuizController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Live quiz show (TikTok Live) - V1
|--------------------------------------------------------------------------
| Stage screens and phones poll /live-quiz/{code}/state about once a second;
| the response is cached for one second per show.
*/

Route::middleware('throttle:240,1')->get('/live-quiz/{code}/state', [LiveQuizController::class, 'state']);

// The TikTok bridge sends batches of comments a few times a second.
Route::middleware('throttle:600,1')->post('/live-quiz/{code}/tiktok', [LiveQuizController::class, 'tiktok']);

Route::middleware(['auth:sanctum', 'throttle:120,1'])->prefix('live-quiz/{code}')->group(function () {
    Route::get('/me', [LiveQuizController::class, 'me']);
    Route::post('/join', [LiveQuizController::class, 'join']);
    Route::post('/answer', [LiveQuizController::class, 'answer']);
});

Route::middleware(['auth:sanctum', 'roles:admin,encoder'])->prefix('admin/live-quiz')->group(function () {
    Route::get('/', [AdminLiveQuizController::class, 'index']);
    Route::post('/', [AdminLiveQuizController::class, 'store']);
    Route::get('/{id}', [AdminLiveQuizController::class, 'show'])->whereNumber('id');
    Route::post('/{id}/next', [AdminLiveQuizController::class, 'next'])->whereNumber('id');
    Route::post('/{id}/end', [AdminLiveQuizController::class, 'end'])->whereNumber('id');
    Route::post('/{id}/bridge-token', [AdminLiveQuizController::class, 'bridgeToken'])->whereNumber('id');
});
