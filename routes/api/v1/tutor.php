<?php

use App\Http\Controllers\Api\V1\Tutor\TutorController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Tutor Routes - V1
|--------------------------------------------------------------------------
*/

// ---------- PUBLIC ----------
Route::get('/tutors/marketplace', [TutorController::class, 'getMarketplace']);
Route::get('/tutors', [TutorController::class, 'getTutors']);

// ---------- STUDENT ----------
Route::middleware(['auth:sanctum', 'role:student'])->group(function () {
    Route::post('/tutors/profile', [TutorController::class, 'createProfile']);
    Route::get('/tutors/profile/{studentId}', [TutorController::class, 'getProfile']);
    Route::get('/messages', [TutorController::class, 'getMyMessages']);
    Route::post('/messages/send', [TutorController::class, 'sendMessage']);
    Route::put('/messages/{id}/read', [TutorController::class, 'markMessageAsRead']);
});
