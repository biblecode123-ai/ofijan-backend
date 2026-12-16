<?php

use App\Http\Controllers\Api\V1\Admin\QuestionQualityDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin: question bank quality dashboard - V1
|--------------------------------------------------------------------------
| Totals worked out on the server (completeness, curriculum places, answer
| verification, AI review workflow), with filters and a drill-down list.
*/

Route::prefix('admin/question-quality')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/summary', [QuestionQualityDashboardController::class, 'summary']);
    Route::get('/questions', [QuestionQualityDashboardController::class, 'questions']);
});
