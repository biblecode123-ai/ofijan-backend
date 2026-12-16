<?php

use App\Http\Controllers\Api\V1\Invigilation\AdminDepartmentAppointmentController;
use App\Http\Controllers\Api\V1\Invigilation\ApprovalController;
use App\Http\Controllers\Api\V1\Invigilation\DepartmentInvigilatorController;
use App\Http\Controllers\Api\V1\Invigilation\ExaminationReportController;
use App\Http\Controllers\Api\V1\Invigilation\InvigilationContextController;
use App\Http\Controllers\Api\V1\Invigilation\InvigilatorReportController;
use App\Http\Controllers\Api\V1\Invigilation\MyInvigilationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API V1 — Invigilator Assignment & Examination Reporting
|--------------------------------------------------------------------------
| Department Head / Examination Committee are appointments held by teacher
| accounts, so the group accepts teachers + admins and every endpoint applies
| its own appointment/assignment check. Hiding a button is never the guard.
*/

Route::middleware(['auth:sanctum', 'roles:admin,teacher'])
    ->prefix('invigilation')
    ->group(function () {
        // What can this user do? Drives navigation only.
        Route::get('/me', [InvigilationContextController::class, 'me']);

        // ── Departmental approval ────────────────────────────────────
        Route::get('/exams/{examId}/approval', [ApprovalController::class, 'show'])->whereNumber('examId');
        Route::post('/exams/{examId}/approval/submit', [ApprovalController::class, 'submit'])->whereNumber('examId');
        Route::post('/exams/{examId}/approval/approve', [ApprovalController::class, 'approve'])->whereNumber('examId');
        Route::post('/exams/{examId}/approval/reject', [ApprovalController::class, 'reject'])->whereNumber('examId');
        Route::get('/approvals/queue', [ApprovalController::class, 'queue']);

        // ── Department Head: assignments ─────────────────────────────
        Route::get('/department/exams', [DepartmentInvigilatorController::class, 'index']);
        Route::get('/department/exams/{examId}', [DepartmentInvigilatorController::class, 'show'])->whereNumber('examId');
        Route::get('/department/exams/{examId}/eligible-teachers', [DepartmentInvigilatorController::class, 'eligibleTeachers'])->whereNumber('examId');
        Route::get('/department/exams/{examId}/history', [DepartmentInvigilatorController::class, 'history'])->whereNumber('examId');
        Route::post('/department/exams/{examId}/sections/{sectionId}/assignments', [DepartmentInvigilatorController::class, 'assign'])
            ->whereNumber('examId')->whereNumber('sectionId');
        Route::delete('/department/assignments/{assignmentId}', [DepartmentInvigilatorController::class, 'remove'])
            ->whereNumber('assignmentId');

        // ── Invigilator: my assignments + report form ────────────────
        Route::get('/my-exams', [MyInvigilationController::class, 'index']);
        Route::get('/my-exams/{examId}', [MyInvigilationController::class, 'show'])->whereNumber('examId');
        Route::get('/my-exams/{examId}/sections/{sectionId}/report', [InvigilatorReportController::class, 'form'])
            ->whereNumber('examId')->whereNumber('sectionId');
        Route::put('/my-exams/{examId}/sections/{sectionId}/report', [InvigilatorReportController::class, 'saveDraft'])
            ->whereNumber('examId')->whereNumber('sectionId');
        Route::post('/my-exams/{examId}/sections/{sectionId}/report/submit', [InvigilatorReportController::class, 'submit'])
            ->whereNumber('examId')->whereNumber('sectionId');
        Route::post('/reports/{reportId}/revise', [InvigilatorReportController::class, 'revise'])->whereNumber('reportId');
        Route::put('/reports/{reportId}/incidents', [InvigilatorReportController::class, 'syncIncidents'])->whereNumber('reportId');
        Route::post('/reports/{reportId}/attachments', [InvigilatorReportController::class, 'uploadAttachment'])
            ->whereNumber('reportId')->middleware('throttle:30,1');
        Route::get('/attachments/{attachmentId}/download', [InvigilatorReportController::class, 'downloadAttachment'])
            ->whereNumber('attachmentId');

        // ── Reports: shared read/review surface ──────────────────────
        // Static paths before the wildcard so /summary is never read as an id.
        Route::get('/reports/summary', [ExaminationReportController::class, 'summary']);
        Route::get('/reports/missing', [ExaminationReportController::class, 'missing']);
        Route::post('/reports/remind-pending', [ExaminationReportController::class, 'remindPending']);
        Route::get('/reports', [ExaminationReportController::class, 'index']);
        Route::get('/reports/{reportId}', [ExaminationReportController::class, 'show'])->whereNumber('reportId');
        Route::get('/reports/{reportId}/pdf', [ExaminationReportController::class, 'pdf'])->whereNumber('reportId');
        Route::post('/reports/{reportId}/review', [ExaminationReportController::class, 'review'])->whereNumber('reportId');
        Route::post('/reports/{reportId}/comment', [ExaminationReportController::class, 'comment'])->whereNumber('reportId');

        // ── Admin: appointments ──────────────────────────────────────
        Route::middleware('roles:admin')->group(function () {
            Route::get('/admin/appointments', [AdminDepartmentAppointmentController::class, 'index']);
            Route::post('/admin/appointments', [AdminDepartmentAppointmentController::class, 'store']);
            Route::delete('/admin/appointments/{appointmentId}', [AdminDepartmentAppointmentController::class, 'destroy'])
                ->whereNumber('appointmentId');
        });
    });
