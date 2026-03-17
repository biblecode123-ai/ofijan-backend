<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ExamCategoryController;
use App\Http\Controllers\TopicController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuestionOptionController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ExamQuestionController;
use App\Http\Controllers\ExamAttemptController;
use App\Http\Controllers\StudentAnswerController;
use App\Http\Controllers\ScholarshipTypeController;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\DailyQuizController;
use App\Http\Controllers\DailyQuizQuestionController;
use App\Http\Controllers\DailyQuizAnswerController;
use App\Http\Controllers\StudentScholarshipPreferenceController;
use App\Http\Controllers\StudentExamPreferenceController;
use App\Http\Controllers\StudentActivityLogController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\AdController;
use App\Http\Controllers\TelegramCampaignController;
use App\Http\Controllers\TelegramScholarshipNotificationController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\PublicExamController;
use App\Http\Controllers\TutorController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostMediaController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\FeatureSettingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public routes (no authentication required)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Password reset routes (no auth required) - rate limited to prevent abuse
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->middleware('throttle:5,1');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:10,1');

// Protected test route - only in non-production (DISABLED - exposes mail config)
// Route::get('/test-email', function (Request $request) { ... });

// Google OAuth routes
Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback']);

// Public exam routes (guest and non-premium users)
Route::get('/exams/public', [PublicExamController::class, 'index']);
Route::get('/exams/public/categories', [PublicExamController::class, 'getCategories']);
Route::get('/exams/public/category/{categoryId}', [PublicExamController::class, 'getByCategory']);
Route::get('/exams/public/{id}', [PublicExamController::class, 'show']);
Route::get('/exams/public/{id}/questions', [PublicExamController::class, 'getQuestions']);
Route::post('/exams/public/{id}/start', [PublicExamController::class, 'startAttempt']);
Route::post('/exams/public/attempt/{id}/submit', [PublicExamController::class, 'submitAttempt']);

// Tutor Marketplace routes (public)
Route::get('/tutors/marketplace', [TutorController::class, 'getMarketplace']);
Route::get('/tutors', [TutorController::class, 'getTutors']);

// Blog/Posts Public Routes
// Get all published posts
Route::get('/posts', [PostController::class, 'index']);
// Get single post by slug
Route::get('/posts/{slug}', [PostController::class, 'show']);
// Get featured posts for homepage
Route::get('/posts/featured', [PostController::class, 'featured']);
// Get related posts
Route::get('/posts/{slug}/related', [PostController::class, 'related']);

// Categories - Public
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{slug}', [CategoryController::class, 'show']);

// Tags - Public
Route::get('/tags', [TagController::class, 'index']);
Route::get('/tags/{slug}', [TagController::class, 'show']);

// Post Media - Public
Route::get('/posts/{postId}/media', [PostMediaController::class, 'index']);

// Post Comments - Public (view only)
Route::get('/posts/{postId}/comments', [CommentController::class, 'index']);

// Payment routes - Public (verification and webhook)
Route::get('/payments/public-key', [PaymentController::class, 'getPublicKey']);
Route::get('/payments/verify/{reference}', [PaymentController::class, 'verify']);
Route::post('/payments/webhook', [PaymentController::class, 'webhook']);

// Feature settings - Public
Route::get('/features/active', [FeatureSettingController::class, 'active']);
Route::get('/features/{feature_name}', [FeatureSettingController::class, 'show']);

// Public Scholarship routes (no authentication required)
// GET requests - anyone can browse scholarships
Route::get('/scholarships', [ScholarshipController::class, 'index']);
Route::get('/scholarships/{id}', [ScholarshipController::class, 'show']);

// Protected routes (authentication required)
Route::middleware(['sanctum', 'auth:api'])->group(function () {
    // Authentication routes - All authenticated users
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/logout-all', [AuthController::class, 'logoutAll']);
    
    // Google account linking (authenticated users)
    Route::get('/auth/google/link', [GoogleAuthController::class, 'linkGoogleAccount']);
    Route::get('/auth/google/link/callback', [GoogleAuthController::class, 'handleLinkCallback']);
    Route::post('/auth/google/unlink', [GoogleAuthController::class, 'unlinkGoogleAccount']);
    Route::post('/auth/google/check', [GoogleAuthController::class, 'checkGoogleLink']);
    
    // Student only routes
    Route::middleware('role:student')->group(function () {
        // Student-specific endpoints will go here
        Route::get('/student/dashboard', function () {
            return response()->json(['message' => 'Student dashboard accessible']);
        });
        
        // Student can view their own exam attempts and answers
        Route::get('/student/exam-attempts', [ExamAttemptController::class, 'studentAttempts']);
        Route::get('/student/answers', [StudentAnswerController::class, 'studentAnswers']);
        Route::post('/student/answers/submit', [StudentAnswerController::class, 'submitAnswer']);
        
        // Tutor marketplace - Student routes
        Route::post('/tutors/profile', [TutorController::class, 'createProfile']);
        Route::get('/tutors/profile/{studentId}', [TutorController::class, 'getProfile']);
        Route::get('/messages/{userId}', [TutorController::class, 'getMessages']);
        Route::post('/messages/send', [TutorController::class, 'sendMessage']);
        Route::put('/messages/{id}/read', [TutorController::class, 'markMessageAsRead']);
    });
    
    // Encoder only routes
    Route::middleware('role:encoder')->group(function () {
        // Encoder-specific endpoints for managing questions, exams, etc.
        Route::get('/encoder/dashboard', function () {
            return response()->json(['message' => 'Encoder dashboard accessible']);
        });
        
        // Scholarship management - Encoder can create, edit, delete scholarships
        Route::apiResource('scholarships', ScholarshipController::class)->except(['index', 'show']);
        Route::put('/scholarships/{id}/activate', [ScholarshipController::class, 'activate']);
        Route::put('/scholarships/{id}/deactivate', [ScholarshipController::class, 'deactivate']);
        
        // Content management - Encoder can create and edit
        Route::apiResource('questions', QuestionController::class)->except(['index', 'show']);
        Route::apiResource('question-options', QuestionOptionController::class)->except(['index', 'show']);
        Route::apiResource('exams', ExamController::class)->except(['index', 'show']);
        Route::apiResource('exam-questions', ExamQuestionController::class)->except(['index', 'show']);
        Route::apiResource('daily-quizzes', DailyQuizController::class)->except(['index', 'show']);
        Route::apiResource('daily-quiz-questions', DailyQuizQuestionController::class)->except(['index', 'show']);
        
        // Encoder can view all exam attempts and answers
        Route::get('/exam-attempts', [ExamAttemptController::class, 'index']);
        Route::get('/answers', [StudentAnswerController::class, 'index']);
        
        // Exam attempt additional endpoints
        Route::get('/exam-attempts/student/{studentId}', [ExamAttemptController::class, 'studentAttempts']);
        Route::get('/exam-attempts/exam/{examId}', [ExamAttemptController::class, 'examAttempts']);
        Route::get('/exam-attempts/ongoing', [ExamAttemptController::class, 'getOngoingAttempts']);
        Route::get('/exam-attempts/statistics/{examId}', [ExamAttemptController::class, 'getExamStatistics']);
        Route::get('/exam-attempts/performance/{studentId}', [ExamAttemptController::class, 'getStudentPerformance']);
        Route::post('/exam-attempts/start', [ExamAttemptController::class, 'startExam']);
        Route::post('/exam-attempts/{id}/submit', [ExamAttemptController::class, 'submitExam']);
        Route::post('/exam-attempts/{id}/abandon', [ExamAttemptController::class, 'abandonAttempt']);
        Route::get('/exam-attempts/{id}/result', [ExamAttemptController::class, 'getResult']);
    });
    
    // Admin only routes
    Route::middleware('role:admin')->group(function () {
        // Full user management - Admin only
        Route::apiResource('users', UserController::class);
        
        // Admin dashboard
        Route::get('/admin/dashboard', function () {
            return response()->json(['message' => 'Admin dashboard accessible']);
        });
        
        // Admin tutor marketplace management
        Route::get('/admin/showcased-students', [TutorController::class, 'getShowcasedStudents']);
        Route::post('/admin/showcased-students', [TutorController::class, 'createShowcase']);
        Route::put('/admin/showcased-students/{id}', [TutorController::class, 'updateShowcase']);
        Route::delete('/admin/showcased-students/{id}', [TutorController::class, 'deleteShowcase']);
        
        // Admin feedback management
        Route::put('/feedback/{id}', [FeedbackController::class, 'update']);
        Route::delete('/feedback/{id}', [FeedbackController::class, 'destroy']);
        Route::put('/feedback/{id}/status', [FeedbackController::class, 'updateStatus']);
        
        // Admin leaderboard management
        Route::post('/leaderboard', [LeaderboardController::class, 'store']);
        Route::put('/leaderboard/{id}', [LeaderboardController::class, 'update']);
        Route::delete('/leaderboard/{id}', [LeaderboardController::class, 'destroy']);
        Route::get('/leaderboard/date-range', [LeaderboardController::class, 'getByDateRange']);
        
        // System management endpoints
        Route::get('/admin/stats', function () {
            return response()->json(['message' => 'System statistics accessible']);
        });
        
        // Full CRUD for all resources - Admin only
        Route::apiResource('exam-categories', ExamCategoryController::class);
        Route::apiResource('topics', TopicController::class);
        Route::apiResource('scholarship-types', ScholarshipTypeController::class);
        Route::apiResource('scholarships', ScholarshipController::class);
        Route::apiResource('questions', QuestionController::class);
        Route::apiResource('question-options', QuestionOptionController::class);
        Route::apiResource('exams', ExamController::class);
        Route::apiResource('exam-questions', ExamQuestionController::class);
        Route::apiResource('daily-quizzes', DailyQuizController::class);
        // Additional daily quiz endpoints
        Route::get('/daily-quizzes/today', [DailyQuizController::class, 'getTodayQuizzes']);
        Route::get('/daily-quizzes/by-date-range', [DailyQuizController::class, 'getQuizzesByDateRange']);
        Route::get('/daily-quizzes/category/{categoryId}', [DailyQuizController::class, 'getQuizzesByCategory']);
        Route::get('/daily-quizzes/topic/{topicId}', [DailyQuizController::class, 'getQuizzesByTopic']);
        Route::get('/daily-quizzes/statistics', [DailyQuizController::class, 'getStatistics']);
        Route::post('/daily-quizzes/from-exam', [DailyQuizController::class, 'createFromExam']);
        Route::post('/daily-quizzes/from-topic', [DailyQuizController::class, 'createFromTopic']);
        Route::post('/daily-quizzes/{id}/publish', [DailyQuizController::class, 'publish']);
        Route::post('/daily-quizzes/{id}/send-telegram', [DailyQuizController::class, 'sendViaTelegram']);
        Route::get('/daily-quizzes/available-questions', [DailyQuizController::class, 'getAvailableQuestions']);
        Route::post('/daily-quizzes/create-questions', [DailyQuizController::class, 'createQuizQuestions']);
        Route::post('/daily-quizzes/add-questions', [DailyQuizController::class, 'addQuestionsToQuiz']);
        Route::post('/daily-quizzes/{id}/submit', [DailyQuizController::class, 'submitQuiz']);
        Route::get('/daily-quizzes/{id}/leaderboard', [DailyQuizController::class, 'getQuizLeaderboard']);
        Route::apiResource('daily-quiz-questions', DailyQuizQuestionController::class);
        Route::apiResource('daily-quiz-answers', DailyQuizAnswerController::class);
        
        // Admin scholarship type management
        Route::put('/scholarship-types/{id}/activate', [ScholarshipTypeController::class, 'activate']);
        Route::put('/scholarship-types/{id}/deactivate', [ScholarshipTypeController::class, 'deactivate']);
        
        // Admin scholarship management
        Route::put('/scholarships/{id}/activate', [ScholarshipController::class, 'activate']);
        Route::put('/scholarships/{id}/deactivate', [ScholarshipController::class, 'deactivate']);
        
        // Admin question management
        Route::put('/questions/{id}/approve', [QuestionController::class, 'approve']);
        Route::put('/questions/{id}/reject', [QuestionController::class, 'reject']);
        Route::apiResource('telegram-campaigns', TelegramCampaignController::class);
        // Telegram Scholarship Notifications - explicit routes to avoid long parameter names
        Route::get('/telegram-scholarship-notifications', [TelegramScholarshipNotificationController::class, 'index']);
        Route::post('/telegram-scholarship-notifications', [TelegramScholarshipNotificationController::class, 'store']);
        Route::get('/telegram-scholarship-notifications/{notification}', [TelegramScholarshipNotificationController::class, 'show']);
        Route::put('/telegram-scholarship-notifications/{notification}', [TelegramScholarshipNotificationController::class, 'update']);
        Route::delete('/telegram-scholarship-notifications/{notification}', [TelegramScholarshipNotificationController::class, 'destroy']);
        Route::apiResource('ads', AdController::class);
        Route::apiResource('leaderboard', LeaderboardController::class);
        Route::apiResource('feedback', FeedbackController::class);
        
        // Student Activity Logs
        Route::apiResource('student-activity-logs', StudentActivityLogController::class);
        Route::get('/student-activity-logs/student/{studentId}', [StudentActivityLogController::class, 'getStudentLogs']);
        Route::get('/student-activity-logs/type/{type}', [StudentActivityLogController::class, 'getByType']);
        Route::get('/student-activity-logs/date-range', [StudentActivityLogController::class, 'getActivitiesByDateRange']);
        Route::get('/student-activity-logs/recent', [StudentActivityLogController::class, 'getRecentActivities']);
        Route::get('/student-activity-logs/session/{sessionId}', [StudentActivityLogController::class, 'getActivitiesBySession']);
        Route::get('/student-activity-logs/search', [StudentActivityLogController::class, 'search']);
        Route::get('/student-activity-logs/statistics', [StudentActivityLogController::class, 'getStatistics']);
        Route::get('/student-activity-logs/student/{studentId}/summary', [StudentActivityLogController::class, 'getStudentSummary']);
        Route::get('/student-activity-logs/dashboard', [StudentActivityLogController::class, 'getDashboardOverview']);
        
        // Student Answers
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
        
        // Student Exam Preferences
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
        
        // Student Scholarship Preferences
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
        
        // Telegram Campaigns additional endpoints
        Route::get('/telegram-campaigns/type/{campaignType}', [TelegramCampaignController::class, 'getByType']);
        Route::get('/telegram-campaigns/audience/{targetAudience}', [TelegramCampaignController::class, 'getByTargetAudience']);
        Route::get('/telegram-campaigns/active', [TelegramCampaignController::class, 'getActive']);
        Route::get('/telegram-campaigns/scheduled', [TelegramCampaignController::class, 'getScheduled']);
        Route::get('/telegram-campaigns/sent', [TelegramCampaignController::class, 'getSent']);
        Route::get('/telegram-campaigns/creator/{creatorId}', [TelegramCampaignController::class, 'getByCreator']);
        Route::get('/telegram-campaigns/search', [TelegramCampaignController::class, 'search']);
        Route::get('/telegram-campaigns/statistics', [TelegramCampaignController::class, 'getStatistics']);
        Route::get('/telegram-campaigns/dashboard', [TelegramCampaignController::class, 'getDashboardOverview']);
        Route::post('/telegram-campaigns/{id}/send', [TelegramCampaignController::class, 'sendCampaign']);
        Route::post('/telegram-campaigns/{id}/schedule', [TelegramCampaignController::class, 'scheduleCampaign']);
        Route::post('/telegram-campaigns/{id}/cancel', [TelegramCampaignController::class, 'cancelCampaign']);
        Route::post('/telegram-campaigns/{id}/duplicate', [TelegramCampaignController::class, 'duplicateCampaign']);
        
        // Telegram Scholarship Notifications additional endpoints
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
        
        // Topics additional endpoints
        Route::get('/topics/category/{categoryId}', [TopicController::class, 'getByCategory']);
        Route::get('/topics/difficulty/{difficulty}', [TopicController::class, 'getByDifficulty']);
        Route::get('/topics/active', [TopicController::class, 'getActive']);
        Route::get('/topics/search', [TopicController::class, 'search']);
        Route::get('/topics/statistics', [TopicController::class, 'getStatistics']);
        Route::get('/topics/dashboard', [TopicController::class, 'getDashboardOverview']);
        Route::post('/topics/{id}/activate', [TopicController::class, 'activate']);
        Route::post('/topics/{id}/deactivate', [TopicController::class, 'deactivate']);
        Route::get('/topics/with-questions-count', [TopicController::class, 'getWithQuestionsCount']);
        Route::post('/topics/by-tags', [TopicController::class, 'getByTags']);
        Route::get('/topics/{id}/analytics', [TopicController::class, 'getWithAnalytics']);
        // Questions by topic endpoints
        Route::get('/topics/{id}/questions', [TopicController::class, 'getQuestions']);
        Route::get('/topics/{id}/questions/approved', [TopicController::class, 'getApprovedQuestions']);
        Route::get('/topics/{id}/questions/difficulty/{difficulty}', [TopicController::class, 'getQuestionsByDifficulty']);

        // Payment settings - Admin only
        Route::get('/admin/payment-settings', [PaymentController::class, 'getSettings']);
        Route::post('/admin/payment-settings', [PaymentController::class, 'storeSetting']);
        Route::put('/admin/payment-settings/{id}', [PaymentController::class, 'updateSetting']);
        Route::delete('/admin/payment-settings/{id}', [PaymentController::class, 'deleteSetting']);

        // Feature settings - Admin only
        Route::get('/admin/feature-settings', [FeatureSettingController::class, 'index']);
        Route::post('/admin/feature-settings', [FeatureSettingController::class, 'store']);
        Route::put('/admin/feature-settings/{id}', [FeatureSettingController::class, 'update']);
        Route::delete('/admin/feature-settings/{id}', [FeatureSettingController::class, 'destroy']);
        Route::post('/admin/feature-settings/{id}/toggle', [FeatureSettingController::class, 'toggle']);
        Route::post('/admin/feature-settings/{id}/set-premium', [FeatureSettingController::class, 'setPremium']);
        Route::post('/admin/feature-settings/{id}/set-free', [FeatureSettingController::class, 'setFree']);
        Route::post('/admin/feature-settings/seed-defaults', [FeatureSettingController::class, 'seedDefaults']);
    });
    
    // Multi-role routes (Admin and Encoder)
    Route::middleware('roles:admin,encoder')->group(function () {
        // Content management that both admin and encoder can access
        Route::get('/content/questions', [QuestionController::class, 'index']);
        Route::get('/content/question-options', [QuestionOptionController::class, 'index']);
        Route::get('/content/exams', [ExamController::class, 'index']);
        Route::get('/content/exam-questions', [ExamQuestionController::class, 'index']);
        Route::get('/content/daily-quizzes', [DailyQuizController::class, 'index']);
        Route::get('/content/daily-quiz-questions', [DailyQuizQuestionController::class, 'index']);
        
        // Scholarship type additional endpoints
        Route::get('/scholarship-types/active', [ScholarshipTypeController::class, 'getActive']);
        Route::get('/scholarship-types/with-scholarships', [ScholarshipTypeController::class, 'getWithScholarships']);
        Route::get('/scholarship-types/search', [ScholarshipTypeController::class, 'search']);
        Route::get('/scholarship-types/statistics', [ScholarshipTypeController::class, 'getStatistics']);
        Route::get('/scholarship-types/dashboard', [ScholarshipTypeController::class, 'getDashboardOverview']);
        Route::get('/scholarship-types/status/{status}', [ScholarshipTypeController::class, 'getByStatus']);
        
        // Question additional endpoints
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
        
        // Question option additional endpoints
        Route::get('/question-options/question/{questionId}', [QuestionOptionController::class, 'getByQuestion']);
        Route::get('/question-options/correct/{questionId}', [QuestionOptionController::class, 'getCorrectOptions']);
        Route::get('/question-options/incorrect/{questionId}', [QuestionOptionController::class, 'getIncorrectOptions']);
        Route::get('/question-options/exam/{questionId}', [QuestionOptionController::class, 'getForExam']);
        Route::get('/question-options/search', [QuestionOptionController::class, 'search']);
        Route::get('/question-options/statistics', [QuestionOptionController::class, 'getStatistics']);
        Route::get('/question-options/validate/{questionId}', [QuestionOptionController::class, 'validateQuestionOptions']);
        Route::get('/question-options/with-images', [QuestionOptionController::class, 'getWithImages']);
        Route::post('/question-options/bulk-create', [QuestionOptionController::class, 'bulkCreate']);
        Route::post('/question-options/bulk-delete', [QuestionOptionController::class, 'bulkDelete']);
        Route::post('/question-options/set-correct', [QuestionOptionController::class, 'setCorrectOption']);
        
        // Exam additional endpoints
        Route::get('/exams/statistics', [ExamController::class, 'getWithStatistics']);
        Route::get('/exams/search', [ExamController::class, 'search']);
        Route::get('/exams/category/{categoryId}', [ExamController::class, 'getByCategory']);
        Route::get('/exams/type/{type}', [ExamController::class, 'getByType']);
        // New endpoints for questions by topic
        Route::get('/exams/topic/{topicId}/category/{categoryId}/questions', [ExamController::class, 'getQuestionsByTopicAndCategory']);
        Route::get('/exams/questions/by-title/{title}', [ExamController::class, 'getQuestionsByExamTitle']);
        Route::get('/exams/{examId}/questions/by-topic', [ExamController::class, 'getQuestionsByTopicForExam']);
        Route::get('/exams/category/{categoryId}/top-topics', [ExamController::class, 'getTopTopicsByCategory']);
        Route::get('/exams/available', [ExamController::class, 'getAvailableExams']);
        Route::get('/exams/dashboard', [ExamController::class, 'getDashboardOverview']);
        Route::get('/exams/creator/{userId}', [ExamController::class, 'getByCreator']);
        Route::get('/exams/by-questions', [ExamController::class, 'getByQuestionCount']);
        Route::get('/exams/{id}/questions', [ExamController::class, 'getWithQuestions']);
        Route::get('/exams/{id}/statistics', [ExamController::class, 'getPerformanceStatistics']);
        Route::get('/exams/{id}/question-analytics', [ExamAttemptController::class, 'getQuestionAnalytics']);
        
        // View specific items
        Route::apiResource('questions', QuestionController::class)->only(['show']);
        Route::apiResource('question-options', QuestionOptionController::class)->only(['show']);
        Route::apiResource('exams', ExamController::class)->only(['show']);
        Route::apiResource('exam-questions', ExamQuestionController::class)->only(['show']);
        Route::apiResource('daily-quizzes', DailyQuizController::class)->only(['show']);
        Route::apiResource('daily-quiz-questions', DailyQuizQuestionController::class)->only(['show']);
    });
    
    // Multi-role routes (Admin and Student)
    Route::middleware('roles:admin,student')->group(function () {
        // Reports and analytics that admin and students can access
        Route::get('/reports/performance', function () {
            return response()->json(['message' => 'Performance reports accessible']);
        });
        
        // View exam attempts and answers
        Route::get('/exam-attempts', [ExamAttemptController::class, 'index']);
        Route::get('/student-answers', [StudentAnswerController::class, 'index']);
        Route::apiResource('exam-attempts', ExamAttemptController::class)->only(['show']);
        Route::apiResource('student-answers', StudentAnswerController::class)->only(['show']);
    });
    
    // Multi-role routes (All authenticated users)
    Route::middleware('roles:admin,encoder,student')->group(function () {
        // General endpoints all authenticated users can access
        Route::get('/general/info', function () {
            return response()->json(['message' => 'General information accessible']);
        });
        
        // View exam categories and topics
        Route::get('/exam-categories', [ExamCategoryController::class, 'index']);
        Route::get('/exam-categories/{id}', [ExamCategoryController::class, 'show']);
        
        // Exam category additional endpoints
        Route::get('/exam-categories/statistics', [ExamCategoryController::class, 'getWithStatistics']);
        Route::get('/exam-categories/search', [ExamCategoryController::class, 'search']);
        Route::get('/exam-categories/name/{name}', [ExamCategoryController::class, 'getByName']);
        Route::get('/exam-categories/topics-questions', [ExamCategoryController::class, 'getWithTopicsAndQuestions']);
        Route::get('/exam-categories/exams-questions', [ExamCategoryController::class, 'getWithExamsAndQuestions']);
        Route::get('/exam-categories/available-exams', [ExamCategoryController::class, 'getWithAvailableExams']);
        Route::get('/exam-categories/dashboard', [ExamCategoryController::class, 'getDashboardOverview']);
        Route::get('/exam-categories/{id}/statistics', [ExamCategoryController::class, 'getPerformanceStatistics']);
        Route::get('/topics', [TopicController::class, 'index']);
        Route::get('/topics/{id}', [TopicController::class, 'show']);
        
        // View scholarships (protected - requires authentication)
        Route::get('/scholarship-types', [ScholarshipTypeController::class, 'index']);
        Route::get('/scholarship-types/{id}', [ScholarshipTypeController::class, 'show']);
        Route::get('/scholarship-types/active', [ScholarshipTypeController::class, 'getActive']);
        Route::get('/scholarship-types/with-scholarships', [ScholarshipTypeController::class, 'getWithScholarships']);
        Route::get('/scholarship-types/search', [ScholarshipTypeController::class, 'search']);
        // Note: /scholarships and /scholarships/{id} are now public routes outside the auth group
        
        // View daily quizzes and answers
        Route::get('/daily-quiz-answers', [DailyQuizAnswerController::class, 'index']);
        Route::apiResource('daily-quiz-answers', DailyQuizAnswerController::class)->only(['show']);
        
        // Daily quiz answer additional endpoints
        Route::get('/daily-quiz-answers/student/{studentId}', [DailyQuizAnswerController::class, 'getStudentAnswers']);
        Route::post('/feedback', [FeedbackController::class, 'store']);
        Route::get('/feedback/user/{userId}', [FeedbackController::class, 'getUserFeedback']);
        Route::get('/feedback/exam/{examId}', [FeedbackController::class, 'getExamFeedback']);
        Route::get('/feedback/question/{questionId}', [FeedbackController::class, 'getQuestionFeedback']);
        
        // Student Activity Log - Track activities
        Route::post('/activities/log', [StudentActivityLogController::class, 'store']);
        Route::get('/activities/recent', [StudentActivityLogController::class, 'getRecent']);
        Route::get('/activities/student/{studentId}', [StudentActivityLogController::class, 'getStudentLogs']);
        Route::get('/activities/type/{type}', [StudentActivityLogController::class, 'getByType']);
        
        // Leaderboard endpoints for all authenticated users
        Route::get('/leaderboard', [LeaderboardController::class, 'index']);
        Route::get('/leaderboard/{id}', [LeaderboardController::class, 'show']);
        Route::get('/leaderboard/daily', [LeaderboardController::class, 'getDailyLeaderboard']);
        Route::get('/leaderboard/weekly', [LeaderboardController::class, 'getWeeklyLeaderboard']);
        Route::get('/leaderboard/monthly', [LeaderboardController::class, 'getMonthlyLeaderboard']);
        Route::get('/leaderboard/all-time', [LeaderboardController::class, 'getAllTimeLeaderboard']);
        Route::get('/leaderboard/exam/{examId}', [LeaderboardController::class, 'getExamLeaderboard']);
        Route::get('/leaderboard/user/{userId}', [LeaderboardController::class, 'getUserPositions']);
        Route::get('/leaderboard/top', [LeaderboardController::class, 'getTopPerformers']);

        // Blog - All authenticated users can like posts and comment
        Route::post('/posts/{postId}/like', [LikeController::class, 'toggle']);
        Route::get('/posts/{postId}/like/check', [LikeController::class, 'check']);
        Route::get('/posts/{postId}/likes', [LikeController::class, 'index']);

        // Comments - All authenticated users
        Route::post('/posts/{postId}/comments', [CommentController::class, 'store']);
        Route::put('/comments/{id}', [CommentController::class, 'update']);
        Route::delete('/comments/{id}', [CommentController::class, 'destroy']);

        // Payments - All authenticated users
        Route::post('/payments/initialize', [PaymentController::class, 'initialize']);
        Route::get('/user/payments', [PaymentController::class, 'userPayments']);
    });

    // Multi-role routes (Admin and Encoder) - Blog management
    Route::middleware('roles:admin,encoder')->group(function () {
        // Blog Posts CRUD
        Route::post('/posts', [PostController::class, 'store']);
        Route::put('/posts/{id}', [PostController::class, 'update']);
        Route::delete('/posts/{id}', [PostController::class, 'destroy']);

        // Blog Categories CRUD
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{id}', [CategoryController::class, 'update']);
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

        // Blog Tags CRUD
        Route::post('/tags', [TagController::class, 'store']);
        Route::put('/tags/{id}', [TagController::class, 'update']);
        Route::delete('/tags/{id}', [TagController::class, 'destroy']);

        // Post Media CRUD
        Route::post('/posts/{postId}/media', [PostMediaController::class, 'store']);
        Route::put('/post-media/{id}', [PostMediaController::class, 'update']);
        Route::delete('/post-media/{id}', [PostMediaController::class, 'destroy']);
    });
});

// Fallback for the default user route
Route::middleware(['sanctum', 'auth'])->get('/user', function (Request $request) {
    return $request->user();
});
