<?php

use App\Http\Controllers\Api\V1\Admin\QuestionDiscussionAdminController;
use App\Http\Controllers\Api\V1\Question\StudentQuestionDiscussionController;
use Illuminate\Support\Facades\Route;

// Student discussions are private to authenticated Ofijan student accounts.
// The controller additionally locks the question while the student has an
// active Test or Real Exam attempt containing that question.
Route::middleware(['auth:sanctum', 'role:student'])->group(function () {
    Route::get('/exams/{examId}/discussions', [StudentQuestionDiscussionController::class, 'examIndex'])
        ->whereNumber('examId');
    Route::get('/questions/{questionId}/discussions', [StudentQuestionDiscussionController::class, 'index'])
        ->whereNumber('questionId');
    Route::post('/questions/{questionId}/discussions', [StudentQuestionDiscussionController::class, 'store'])
        ->whereNumber('questionId')->middleware('throttle:10,1');

    Route::get('/question-discussions/{discussionId}/replies', [StudentQuestionDiscussionController::class, 'replies'])
        ->whereNumber('discussionId');
    Route::patch('/question-discussions/{discussionId}', [StudentQuestionDiscussionController::class, 'update'])
        ->whereNumber('discussionId');
    Route::delete('/question-discussions/{discussionId}', [StudentQuestionDiscussionController::class, 'destroy'])
        ->whereNumber('discussionId');
    Route::post('/question-discussions/{discussionId}/helpful', [StudentQuestionDiscussionController::class, 'helpful'])
        ->whereNumber('discussionId');
    Route::delete('/question-discussions/{discussionId}/helpful', [StudentQuestionDiscussionController::class, 'removeHelpful'])
        ->whereNumber('discussionId');
    Route::post('/question-discussions/{discussionId}/reports', [StudentQuestionDiscussionController::class, 'report'])
        ->whereNumber('discussionId')->middleware('throttle:5,1');
});

// Dedicated CMS management endpoints. Never expose moderation operations to
// ordinary students or accept admin status flags from student routes.
Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/question-discussions/stats', [QuestionDiscussionAdminController::class, 'stats']);
    Route::get('/question-discussions', [QuestionDiscussionAdminController::class, 'index']);
    Route::get('/question-discussions/{discussionId}/reports', [QuestionDiscussionAdminController::class, 'showReports'])
        ->whereNumber('discussionId');
    Route::patch('/question-discussions/{discussionId}', [QuestionDiscussionAdminController::class, 'update'])
        ->whereNumber('discussionId');
    Route::patch('/question-discussion-reports/{reportId}', [QuestionDiscussionAdminController::class, 'updateReport'])
        ->whereNumber('reportId');
});
