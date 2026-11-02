<?php

use App\Http\Controllers\Api\V1\Teacher\TeacherDocxImportController;
use App\Http\Controllers\Api\V1\Teacher\TeacherRealExamController;
use App\Http\Controllers\Api\V1\Teacher\TeacherStudentImportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API V1 — Teacher-Controlled Real Examination System
|--------------------------------------------------------------------------
| Authorization is enforced in the BACKEND: `roles:admin,teacher` keeps
| students out entirely (the legacy /teacher/* group previously allowed
| the student role), and every exam endpoint is scoped to the acting
| teacher's own exams inside the controllers.
*/

Route::prefix('teacher')->middleware(['auth:sanctum', 'roles:admin,teacher'])->group(function () {
    // Real Exam lifecycle workflow
    Route::get('/real-exams', [TeacherRealExamController::class, 'index']);
    Route::post('/real-exams', [TeacherRealExamController::class, 'store']);
    Route::get('/real-exams/{id}', [TeacherRealExamController::class, 'show']);
    Route::patch('/real-exams/{id}', [TeacherRealExamController::class, 'update']);

    Route::post('/real-exams/{id}/ready', [TeacherRealExamController::class, 'setReady']);
    Route::post('/real-exams/{id}/start', [TeacherRealExamController::class, 'start']);
    Route::post('/real-exams/{id}/complete', [TeacherRealExamController::class, 'complete']);
    Route::post('/real-exams/{id}/revert-to-draft', [TeacherRealExamController::class, 'revertToDraft']);

    // Access password (hashed; never readable through any API)
    Route::post('/real-exams/{id}/password', [TeacherRealExamController::class, 'setPassword']);

    // Attempt monitoring
    Route::get('/real-exams/{id}/attempts', [TeacherRealExamController::class, 'attempts']);

    // Exam structure: general instructions, parts/sections, shared material
    // and the question associations. Scoped to the teacher's own exams.
    Route::get('/exams/{examId}/structure', [\App\Http\Controllers\Api\V1\Exam\ExamSectionController::class, 'structure']);
    Route::put('/exams/{examId}/structure', [\App\Http\Controllers\Api\V1\Exam\ExamSectionController::class, 'saveStructure']);
    Route::post('/exams/{examId}/sections/media', [\App\Http\Controllers\Api\V1\Exam\ExamSectionController::class, 'uploadMedia']);

    // Assignment (locked once started)
    Route::get('/real-exams/{id}/students', [TeacherRealExamController::class, 'assignedStudents']);
    Route::post('/real-exams/{id}/students', [TeacherRealExamController::class, 'assignStudents']);
    Route::delete('/real-exams/{id}/students/{studentId}', [TeacherRealExamController::class, 'unassignStudent']);

    // Department student picker for assignment
    Route::get('/departments/{departmentId}/students', [TeacherRealExamController::class, 'departmentStudents']);

    // Teacher grading for essay/matching questions
    Route::post('/real-exams/{examId}/attempts/{attemptId}/grade', [TeacherRealExamController::class, 'gradeAttempt']);

    // Results export
    Route::get('/real-exams/{examId}/results/export', [\App\Http\Controllers\Api\V1\ResultsExportController::class, 'teacherExport']);

    // Bulk question import from Word documents. Drafts stay outside the
    // examination until the teacher reviews and imports them.
    Route::get('/docx-imports/template', [TeacherDocxImportController::class, 'template']);
    Route::get('/real-exams/{id}/docx-imports', [TeacherDocxImportController::class, 'index']);
    Route::post('/real-exams/{id}/docx-imports', [TeacherDocxImportController::class, 'store'])
        ->middleware('throttle:20,1');
    Route::get('/docx-imports/{id}', [TeacherDocxImportController::class, 'show']);
    Route::post('/docx-imports/{id}/extract', [TeacherDocxImportController::class, 'extract'])
        ->middleware('throttle:20,1');
    Route::patch('/docx-imports/{id}/questions/{questionId}', [TeacherDocxImportController::class, 'updateQuestion']);
    Route::post('/docx-imports/{id}/questions/{questionId}/skip', [TeacherDocxImportController::class, 'skipQuestion']);
    Route::post('/docx-imports/{id}/questions/{questionId}/restore', [TeacherDocxImportController::class, 'restoreQuestion']);
    Route::post('/docx-imports/{id}/import', [TeacherDocxImportController::class, 'import'])
        ->middleware('throttle:10,1');
    Route::delete('/docx-imports/{id}', [TeacherDocxImportController::class, 'destroy']);

    // Bulk student registration (Excel/CSV)
    Route::get('/students/import-template', [TeacherStudentImportController::class, 'template']);
    Route::post('/students/import/preview', [TeacherStudentImportController::class, 'preview'])
        ->middleware('throttle:20,1');
    Route::post('/students/import/confirm', [TeacherStudentImportController::class, 'confirm'])
        ->middleware('throttle:10,1');
    Route::get('/students/import/report/{token}', [TeacherStudentImportController::class, 'report']);
});
