<?php

use App\Http\Controllers\Api\V1\Exam\ExamExportController;
use App\Http\Controllers\Api\V1\Exam\ExamImportController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\Api\V1\Exam\PublicExamController;
use App\Http\Controllers\Api\V1\Exam\ExamAttemptController;
use App\Http\Controllers\Api\V1\Exam\ExamShuffleController;
use App\Http\Controllers\Api\V1\Exam\RealExamAttemptController;
use App\Http\Controllers\Api\V1\Question\StudentAnswerController;
use App\Http\Controllers\ExamQuestionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Exam Routes - V1
|--------------------------------------------------------------------------
*/
// get all exams
Route::get('/allexams', [ExamController::class, 'getallexams']);

// ---------- EXAM QUESTIONS ----------
// Batch-attach questions to an exam (exam_id may come from the path or body).
Route::middleware('auth:sanctum')->post('/exam-questions/batch', [ExamQuestionController::class, 'batchAdd']);

// ---------- PUBLIC EXAMS ----------
Route::get('/exams/public', [PublicExamController::class, 'index']);
Route::get('/exams/public/categories', [PublicExamController::class, 'getCategories']);
Route::get('/exams/public/category/{categoryId}', [PublicExamController::class, 'getByCategory']);
Route::middleware('audience')->get('/exams/public/{id}', [PublicExamController::class, 'show']);
// ACCESS PRIORITY (spec): profile → department → ownership → premium.
// `department` must therefore run BEFORE the exam gate, so a wrong-department
// student is told "another department's exam" rather than a premium upgrade
// for an exam they could never open anyway. `exam.access` then applies the
// Premium rule (first 10 questions for a non-Premium student in a Premium-
// eligible department, full access below the threshold) plus the guest budget.
Route::middleware(['auth:sanctum', 'department', 'exam.access', 'throttle:exam-content'])->get('/exams/public/{id}/questions', [PublicExamController::class, 'getQuestions']);
Route::get('/exams', [ExamController::class, 'index']);
// Exam DETAIL is metadata (title/counts), not content: students must be able
// to open a Premium exam's page to reach its free first-10 preview. The
// questions below are where entitlement is enforced.
Route::middleware(['department'])->get('/exams/{id}', [ExamController::class, 'show']);

// Exam attempt-mode catalog + per-exam allowed modes (CMS + student mode selection)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/exam-modes', [ExamController::class, 'modes']);
    Route::get('/exams/{id}/allowed-modes', [ExamController::class, 'allowedModes']);
});
// SECURITY: /exams/{id}/questions requires authentication to prevent answer-key leakage
Route::middleware(['auth:sanctum', 'department', 'exam.access', 'throttle:exam-content'])->get('/exams/{id}/questions', [ExamController::class, 'getWithQuestions']);

// Additional Public Exam Routes
Route::get('/exams/available', [ExamController::class, 'getAvailableExams']);
Route::get('/exams/dashboard', [ExamController::class, 'getDashboardOverview']);
Route::get('/exams/creator/{userId}', [ExamController::class, 'getByCreator']);
Route::get('/exams/statistics', [ExamController::class, 'getWithStatistics']);

// ---------- PROTECTED EXAM ENDPOINTS ----------
// Attempts: the controllers apply the SAME ExamAccessService decision as the
// question endpoints (a Premium-preview attempt covers only the first N
// questions), so the blanket `audience` deny is replaced by that check.
Route::middleware(['auth:sanctum', 'department'])->group(function () {
    Route::post('/exams/public/{id}/start', [PublicExamController::class, 'startAttempt']);
    Route::post('/exams/public/attempt/{id}/submit', [PublicExamController::class, 'submitAttempt']);
});

// ---------- LEGACY QUIZ (DEPRECATED — superseded by /api/v1/quizzes/*) ----------
// The parallel quiz engines (AdaptiveQuiz, QuizEngine) were removed. The
// canonical Quiz feature now lives on the existing Exam system under
// /api/v1/quizzes/*. These legacy paths return 410 Gone.
Route::middleware('auth:sanctum')->group(function () {
    $legacyGone = fn () => response()->json([
        'success' => false,
        'message' => 'LEGACY_QUIZ_DEPRECATED',
        'error' => 'The legacy /quiz/* API has been removed. Use /api/v1/quizzes/* (Quiz as an Exam Category).',
    ], 410);

    Route::post('/quiz/exams/{id}/start', $legacyGone);
    Route::post('/quiz/exams/{id}/submit', $legacyGone);
    Route::get('/quiz/exams/{id}/time-remaining', $legacyGone);
    Route::get('/quiz/history', $legacyGone);
    Route::get('/quiz/leaderboard', $legacyGone);
    Route::get('/quiz/leaderboard/user/{userId}', $legacyGone);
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
    Route::post('/exams/{id}/inherit-curriculum', [ExamController::class, 'inheritCurriculum']);
    Route::get('/exams/{id}/detect-duplicates', [ExamController::class, 'detectDuplicates']);
    Route::get('/exams/topics-with-counts', [ExamController::class, 'getTopicsWithExamCounts']);

    Route::post('/exams/from-topic', [ExamController::class, 'createFromTopic']);
    Route::post('/exams/from-questions', [ExamController::class, 'createFromQuestions']);
    Route::get('/exams/search', [ExamController::class, 'search']);
    Route::get('/exams/export', [ExamExportController::class, 'export']);
    Route::post('/exams/import', [ExamImportController::class, 'import']);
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

});

// ---------- EXAM ATTEMPTS ----------
Route::middleware('auth:sanctum')->group(function () {
    // Student exam attempts
    Route::middleware('role:student')->group(function () {
        Route::post('/student/exams/{examId}/start', [ExamAttemptController::class, 'startExam'])->middleware('department');
        Route::post('/student/exams/attempts/{attemptId}/answer', [\App\Http\Controllers\Api\V1\Question\StudentAnswerController::class, 'submitAnswer'])
            ->middleware('throttle:30,1'); // 30 answers per minute
        Route::post('/student/exams/attempts/{attemptId}/complete', [ExamAttemptController::class, 'submitExam']);
        Route::post('/student/exams/attempts/{attemptId}/submit', [ExamAttemptController::class, 'submitExam']);
        Route::get('/student/exam-attempts', [ExamAttemptController::class, 'getMyAttempts']);
        Route::get('/student/performance/overview', [ExamAttemptController::class, 'getStudentPerformanceOverview']);
        Route::get('/student/performance/trends', [ExamAttemptController::class, 'getPerformanceTrends']);
        Route::get('/student/performance/attempts-by-month', [ExamAttemptController::class, 'getAttemptsByMonth']);
        Route::get('/student/exams/attempts/{attemptId}/result', [ExamAttemptController::class, 'getAttemptResult']);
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

// ---------- REAL EXAM (high-control mode) ----------
Route::middleware(['auth:sanctum', 'role:student'])->group(function () {
    Route::post('/real-exams/{exam}/verify-password', [RealExamAttemptController::class, 'verifyPassword'])
        ->middleware('throttle:password');
    Route::post('/real-exams/{exam}/start', [RealExamAttemptController::class, 'start'])
        ->middleware(['throttle:password', 'department']);

    Route::prefix('/real-exam-attempts/{attempt}')->group(function () {
        Route::get('/', [RealExamAttemptController::class, 'show']);
        Route::get('/questions', [RealExamAttemptController::class, 'questions'])
            ->middleware(['throttle:exam-content', 'department']);
        Route::post('/answers', [RealExamAttemptController::class, 'saveAnswer'])
            ->middleware('throttle:60,1');
        Route::post('/heartbeat', [RealExamAttemptController::class, 'heartbeat'])
            ->middleware('throttle:120,1');
        Route::post('/events', [RealExamAttemptController::class, 'reportEvent'])
            ->middleware('throttle:60,1');
        Route::post('/reauthorize', [RealExamAttemptController::class, 'reauthorize'])
            ->middleware('throttle:password');
        Route::post('/submit', [RealExamAttemptController::class, 'submit'])
            ->middleware('throttle:10,1');
    });
});
