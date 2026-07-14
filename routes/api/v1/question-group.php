<?php

use App\Http\Controllers\Api\V1\Question\QuestionGroupController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Question Group Routes - V1
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'roles:admin,encoder,teacher'])->group(function () {
    Route::apiResource('question-groups', QuestionGroupController::class);
});
