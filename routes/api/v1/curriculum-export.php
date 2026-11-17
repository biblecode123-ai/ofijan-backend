<?php

use App\Http\Controllers\Api\Curriculum\CurriculumController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Curriculum Export Routes - V1
|--------------------------------------------------------------------------
|
| Keep export endpoints separate from the legacy curriculum CRUD routes.
| Curriculum exports are staff-only because they contain the full CMS
| curriculum structure and stable database identifiers.
|
*/

Route::middleware(['auth:sanctum', 'roles:admin,encoder,teacher'])->group(function () {
    Route::get('/curriculum/export/department/{departmentId}', [
        CurriculumController::class,
        'exportDepartment',
    ])->whereNumber('departmentId');
});
