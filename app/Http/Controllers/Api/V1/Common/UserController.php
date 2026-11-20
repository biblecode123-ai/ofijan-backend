<?php

namespace App\Http\Controllers\Api\V1\Common;

use App\Http\Controllers\Api\V1\BaseController;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Models\Question;
use App\Models\Exam;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;

class UserController extends BaseController
{
    use \App\Http\Controllers\Concerns\HasCursorPagination;
    /**
     * Get current authenticated user info.
     *
     * @return UserResource
     */
    public function user(Request $request): UserResource
    {
        return new UserResource($request->user()->loadMissing(['university', 'role']));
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
        $quizzesCount = 0;
        $pendingQuestions = Question::where('created_by', $user->id)->where('status', 'pending')->count();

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

        $recentContent = $recentQuestions->concat($recentExams)
            ->sortByDesc('createdAt')
            ->values();

        return response()->json([
            'stats' => [
                'questionsCreated' => $questionsCount,
                'examsCreated' => $examsCount,
                'quizzesCreated' => $quizzesCount,
                'pendingApprovals' => $pendingQuestions,
            ],
            'recentContent' => $recentContent,
            'productivityData' => [
                ['label' => 'Questions Created', 'value' => $questionsCount, 'target' => 50, 'percentage' => min(100, round(($questionsCount / 50) * 100))],
                ['label' => 'Exams Created', 'value' => $examsCount, 'target' => 20, 'percentage' => min(100, round(($examsCount / 20) * 100))],
                ['label' => 'Pending Reviews', 'value' => $pendingQuestions, 'target' => 10, 'percentage' => $pendingQuestions == 0 ? 100 : max(0, 100 - ($pendingQuestions * 10))],
            ],
            'contentTypeDistribution' => [
                ['type' => 'Questions', 'count' => $questionsCount, 'color' => '#8B5CF6'],
                ['type' => 'Exams', 'count' => $examsCount, 'color' => '#F59E0B'],
                ['type' => 'Quizzes', 'count' => $quizzesCount, 'color' => '#3B82F6'],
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
            $request->validate([
                'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
                'page' => ['sometimes', 'integer', 'min:1'],
                'role' => ['sometimes', 'in:admin,encoder,student,teacher,promoter'],
                'plan' => ['sometimes', 'in:all,free,premium,tutorial'],
                'is_premium' => ['sometimes', 'boolean'],
                'is_active' => ['sometimes', 'boolean'],
                'has_telegram' => ['sometimes', 'boolean'],
                'registered_period' => ['sometimes', 'in:today,yesterday,this_week,last_7_days,this_month,last_month,this_year,last_year'],
                'date_from' => ['sometimes', 'date'],
                'date_to' => ['sometimes', 'date'],
                'search' => ['sometimes', 'string', 'max:255'],
                'q' => ['sometimes', 'string', 'max:255'],
            ]);

            $perPage = min(max((int) $request->input('per_page', $request->input('limit', 10)), 1), 100);
            $query = User::query()->with('role');

            $relationships = explode(',', $request->input('with', ''));
            $allowedRelationships = ['questions', 'exams', 'examAttempts', 'studentExamPreferences', 'UserActivityLogs'];
            $relationshipsToLoad = array_intersect($relationships, $allowedRelationships);
            if ($relationshipsToLoad) $query->with($relationshipsToLoad);

            if ($request->filled('role')) {
                $query->whereHas('role', fn ($q) => $q->where('slug', $request->input('role')));
            }

            // Entitlement-aware plan filters: include active subscription-backed Premium/Tutorial
            // users as well as valid legacy user flags. Do not rely on the flag alone.
            $activePremium = function ($q) {
                $q->where('status', 'active')
                    ->where('start_date', '<=', now())
                    ->where('end_date', '>', now())
                    ->whereColumn('subscriptions.department_id', 'users.department_id')
                    ->whereHas('plan', fn ($p) => $p
                        ->where('price', '>', 0)
                        ->where('name', 'not like', '%tutorial%'));
            };
            $activePremiumReward = function ($q) {
                $q->where('status', 'active')
                    ->where('start_date', '<=', now())
                    ->where('start_date', '<=', now())
                    ->where('end_date', '>', now())
                    ->whereColumn('user_rewards.department_id', 'users.department_id')
                    ->where('reward_type', 'like', 'premium_%');
            };
            $activeTutorial = function ($q) {
                $q->where('status', 'active')->where('end_date', '>', now())
                    ->whereHas('plan', fn ($p) => $p->where('name', 'like', '%tutorial%'));
            };

            $freeLaunch = ! \App\Models\SystemSetting::paymentsEnabled();
            $plan = $request->input('plan');
            if ($plan === 'premium' || ($request->has('is_premium') && $request->boolean('is_premium'))) {
                if (! $freeLaunch) {
                    $query->where(fn ($q) => $q
                        ->whereHas('subscriptions', $activePremium)
                        ->orWhereHas('rewards', $activePremiumReward));
                }
            } elseif ($plan === 'tutorial') {
                $query->whereHas('subscriptions', $activeTutorial);
            } elseif ($plan === 'free' || ($request->has('is_premium') && ! $request->boolean('is_premium'))) {
                if ($freeLaunch) {
                    $query->whereRaw('1 = 0');
                } else {
                    $query->whereDoesntHave('subscriptions', $activePremium)
                        ->whereDoesntHave('rewards', $activePremiumReward)
                        ->whereDoesntHave('subscriptions', $activeTutorial);
                }
            } elseif ($plan === 'all' || ! $plan) {
                // No plan restriction.
            }

            if ($request->has('is_active')) {
                $query->where('is_active', $request->boolean('is_active'));
            }

            if ($request->has('has_telegram')) {
                $query->when($request->boolean('has_telegram'),
                    fn ($q) => $q->whereNotNull('telegram_chat_id')->where('telegram_chat_id', '!=', ''),
                    fn ($q) => $q->where(fn ($sq) => $sq->whereNull('telegram_chat_id')->orWhere('telegram_chat_id', ''))
                );
            }

            $search = trim((string) $request->input('search', $request->input('q', '')));
            if ($search !== '') {
                $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%"));
            }

            // Calendar periods use the application timezone. Explicit date_from/date_to
            // take precedence and are inclusive for the selected calendar dates.
            $period = $request->input('registered_period');
            $from = $request->input('date_from');
            $to = $request->input('date_to');
            $now = now();
            if (!$from && !$to && $period) {
                switch ($period) {
                    case 'today': $from = $now->copy()->startOfDay(); $to = $now->copy()->endOfDay(); break;
                    case 'yesterday': $from = $now->copy()->subDay()->startOfDay(); $to = $now->copy()->subDay()->endOfDay(); break;
                    case 'this_week': $from = $now->copy()->startOfWeek(); $to = $now->copy()->endOfWeek(); break;
                    case 'last_7_days': $from = $now->copy()->subDays(6)->startOfDay(); $to = $now->copy()->endOfDay(); break;
                    case 'this_month': $from = $now->copy()->startOfMonth(); $to = $now->copy()->endOfMonth(); break;
                    case 'last_month': $from = $now->copy()->subMonthNoOverflow()->startOfMonth(); $to = $now->copy()->subMonthNoOverflow()->endOfMonth(); break;
                    case 'this_year': $from = $now->copy()->startOfYear(); $to = $now->copy()->endOfYear(); break;
                    case 'last_year': $from = $now->copy()->subYear()->startOfYear(); $to = $now->copy()->subYear()->endOfYear(); break;
                }
            }
            if ($from) $query->where('users.created_at', '>=', $from instanceof \Carbon\CarbonInterface ? $from : \Illuminate\Support\Carbon::parse($from)->startOfDay());
            if ($to) $query->where('users.created_at', '<=', $to instanceof \Carbon\CarbonInterface ? $to : \Illuminate\Support\Carbon::parse($to)->endOfDay());

            // This page uses numbered pagination. Keep offset pagination for every page;
            // the generic hybrid helper silently switches page > 20 to cursor mode.
            $users = $query->orderByDesc('users.created_at')->orderByDesc('users.id')
                ->paginate($perPage, ['*'], 'page', (int) $request->input('page', 1));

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
            'role' => 'required|in:admin,encoder,student,teacher,promoter',
            'telegram_username' => 'nullable|string|max:255',
            'department_id' => 'nullable|integer|exists:departments,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // Use the provided password, but require staff to change it on first login
            $password = $request->password;
            $mustChange = false;

            if (in_array($request->role, ['admin', 'encoder', 'teacher', 'promoter'])) {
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

            // Add department_id if provided
            if ($request->filled('department_id')) {
                $userData['department_id'] = $request->department_id;
            }
            // F-3: telegram_chat_id is never client-writable, even by admins —
            // the notification target is owned by the verified bot link flow.

            \Log::info('Creating user with data:', ['email' => $userData['email'], 'role' => $role->slug]);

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

            // Load the role relationship so UserResource returns the correct slug
            $user->load('role');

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
            'studentExamPreferences',
            'UserActivityLogs',
            'university',
            'department',
        ];
        $relationshipsToLoad = array_intersect($relationships, $allowedRelationships);

        // Build query with optional eager loading
        $query = User::with('role');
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
        $user = User::with('role')->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'sometimes|required|string|min:8',
            'role' => 'sometimes|required|in:admin,encoder,student,teacher,promoter',
            'telegram_username' => 'nullable|string|max:255',
            'department_id' => 'nullable|integer|exists:departments,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // F-3: telegram_chat_id is never client-writable, even by admins.
        $data = $request->only(['name', 'email', 'telegram_username']);

        if ($request->has('role')) {
            $role = Role::where('slug', $request->role)->first();
            if ($role) {
                $data['role_id'] = $role->id;
            }
        }

        // Add department_id if provided
        if ($request->filled('department_id')) {
            $data['department_id'] = $request->department_id;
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
        $user = User::with('role')->findOrFail($id);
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
        $user = User::with('role')->findOrFail($id);
        $user->update(['is_active' => false]);

        return new UserResource($user);
    }

    /**
     * Reset user password (admin only).
     */
    public function resetPassword(Request $request, $id): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|string|min:8',
            'password_confirmation' => 'required|string|same:password',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = User::findOrFail($id);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password reset successfully',
        ]);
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
