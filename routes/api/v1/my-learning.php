<?php

use App\Http\Controllers\Api\V1\Student\MyLearningController;
use Illuminate\Support\Facades\Route;

/*
| My Learning Improvement: the signed-in student's own results by
| curriculum place, exam and date, question history, and what to study.
*/
Route::middleware(['auth:sanctum'])->prefix('student/learning')->group(function () {
    Route::get('/summary', [MyLearningController::class, 'summary']);
    Route::get('/history', [MyLearningController::class, 'history']);
});
