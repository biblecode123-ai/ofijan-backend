<?php

use App\\Http\\Controllers\\Api\\V1\\Admin\\PastPaperAdminController;
use Illuminate\\Support\\Facades\\Route;

Route::prefix('admin/past-papers')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/', [PastPaperAdminController::class, 'index']);
    Route::post('/', [PastPaperAdminController::class, 'store']);
    Route::patch('/{set}/publication', [PastPaperAdminController::class, 'updatePublication']);
});
