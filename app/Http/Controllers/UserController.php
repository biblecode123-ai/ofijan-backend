<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use App\Models\Question;
use App\Models\Exam;
use App\Models\DailyQuiz;
use App\Models\Post;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use App\Services\GeminiService;

class UserController extends Controller
{
    /**
     * Get current authenticated user info.
     *
     * @return UserResource
     */
    public function user(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    /**
     * Get general info for authenticated users.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function generalInfo(): \Illuminate\Http\JsonResponse
    {
        $stats = app(\App\Services\PlatformStatsService::class)->getStats();

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }

    /**
     * Student dashboard endpoint.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function studentDashboard(Request $request): \Illuminate\Http\JsonResponse
    {
        $user = $request->user();

        $totalExams = \App\Models\ExamAttempt::where('user_id', $user->id)->count();
        $totalPoints = \App\Models\ExamAttempt::where('user_id', $user->id)->sum('score');
        $gamingPoints = $totalPoints * 10;

        // Calculate rank based on total points compared to all users
        $rank = \App\Models\ExamAttempt::select('user_id')
            ->selectRaw('SUM(score) as total_score')
            ->groupBy('user_id')
            ->having('total_score', '>', $totalPoints)
            ->count() + 1;

        return response()->json([
            'stats' => [
                'member_since' => $user->created_at?->format('M Y') ?? 'Jan 2026',
                'total_exams' => $totalExams,
                'gaming_points' => $gamingPoints,
                'current_rank' => $rank,
            ],
            'recent_attempts' => \App\Models\ExamAttempt::where('user_id', $user->id)
                ->with('exam')
                ->latest()
                ->limit(5)
                ->get()
                ->map(fn($a) => [
                    'id' => $a->id,
                    'exam_name' => $a->exam?->name ?? 'Unknown',
                    'score' => $a->score,
                    'total' => $a->total_questions,
                    'completed_at' => $a->created_at?->toISOString(),
                ]),
            'user' => $user,
        ]);
    }

    /**
     * Encoder dashboard endpoint.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function encoderDashboard(Request $request): \Illuminate\Http\JsonResponse
    {
        $user = $request->user();

        $questionsCount = Question::where('created_by', $user->id)->count();
        $examsCount = Exam::where('created_by', $user->id)->count();
        $quizzesCount = DailyQuiz::where('created_by', $user->id)->count();
        $pendingQuestions = Question::where('created_by', $user->id)->where('status', 'pending')->count();
        $postsCount = Post::where('author_id', $user->id)->count();

        // Get recent content
        $recentQuestions = Question::where('created_by', $user->id)
            ->latest()
            ->limit(3)
            ->get()
            ->map(fn($q) => [
        'id' => $q->id,
        'title' => substr($q->question_text, 0, 40) . '...',
        'type' => 'question',
        'status' => $q->status,
        'createdAt' => $q->created_at->toISOString(),
        ]);

        $recentExams = Exam::where('created_by', $user->id)
            ->latest()
            ->limit(2)
            ->get()
            ->map(fn($e) => [
        'id' => $e->id,
        'title' => $e->title,
        'type' => 'exam',
        'status' => 'approved', // Exams usually don't have pending status in this schema
        'createdAt' => $e->created_at->toISOString(),
        ]);

        $recentPosts = Post::where('author_id', $user->id)
            ->latest()
            ->limit(2)
            ->get()
            ->map(fn($p) => [
        'id' => $p->id,
        'title' => $p->title,
        'type' => 'post',
        'status' => $p->status,
        'createdAt' => $p->created_at->toISOString(),
        ]);

        $recentContent = $recentQuestions->concat($recentExams)->concat($recentPosts)
            ->sortByDesc('createdAt')
            ->values();

        return response()->json([
            'stats' => [
                'questionsCreated' => $questionsCount,
                'examsCreated' => $examsCount,
                'quizzesCreated' => $quizzesCount,
                'pendingApprovals' => $pendingQuestions,
                'postsCreated' => $postsCount,
            ],
            'recentContent' => $recentContent,
            'productivityData' => [
                ['label' => 'Questions Created', 'value' => $questionsCount, 'target' => 50, 'percentage' => min(100, round(($questionsCount / 50) * 100))],
                ['label' => 'Exams Created', 'value' => $examsCount, 'target' => 20, 'percentage' => min(100, round(($examsCount / 20) * 100))],
                ['label' => 'Posts Written', 'value' => $postsCount, 'target' => 10, 'percentage' => min(100, round(($postsCount / 10) * 100))],
                ['label' => 'Pending Reviews', 'value' => $pendingQuestions, 'target' => 10, 'percentage' => $pendingQuestions == 0 ? 100 : max(0, 100 - ($pendingQuestions * 10))],
            ],
            'contentTypeDistribution' => [
                ['type' => 'Questions', 'count' => $questionsCount, 'color' => '#8B5CF6'],
                ['type' => 'Exams', 'count' => $examsCount, 'color' => '#F59E0B'],
                ['type' => 'Quizzes', 'count' => $quizzesCount, 'color' => '#3B82F6'],
                ['type' => 'Posts', 'count' => $postsCount, 'color' => '#10B981'],
            ],
        ]);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        try {
            // Get pagination parameters with validation
            $page = (int) $request->input('page', 1);
            $perPage = (int) $request->input('per_page', 10);
            
            // Ensure valid pagination values
            $page = max(1, $page);
            $perPage = min(max($perPage, 1), 100); // Limit between 1 and 100

            // Get optional relationships to load
            $relationships = explode(',', $request->input('with', ''));
            $allowedRelationships = ['questions', 'exams', 'examAttempts'];
            $relationshipsToLoad = array_intersect($relationships, $allowedRelationships);

            // Build query with optional eager loading
            $query = User::query();
            if (!empty($relationshipsToLoad)) {
                $query->with($relationshipsToLoad);
            }

            // Filter by role if requested
            if ($request->has('role') && in_array($request->input('role'), ['admin', 'encoder', 'student', 'teacher'])) {
                $roleSlug = $request->input('role');
                $query->whereHas('role', function ($q) use ($roleSlug) {
                    $q->where('slug', $roleSlug);
                });
            }

            // Filter by premium status if requested
            if ($request->has('is_premium')) {
                $isPremium = filter_var($request->input('is_premium'), FILTER_VALIDATE_BOOLEAN);
                if ($isPremium) {
                    $query->where('is_premium', true)
                        ->where(function ($q) {
                        $q->whereNull('premium_expires_at')
                            ->orWhere('premium_expires_at', '>', now());
                    });
                }
                else {
                    $query->where(function ($q) {
                        $q->where('is_premium', false)
                            ->orWhere(function ($sq) {
                            $sq->whereNotNull('premium_expires_at')
                                ->where('premium_expires_at', '<=', now());
                        });
                    });
                }
            }
            
            // Filter by active status
            if ($request->has('is_active')) {
                $query->where('is_active', filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN));
            }

            // Filter by telegram availability if requested
            if ($request->has('has_telegram')) {
                $hasTelegram = filter_var($request->input('has_telegram'), FILTER_VALIDATE_BOOLEAN);
                if ($hasTelegram) {
                    $query->whereNotNull('telegram_chat_id')->where('telegram_chat_id', '!=', '');
                }
                else {
                    $query->where(function ($q) {
                        $q->whereNull('telegram_chat_id')->orWhere('telegram_chat_id', '');
                    });
                }
            }

            // Paginate results
            $users = $query->paginate($perPage, ['*'], 'page', $page);

            return UserResource::collection($users);
        } catch (\Exception $e) {
            \Log::error('UserController::index error: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load users',
                'error' => config('app.debug') ? $e->getMessage() : 'Server error',
                'data' => []
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(): \Illuminate\Http\Response
    {
        return response()->noContent();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return UserResource|\Illuminate\Http\JsonResponse
     */
    public function store(Request $request): UserResource|\Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,encoder,student,teacher',
            'telegram_username' => 'nullable|string|max:255',
            'telegram_chat_id' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // Use the provided password, but require staff to change it on first login
            $password = $request->password;
            $mustChange = false;

            if (in_array($request->role, ['admin', 'encoder', 'teacher'])) {
                $mustChange = true;
            }

            // Prepare user data with proper sanitization
            $role = Role::where('slug', $request->role)->first();
            if (!$role) {
                return response()->json(['error' => 'Invalid role specified.'], 422);
            }

            $userData = [
                'name' => trim($request->name),
                'email' => strtolower(trim($request->email)),
                'password' => Hash::make($password),
                'role_id' => $role->id,
                'is_active' => true,
                'must_change_password' => $mustChange,
            ];

            // Add optional fields
            if ($request->filled('telegram_username')) {
                $userData['telegram_username'] = trim($request->telegram_username);
            }
            if ($request->filled('telegram_chat_id')) {
                $userData['telegram_chat_id'] = trim($request->telegram_chat_id);
            }

            \Log::info('Creating user with data:', ['email' => $userData['email'], 'role' => $userData['role']]);

            // Create the user
            $user = User::create($userData);

            if (!$user || !$user->id) {
                \Log::error('User::create returned invalid result', ['userData' => $userData]);
                return response()->json(['error' => 'Failed to create user. Please try again.'], 500);
            }

            // Verify the user was actually saved in database
            $savedUser = User::find($user->id);

            if (!$savedUser) {
                \Log::error('User was created but not found in database after save', [
                    'user_id' => $user->id,
                    'email' => $request->email
                ]);
                return response()->json(['error' => 'User was not saved to database. Please check server logs.'], 500);
            }

            \Log::info('User created successfully', ['user_id' => $user->id, 'email' => $user->email]);

            return new UserResource($user);
        }
        catch (\Illuminate\Database\QueryException $e) {
            \Log::error('Database error creating user: ' . $e->getMessage(), [
                'email' => $request->email,
                'role' => $request->role,
                'exception' => $e
            ]);
            return response()->json(['error' => 'Database error: ' . $e->getMessage()], 500);
        }
        catch (\Exception $e) {
            \Log::error('Error creating user: ' . $e->getMessage(), [
                'email' => $request->email,
                'role' => $request->role,
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['error' => 'Error creating user: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  Request $request
     * @param  int  $id
     * @return UserResource
     */
    public function show(Request $request, $id): UserResource
    {
        // Get optional relationships to load
        $relationships = explode(',', $request->input('with', ''));
        $allowedRelationships = [
            'questions',
            'exams',
            'examAttempts',
            'studentScholarshipPreferences',
            'studentExamPreferences',
            'UserActivityLogs'
        ];
        $relationshipsToLoad = array_intersect($relationships, $allowedRelationships);

        // Build query with optional eager loading
        $query = User::query();
        if (!empty($relationshipsToLoad)) {
            $query->with($relationshipsToLoad);
        }

        $user = $query->findOrFail($id);
        return new UserResource($user);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id): \Illuminate\Http\Response
    {
        return response()->noContent();
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return UserResource|\Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id): UserResource|\Illuminate\Http\JsonResponse
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'sometimes|required|string|min:8',
            'role' => 'sometimes|required|in:admin,encoder,student,teacher',
            'telegram_username' => 'nullable|string|max:255',
            'telegram_chat_id' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->only(['name', 'email', 'telegram_username', 'telegram_chat_id']);
        
        if ($request->has('role')) {
            $role = Role::where('slug', $request->role)->first();
            if ($role) {
                $data['role_id'] = $role->id;
            }
        }

        $user->update($data);

        if ($request->has('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        return new UserResource($user);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id): \Illuminate\Http\JsonResponse
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json(['message' => 'User deleted successfully']);
    }

    /**
     * Activate the specified user.
     *
     * @param  int  $id
     * @return UserResource
     */
    public function activate($id): UserResource
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => true]);

        return new UserResource($user);
    }

    /**
     * Deactivate the specified user.
     *
     * @param  int  $id
     * @return UserResource
     */
    public function deactivate($id): UserResource
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => false]);

        return new UserResource($user);
    }

    /**
     * Save CV data for the authenticated user.
     */
    public function saveCvData(Request $request)
    {
        $request->validate([
            'cv_data' => 'required|array',
        ]);

        $user = $request->user();
        $user->cv_data = $request->cv_data;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'CV data saved successfully',
            'data' => $user->cv_data,
        ]);
    }

    /**
     * Get CV data for the authenticated user.
     */
    public function getCvData(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $request->user()->cv_data,
        ]);
    }

    /**
     * Save job preferences for the authenticated user.
     */
    public function saveJobPreferences(Request $request)
    {
        $request->validate([
            'preferences' => 'required|array',
            'preferences.position' => 'nullable|string',
            'preferences.department' => 'nullable|array',
            'preferences.min_salary' => 'nullable|numeric',
            'preferences.location' => 'nullable|array',
            'preferences.categories' => 'nullable|array',
            'preferences.skills' => 'nullable|array',
            'preferences.telegram_id' => 'nullable|string',
            'preferences.telegram_notifications' => 'nullable|boolean',
        ]);

        $user = $request->user();
        
        $pref = $user->jobPreferences()->firstOrCreate(['user_id' => $user->id]);
        $pref->update($request->preferences);

        return response()->json([
            'success' => true,
            'message' => 'Job preferences saved successfully',
            'data' => $user->jobPreferences,
        ]);
    }

    /**
     * Get job preferences for the authenticated user.
     */
    public function getJobPreferences(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $request->user()->jobPreferences,
        ]);
    }

    /**
     * Generate application letter using AI.
     */
    public function generateApplicationLetter(Request $request, \App\Services\GeminiService $gemini)
    {
        $request->validate([
            'job_description' => 'required|string',
        ]);

        $user = $request->user();
        if (!$user->cv_data) {
            return response()->json([
                'success' => false,
                'message' => 'Please complete your CV profile first',
            ], 422);
        }

        $letter = $gemini->generateApplicationLetter($user->cv_data, $request->job_description);

        if ($letter) {
            return response()->json([
                'success' => true,
                'data' => ['letter' => $letter],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'AI generation failed. Please try again.',
        ], 500);
    }

    /**
     * Refine CV content using AI.
     */
    public function refineCvContent(Request $request, \App\Services\GeminiService $gemini)
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        $refined = $gemini->refineContent($request->input('content'));

        if ($refined) {
            return response()->json([
                'success' => true,
                'data' => $refined,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'AI refinement failed. Please try again.',
        ], 500);
    }

    /**
     * Generate and return a Telegram link code for the authenticated user.
     */
    public function getTelegramLinkCode(Request $request)
    {
        $user = $request->user();
        $code = $user->generateTelegramLinkCode();

        return response()->json([
            'success' => true,
            'data' => [
                'code' => $code,
                'expires_at' => $user->telegram_link_expires_at->toIso8601String(),
                'instructions' => "Send this code to the Telegram bot to link your account."
            ],
        ]);
    }
}
