<?php

use App\Http\Controllers\Api\V1\Admin\AdminResultsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Administrator Results Routes - V1
|--------------------------------------------------------------------------
|
| System-wide examination results for administrators: a filtered and paginated
| attempt list, the matching summary statistics, the filter options and the
| full result of a single attempt.
|
| Every route requires an authenticated administrator. Teachers and students
| keep their own, narrower result scopes (see routes/api/v1/teacher.php and
| routes/api/v1/student.php).
|
*/

Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin/results')->group(function () {

    // Literal segments first so they are never captured by the {attempt} route.
    Route::get('/summary', [AdminResultsController::class, 'summary']);
    Route::get('/options', [AdminResultsController::class, 'options']);
    Route::get('/exams/{exam}', [AdminResultsController::class, 'examSummary'])->whereNumber('exam');

    Route::get('/', [AdminResultsController::class, 'index']);
    Route::get('/{attempt}', [AdminResultsController::class, 'show'])->whereNumber('attempt');
});
