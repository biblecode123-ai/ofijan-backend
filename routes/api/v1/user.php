<?php

use App\Http\Controllers\Api\V1\Common\UserController;
use App\Http\Controllers\Api\V1\Common\UserActivityLogController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| User Routes - V1
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [UserController::class, 'user']);
    Route::post('/user/cv-data', [UserController::class, 'saveCvData']);
    Route::get('/user/cv-data', [UserController::class, 'getCvData']);
    Route::post('/user/job-preferences', [UserController::class, 'saveJobPreferences']);
    Route::get('/user/job-preferences', [UserController::class, 'getJobPreferences']);
    Route::post('/user/refine-cv-content', [UserController::class, 'refineCvContent']);
    Route::post('/ai/generate-application-letter', [UserController::class, 'generateApplicationLetter']);
    Route::get('/user/telegram-link-code', [UserController::class, 'getTelegramLinkCode']);
});

// ---------- ADMIN USER MANAGEMENT ----------
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::put('/users/{id}', [UserController::class, 'update']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);
    Route::post('/users/{id}/activate', [UserController::class, 'activate']);
    Route::post('/users/{id}/deactivate', [UserController::class, 'deactivate']);
    Route::get('/daily-quizzes', [\App\Http\Controllers\Api\V1\Exam\ExamController::class, 'getDailyQuizzes']);
});
