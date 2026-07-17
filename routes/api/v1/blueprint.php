<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Curriculum\BlueprintController;

Route::middleware(['auth:sanctum', 'roles:admin,encoder'])->group(function () {
    Route::prefix('blueprints')->group(function () {
        Route::get('/department/{departmentId}', [BlueprintController::class, 'index']);
        Route::get('/tree/{departmentId}', [BlueprintController::class, 'tree']);
        Route::get('/{id}', [BlueprintController::class, 'show']);
        Route::get('/{id}/coverage', [BlueprintController::class, 'coverage']);
        Route::get('/{id}/available-questions', [BlueprintController::class, 'availableQuestions']);
    });
});

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::prefix('blueprints')->group(function () {
        Route::post('/', [BlueprintController::class, 'store']);
        Route::put('/{id}', [BlueprintController::class, 'update']);
        Route::delete('/{id}', [BlueprintController::class, 'destroy']);
        Route::post('/areas', [BlueprintController::class, 'storeArea']);
        Route::put('/areas/{id}', [BlueprintController::class, 'updateArea']);
        Route::delete('/areas/{id}', [BlueprintController::class, 'destroyArea']);
        Route::post('/competencies', [BlueprintController::class, 'storeCompetency']);
        Route::put('/competencies/{id}', [BlueprintController::class, 'updateCompetency']);
        Route::delete('/competencies/{id}', [BlueprintController::class, 'destroyCompetency']);
        Route::post('/link-question', [BlueprintController::class, 'linkQuestion']);
        Route::post('/unlink-question', [BlueprintController::class, 'unlinkQuestion']);
    });
});
