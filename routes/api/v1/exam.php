<?php

use App\Http\Controllers\ExamController;
use App\Http\Controllers\Api\V1\Exam\PublicExamController;
use App\Http\Controllers\Api\V1\Exam\ExamAttemptController;
use App\Http\Controllers\Api\V1\Exam\QuizAttemptController;
use App\Http\Controllers\Api\V1\Exam\QuizAnalyticsController;
use App\Http\Controllers\Api\V1\Exam\ExamShuffleController;
use App\Http\Controllers\Api\V1\Question\StudentAnswerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Exam Routes - V1
|--------------------------------------------------------------------------
*/
// get all exams
Route::get('/allexams', [ExamController::class, 'getallexams']);

// ---------- PUBLIC EXAMS ----------
Route::get('/daily-quizzes', [ExamController::class, 'getDailyQuizzes']);
Route::get('/exams/public', [PublicExamController::class, 'index']);
Route::get('/exams/public/categories', [PublicExamController::class, 'getCategories']);
Route::get('/exams/public/category/{categoryId}', [PublicExamController::class, 'getByCategory']);
Route::get('/exams/public/{id}', [PublicExamController::class, 'show']);
Route::get('/exams/public/{id}/questions', [PublicExamController::class, 'getQuestions']);
Route::get('/exams', [ExamController::class, 'index']);
Route::get('/exams/{id}', [ExamController::class, 'show']);
Route::get('/exams/{id}/questions', [ExamController::class, 'getWithQuestions']);

// Additional Public Exam Routes
Route::get('/exams/available', [ExamController::class, 'getAvailableExams']);
Route::get('/exams/dashboard', [ExamController::class, 'getDashboardOverview']);
Route::get('/exams/creator/{userId}', [ExamController::class, 'getByCreator']);
Route::get('/exams/statistics', [ExamController::class, 'getWithStatistics']);

// ---------- PROTECTED EXAM ENDPOINTS ----------
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/exams/public/{id}/start', [PublicExamController::class, 'startAttempt']);
    Route::post('/exams/public/attempt/{id}/submit', [PublicExamController::class, 'submitAttempt']);
});

// ---------- QUIZ SYSTEM (Premium) ----------
Route::middleware(['auth:sanctum', 'premium'])->group(function () {
    Route::post('/quiz/exams/{id}/start', [QuizAttemptController::class, 'startAttempt']);
    Route::post('/quiz/exams/{id}/submit', [QuizAttemptController::class, 'submitAttempt']);
    Route::get('/quiz/exams/{id}/time-remaining', [QuizAttemptController::class, 'getTimeRemaining']);
    Route::get('/quiz/history', [QuizAttemptController::class, 'getUserHistory']);
    Route::get('/quiz/leaderboard', [\App\Http\Controllers\Api\V1\Leaderboard\QuizLeaderboardController::class, 'index']);
    Route::get('/quiz/leaderboard/user/{userId}', [\App\Http\Controllers\Api\V1\Leaderboard\QuizLeaderboardController::class, 'getUserDetails']);
});

// Quiz Analytics (Admin)
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/quiz/analytics/today', [QuizAnalyticsController::class, 'getToday']);
    Route::get('/quiz/analytics/dashboard', [QuizAnalyticsController::class, 'getDashboard']);
    Route::get('/quiz/analytics/7days', [QuizAnalyticsController::class, 'getLast7Days']);
    Route::get('/quiz/analytics/30days', [QuizAnalyticsController::class, 'getLast30Days']);
    Route::get('/quiz/analytics/range/{startDate}/{endDate}', [QuizAnalyticsController::class, 'getRange']);
});

// ---------- MULTI-ROLE EXAM CRUD ----------
Route::middleware(['auth:sanctum', 'roles:admin,encoder,teacher'])->group(function () {
    Route::post('/exams', [ExamController::class, 'store']);
    Route::put('/exams/{id}', [ExamController::class, 'update']);
    Route::patch('/exams/{id}/settings', [ExamController::class, 'updateSettings']);
    Route::delete('/exams/{id}', [ExamController::class, 'destroy']);
    Route::post('/exams/{id}/send-telegram', [ExamController::class, 'sendViaTelegram']);
    Route::post('/exams/{id}/activate', [ExamController::class, 'activate']);
    Route::post('/exams/{id}/deactivate', [ExamController::class, 'deactivate']);
    Route::post('/exams/{id}/toggle-status', [ExamController::class, 'toggleStatus']);
    Route::get('/exams/topics-with-counts', [ExamController::class, 'getTopicsWithExamCounts']);

    Route::post('/exams/from-topic', [ExamController::class, 'createFromTopic']);
    Route::post('/exams/from-questions', [ExamController::class, 'createFromQuestions']);
    Route::get('/exams/search', [ExamController::class, 'search']);
    Route::get('/exams/category/{categoryId}', [ExamController::class, 'getByCategory']);
    Route::get('/exams/type/{type}', [ExamController::class, 'getByType']);
    Route::get('/exams/topic/{topicId}/category/{categoryId}/questions', [ExamController::class, 'getQuestionsByTopicAndCategory']);
    Route::get('/exams/questions/by-title/{title}', [ExamController::class, 'getQuestionsByExamTitle']);
    Route::get('/exams/{examId}/questions/by-topic', [ExamController::class, 'getQuestionsByTopicForExam']);
    Route::get('/exams/category/{categoryId}/top-topics', [ExamController::class, 'getTopTopicsByCategory']);
    Route::get('/exams/questions-by-topic', [ExamController::class, 'getQuestionsWithSameTopicAcrossExams']);
    Route::get('/exams/by-questions', [ExamController::class, 'getByQuestionCount']);
    Route::get('/exams/{id}/statistics', [ExamController::class, 'getPerformanceStatistics']);
    Route::get('/exams/{id}/question-analytics', [ExamAttemptController::class, 'getQuestionAnalytics']);

    Route::get('/content/exams', [ExamController::class, 'index']);
    Route::get('/content/exams/{id}/questions', [ExamController::class, 'getWithQuestions']);
    Route::get('/content/daily-quizzes', [ExamController::class, 'getDailyQuizzes']);
    Route::post('/content/daily-quizzes', [ExamController::class, 'store']);
    Route::put('/content/daily-quizzes/{id}', [ExamController::class, 'update']);
    Route::delete('/content/daily-quizzes/{id}', [ExamController::class, 'destroy']);

});

// ---------- EXAM ATTEMPTS ----------
Route::middleware('auth:sanctum')->group(function () {
    // Student exam attempts
    Route::middleware('role:student')->group(function () {
        Route::post('/student/exams/{examId}/start', [ExamAttemptController::class, 'startExam']);
        Route::post('/student/exams/attempts/{attemptId}/answer', [\App\Http\Controllers\Api\V1\Question\StudentAnswerController::class, 'submitAnswer'])
            ->middleware('throttle:30,1'); // 30 answers per minute
        Route::post('/student/exams/attempts/{attemptId}/complete', [ExamAttemptController::class, 'submitExam']);
        Route::post('/student/exams/attempts/{attemptId}/submit', [ExamAttemptController::class, 'submitExam']);
        Route::get('/student/exam-attempts', [ExamAttemptController::class, 'getMyAttempts']);
        Route::post('/student/exams/attempts/{attemptId}/flag', [ExamAttemptController::class, 'flagQuestion']);
        Route::get('/student/exams/attempts/{attemptId}/flags', [ExamAttemptController::class, 'getFlags']);
    });

    // Admin/teacher/student view attempts
    Route::middleware('roles:admin,student,teacher')->group(function () {
        Route::get('/exam-attempts/by-day-of-week', [ExamAttemptController::class, 'getByDayOfWeek']);
        Route::get('/exam-attempts/exam/{examId}', [ExamAttemptController::class, 'examAttempts']);
        Route::apiResource('exam-attempts', ExamAttemptController::class)->only(['index', 'show']);
    });

    // Admin exam attempts
    Route::middleware('role:admin')->group(function () {
        Route::get('/exam-attempts', [ExamAttemptController::class, 'index']);
        Route::post('/exam-attempts/{id}/extend-time', [ExamAttemptController::class, 'extendTime']);
        Route::post('/exam-attempts/{id}/grade', [ExamAttemptController::class, 'manualGrade']);
        Route::post('/exam-attempts/auto-submit-expired', [ExamAttemptController::class, 'autoSubmitExpired']);
    });
});
