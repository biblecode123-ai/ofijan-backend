<?php

use App\Http\Controllers\Api\V1\StudentInsightController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('insights')->group(function () {
    Route::get('overview', [StudentInsightController::class, 'overview']);
    Route::get('mastery', [StudentInsightController::class, 'mastery']);
    Route::get('coverage', [StudentInsightController::class, 'coverage']);
    Route::get('bloom', [StudentInsightController::class, 'bloom']);
    Route::post('bloom/practice-questions', [StudentInsightController::class, 'bloomPracticeQuestions'])->middleware('throttle:exam-content');
    Route::get('difficulty', [StudentInsightController::class, 'difficulty']);
    Route::post('difficulty/practice-questions', [StudentInsightController::class, 'difficultyPracticeQuestions'])->middleware('throttle:exam-content');
    Route::get('mistakes', [StudentInsightController::class, 'mistakes']);
    Route::get('readiness', [StudentInsightController::class, 'readiness']);
    Route::get('recommendations', [StudentInsightController::class, 'recommendations']);
    Route::get('weekly-recommendations', [StudentInsightController::class, 'weeklyRecommendations']);
    Route::post('weekly-recommendations/{id}/status', [StudentInsightController::class, 'updateWeeklyRecommendationStatus']);
    Route::get('weekly-reports', [StudentInsightController::class, 'weeklyReports']);
    Route::get('weekly-reports/{id}', [StudentInsightController::class, 'weeklyReport']);
    Route::get('weekly-reports/{id}/pdf', [StudentInsightController::class, 'weeklyReportPdf']);
    Route::post('attempts/{attemptId}/questions/{questionId}/time', [StudentInsightController::class, 'recordAttemptQuestionTime']);
    Route::get('attempts', [StudentInsightController::class, 'attempts']);
    Route::get('standalone-attempts', [StudentInsightController::class, 'standaloneAttempts']);
    Route::get('peer-comparison', [StudentInsightController::class, 'peerComparison']);
    Route::get('course-inventory', [StudentInsightController::class, 'courseInventory']);

    // Phase 5 — study plan analytics, goals, retention, engagement
    Route::get('study-plan/progress', [StudentInsightController::class, 'studyPlanProgress']);
    Route::get('study-plan/reorder', [StudentInsightController::class, 'studyPlanReorder']);
    Route::get('study-plan/exam-date', [StudentInsightController::class, 'studyPlanExamDate']);
    Route::get('goals/progress', [StudentInsightController::class, 'studyPlanGoalProgress']);
    Route::get('engagement/forgotten-topics', [StudentInsightController::class, 'forgottenTopics']);
    Route::get('department-average', [StudentInsightController::class, 'departmentAverage']);
    Route::get('university-comparison', [StudentInsightController::class, 'universityComparison']);

    // Phase 7 — consented external exam results
    Route::get('exam-results', [StudentInsightController::class, 'examResults']);
    Route::post('exam-results', [StudentInsightController::class, 'submitExamResult']);
});
