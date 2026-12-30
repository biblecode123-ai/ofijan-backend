<?php

use App\Http\Controllers\Api\V1\Admin\PastPaperAdminController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/past-papers')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/', [PastPaperAdminController::class, 'index']);
    Route::post('/', [PastPaperAdminController::class, 'store']);
    Route::match(['put', 'patch'], '/{set}', [PastPaperAdminController::class, 'update']);
    Route::delete('/{set}', [PastPaperAdminController::class, 'destroy']);
    Route::patch('/{set}/publication', [PastPaperAdminController::class, 'updatePublication']);
});
