<?php

use App\Http\Controllers\AdController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DailyQuizController;
use App\Http\Controllers\DeltaSyncController;
use App\Http\Controllers\ExamAttemptController;
use App\Http\Controllers\ExamCategoryController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ExamShuffleController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\MilestoneController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PostMediaController;
use App\Http\Controllers\PublicExamController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuestionOptionController;
use App\Http\Controllers\QuestionStatisticsController;
use App\Http\Controllers\QuizAnalyticsController;
use App\Http\Controllers\QuizAttemptController;
use App\Http\Controllers\QuizLeaderboardController;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\ScholarshipTypeController;
use App\Http\Controllers\UserActivityLogController;
use App\Http\Controllers\StudentAnswerController;
use App\Http\Controllers\StudentExamPreferenceController;
use App\Http\Controllers\StudentPerformanceController;
use App\Http\Controllers\StudentScholarshipPreferenceController;
use App\Http\Controllers\StudentTestimonialController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\TeacherExamAssignmentController;
use App\Http\Controllers\TeacherExamController;
use App\Http\Controllers\TeacherResultsController;
use App\Http\Controllers\TeacherStudentController;
use App\Http\Controllers\TelegramScholarshipNotificationController;
use App\Http\Controllers\TemplateCategoryController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\TopicController;
use App\Http\Controllers\TutorController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\CollegeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/* |-------------------------------------------------------------------------- | API ROUTES - ORGANIZED BY ACCESS LEVEL |-------------------------------------------------------------------------- | | This file organizes API endpoints by their access permissions: | 1. PUBLIC - No authentication required | 2. AUTHENTICATED - All logged in users | 3. STUDENT - Student role only | 4. ENCODER - Encoder role only | 5. ADMIN - Admin role only | 6. MULTI-ROLE - Accessible by multiple roles | | SECURITY: Rate limiting applied to sensitive endpoints | Middleware: ['sanctum', 'auth:api'] for stateful + token auth | */

// ==============================================================
// 1. PUBLIC ROUTES - No Authentication Required
// ==============================================================

// ---------- CORS PREFLIGHT ----------
// Handle OPTIONS preflight requests for CORS
Route::options('{any}', function () {
    return response('', 200)
        ->header('Access-Control-Allow-Origin', env('FRONTEND_URL', 'http://localhost:3000'))
        ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
        ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With, Accept, Origin, Access-Control-Request-Method, Access-Control-Request-Headers')
        ->header('Access-Control-Max-Age', '86400');
})->where('any', '.*');

// ---------- HEALTH CHECK (Always accessible - no middleware) ----------
Route::get('/health', function () {
    $startTime = microtime(true);

    try {
        // Check database connection using health service
        $dbHealth = app('db.health')->getHealthStatus();

        $responseTime = round((microtime(true) - $startTime) * 1000, 2);

        $response = [
            'status' => $dbHealth['connected'] ? 'ok' : 'degraded',
            'timestamp' => now()->toIso8601String(),
            'response_time_ms' => $responseTime,
            'database' => [
                'connected' => $dbHealth['connected'],
                'connection' => $dbHealth['connection'],
            ],
            'services' => [
                'api' => 'running',
                'database' => $dbHealth['connected'] ? 'connected' : 'disconnected',
            ],
        ];

        // Add detailed metrics if database is connected
        if ($dbHealth['connected']) {
            $response['database']['tables_count'] = $dbHealth['tables_count'] ?? null;
            $response['database']['version'] = $dbHealth['metrics']['version'] ?? null;
            $response['database']['uptime'] = $dbHealth['metrics']['uptime'] ?? null;
        }

        $statusCode = $dbHealth['connected'] ? 200 : 503;

        return response()->json($response, $statusCode);
    } catch (\Exception $e) {
        \Log::error('Health check failed: '.$e->getMessage());

        return response()->json([
            'status' => 'error',
            'timestamp' => now()->toIso8601String(),
            'message' => 'Health check failed',
            'error' => config('app.debug') ? $e->getMessage() : 'Internal error',
        ], 500);
    }
});

Route::get('/general/info', [UserController::class, 'generalInfo']);
// ---------- ACADEMIC DATA (Public) ----------
Route::get('departments', [DepartmentController::class, 'index']);
Route::get('departments/{id}', [DepartmentController::class, 'show']);
Route::get('colleges', [CollegeController::class, 'index']);
Route::get('colleges/{id}', [CollegeController::class, 'show']);
Route::get('colleges/{id}/departments', [DepartmentController::class, 'indexByCollege']);


// ---------- TELEGRAM WEBHOOK (Public) ----------
// Accessible by Telegram without auth tokens.
Route::post('/telegram/webhook', [\App\Http\Controllers\TelegramWebhookController::class, 'handleWebhook']);
Route::get('/telegram/set-webhook', [\App\Http\Controllers\TelegramWebhookController::class, 'setWebhook']);

Route::get('/debug/tables', function () {
    try {
        return response()->json([
            'status' => 'ok',
            'table_counts' => [
                'users' => \DB::table('users')->count(),
                'exam_categories' => \DB::table('exam_categories')->count(),
                'exams' => \DB::table('exams')->count(),
                'questions' => \DB::table('questions')->count(),
                'student_activity_logs' => \DB::table('student_activity_logs')->count(),
                'exam_attempts' => \DB::table('exam_attempts')->count(),
            ],
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
        ], 500);
    }
});

// ---------- AUTHENTICATION (Public) ----------
// SECURITY: Enhanced rate limiting to prevent brute force attacks
Route::post('/register', [AuthController::class, 'register'])
    ->middleware('throttle:3,1'); // 3 attempts per minute

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1'); // 5 attempts per minute - prevent brute force

// Password reset (enhanced rate limiting)
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->middleware('throttle:3,1'); // 3 attempts per hour
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:5,1'); // 5 attempts per hour

// ---------- GOOGLE OAUTH (Public) ----------
Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback']);

// ---------- PUBLIC EXAMS (Public) ----------
// Public exam browsing
// IMPORTANT: Specific routes must come BEFORE parameterized routes
Route::get('/exams/public', [PublicExamController::class, 'index']);
Route::get('/exams/public/categories', [PublicExamController::class, 'getCategories']);
Route::get('/exams/public/category/{categoryId}', [PublicExamController::class, 'getByCategory']);
Route::get('/exams/public/{id}', [PublicExamController::class, 'show']);
Route::get('/exams/public/{id}/questions', [PublicExamController::class, 'getQuestions']);
Route::get('/exams/daily-quizzes', [ExamController::class, 'getDailyQuizzes']);
Route::get('/exams', [ExamController::class, 'index']);
Route::get('/exams/{id}', [ExamController::class, 'show'])->middleware('exam.category.auth');
Route::get('/exams/{id}/questions', [ExamController::class, 'getWithQuestions'])->middleware('exam.category.auth');
Route::get('/questions/{id}/related', [QuestionController::class, 'getWithRelated']);

// ---------- PUBLIC EXAM CATEGORIES (Public) ----------
// IMPORTANT: Specific routes MUST come BEFORE parameterized routes
Route::get('/exam-categories', [ExamCategoryController::class, 'index']);
Route::get('/exam-categories/test', [ExamCategoryController::class, 'testEndpoint']);
Route::get('/exam-categories/statistics', [ExamCategoryController::class, 'getWithStatistics']);
Route::get('/exam-categories/distribution', [ExamCategoryController::class, 'getCategoryDistribution']);
Route::get('/exam-categories/{id}', [ExamCategoryController::class, 'show'])->middleware('exam.category.auth');
Route::get('/exam-categories/{id}/exams', [ExamCategoryController::class, 'getExams'])->middleware('exam.category.auth');

// ---------- PROTECTED EXAM ENDPOINTS (Authentication Required) ----------
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/exams/public/{id}/questions', [PublicExamController::class, 'getQuestions']);
    Route::post('/exams/public/{id}/start', [PublicExamController::class, 'startAttempt']);
    Route::post('/exams/public/attempt/{id}/submit', [PublicExamController::class, 'submitAttempt']);
});

// ==============================================================
// QUIZ SYSTEM ROUTES - Premium Only (Single "Quiz" Category)
// ==============================================================
Route::middleware(['auth:sanctum', 'premium'])->group(function () {
    // Quiz Attempt Routes
    Route::post('/quiz/exams/{id}/start', [QuizAttemptController::class, 'startAttempt']);
    Route::post('/quiz/exams/{id}/submit', [QuizAttemptController::class, 'submitAttempt']);
    Route::get('/quiz/exams/{id}/time-remaining', [QuizAttemptController::class, 'getTimeRemaining']);
    Route::get('/quiz/history', [QuizAttemptController::class, 'getUserHistory']);

    // Leaderboard Routes
    Route::get('/quiz/leaderboard', [QuizLeaderboardController::class, 'index']);
    Route::get('/quiz/leaderboard/user/{userId}', [QuizLeaderboardController::class, 'getUserDetails']);
});

// Quiz Analytics (Admin Only)
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/quiz/analytics/today', [QuizAnalyticsController::class, 'getToday']);
    Route::get('/quiz/analytics/dashboard', [QuizAnalyticsController::class, 'getDashboard']);
    Route::get('/quiz/analytics/7days', [QuizAnalyticsController::class, 'getLast7Days']);
    Route::get('/quiz/analytics/30days', [QuizAnalyticsController::class, 'getLast30Days']);
    Route::get('/quiz/analytics/range/{startDate}/{endDate}', [QuizAnalyticsController::class, 'getRange']);
});

// ==============================================================
// PREMIUM PPT TEMPLATE SYSTEM
// ==============================================================

// Template Categories (Public)
Route::get('/template-categories', [TemplateCategoryController::class, 'index']);
Route::get('/template-categories/{id}', [TemplateCategoryController::class, 'show']);

// Templates (Public - browse only)
Route::get('/templates', [TemplateController::class, 'index']);
Route::get('/templates/{id}', [TemplateController::class, 'show']);
Route::get('/templates/category/{categoryId}', [TemplateController::class, 'getByCategory']);

// Template Downloads (Authenticated - premium check applied)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/templates/{id}/download', [TemplateController::class, 'download']);
    Route::get('/templates/{id}/download-file', [TemplateController::class, 'downloadFile'])
        ->name('templates.download.file');
    Route::get('/my-template-downloads', [TemplateController::class, 'getUserDownloads']);
});

// ---------- TUTOR MARKETPLACE (Public) ----------
Route::get('/tutors/marketplace', [TutorController::class, 'getMarketplace']);
Route::get('/tutors', [TutorController::class, 'getTutors']);

// ---------- STUDY MATERIALS (Public - Read Only) ----------
Route::get('/study-materials', [\App\Http\Controllers\Api\StudyMaterialController::class, 'index']);
Route::get('/study-materials/{studyMaterial}', [\App\Http\Controllers\Api\StudyMaterialController::class, 'show']);

// ---------- BLOG/CONTENT (Public - Read Only) ----------
Route::get('/posts', [PostController::class, 'index'])->name('blog.index');
Route::get('/posts/{slug}', [PostController::class, 'show'])->name('blog.show');
Route::get('/posts/featured', [PostController::class, 'featured']);
Route::get('/posts/{slug}/related', [PostController::class, 'related']);
Route::get('/posts/{postId}/media', [PostMediaController::class, 'index']);
Route::get('/posts/{postId}/comments', [CommentController::class, 'index']);

// ---------- AI BLOG FEATURES (Public) ----------
Route::post('/posts/{id}/ai/summary', [PostController::class, 'generateSummary']);
Route::post('/posts/{id}/ai/questions', [PostController::class, 'generateStudyQuestions']);
Route::post('/posts/{id}/ai/ask', [PostController::class, 'askAI']);

// ---------- AI CONTENT ENHANCEMENT (Authenticated) ----------
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/ai/optimize-headline', [PostController::class, 'optimizeHeadline']);
    Route::post('/ai/fix-grammar', [PostController::class, 'fixGrammar']);
    Route::post('/ai/validate-content', [PostController::class, 'validateContent']);
    Route::post('/ai/enhance-content', [PostController::class, 'enhanceContent']);
    Route::post('/ai/explain-question', [PostController::class, 'explainQuestion']);
});

// ---------- CATEGORIES & TAGS (Public) ----------
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{slug}', [CategoryController::class, 'show']);
Route::get('/tags', [TagController::class, 'index']);
Route::get('/tags/{slug}', [TagController::class, 'show']);

// ---------- SCHOLARSHIPS (Public - Read Only) ----------
Route::get('/scholarships', [ScholarshipController::class, 'index']);
Route::get('/scholarships/{id}', [ScholarshipController::class, 'show']);

// ---------- PAYMENTS (Public - Verification & Webhook) ----------

// ==============================================================
// 2. PROTECTED ROUTES - Authentication Required
// ==============================================================

// ---------- DELTA SYNC (Mobile API Optimization) ----------
// These endpoints enable efficient mobile synchronization
// by returning only changed records since last sync
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/exams/sync', [DeltaSyncController::class, 'syncExams']);
    Route::post('/competitions/sync', [DeltaSyncController::class, 'syncCompetitions']);
    Route::post('/submissions/sync', [DeltaSyncController::class, 'syncSubmissions']);
    Route::post('/notifications/sync', [DeltaSyncController::class, 'syncNotifications']);
    Route::get('/sync/status', [DeltaSyncController::class, 'getSyncStatus']);
});

Route::middleware('auth:sanctum')->group(function () {
    // ---------- STUDY MATERIAL DOWNLOADS ----------
    Route::get('/study-materials/{studyMaterial}/download', [\App\Http\Controllers\Api\StudyMaterialController::class, 'download']);

    // ---------- USER PROFILE (All Authenticated Users) ----------
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/logout-all', [AuthController::class, 'logoutAll']);
    Route::get('/user', [UserController::class, 'user']);
    Route::post('/user/cv-data', [UserController::class, 'saveCvData']);
    Route::get('/user/cv-data', [UserController::class, 'getCvData']);
    Route::post('/user/job-preferences', [UserController::class, 'saveJobPreferences']);
    Route::get('/user/job-preferences', [UserController::class, 'getJobPreferences']);
    Route::post('/user/refine-cv-content', [UserController::class, 'refineCvContent']);
    Route::post('/ai/generate-application-letter', [UserController::class, 'generateApplicationLetter']);
    Route::get('/user/telegram-link-code', [UserController::class, 'getTelegramLinkCode']);

    // ---------- GOOGLE ACCOUNT LINKING (All Authenticated Users) ----------
    Route::get('/auth/google/link', [GoogleAuthController::class, 'linkGoogleAccount']);
    Route::get('/auth/google/link/callback', [GoogleAuthController::class, 'handleLinkCallback']);
    Route::post('/auth/google/unlink', [GoogleAuthController::class, 'unlinkGoogleAccount']);
    Route::post('/auth/google/check', [GoogleAuthController::class, 'checkGoogleLink']);

    // ==============================================================
    // 3. STUDENT-ONLY ROUTES
    // ==============================================================

    Route::middleware('role:student')->group(function () {
        // Student dashboard
        Route::get('/student/dashboard', [UserController::class, 'studentDashboard']);

        // Secure exam access (TODO: Create SecureExamController)
        // Route::post('/student/exams/{examId}/start', [SecureExamController::class, 'startExam']);
        // Route::post('/student/exams/attempts/{attemptId}/answer', [SecureExamController::class, 'submitAnswer']);
        // Route::post('/student/exams/attempts/{attemptId}/complete', [SecureExamController::class, 'completeExam']);

        // Student exam attempts (SECURED - prevents IDOR)
        Route::get('/student/exam-attempts', [ExamAttemptController::class, 'getMyAttempts']);

        // Student answers (SECURED - prevents IDOR)
        Route::get('/student/answers', [StudentAnswerController::class, 'getMyAnswers']);
        Route::get('/student/answers/performance', [StudentAnswerController::class, 'getMyPerformance']);
        Route::post('/student/answers/submit', [StudentAnswerController::class, 'submitAnswer']);

        // Student activity logs (SECURED)
        Route::get('/student/activities', [UserActivityLogController::class, 'getMyLogs']);
        Route::get('/student/activities/summary', [UserActivityLogController::class, 'getMySummary']);

        // Student exam preferences (SECURED)
        Route::get('/student/exam-preferences', [StudentExamPreferenceController::class, 'getMyPreferences']);
        Route::get('/student/exam-preferences/summary', [StudentExamPreferenceController::class, 'getMySummary']);

        // Student scholarship preferences (SECURED)
        Route::get('/student/scholarship-preferences', [StudentScholarshipPreferenceController::class, 'getMyPreferences']);
        Route::get('/student/scholarship-preferences/summary', [StudentScholarshipPreferenceController::class, 'getMySummary']);

        // Student daily quiz answers (SECURED - TODO: Create DailyQuizAnswerController)
        // Route::get('/student/daily-quiz-answers', [DailyQuizAnswerController::class , 'getMyAnswers']);

        // Tutor marketplace - Student features
        Route::post('/tutors/profile', [TutorController::class, 'createProfile']);
        Route::get('/tutors/profile/{studentId}', [TutorController::class, 'getProfile']);
        Route::get('/messages', [TutorController::class, 'getMyMessages']);
        Route::post('/messages/send', [TutorController::class, 'sendMessage']);
        Route::put('/messages/{id}/read', [TutorController::class, 'markMessageAsRead']);
    }
    );

    // ==============================================================
    // 3b. TEACHER-ONLY ROUTES
    // ==============================================================

    Route::middleware(['auth:sanctum', 'role:teacher'])->group(function () {
        // Teacher dashboard
        Route::get('/teacher/dashboard', [TeacherResultsController::class, 'dashboard']);

        // ----- EXAM MANAGEMENT -----
        Route::get('/teacher/exams', [TeacherExamController::class, 'index']);
        Route::post('/teacher/exams', [TeacherExamController::class, 'store']);
        Route::get('/teacher/exams/{id}', [TeacherExamController::class, 'show']);
        Route::put('/teacher/exams/{id}', [TeacherExamController::class, 'update']);
        Route::delete('/teacher/exams/{id}', [TeacherExamController::class, 'destroy']);
        Route::post('/teacher/exams/{examId}/questions', [TeacherExamController::class, 'addQuestions']);
        Route::delete('/teacher/exams/{examId}/questions/{questionId}', [TeacherExamController::class, 'removeQuestion']);
        Route::put('/teacher/exams/{examId}/time', [TeacherExamController::class, 'updateTime']);
        Route::get('/teacher/topics', [TeacherExamController::class, 'getTopics']);
        Route::get('/teacher/categories', [TeacherExamController::class, 'getCategories']);

        // ----- STUDENT MANAGEMENT -----
        Route::get('/teacher/students', [TeacherStudentController::class, 'index']);
        Route::post('/teacher/students', [TeacherStudentController::class, 'store']);
        Route::post('/teacher/students/import', [TeacherStudentController::class, 'import']);
        Route::delete('/teacher/students/{studentId}', [TeacherStudentController::class, 'destroy']);
        Route::get('/teacher/students/search', [TeacherStudentController::class, 'search']);

        // ----- EXAM-STUDENT ASSIGNMENT -----
        Route::post('/teacher/exams/{examId}/assign-students', [TeacherExamAssignmentController::class, 'assignStudents']);
        Route::post('/teacher/exams/{examId}/assign-all', [TeacherExamAssignmentController::class, 'assignAllStudents']);
        Route::get('/teacher/exams/{examId}/assigned-students', [TeacherExamAssignmentController::class, 'getAssignedStudents']);
        Route::delete('/teacher/exams/{examId}/students/{studentId}', [TeacherExamAssignmentController::class, 'unassignStudent']);
        Route::get('/teacher/students/{studentId}/exams', [TeacherExamAssignmentController::class, 'getStudentExams']);

        // ----- QUESTION STATISTICS -----
        Route::get('/teacher/questions/{questionId}/statistics', [QuestionStatisticsController::class, 'getQuestionStats']);
        Route::get('/teacher/exams/{examId}/question-statistics', [QuestionStatisticsController::class, 'getExamQuestionStats']);
        Route::get('/teacher/statistics/difficulty-overview', [QuestionStatisticsController::class, 'getDifficultyOverview']);
        Route::get('/teacher/exams/{examId}/questions/{questionId}/student-answers', [QuestionStatisticsController::class, 'getQuestionStudentAnswers']);

        // ----- EXAM RESULTS -----
        Route::get('/teacher/exams/{examId}/results', [TeacherResultsController::class, 'getExamResults']);
        Route::get('/teacher/exams/{examId}/students/{studentId}/result', [TeacherResultsController::class, 'getStudentResult']);
        Route::get('/teacher/students/{studentId}/results', [TeacherResultsController::class, 'getStudentAllResults']);
        Route::get('/teacher/exams/{examId}/pending-students', [TeacherResultsController::class, 'getPendingStudents']);

        // ----- SECURE EXAM MANAGEMENT (TODO: Create SecureExamController) -----
        // Route::post('/teacher/exams/secure', [SecureExamController::class, 'store']);
        // Route::get('/teacher/exams/secure/{id}', [SecureExamController::class, 'show']);
    }
    );

    // ==============================================================
    // 4. ENCODER-ONLY ROUTES (Admin also has access)
    // ==============================================================

    Route::middleware(['auth:sanctum', 'roles:admin,encoder'])->group(function () {
        // Encoder dashboard
        Route::get('/encoder/dashboard', [UserController::class, 'encoderDashboard']);

        // Scholarship management (CRUD)
        Route::post('/scholarships', [ScholarshipController::class, 'store']);
        Route::put('/scholarships/{id}', [ScholarshipController::class, 'update']);
        Route::delete('/scholarships/{id}', [ScholarshipController::class, 'destroy']);
        Route::put('/scholarships/{id}/activate', [ScholarshipController::class, 'activate']);
        Route::put('/scholarships/{id}/deactivate', [ScholarshipController::class, 'deactivate']);
    });

    // ==============================================================
    // 4b. MULTI-ROLE ROUTES (Admin + Encoder + Teacher)
    // ==============================================================

    Route::middleware(['auth:sanctum', 'roles:admin,encoder,teacher'])->group(function () {
        // Study Materials management (CRUD)
        Route::post('/study-materials', [\App\Http\Controllers\Api\StudyMaterialController::class, 'store']);
        Route::put('/study-materials/{studyMaterial}', [\App\Http\Controllers\Api\StudyMaterialController::class, 'update']);
        Route::delete('/study-materials/{studyMaterial}', [\App\Http\Controllers\Api\StudyMaterialController::class, 'destroy']);

        // Questions management (CRUD)
        Route::get('/questions', [QuestionController::class, 'index']);
        Route::post('/questions', [QuestionController::class, 'store']);
        Route::post('/questions/multiple', [QuestionController::class, 'storeMultiple']);
        Route::put('/questions/{id}', [QuestionController::class, 'update']);
        Route::delete('/questions/{id}', [QuestionController::class, 'destroy']);
        Route::put('/questions/{id}/approve', [QuestionController::class, 'approve']);
        Route::put('/questions/{id}/reject', [QuestionController::class, 'reject']);

        // Question options management
        Route::post('/question-options', [QuestionOptionController::class, 'store']);
        Route::put('/question-options/{id}', [QuestionOptionController::class, 'update']);
        Route::delete('/question-options/{id}', [QuestionOptionController::class, 'destroy']);

        // Exams management (CRUD)
        Route::post('/exams', [ExamController::class, 'store']);
        Route::put('/exams/{id}', [ExamController::class, 'update']);
        Route::patch('/exams/{id}/settings', [ExamController::class, 'updateSettings']);
        Route::delete('/exams/{id}', [ExamController::class, 'destroy']);
        Route::post('/exams/{id}/send-telegram', [ExamController::class, 'sendViaTelegram']);
        Route::post('/exams/{id}/activate', [ExamController::class, 'activate']);
        Route::post('/exams/{id}/deactivate', [ExamController::class, 'deactivate']);
        Route::post('/exams/{id}/toggle-status', [ExamController::class, 'toggleStatus']);
        Route::get('/exams/topics-with-counts', [ExamController::class, 'getTopicsWithExamCounts']);

        // Student exam attempt tracking
        Route::get('/exams/{examId}/student-attempts/{userId}', [ExamController::class, 'getStudentExamAttemptDetails']);
        Route::get('/exams/{examId}/attempts', [ExamController::class, 'getExamStudentAttempts']);
    });

        Route::middleware(['auth:sanctum', 'roles:admin,encoder'])->group(function () {
            // Daily quizzes management (CRUD - TODO: Create DailyQuizController)
            Route::post('/daily-quizzes', [DailyQuizController::class , 'store']);
            Route::put('/daily-quizzes/{id}', [DailyQuizController::class , 'update']);
            Route::delete('/daily-quizzes/{id}', [DailyQuizController::class , 'destroy']);

        // Daily quiz questions management (TODO: Create DailyQuizQuestionController)
        // Route::post('/daily-quiz-questions', [DailyQuizQuestionController::class , 'store']);
        // Route::put('/daily-quiz-questions/{id}', [DailyQuizQuestionController::class , 'update']);
        // Route::delete('/daily-quiz-questions/{id}', [DailyQuizQuestionController::class , 'destroy']);

        // Exam attempts - View all (encoder can see all)
        Route::get('/exam-attempts/by-day-of-week', [ExamAttemptController::class, 'getByDayOfWeek']);
        Route::get('/exam-attempts', [ExamAttemptController::class, 'index']);
        Route::get('/exam-attempts/student/{studentId}', [ExamAttemptController::class, 'studentAttempts']);
        Route::get('/exam-attempts/exam/{examId}', [ExamAttemptController::class, 'examAttempts']);
        Route::get('/exam-attempts/ongoing', [ExamAttemptController::class, 'getOngoingAttempts']);
        Route::get('/exam-attempts/statistics/{examId}', [ExamAttemptController::class, 'getExamStatistics']);
        Route::get('/exam-attempts/performance/{studentId}', [ExamAttemptController::class, 'getStudentPerformance']);
        Route::post('/exam-attempts/start', [ExamAttemptController::class, 'startExam']);
        Route::post('/exam-attempts/{id}/submit', [ExamAttemptController::class, 'submitExam']);
        Route::post('/exam-attempts/{id}/abandon', [ExamAttemptController::class, 'abandonAttempt']);
        Route::get('/exam-attempts/{id}/result', [ExamAttemptController::class, 'getResult']);

        // All answers - View all
        Route::get('/answers', [StudentAnswerController::class, 'index']);

        // Exam Reports
        Route::get('/exams/{exam}/results', [ExamController::class, 'getResults']);

        // AI Blog Enhancer
        Route::post('/posts/enhance', [PostController::class, 'enhanceBlog'])
            ->middleware('throttle:5,1440'); // 5 requests per 24 hours

        // Milestones management
        Route::get('/milestones/encoder/{encoderId}', [MilestoneController::class, 'getByEncoder']);
        Route::get('/encoder/milestones', function (Request $request) {
            return (new MilestoneController)->getByEncoder($request->user()->id);
        });
    }
    );

    // ==============================================================
    // 5. ADMIN-ONLY ROUTES
    // ==============================================================

    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
        // Admin dashboard
        Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
        Route::get('/admin/stats', [AdminController::class, 'getDashboardStats']);
        Route::get('/admin/detailed-analytics', [AdminController::class, 'getDetailedAnalytics']);
        Route::get('/admin/jobs/analytics', [PostController::class, 'jobAnalytics']);
        Route::get('/admin/career/analytics', [AdminController::class, 'getCareerAnalytics']);

        // Analytics
        Route::get('/admin/analytics/dashboard', [AnalyticsController::class, 'getDashboard']);
        Route::get('/admin/analytics/exams', [AnalyticsController::class, 'getExamAnalytics']);
        Route::get('/admin/analytics/questions', [AnalyticsController::class, 'getQuestionAnalytics']);
        Route::get('/admin/analytics/topics', [AnalyticsController::class, 'getTopicAnalytics']);
        Route::get('/admin/analytics/content', [AnalyticsController::class, 'getContentAnalytics']);
        Route::get('/admin/analytics/users', [AnalyticsController::class, 'getUserAnalytics']);
        Route::get('/admin/analytics/revenue', [AnalyticsController::class, 'getRevenueAnalytics']);

        // Milestones administration (Full CRUD)
        Route::apiResource('milestones', MilestoneController::class);

        // Admin questions management (list all questions)
        Route::get('/admin/questions', [QuestionController::class, 'index']);

        // User management (Full CRUD)
        Route::apiResource('users', UserController::class);
        Route::put('/users/{id}/activate', [UserController::class, 'activate']);
        Route::put('/users/{id}/deactivate', [UserController::class, 'deactivate']);
        Route::get('/admin/premium-users', [AdminController::class, 'getPremiumUsers']);
        Route::get('/admin/all-users', [AdminController::class, 'getAllUsers']);

        // Admin tutor marketplace management
        Route::get('/admin/showcased-students', [TutorController::class, 'getShowcasedStudents']);
        Route::post('/admin/showcased-students', [TutorController::class, 'createShowcase']);
        Route::put('/admin/showcased-students/{id}', [TutorController::class, 'updateShowcase']);
        Route::delete('/admin/showcased-students/{id}', [TutorController::class, 'deleteShowcase']);
        Route::get('/admin/tutor-stats', [TutorController::class, 'getTutorStats']);

        // Admin student testimonial management
        Route::get('/testimonials', [StudentTestimonialController::class, 'index']);
        Route::post('/testimonials', [StudentTestimonialController::class, 'store']);
        Route::get('/testimonials/{id}', [StudentTestimonialController::class, 'show']);
        Route::put('/testimonials/{id}', [StudentTestimonialController::class, 'update']);
        Route::delete('/testimonials/{id}', [StudentTestimonialController::class, 'destroy']);
        Route::get('/testimonials/pending', [StudentTestimonialController::class, 'pending']);
        Route::post('/testimonials/{id}/approve', [StudentTestimonialController::class, 'approve']);
        Route::post('/testimonials/{id}/feature', [StudentTestimonialController::class, 'feature']);
        Route::post('/testimonials/{id}/unfeature', [StudentTestimonialController::class, 'unfeature']);
        Route::get('/testimonials/featured', [StudentTestimonialController::class, 'featured']);
        Route::get('/testimonials/statistics', [StudentTestimonialController::class, 'statistics']);

        // Admin exam shuffle management
        Route::get('/admin/exams/{examId}/shuffle-settings', [ExamShuffleController::class, 'getSettings']);
        Route::post('/admin/exams/{examId}/shuffle-settings', [ExamShuffleController::class, 'saveSettings']);
        Route::delete('/admin/exams/{examId}/shuffle-settings', [ExamShuffleController::class, 'deleteSettings']);
        Route::get('/admin/exams/{examId}/shuffle-question-rules', [ExamShuffleController::class, 'getQuestionRules']);
        Route::post('/admin/exams/{examId}/questions/{questionId}/shuffle-rule', [ExamShuffleController::class, 'saveQuestionRule']);
        Route::delete('/admin/exams/{examId}/questions/{questionId}/shuffle-rule', [ExamShuffleController::class, 'deleteQuestionRule']);
        Route::post('/admin/exams/{examId}/shuffle-question-rules/bulk', [ExamShuffleController::class, 'bulkUpdateQuestionRules']);
        Route::get('/admin/exams/{examId}/shuffle-preview', [ExamShuffleController::class, 'previewShuffledExam']);
        Route::get('/admin/exams/{examId}/shuffle-statistics', [ExamShuffleController::class, 'getStatistics']);

        // Advanced MCQ shuffle features
        Route::get('/admin/shuffle/strategies', [ExamShuffleController::class, 'getAvailableStrategies']);
        Route::get('/admin/exams/{examId}/questions/{questionId}/shuffle-suggested-strategy', [ExamShuffleController::class, 'getSuggestedStrategy']);
        Route::post('/admin/exams/{examId}/questions/{questionId}/shuffle-advanced-preview', [ExamShuffleController::class, 'generateAdvancedPreview']);
        Route::get('/admin/exams/{examId}/questions/{questionId}/shuffle-validate', [ExamShuffleController::class, 'validateAdvancedConfig']);

        // Admin leaderboard management
        Route::get('/leaderboards', [LeaderboardController::class, 'index'])->name('leaderboard.index');
        Route::get('/leaderboards/period/daily', [LeaderboardController::class, 'getDailyLeaderboard'])->name('leaderboard.daily');
        Route::get('/leaderboards/period/weekly', [LeaderboardController::class, 'getWeeklyLeaderboard'])->name('leaderboard.weekly');
        Route::get('/leaderboards/period/monthly', [LeaderboardController::class, 'getMonthlyLeaderboard'])->name('leaderboard.monthly');
        Route::get('/leaderboards/period/yearly', [LeaderboardController::class, 'getYearlyLeaderboard'])->name('leaderboard.yearly');
        Route::get('/leaderboards/period/all-time', [LeaderboardController::class, 'getAllTimeLeaderboard'])->name('leaderboard.all-time');
        Route::get('/leaderboards/period/lifetime', [LeaderboardController::class, 'getAllTimeLeaderboard'])->name('leaderboard.lifetime');
        Route::get('/leaderboards/statistics', [LeaderboardController::class, 'getStatistics'])->name('leaderboard.statistics');
        Route::get('/leaderboards/top-performers', [LeaderboardController::class, 'getTopPerformers'])->name('leaderboard.top');
        Route::get('/leaderboards/date-range', [LeaderboardController::class, 'getByDateRange'])->name('leaderboard.date-range');
        Route::get('/leaderboards/exam/{examId}', [LeaderboardController::class, 'getExamLeaderboard'])->name('leaderboard.exam');
        Route::get('/leaderboards/user/{userId}/positions', [LeaderboardController::class, 'getUserPositions'])->name('leaderboard.user');
        Route::post('/leaderboards/generate', [LeaderboardController::class, 'generateFromExamAttempts'])->name('leaderboard.generate');

        // New enhanced leaderboard endpoints
        Route::get('/leaderboards/ranked', [LeaderboardController::class, 'getRankedLeaderboard'])->name('leaderboard.ranked');
        Route::get('/leaderboards/stats', [LeaderboardController::class, 'getLeaderboardStats'])->name('leaderboard.stats');
        Route::get('/leaderboards/exam/{examId}/details', [LeaderboardController::class, 'getExamLeaderboardWithDetails'])->name('leaderboard.exam-details');
        Route::post('/leaderboards/generate-period', [LeaderboardController::class, 'generateLeaderboard']);
        Route::get('/leaderboards/user/{userId}/statistics', [LeaderboardController::class, 'getUserStatistics']);
        Route::get('/leaderboards/summary', [LeaderboardController::class, 'getAllLeaderboardsSummary']);

        // Singular routes for backward compatibility or direct resource access
        Route::post('/leaderboard', [LeaderboardController::class, 'store']);
        Route::put('/leaderboard/{id}', [LeaderboardController::class, 'update']);
        Route::apiResource('exam-categories', ExamCategoryController::class);

        // Topics (Full CRUD)
        Route::get('/admin/topics', [TopicController::class, 'index'])->name('topics.index');
        Route::post('/admin/topics', [TopicController::class, 'store'])->name('topics.store');
        Route::get('/admin/topics/overview', [TopicController::class, 'getAdminTopicsOverview']);
        Route::get('/admin/topics/with-questions-count', [TopicController::class, 'withQuestionsCount']);
        Route::get('/topics-with-count', [TopicController::class, 'withQuestionCount']);
        Route::get('/topics/{id}/questions', [TopicController::class, 'getQuestions']);
        Route::post('/exams/from-topic', [TopicController::class, 'createExamFromTopic']);
        Route::post('/admin/topics/by-tags', [TopicController::class, 'getByTags']);
        Route::get('/admin/topics/{id}', [TopicController::class, 'show'])->name('topics.show');
        Route::put('/admin/topics/{id}', [TopicController::class, 'update'])->name('topics.update');
        Route::delete('/admin/topics/{id}', [TopicController::class, 'destroy'])->name('topics.destroy');
        Route::post('/admin/topics/{id}/activate', [TopicController::class, 'activate']);
        Route::post('/admin/topics/{id}/deactivate', [TopicController::class, 'deactivate']);
        Route::get('/admin/topics/{id}/analytics', [TopicController::class, 'getWithAnalytics']);
        Route::get('/admin/topics/{id}/questions', [TopicController::class, 'getQuestions']);
        Route::get('/admin/topics/{id}/questions/approved', [TopicController::class, 'getApprovedQuestions']);
        Route::get('/admin/topics/{id}/questions/difficulty/{difficulty}', [TopicController::class, 'getQuestionsByDifficulty']);
        Route::post('/admin/topics/{id}/create-exam', [TopicController::class, 'createExamFromTopic']);

        // Questions Analytics and Topic Management
        Route::get('/admin/questions/by-topic-analytics', [QuestionController::class, 'getQuestionsByTopicAnalytics']);
        Route::get('/admin/questions/topic/{topicId}', [QuestionController::class, 'getTopicQuestions']);
        Route::post('/admin/topics/{topicId}/create-exam', [QuestionController::class, 'createExamFromTopic']);

        // Scholarship types (Full CRUD)
        Route::apiResource('scholarship-types', ScholarshipTypeController::class);
        Route::put('/scholarship-types/{id}/activate', [ScholarshipTypeController::class, 'activate']);
        Route::put('/scholarship-types/{id}/deactivate', [ScholarshipTypeController::class, 'deactivate']);

        // Scholarships (Full CRUD)
        Route::apiResource('scholarships', ScholarshipController::class);
        Route::put('/scholarships/{id}/activate', [ScholarshipController::class, 'activate']);
        Route::put('/scholarships/{id}/deactivate', [ScholarshipController::class, 'deactivate']);
        Route::get('/scholarships/type/{typeId}', [ScholarshipController::class, 'getByType']);
        Route::get('/scholarships/creator/{creatorId}', [ScholarshipController::class, 'getByCreator']);
        Route::get('/scholarships/upcoming-deadlines', [ScholarshipController::class, 'getUpcomingDeadlines']);
        Route::get('/scholarships/expired', [ScholarshipController::class, 'getExpired']);
        Route::get('/scholarships/search', [ScholarshipController::class, 'search']);
        Route::get('/scholarships/statistics', [ScholarshipController::class, 'getStatistics']);
        Route::get('/scholarships/featured', [ScholarshipController::class, 'getFeatured']);
        Route::get('/scholarships/dashboard', [ScholarshipController::class, 'getDashboardOverview']);
        Route::post('/scholarships/{id}/send-telegram', [ScholarshipController::class, 'sendViaTelegram']);

        // PPT Templates
        Route::apiResource('template-categories', TemplateCategoryController::class);
        Route::apiResource('templates', TemplateController::class);
        Route::get('/templates/category/{categoryId}', [TemplateController::class, 'getByCategory']);
        Route::post('/templates/{id}/download', [TemplateController::class, 'download']);
        Route::get('/templates/{id}/download-file', [TemplateController::class, 'downloadFile'])->name('templates.download.file');
        Route::get('/my-template-downloads', [TemplateController::class, 'getUserDownloads']);

        // Daily quizzes (Full CRUD - TODO: Create DailyQuizController)
        Route::apiResource('daily-quizzes', DailyQuizController::class);
        // Daily quizzes endpoints
        Route::get('/daily-quizzes', [DailyQuizController::class, 'index']);
        Route::get('/daily-quizzes/today', [DailyQuizController::class, 'getTodayQuizzes']);
        Route::get('/daily-quizzes/statistics', [DailyQuizController::class, 'getStatistics']);
        // Route::get('/daily-quizzes/by-date-range', [DailyQuizController::class , 'getQuizzesByDateRange']);
        // Route::post('/daily-quizzes/from-exam', [DailyQuizController::class , 'createFromExam']);
        // Route::post('/daily-quizzes/from-topic', [DailyQuizController::class , 'createFromTopic']);
        // Route::post('/daily-quizzes/{id}/publish', [DailyQuizController::class , 'publish']);
        // Route::post('/daily-quizzes/{id}/send-telegram', [DailyQuizController::class , 'sendViaTelegram']);
        // Route::get('/daily-quizzes/available-questions', [DailyQuizController::class , 'getAvailableQuestions']);
        // Remaining DailyQuizController endpoints (TODO: Create DailyQuizController)
        // Route::post('/daily-quizzes/create-questions', [DailyQuizController::class , 'createQuizQuestions']);
        // Route::post('/daily-quizzes/add-questions', [DailyQuizController::class , 'addQuestionsToQuiz']);
        // Route::post('/daily-quizzes/{id}/submit', [DailyQuizController::class , 'submitQuiz']);
        // Route::get('/daily-quizzes/{id}/leaderboard', [DailyQuizController::class , 'getQuizLeaderboard']);

        // Daily quiz questions and answers (TODO: Create DailyQuizQuestionController and DailyQuizAnswerController)
        // Route::apiResource('daily-quiz-questions', DailyQuizQuestionController::class);
        // Route::apiResource('daily-quiz-answers', DailyQuizAnswerController::class);

        // Leaderboard (Full CRUD + Period Endpoints)
        Route::apiResource('leaderboards', LeaderboardController::class);
        Route::get('/leaderboards/period/daily', [LeaderboardController::class, 'getDailyLeaderboard']);
        Route::get('/leaderboards/period/weekly', [LeaderboardController::class, 'getWeeklyLeaderboard']);
        Route::get('/leaderboards/period/monthly', [LeaderboardController::class, 'getMonthlyLeaderboard']);
        Route::get('/leaderboards/period/yearly', [LeaderboardController::class, 'getYearlyLeaderboard']);
        Route::get('/leaderboards/period/all-time', [LeaderboardController::class, 'getAllTimeLeaderboard']);
        Route::get('/leaderboards/period/lifetime', [LeaderboardController::class, 'getAllTimeLeaderboard']);
        Route::get('/leaderboards/exam/{examId}', [LeaderboardController::class, 'getExamLeaderboard']);
        Route::get('/leaderboards/user/{userId}/positions', [LeaderboardController::class, 'getUserPositions']);
        Route::post('/leaderboards/generate', [LeaderboardController::class, 'generateFromExamAttempts']);
        Route::get('/leaderboards/statistics', [LeaderboardController::class, 'getStatistics']);
        Route::get('/leaderboards/date-range', [LeaderboardController::class, 'getByDateRange']);
        Route::get('/leaderboards/top-performers', [LeaderboardController::class, 'getTopPerformers']);

        // Telegram scholarship notifications (Full CRUD)
        Route::get('/telegram-scholarship-notifications', [TelegramScholarshipNotificationController::class, 'index']);
        Route::post('/telegram-scholarship-notifications', [TelegramScholarshipNotificationController::class, 'store']);
        Route::get('/telegram-scholarship-notifications/{notification}', [TelegramScholarshipNotificationController::class, 'show']);
        Route::put('/telegram-scholarship-notifications/{notification}', [TelegramScholarshipNotificationController::class, 'update']);
        Route::delete('/telegram-scholarship-notifications/{notification}', [TelegramScholarshipNotificationController::class, 'destroy']);
        Route::get('/telegram-scholarship-notifications/scholarship/{scholarshipId}', [TelegramScholarshipNotificationController::class, 'getByScholarship']);
        Route::get('/telegram-scholarship-notifications/type/{typeId}', [TelegramScholarshipNotificationController::class, 'getByScholarshipType']);
        Route::get('/telegram-scholarship-notifications/notification-type/{type}', [TelegramScholarshipNotificationController::class, 'getByNotificationType']);
        Route::get('/telegram-scholarship-notifications/priority/{priority}', [TelegramScholarshipNotificationController::class, 'getByPriority']);
        Route::get('/telegram-scholarship-notifications/sent', [TelegramScholarshipNotificationController::class, 'getSent']);
        Route::get('/telegram-scholarship-notifications/scheduled', [TelegramScholarshipNotificationController::class, 'getScheduled']);
        Route::get('/telegram-scholarship-notifications/failed', [TelegramScholarshipNotificationController::class, 'getFailed']);
        Route::get('/telegram-scholarship-notifications/sender/{senderId}', [TelegramScholarshipNotificationController::class, 'getBySender']);
        Route::get('/telegram-scholarship-notifications/search', [TelegramScholarshipNotificationController::class, 'search']);
        Route::get('/telegram-scholarship-notifications/statistics', [TelegramScholarshipNotificationController::class, 'getStatistics']);
        Route::get('/telegram-scholarship-notifications/dashboard', [TelegramScholarshipNotificationController::class, 'getDashboardOverview']);
        Route::post('/telegram-scholarship-notifications/{notification}/send', [TelegramScholarshipNotificationController::class, 'sendNotification']);
        Route::post('/telegram-scholarship-notifications/{notification}/schedule', [TelegramScholarshipNotificationController::class, 'scheduleNotification']);
        Route::post('/telegram-scholarship-notifications/{notification}/cancel', [TelegramScholarshipNotificationController::class, 'cancelNotification']);
        Route::post('/telegram-scholarship-notifications/{notification}/resend', [TelegramScholarshipNotificationController::class, 'resendNotification']);
        Route::post('/telegram-scholarship-notifications/{notification}/duplicate', [TelegramScholarshipNotificationController::class, 'duplicateNotification']);

        // Ads (Full CRUD)
        Route::apiResource('ads', AdController::class);

        // Leaderboard (Full CRUD)
        Route::apiResource('leaderboard', LeaderboardController::class);

        // Feedback (Full CRUD - TODO: Create FeedbackController)
        // Route::apiResource('feedback', FeedbackController::class);

        // Student activity logs - SPECIFIC routes MUST be defined BEFORE apiResource
        Route::get('/user-activity-logs/recent', [UserActivityLogController::class, 'getRecent']);
        Route::get('/user-activity-logs/date-range', [UserActivityLogController::class, 'getActivitiesByDateRange']);
        Route::get('/user-activity-logs/search', [UserActivityLogController::class, 'search']);
        Route::get('/user-activity-logs/statistics', [UserActivityLogController::class, 'getStatistics']);
        Route::get('/user-activity-logs/dashboard', [UserActivityLogController::class, 'getDashboardOverview']);
        Route::get('/user-activity-logs/student/{studentId}', [UserActivityLogController::class, 'getStudentLogs']);
        Route::get('/user-activity-logs/student/{studentId}/summary', [UserActivityLogController::class, 'getStudentSummary']);
        Route::get('/user-activity-logs/type/{type}', [UserActivityLogController::class, 'getByType']);
        Route::get('/user-activity-logs/session/{sessionId}', [UserActivityLogController::class, 'getActivitiesBySession']);

        // Student activity logs (Full CRUD) - MUST be after specific routes
        Route::apiResource('user-activity-logs', UserActivityLogController::class);

        // Student answers (Full CRUD)
        Route::apiResource('student-answers', StudentAnswerController::class);
        Route::get('/student-answers/student/{studentId}', [StudentAnswerController::class, 'getStudentAnswers']);
        Route::get('/student-answers/question/{questionId}', [StudentAnswerController::class, 'getAnswersForQuestion']);
        Route::get('/student-answers/exam-attempt/{examAttemptId}', [StudentAnswerController::class, 'getAnswersForExamAttempt']);
        Route::get('/student-answers/correct', [StudentAnswerController::class, 'getCorrectAnswers']);
        Route::get('/student-answers/incorrect', [StudentAnswerController::class, 'getIncorrectAnswers']);
        Route::get('/student-answers/confidence/{level}', [StudentAnswerController::class, 'getAnswersByConfidence']);
        Route::get('/student-answers/date-range', [StudentAnswerController::class, 'getAnswersByDateRange']);
        Route::get('/student-answers/search', [StudentAnswerController::class, 'search']);
        Route::get('/student-answers/statistics', [StudentAnswerController::class, 'getStatistics']);
        Route::get('/student-answers/student/{studentId}/performance', [StudentAnswerController::class, 'getStudentPerformance']);
        Route::get('/student-answers/dashboard', [StudentAnswerController::class, 'getDashboardOverview']);

        // Student exam preferences (Full CRUD)
        Route::apiResource('student-exam-preferences', StudentExamPreferenceController::class);
        Route::get('/student-exam-preferences/student/{studentId}', [StudentExamPreferenceController::class, 'getStudentPreferences']);
        Route::get('/student-exam-preferences/category/{categoryId}', [StudentExamPreferenceController::class, 'getByCategory']);
        Route::get('/student-exam-preferences/topic/{topicId}', [StudentExamPreferenceController::class, 'getByTopic']);
        Route::get('/student-exam-preferences/difficulty/{difficulty}', [StudentExamPreferenceController::class, 'getByDifficulty']);
        Route::get('/student-exam-preferences/exam-type/{examType}', [StudentExamPreferenceController::class, 'getByExamType']);
        Route::get('/student-exam-preferences/amount', [StudentExamPreferenceController::class, 'getByAmount']);
        Route::get('/student-exam-preferences/search', [StudentExamPreferenceController::class, 'search']);
        Route::get('/student-exam-preferences/statistics', [StudentExamPreferenceController::class, 'getStatistics']);
        Route::get('/student-exam-preferences/student/{studentId}/summary', [StudentExamPreferenceController::class, 'getStudentSummary']);
        Route::get('/student-exam-preferences/dashboard', [StudentExamPreferenceController::class, 'getDashboardOverview']);

        // Student scholarship preferences (Full CRUD)
        Route::apiResource('student-scholarship-preferences', StudentScholarshipPreferenceController::class);
        Route::get('/student-scholarship-preferences/student/{studentId}', [StudentScholarshipPreferenceController::class, 'getStudentPreferences']);
        Route::get('/student-scholarship-preferences/type/{typeId}', [StudentScholarshipPreferenceController::class, 'getByScholarshipType']);
        Route::get('/student-scholarship-preferences/education-level/{level}', [StudentScholarshipPreferenceController::class, 'getByEducationLevel']);
        Route::get('/student-scholarship-preferences/deadline-range/{range}', [StudentScholarshipPreferenceController::class, 'getByDeadlineRange']);
        Route::get('/student-scholarship-preferences/amount', [StudentScholarshipPreferenceController::class, 'getByAmount']);
        Route::get('/student-scholarship-preferences/search', [StudentScholarshipPreferenceController::class, 'search']);
        Route::get('/student-scholarship-preferences/statistics', [StudentScholarshipPreferenceController::class, 'getStatistics']);
        Route::get('/student-scholarship-preferences/student/{studentId}/summary', [StudentScholarshipPreferenceController::class, 'getStudentSummary']);
        Route::get('/student-scholarship-preferences/dashboard', [StudentScholarshipPreferenceController::class, 'getDashboardOverview']);
        Route::get('/student-scholarship-preferences/{id}/matching-scholarships', [StudentScholarshipPreferenceController::class, 'getMatchingScholarships']);
    }
    );

    // ==============================================================
    // 6. MULTI-ROLE ROUTES (Admin + Encoder + Teacher)
    // ==============================================================

    Route::middleware('roles:admin,encoder,teacher')->group(function () {
        // Content viewing
        Route::get('/content/questions', [QuestionController::class, 'index']);
        Route::get('/content/question-options', [QuestionOptionController::class, 'index']);
        Route::get('/content/exams', [ExamController::class, 'index']);
        Route::get('/content/exam-categories', [ExamCategoryController::class, 'index']);
        Route::get('/content/exams/{id}/questions', [ExamController::class, 'getWithQuestions']);
        // Route::get('/content/daily-quizzes', [DailyQuizController::class , 'index']); // TODO: Create DailyQuizController
        // Route::get('/content/daily-quiz-questions', [DailyQuizQuestionController::class , 'index']); // TODO: Create DailyQuizQuestionController

        // Scholarship types - additional endpoints
        Route::get('/scholarship-types/active', [ScholarshipTypeController::class, 'getActive']);
        Route::get('/scholarship-types/with-scholarships', [ScholarshipTypeController::class, 'getWithScholarships']);
        Route::get('/scholarship-types/search', [ScholarshipTypeController::class, 'search']);
        Route::get('/scholarship-types/statistics', [ScholarshipTypeController::class, 'getStatistics']);
        Route::get('/scholarship-types/dashboard', [ScholarshipTypeController::class, 'getDashboardOverview']);
        Route::get('/scholarship-types/status/{status}', [ScholarshipTypeController::class, 'getByStatus']);

        // Questions - additional endpoints
        Route::get('/questions/top-five', [QuestionController::class, 'getTopFive']);
        Route::get('/questions/topic/{topicId}', [QuestionController::class, 'getByTopic']);
        Route::get('/questions/type/{type}', [QuestionController::class, 'getByType']);
        Route::get('/questions/approved', [QuestionController::class, 'getApproved']);
        Route::get('/questions/pending', [QuestionController::class, 'getPending']);
        Route::get('/questions/creator/{creatorId}', [QuestionController::class, 'getByCreator']);
        Route::get('/questions/search', [QuestionController::class, 'search']);
        Route::get('/questions/with-options', [QuestionController::class, 'getWithOptions']);
        Route::get('/questions/without-options', [QuestionController::class, 'getWithoutOptions']);
        Route::get('/questions/statistics', [QuestionController::class, 'getStatistics']);
        Route::get('/questions/random', [QuestionController::class, 'getRandom']);
        Route::get('/questions/exam-prep', [QuestionController::class, 'getForExamPrep']);
        Route::post('/questions/bulk-approve', [QuestionController::class, 'bulkApprove']);
        Route::post('/questions/bulk-reject', [QuestionController::class, 'bulkReject']);

        // Question options - additional endpoints
        Route::get('/question-options/question/{questionId}', [QuestionOptionController::class, 'getByQuestion']);
        Route::get('/question-options/correct/{questionId}', [QuestionOptionController::class, 'getCorrectOptions']);
        Route::get('/question-options/incorrect/{questionId}', [QuestionOptionController::class, 'getIncorrectOptions']);
        Route::get('/question-options/exam/{questionId}', [QuestionOptionController::class, 'getForExam']);
        Route::get('/question-options/search', [QuestionOptionController::class, 'search']);
        Route::get('/question-options/statistics', [QuestionOptionController::class, 'getStatistics']);
        Route::get('/question-options/validate/{questionId}', [QuestionOptionController::class, 'validateQuestionOptions']);

        // Topics - additional endpoints
        Route::get('/topics/with-many-questions', [TopicController::class, 'getTopicsWithManyQuestions']);
        Route::get('/topics/{id}/questions', [TopicController::class, 'getTopicWithQuestions']);
        Route::get('/topics/search', [TopicController::class, 'search']);
        Route::get('/topics/active', [TopicController::class, 'getActive']);
        Route::get('/topics/difficulty/{difficulty}', [TopicController::class, 'getByDifficulty']);
        Route::get('/topics/has-questions', [TopicController::class, 'getTopicsWithQuestions']);
        Route::get('/topics/dashboard', [TopicController::class, 'getDashboardOverview']);

        // Exams - additional endpoints
        Route::post('/exams/from-topic', [ExamController::class, 'createFromTopic']);
        Route::get('/exams/statistics', [ExamController::class, 'getWithStatistics']);
        Route::get('/exams/search', [ExamController::class, 'search']);
        Route::get('/exams/category/{categoryId}', [ExamController::class, 'getByCategory']);
        Route::get('/exams/type/{type}', [ExamController::class, 'getByType']);
        Route::get('/exams/topic/{topicId}/category/{categoryId}/questions', [ExamController::class, 'getQuestionsByTopicAndCategory']);
        Route::get('/exams/questions/by-title/{title}', [ExamController::class, 'getQuestionsByExamTitle']);
        Route::get('/exams/{examId}/questions/by-topic', [ExamController::class, 'getQuestionsByTopicForExam']);
        Route::get('/exams/category/{categoryId}/top-topics', [ExamController::class, 'getTopTopicsByCategory']);
        Route::get('/exams/questions-by-topic', [ExamController::class, 'getQuestionsWithSameTopicAcrossExams']);
        Route::get('/exams/topics-with-counts', [ExamController::class, 'getTopicsWithExamCounts']);
        Route::post('/exams/from-questions', [ExamController::class, 'createFromQuestions']);
        Route::get('/exams/available', [ExamController::class, 'getAvailableExams']);
        Route::get('/exams/dashboard', [ExamController::class, 'getDashboardOverview']);
        Route::get('/exams/creator/{userId}', [ExamController::class, 'getByCreator']);
        Route::get('/exams/by-questions', [ExamController::class, 'getByQuestionCount']);
        Route::get('/exams/{id}/questions', [ExamController::class, 'getWithQuestions']);
        Route::get('/exams/{id}/statistics', [ExamController::class, 'getPerformanceStatistics']);
        Route::get('/exams/{id}/question-analytics', [ExamAttemptController::class, 'getQuestionAnalytics']);
        Route::get('/exams/daily-quizzes', [ExamController::class, 'getDailyQuizzes']);

        // Topics - additional endpoints
        Route::get('/topics/category/{categoryId}', [TopicController::class, 'getByCategory']);
        Route::get('/topics/difficulty/{difficulty}', [TopicController::class, 'getByDifficulty']);
        Route::get('/topics/active', [TopicController::class, 'getActive']);
        Route::get('/topics/search', [TopicController::class, 'search']);
        Route::get('/topics/statistics', [TopicController::class, 'getStatistics']);
        Route::get('/topics/dashboard', [TopicController::class, 'getDashboardOverview']);

        // View individual resources
        Route::apiResource('questions', QuestionController::class)->only(['show']);
        Route::apiResource('question-options', QuestionOptionController::class)->only(['show']);
        Route::apiResource('exams', ExamController::class)->only(['show']);
        // Route::apiResource('daily-quizzes', DailyQuizController::class)->only(['show']); // TODO: Create DailyQuizController
        // Route::apiResource('daily-quiz-questions', DailyQuizQuestionController::class)->only(['show']); // TODO: Create DailyQuizQuestionController

        // Blog management (create/edit)
        Route::post('/posts', [PostController::class, 'store']);
        Route::put('/posts/{id}', [PostController::class, 'update']);
        Route::delete('/posts/{id}', [PostController::class, 'destroy']);
        // Admin: Get all posts without pagination (for select boxes etc.)
        Route::get('/posts/all', [PostController::class, 'all']);
        // Admin: Get paginated posts for admin panel
        Route::get('/admin/posts', [PostController::class, 'adminIndex']);
        // Admin: Get a single post for editing
        Route::get('/admin/posts/{id}', [PostController::class, 'adminShow']);
        Route::post('/posts/upload-image', [PostController::class, 'uploadImage']);

        // Post Image Management
        Route::post('/posts/{postId}/images', [PostController::class, 'addImages']);
        Route::put('/posts/{postId}/images/{imageId}', [PostController::class, 'updateImage']);
        Route::delete('/posts/{postId}/images/{imageId}', [PostController::class, 'deleteImage']);
        Route::post('/posts/{postId}/images/reorder', [PostController::class, 'reorderImages']);
        Route::get('/posts/{postId}/images', [PostController::class, 'getImages']);

        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{id}', [CategoryController::class, 'update']);
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);
        Route::post('/tags', [TagController::class, 'store']);
        Route::put('/tags/{id}', [TagController::class, 'update']);
        Route::delete('/tags/{id}', [TagController::class, 'destroy']);
        Route::post('/posts/{postId}/media', [PostMediaController::class, 'store']);
        Route::put('/post-media/{id}', [PostMediaController::class, 'update']);
        Route::delete('/post-media/{id}', [PostMediaController::class, 'destroy']);
    }
    );

    // ==============================================================
    // 7. MULTI-ROLE ROUTES (Admin + Student + Teacher)
    // ==============================================================

    Route::middleware('roles:admin,student,teacher')->group(function () {
        // Reports and analytics
        Route::get('/reports/performance', [AdminController::class, 'getDashboardStats']);

        // Student Performance & Challenge
        Route::get('/performance/me', [StudentPerformanceController::class, 'getMyPerformance']);
        Route::get('/performance/student/{studentId}', [StudentPerformanceController::class, 'getStudentPerformance']);
        Route::get('/performance/challenge', [StudentPerformanceController::class, 'getMyChallengeQuestions']);
        Route::get('/performance/topics/search', [StudentPerformanceController::class, 'searchMyTopicPerformance']);
        Route::get('/performance/question-types', [StudentPerformanceController::class, 'getQuestionTypeAnalysis']);

        // View exam attempts (admin) / own attempts (student via secure route)
        Route::apiResource('exam-attempts', ExamAttemptController::class)->only(['show']);
        Route::apiResource('student-answers', StudentAnswerController::class)->only(['show']);
    }
    );

    // ==============================================================
    // 8. ALL AUTHENTICATED USERS (admin, encoder, student, teacher)
    // ==============================================================

    Route::middleware('roles:admin,encoder,student,teacher')->group(function () {
        // Exam categories (additional read endpoints for authenticated users)
        Route::get('/exam-categories/search', [ExamCategoryController::class, 'search']);
        Route::get('/exam-categories/name/{name}', [ExamCategoryController::class, 'getByName']);
        Route::get('/exam-categories/topics-questions', [ExamCategoryController::class, 'getWithTopicsAndQuestions']);
        Route::get('/exam-categories/exams-questions', [ExamCategoryController::class, 'getWithExamsAndQuestions']);
        Route::get('/exam-categories/available-exams', [ExamCategoryController::class, 'getWithAvailableExams']);
        Route::get('/exam-categories/dashboard', [ExamCategoryController::class, 'getDashboardOverview']);
        Route::get('/exam-categories/{id}/statistics', [ExamCategoryController::class, 'getPerformanceStatistics']);

        // Topics (read)
        Route::get('/topics', [TopicController::class, 'index']);
        Route::get('/topics/{id}', [TopicController::class, 'show']);

        // Scholarship types (read)
        Route::get('/scholarship-types', [ScholarshipTypeController::class, 'index']);
        Route::get('/scholarship-types/{id}', [ScholarshipTypeController::class, 'show']);

        // Daily quiz answers (read - TODO: Create DailyQuizAnswerController)
        // Route::get('/daily-quiz-answers', [DailyQuizAnswerController::class , 'index']);
        // Route::get('/daily-quiz-answers/{id}', [DailyQuizAnswerController::class , 'show']);
        // Route::get('/daily-quiz-answers/student/{studentId}', [DailyQuizAnswerController::class , 'getStudentAnswers']);

        // Feedback (create/read - TODO: Create FeedbackController)
        // Route::post('/feedback', [FeedbackController::class , 'store']);
        // Route::get('/feedback/user/{userId}', [FeedbackController::class , 'getUserFeedback']);
        // Route::get('/feedback/exam/{examId}', [FeedbackController::class , 'getExamFeedback']);
        // Route::get('/feedback/question/{questionId}', [FeedbackController::class , 'getQuestionFeedback']);

        // Activity logs (create/read)
        Route::post('/activities/log', [UserActivityLogController::class, 'store']);
        Route::get('/activities/recent', [UserActivityLogController::class, 'getRecent']);
        Route::get('/activities/student/{studentId}', [UserActivityLogController::class, 'getStudentLogs']);
        Route::get('/activities/type/{type}', [UserActivityLogController::class, 'getByType']);

        // Notifications
        Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index']);
        Route::get('/notifications/unread-count', [\App\Http\Controllers\NotificationController::class, 'unreadCount']);
        Route::put('/notifications/{id}/mark-as-read', [\App\Http\Controllers\NotificationController::class, 'markAsRead']);
        Route::put('/notifications/mark-all-as-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead']);
        Route::delete('/notifications/{id}', [\App\Http\Controllers\NotificationController::class, 'destroy']);

        // Leaderboards (read)
        Route::get('/leaderboard', [LeaderboardController::class, 'index']);
        Route::get('/leaderboard/daily', [LeaderboardController::class, 'getDailyLeaderboard']);
        Route::get('/leaderboard/weekly', [LeaderboardController::class, 'getWeeklyLeaderboard']);
        Route::get('/leaderboard/monthly', [LeaderboardController::class, 'getMonthlyLeaderboard']);
        Route::get('/leaderboard/yearly', [LeaderboardController::class, 'getYearlyLeaderboard']);
        Route::get('/leaderboard/all-time', [LeaderboardController::class, 'getAllTimeLeaderboard']);
        Route::get('/leaderboard/lifetime', [LeaderboardController::class, 'getAllTimeLeaderboard']);
        Route::get('/leaderboard/exam/{examId}', [LeaderboardController::class, 'getExamLeaderboard']);
        Route::get('/leaderboard/user/{userId}', [LeaderboardController::class, 'getUserPositions']);
        Route::get('/leaderboard/top', [LeaderboardController::class, 'getTopPerformers']);
        Route::get('/leaderboard/{id}', [LeaderboardController::class, 'show']);

        // Quiz category leaderboards (NEW)
        Route::get('/leaderboard/quiz/category/{categoryId}', [LeaderboardController::class, 'getQuizCategoryLeaderboard']);
        Route::get('/leaderboard/quiz/slug/{slug}', [LeaderboardController::class, 'getQuizLeaderboardBySlug']);
        Route::get('/leaderboard/quiz/category/{categoryId}/user/{userId}', [LeaderboardController::class, 'getUserQuizRank']);

        // Blog interactions (like/comment)
        Route::post('/posts/{postId}/like', [LikeController::class, 'toggle']);
        Route::get('/posts/{postId}/like/check', [LikeController::class, 'check']);
        Route::get('/posts/{postId}/likes', [LikeController::class, 'index']);
        Route::post('/posts/{postId}/comments', [CommentController::class, 'store']);
        Route::put('/comments/{id}', [CommentController::class, 'update']);
        Route::delete('/comments/{id}', [CommentController::class, 'destroy']);

        // Payments (initialize/view own)
        Route::post('/payments/initialize', [PaymentController::class, 'initialize']);
        Route::get('/user/payments', [PaymentController::class, 'userPayments']);

        // ==============================================================
        // 9. SUBSCRIPTION & PREMIUM ROUTES
        // ==============================================================

        // User payment flow
        Route::post('/payments/initiate', [PaymentController::class, 'initiate']);
        Route::post('/payments/upload-proof', [PaymentController::class, 'uploadProof']);
        Route::get('/payments/my', [PaymentController::class, 'myPayments']);

        // User subscription
        Route::get('/subscriptions/my', [SubscriptionController::class, 'mySubscription']);

        // Public plans
        Route::get('/plans', [PlanController::class, 'index']);
    }
    );

    // ==============================================================
    // ADMIN SUBSCRIPTION MANAGEMENT ROUTES
    // ==============================================================

    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
        // System Settings
        Route::get('/admin/settings', [AdminController::class, 'getSettings']);
        Route::put('/admin/settings', [AdminController::class, 'updateSettings']);

        // Subscription Plan management
        Route::get('/admin/subscription-plans', [PlanController::class, 'adminIndex']);
        Route::post('/admin/subscription-plans', [PlanController::class, 'store']);
        Route::put('/admin/subscription-plans/{id}', [PlanController::class, 'update']);
        Route::delete('/admin/subscription-plans/{id}', [PlanController::class, 'destroy']);

        // Payment management
        Route::get('/admin/payments', [PaymentController::class, 'index']);
        Route::get('/admin/payments/pending', [PaymentController::class, 'pending']);
        Route::post('/admin/payments/{id}/approve', [PaymentController::class, 'approve']);
        Route::post('/admin/payments/{id}/reject', [PaymentController::class, 'reject']);

        // User premium control
        Route::post('/admin/users/{id}/make-premium', [SubscriptionController::class, 'makePremium']);
        Route::post('/admin/users/{id}/remove-premium', [SubscriptionController::class, 'removePremium']);
        Route::post('/admin/users/{id}/giveaway', [SubscriptionController::class, 'giveaway']);

        // Subscription management
        Route::get('/admin/subscriptions', [SubscriptionController::class, 'index']);
        Route::get('/admin/users/{id}/subscriptions', [SubscriptionController::class, 'userSubscriptions']);
        Route::get('/admin/revenue', [SubscriptionController::class, 'revenue']);
        // premium-users route handled by AdminController to avoid conflicts
    }
    );
});

Route::get('/fix-topics-seeder', function () {
    // Scaffold Categories
    $catMaths = \App\Models\ExamCategory::firstOrCreate(['category_name' => 'Mathematics'], ['description' => 'Math', 'is_active' => true]);
    $catScience = \App\Models\ExamCategory::firstOrCreate(['category_name' => 'Science'], ['description' => 'Scientific subjects', 'is_active' => true]);
    $catLanguage = \App\Models\ExamCategory::firstOrCreate(['category_name' => 'Languages'], ['description' => 'Language Studies', 'is_active' => true]);

    $topics = \App\Models\Topic::all();

    foreach ($topics as $index => $topic) {
        $category = $index % 3 == 0 ? $catMaths : ($index % 3 == 1 ? $catScience : $catLanguage);

        $exam = \App\Models\Exam::firstOrCreate(
            ['exam_title' => $topic->topic_name.' Final Assessment'],
            [
                'category_id' => $category->id,
                'description' => 'Assessment for '.$topic->topic_name,
                'total_time' => 30,
                'exam_type' => 'real',
                'is_active' => true,
            ]
        );

        $questions = $topic->questions;
        if ($questions->isEmpty()) {
            for ($i = 1; $i <= 5; $i++) {
                $q = \App\Models\Question::create([
                    'topic_id' => $topic->id,
                    'question_text' => 'Demo diff question '.$i.' for '.$topic->topic_name,
                    'question_type' => 'multiple_choice',
                    'approved' => true,
                    'points' => 1,
                ]);
                \App\Models\ExamQuestion::create([
                    'exam_id' => $exam->id,
                    'question_id' => $q->id,
                    'points' => 1,
                    'order' => $i,
                ]);
            }
        } else {
            foreach ($questions as $idx => $q) {
                \App\Models\ExamQuestion::firstOrCreate([
                    'exam_id' => $exam->id,
                    'question_id' => $q->id,
                ], [
                    'points' => 1,
                    'order' => $idx + 1,
                ]);
            }
        }
    }

    return response()->json(['message' => 'Seeded Hierarchy Successfully!']);
});
