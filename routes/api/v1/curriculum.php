<?php

use App\Http\Controllers\Api\V1\Curriculum\CurriculumImportController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::post('/curriculum/import', [CurriculumImportController::class, 'store']);
});
