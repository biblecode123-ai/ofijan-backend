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
    Route::get('/user/telegram-link-code', [UserController::class, 'getTelegramLinkCode']);
});

// ---------- ADMIN USER MANAGEMENT ----------
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    // Admin user endpoints — the frontend's userApi.create() tries /admin/users first
    Route::get('/admin/users', [UserController::class, 'index']);
    Route::post('/admin/users', [UserController::class, 'store']);

    // Generic user CRUD (also admin-protected)
    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::put('/users/{id}', [UserController::class, 'update']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);
    Route::post('/users/{id}/activate', [UserController::class, 'activate']);
    Route::post('/users/{id}/deactivate', [UserController::class, 'deactivate']);
});
