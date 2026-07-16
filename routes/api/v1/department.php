<?php

use App\Http\Controllers\Api\V1\Department\DepartmentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Department Routes - V1
|--------------------------------------------------------------------------
*/

// ---------- PUBLIC ----------
Route::get('/departments', [DepartmentController::class, 'index']);
Route::get('/departments/{id}', [DepartmentController::class, 'show']);
Route::get('/colleges/{id}/departments', [DepartmentController::class, 'indexByCollege']);

// ---------- ADMIN ----------
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/departments/list-all', [DepartmentController::class, 'listAll']);
    Route::post('/departments', [DepartmentController::class, 'store']);
    Route::put('/departments/{id}', [DepartmentController::class, 'update']);
    Route::delete('/departments/{id}', [DepartmentController::class, 'destroy']);
    Route::get('/colleges/{collegeId}/departments', [DepartmentController::class, 'indexByCollege']);
});

// ---------- MULTI-ROLE READ ----------
Route::middleware(['auth:sanctum', 'roles:admin,encoder,teacher'])->group(function () {
    Route::get('/departments/list-all', [DepartmentController::class, 'listAll']);
    Route::get('/colleges/{collegeId}/departments', [DepartmentController::class, 'indexByCollege']);
});
