<?php

namespace App\Http\Controllers\Api\V1\Quiz;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\League;
use App\Models\LeagueLeaderboard;
use App\Models\LeagueMembership;
use App\Models\StreakMilestone;
use App\Services\Quiz\QuizRules;
use App\Services\Quiz\QuizService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Admin (CMS) configuration for the Quiz feature:
 *  - Leagues (create/edit/activate/deactivate/delete + leaderboard view)
 *  - Streak milestones (admin-configurable rewards — nothing is hardcoded)
 *
 * Leagues deliberately have NO active start/end interval: a League is an
 * ongoing grouping system and each Quiz owns its own availability window.
 */
class AdminQuizController extends BaseController
{
    /* ------------------------------------------------------------------
     | Leagues
     | ------------------------------------------------------------------ */

    public function leagues()
    {
        return response()->json([
            'success' => true,
            // memberships_count = current members only (removed members keep
            // an inactive row); quizzes_count = quizzes linked to the league
            // (the CMS leagues table shows both).
            'data' => League::withCount(array_merge([
                'memberships' => fn ($q) => $q->where('is_active', true),
                'exams as quizzes_count',
            ], \App\Services\StandaloneQuiz\StandaloneQuizRewards::supported() ? [
                'standaloneQuizzes as standalone_quizzes_count',
            ] : []))
                ->orderBy('tier_order')
                ->orderBy('name')
                ->get()
                // quizzes_count covers both kinds of quiz linked to the league.
                ->each(function (League $league) {
                    $league->quizzes_count = (int) $league->quizzes_count + (int) ($league->standalone_quizzes_count ?? 0);
                }),
        ]);
    }

    public function storeLeague(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'nullable|string|max:100|unique:leagues,slug',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
            'tier_order' => 'nullable|integer|min:0',
            'min_xp' => 'nullable|integer|min:0',
        ]);

        // A blank slug is derived from the name; a duplicate used to fail
        // the insert with a database error (500) instead of a clear message.
        $slug = $request->slug ?: Str::slug($request->name);
        if (League::where('slug', $slug)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'A league with this name or slug already exists.',
                'errors' => ['slug' => ['A league with this name or slug already exists.']],
            ], 422);
        }

        $league = League::create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'icon' => $request->icon,
            'is_active' => $request->boolean('is_active', true),
            'tier_order' => (int) $request->input('tier_order', 0),
            'min_xp' => (int) $request->input('min_xp', 0),
        ]);

        return response()->json(['success' => true, 'data' => $league], 201);
    }

    public function updateLeague(Request $request, $id)
    {
        $league = League::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:100',
            'slug' => 'nullable|string|max:100|unique:leagues,slug,'.$league->id,
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
            'tier_order' => 'nullable|integer|min:0',
            'min_xp' => 'nullable|integer|min:0',
        ]);

        // tier_order and min_xp drive the student "next league" progress
        // (QuizController::myProfile); they used to be dropped on save.
        $league->update(array_filter(
            $request->only(['name', 'slug', 'description', 'icon', 'is_active', 'tier_order', 'min_xp']),
            fn ($value) => $value !== null
        ) + $request->only(['description', 'icon']));

        return response()->json(['success' => true, 'data' => $league]);
    }

    public function destroyLeague($id)
    {
        $league = League::findOrFail($id);

        // Memberships/leaderboard rows cascade via FK. Existing exams keep
        // their league_id nulled via nullOnDelete.
        $league->delete();

        return response()->json(['success' => true, 'message' => 'League deleted.']);
    }

    public function leagueLeaderboard(Request $request, $id)
    {
        $league = League::findOrFail($id);
        $period = $request->query('period', LeagueLeaderboard::PERIOD_ALL_TIME);

        if (! in_array($period, LeagueLeaderboard::PERIODS, true)) {
            return response()->json(['success' => false, 'message' => 'Invalid period.'], 422);
        }

        return response()->json([
            'success' => true,
            'data' => app(QuizService::class)->leagueLeaderboard($league, $period, (int) $request->get('limit', 100)),
        ]);
    }

    /** Gamification rules (XP amounts, bonuses, streak freezes, public names). */
    public function quizSettings()
    {
        return response()->json(['success' => true, 'data' => QuizRules::all()]);
    }

    public function updateQuizSettings(Request $request)
    {
        $validated = $request->validate(QuizRules::validationRules());
        QuizRules::save($validated);

        return response()->json(['success' => true, 'message' => 'Quiz rules saved.', 'data' => QuizRules::all()]);
    }

    /** Ranking for one quiz, with full names (staff only). */
    public function quizLeaderboard(Request $request, $id)
    {
        $exam = \App\Models\Exam::with('category')->findOrFail($id);
        if (! $exam->isQuiz()) {
            return response()->json(['success' => false, 'message' => 'This exam is not a Quiz.'], 422);
        }

        return response()->json([
            'success' => true,
            'data' => app(QuizService::class)->quizLeaderboard($exam, (int) $request->get('limit', 100)),
        ]);
    }

    /* ------------------------------------------------------------------
     | League participants (CMS manage members)
     | ------------------------------------------------------------------ */

    /** List active members of a league (search + pagination). */
    public function leagueParticipants(Request $request, $id)
    {
        $league = League::findOrFail($id);

        $search = $request->query('search');
        $perPage = (int) $request->query('per_page', 50);
        $perPage = max(1, min($perPage, 200));

        $query = LeagueMembership::with('user:id,name,email')
            ->where('league_id', $league->id)
            ->where('is_active', true);

        if ($search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $paginator = $query->orderByDesc('joined_at')
            ->paginate($perPage, ['*'], 'page', (int) $request->query('page', 1));

        $data = $paginator->getCollection()->map(fn (LeagueMembership $m) => [
            'membership_id' => (int) $m->id,
            'student_id' => (int) $m->user_id,
            'name' => $m->user?->name,
            'email' => $m->user?->email,
            'joined_at' => $m->joined_at ? $m->joined_at->toIso8601String() : null,
        ])->values();

        return response()->json([
            'success' => true,
            'data' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'total_pages' => $paginator->lastPage(),
                'data' => $data,
            ],
        ]);
    }

    /** Enroll a student into a league (idempotent). */
    public function addLeagueParticipant(Request $request, $id)
    {
        $league = League::findOrFail($id);

        $request->validate([
            'student_id' => 'required|integer|exists:users,id',
        ]);

        $membership = LeagueMembership::firstOrCreate(
            ['user_id' => $request->student_id, 'league_id' => $league->id],
            ['is_active' => true, 'joined_at' => now(), 'total_xp_earned' => 0, 'quizzes_completed' => 0]
        );

        // Re-activate a previously-removed membership instead of duplicating.
        if (! $membership->is_active) {
            $membership->update(['is_active' => true, 'joined_at' => now()]);
        }

        $membership->load('user:id,name,email');

        return response()->json([
            'success' => true,
            'data' => [
                'membership_id' => (int) $membership->id,
                'student_id' => (int) $membership->user_id,
                'name' => $membership->user?->name,
                'email' => $membership->user?->email,
                'joined_at' => $membership->joined_at ? $membership->joined_at->toIso8601String() : null,
            ],
        ], 201);
    }

    /** Remove a student from a league (soft — keeps XP/leaderboard history). */
    public function removeLeagueParticipant($id, $studentId)
    {
        $league = League::findOrFail($id);

        $membership = LeagueMembership::where('league_id', $league->id)
            ->where('user_id', $studentId)
            ->where('is_active', true)
            ->first();

        if (! $membership) {
            return response()->json(['success' => false, 'message' => 'Not a member of this league.'], 404);
        }

        $membership->update(['is_active' => false]);

        return response()->json(['success' => true, 'message' => 'Participant removed from league.']);
    }

    /* ------------------------------------------------------------------
     | Streak milestones
     | ------------------------------------------------------------------ */

    public function milestones()
    {
        return response()->json([
            'success' => true,
            'data' => StreakMilestone::orderBy('sort_order')->orderBy('required_days')->get(),
        ]);
    }

    public function storeMilestone(Request $request)
    {
        $request->validate([
            'required_days' => 'required|integer|min:1|unique:streak_milestones,required_days',
            'reward_xp' => 'required|integer|min:1',
            'reward_freezes' => 'nullable|integer|min:0|max:10',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $milestone = StreakMilestone::create(array_merge(
            QuizService::supportsStreakFreezes() ? ['reward_freezes' => (int) $request->input('reward_freezes', 0)] : [],
            [
            'required_days' => $request->required_days,
            'reward_xp' => $request->reward_xp,
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) $request->input('sort_order', 0),
            ]
        ));

        return response()->json(['success' => true, 'data' => $milestone], 201);
    }

    public function updateMilestone(Request $request, $id)
    {
        $milestone = StreakMilestone::findOrFail($id);

        $request->validate([
            'required_days' => 'sometimes|integer|min:1|unique:streak_milestones,required_days,'.$milestone->id,
            'reward_xp' => 'sometimes|integer|min:1',
            'reward_freezes' => 'nullable|integer|min:0|max:10',
            'name' => 'sometimes|string|max:100',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $fields = ['required_days', 'reward_xp', 'name', 'description', 'is_active', 'sort_order'];
        if (QuizService::supportsStreakFreezes()) {
            $fields[] = 'reward_freezes';
        }
        $milestone->update($request->only($fields));

        return response()->json(['success' => true, 'data' => $milestone]);
    }

    public function destroyMilestone($id)
    {
        $milestone = StreakMilestone::findOrFail($id);
        $milestone->delete();

        return response()->json(['success' => true, 'message' => 'Streak milestone deleted.']);
    }

    /* ------------------------------------------------------------------
     | Standalone Quizzes
     | ------------------------------------------------------------------ */

    public function standaloneQuizzes(Request $request)
    {
        $categoryId = \App\Models\ExamCategory::where('slug', 'quiz')->value('id');
        $query = \App\Models\Exam::query();
        if ($categoryId) {
            $query->where('exam_category_id', $categoryId);
        }
        return response()->json([
            'success' => true,
            'data' => $query->with('category', 'questions')->latest()->paginate(20),
        ]);
    }

    public function storeStandaloneQuiz(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'nullable|integer',
            'pass_mark' => 'nullable|numeric',
        ]);

        $category = \App\Models\ExamCategory::firstOrCreate(
            ['slug' => 'quiz'],
            ['name' => 'Quiz', 'description' => 'Standalone quiz category']
        );

        $quiz = \App\Models\Exam::create([
            'title' => $request->title,
            'description' => $request->description,
            'exam_category_id' => $category->id,
            'duration' => $request->input('duration', 30),
            'pass_mark' => $request->input('pass_mark', 50),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return response()->json(['success' => true, 'data' => $quiz], 201);
    }

    public function showStandaloneQuiz($id)
    {
        $quiz = \App\Models\Exam::with('category', 'questions', 'questions.options')->findOrFail($id);
        return response()->json(['success' => true, 'data' => $quiz]);
    }

    public function updateStandaloneQuiz(Request $request, $id)
    {
        $quiz = \App\Models\Exam::findOrFail($id);
        $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'sometimes|integer',
            'pass_mark' => 'sometimes|numeric',
        ]);

        $quiz->update($request->only(['title', 'description', 'duration', 'pass_mark', 'is_active']));

        return response()->json(['success' => true, 'data' => $quiz]);
    }

    public function destroyStandaloneQuiz($id)
    {
        $quiz = \App\Models\Exam::findOrFail($id);
        $quiz->delete();

        return response()->json(['success' => true, 'message' => 'Standalone quiz deleted.']);
    }
}
