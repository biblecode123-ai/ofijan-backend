<?php

use App\Http\Controllers\Api\V1\Admin\Telegram\DepartmentTelegramController;
use App\Http\Controllers\Api\V1\Admin\Telegram\TelegramPostController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Telegram Routes - V1
|--------------------------------------------------------------------------
*/

Route::prefix('admin/telegram')->middleware(['auth:sanctum', 'can:admin'])->group(function () {
    // Department Groups
    Route::get('/departments', [DepartmentTelegramController::class, 'index']);
    Route::post('/departments/{department}/settings', [DepartmentTelegramController::class, 'updateSettings']);
    Route::post('/departments/{department}/test', [DepartmentTelegramController::class, 'testConnection']);

    // Daily Posts
    Route::get('/posts', [TelegramPostController::class, 'index']);
    Route::get('/posts/{post}', [TelegramPostController::class, 'show']);
    Route::post('/posts/{post}/retry', [TelegramPostController::class, 'retry']);
});
