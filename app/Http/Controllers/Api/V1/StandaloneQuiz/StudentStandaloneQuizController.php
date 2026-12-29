<?php

namespace App\Http\Controllers\Api\V1\StandaloneQuiz;

use App\Http\Controllers\Controller;
use App\Models\StandaloneQuiz;
use App\Models\StandaloneQuizStreak;
use App\Models\StandaloneQuizAttempt;
use App\Models\Streak;
use App\Services\Quiz\QuizRules;
use App\Services\Quiz\QuizService;
use App\Services\StandaloneQuiz\StandaloneQuizRewards;
use App\Services\StandaloneQuiz\StandaloneQuizService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentStandaloneQuizController extends Controller
{
    public function __construct(
        private StandaloneQuizService $service,
        private StandaloneQuizRewards $rewards,
        private QuizService $quiz,
    ) {}

    /** Published quizzes open right now; ?league_id= narrows to one league. */
    public function index(Request $request)
    {
        return response()->json(['success' => true, 'data' => $this->availableQuery($request)->paginate(20)]);
    }

    /**
     * Same list without signing in (league pages, the live board): titles,
     * counts and windows only, never questions or answers.
     */
    public function publicIndex(Request $request)
    {
        $page = $this->availableQuery($request)->paginate(min(50, max(1, (int) $request->query('per_page', 20))));
        $page->getCollection()->transform(fn (StandaloneQuiz $quiz) => $quiz->only([
            'id', 'title', 'slug', 'description', 'quiz_type', 'duration_seconds', 'xp_reward',
            'starts_at', 'ends_at', 'published_at', 'questions_count', 'league_id', 'league',
        ]));

        return response()->json(['success' => true, 'data' => $page]);
    }

    private function availableQuery(Request $request)
    {
        $query = StandaloneQuiz::query()->where('status', 'published')
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()))
            ->withCount('questions')->latest('published_at');

        if (StandaloneQuizRewards::supported()) {
            $query->with('league:id,name,slug');
            if ($request->filled('league_id')) {
                $query->where('league_id', (int) $request->query('league_id'));
            }
        }

        return $query;
    }

    public function show($id)
    {
        $quiz = StandaloneQuiz::where('status', 'published')->withCount('questions')->findOrFail($id);
        if (! $quiz->isAvailable()) abort(404);

        return response()->json(['success' => true, 'data' => [
            'id' => $quiz->id, 'title' => $quiz->title, 'slug' => $quiz->slug,
            'description' => $quiz->description, 'instructions' => $quiz->instructions,
            'quiz_type' => $quiz->quiz_type, 'duration_seconds' => $quiz->duration_seconds,
            'questions_count' => $quiz->questions_count,
            'xp_reward' => (int) ($quiz->xp_reward ?? 0),
            'starts_at' => $quiz->starts_at?->toIso8601String(),
            'ends_at' => $quiz->ends_at?->toIso8601String(),
            'league' => StandaloneQuizRewards::supported() && $quiz->league
                ? ['id' => $quiz->league->id, 'name' => $quiz->league->name, 'slug' => $quiz->league->slug]
                : null,
        ]]);
    }

    public function start(Request $request, $id)
    {
        $quiz = StandaloneQuiz::findOrFail($id);
        $attempt = $this->service->start($quiz, (int) $request->user()->id);

        return response()->json([
            'success' => true,
            'attempt' => ['id' => $attempt->id, 'started_at' => $attempt->started_at, 'status' => $attempt->status],
            'quiz' => ['id' => $quiz->id, 'title' => $quiz->title, 'duration_seconds' => $quiz->duration_seconds],
            'questions' => $this->service->questionPayload($quiz),
            'saved_answers' => $attempt->answers()->get($this->savedAnswerColumns()),
        ]);
    }

    public function attempt(Request $request, $attemptId)
    {
        $attempt = StandaloneQuizAttempt::with('quiz')->findOrFail($attemptId);
        abort_unless((int) $attempt->user_id === (int) $request->user()->id, 403);
        if ($attempt->status !== 'in_progress') {
            return response()->json(['success' => true, 'result' => $this->service->resultPayload($attempt, $attempt->quiz)]);
        }

        return response()->json([
            'success' => true,
            'attempt' => ['id' => $attempt->id, 'started_at' => $attempt->started_at, 'status' => $attempt->status],
            'quiz' => ['id' => $attempt->quiz->id, 'title' => $attempt->quiz->title, 'duration_seconds' => $attempt->quiz->duration_seconds],
            'questions' => $this->service->questionPayload($attempt->quiz),
            'saved_answers' => $attempt->answers()->get($this->savedAnswerColumns()),
        ]);
    }


    public function saveAnswer(Request $request, $attemptId)
    {
        $data = $request->validate([
            'question_id' => 'required|integer',
            'client_request_id' => 'nullable|string|max:64',
            'is_first_attempt' => 'nullable|boolean',
            'answer_order' => 'nullable|integer|min:0',
            'time_taken_seconds' => 'nullable|integer|min:0|max:86400',
            'selected_option_ids' => 'nullable|array',
            'selected_option_ids.*' => 'integer',
            // Typed answer for fill-in-the-blank questions.
            'answer_text' => 'nullable|string|max:500',
            // Matching questions: which right-hand text goes with each item.
            'pairs' => 'nullable|array|max:20',
            'pairs.*.option_id' => 'required|integer',
            'pairs.*.match' => 'nullable|string|max:255',
        ]);

        $attempt = StandaloneQuizAttempt::with('quiz')->findOrFail($attemptId);
        abort_unless((int) $attempt->user_id === (int) $request->user()->id, 403);
        $this->service->saveAnswer($attempt, (int) $data['question_id'], $data['selected_option_ids'] ?? [], $data['answer_text'] ?? null, $data['pairs'] ?? [], $data['time_taken_seconds'] ?? null, $data['client_request_id'] ?? null, array_key_exists('is_first_attempt', $data) ? (bool) $data['is_first_attempt'] : null, array_key_exists('answer_order', $data) ? (int) $data['answer_order'] : null, $data['source'] ?? null);

        return response()->json(['success' => true, 'saved' => true]);
    }

    public function submit(Request $request, $attemptId)
    {
        $request->validate([
            'answers' => 'present|array',
            'answers.*.question_id' => 'required|integer',
            'answers.*.time_taken_seconds' => 'nullable|integer|min:0|max:86400',
            'answers.*.client_request_id' => 'nullable|string|max:64',
            'answers.*.is_first_attempt' => 'nullable|boolean',
            'answers.*.answer_order' => 'nullable|integer|min:0',
            'answers.*.selected_option_ids' => 'nullable|array',
            'answers.*.selected_option_ids.*' => 'integer',
            'answers.*.answer_text' => 'nullable|string|max:500',
            'answers.*.pairs' => 'nullable|array|max:20',
            'answers.*.pairs.*.option_id' => 'required|integer',
            'answers.*.pairs.*.match' => 'nullable|string|max:255',
        ]);

        $attempt = StandaloneQuizAttempt::with('quiz')->findOrFail($attemptId);
        abort_unless((int) $attempt->user_id === (int) $request->user()->id, 403);

        return response()->json([
            'success' => true,
            'result' => $this->service->submit($attempt, $request->input('answers', [])),
        ]);
    }


    /**
     * Overall XP board. Since standalone quizzes feed the shared XP ledger,
     * this is the same total students see everywhere (all quiz kinds).
     */
    public function leaderboard(Request $request)
    {
        if (! StandaloneQuizRewards::supported()) {
            return response()->json(['success' => true, 'data' => $this->standaloneLedgerBoard()]);
        }

        $period = in_array($request->query('period'), ['daily', 'weekly', 'monthly', 'all_time'], true)
            ? $request->query('period') : 'all_time';
        $board = $this->quiz->generalLeaderboardPage(
            $period,
            (int) $request->query('page', 1),
            (int) $request->query('per_page', 50),
        );
        $rows = $board['rows'];
        $names = \App\Models\User::whereIn('id', array_column($rows, 'user_id'))->pluck('name', 'id');
        $viewer = $request->user();

        return response()->json([
            'success' => true,
            'data' => array_map(function ($row) use ($names, $viewer) {
                $isMe = $viewer && (int) $row['user_id'] === (int) $viewer->id;

                return [
                    'rank' => $row['rank'],
                    'user_id' => $row['user_id'],
                    'name' => $isMe ? $viewer->name : QuizRules::publicName($names->get($row['user_id'])),
                    'total_xp' => $row['total_xp'],
                    'is_current_user' => $isMe,
                ];
            }, $rows),
            'meta' => [
                'current_page' => $board['page'],
                'per_page' => $board['per_page'],
                'total' => $board['total'],
                'last_page' => $board['last_page'],
            ],
        ]);
    }

    private function standaloneLedgerBoard()
    {
        return DB::table('standalone_quiz_xp_ledger')
            ->join('users', 'users.id', '=', 'standalone_quiz_xp_ledger.user_id')
            ->select('standalone_quiz_xp_ledger.user_id', 'users.name', DB::raw('SUM(standalone_quiz_xp_ledger.points) as total_xp'))
            ->groupBy('standalone_quiz_xp_ledger.user_id', 'users.name')
            ->orderByDesc('total_xp')
            ->limit(50)
            ->get()
            ->values()
            ->map(fn ($row, $index) => [
                'rank' => $index + 1,
                'user_id' => $row->user_id,
                'name' => $row->name,
                'total_xp' => (int) $row->total_xp,
            ]);
    }

    /** Podium for one quiz: each student's first finished attempt. */
    public function quizLeaderboard(Request $request, $id)
    {
        $quiz = StandaloneQuiz::where('status', 'published')->findOrFail($id);
        $board = $this->rewards->quizLeaderboard($quiz, (int) $request->query('limit', 50));
        $viewer = $request->user();
        $present = function (array $row) use ($viewer) {
            $isMe = $viewer && (int) $row['user_id'] === (int) $viewer->id;
            $row['is_current_user'] = $isMe;
            $row['name'] = $isMe ? ($viewer->name ?: 'You') : QuizRules::publicName($row['name']);

            return $row;
        };

        return response()->json(['success' => true, 'data' => [
            'quiz' => ['id' => $quiz->id, 'title' => $quiz->title],
            'total_players' => $board['total_players'],
            'rows' => array_map($present, $board['rows']),
            'me' => $viewer ? (function () use ($board, $viewer, $quiz, $present) {
                $rank = $this->rewards->quizRank($quiz, (int) $viewer->id);
                $mine = collect($board['rows'])->firstWhere('user_id', $viewer->id);

                return $rank === null ? null : ($mine ? $present($mine) : ['rank' => $rank, 'is_current_user' => true, 'name' => $viewer->name]);
            })() : null,
        ]]);
    }

    /**
     * Streaks. The daily streak is the shared one (with freezes) once the
     * league link migration has run; the correct-answers-in-a-row streak
     * stays the module's own.
     */
    public function myStreak(Request $request)
    {
        $streak = StandaloneQuizStreak::firstOrCreate(['user_id' => $request->user()->id]);
        $data = [
            'daily_participation_current' => (int) $streak->daily_participation_current,
            'daily_participation_best' => (int) $streak->daily_participation_best,
            'last_participation_date' => $streak->last_participation_date?->format('Y-m-d'),
            'consecutive_correct_current' => (int) $streak->consecutive_correct_current,
            'consecutive_correct_best' => (int) $streak->consecutive_correct_best,
        ];

        if (StandaloneQuizRewards::supported()) {
            $shared = Streak::where('user_id', $request->user()->id)->first();
            if ($shared) {
                // A lapsed streak (gap longer than the freezes cover) shows 0.
                $data['daily_participation_current'] = $shared->effectiveCurrent();
                $data['daily_participation_best'] = (int) $shared->longest_streak;
                $data['last_participation_date'] = $shared->last_active_date?->toDateString();
                $data['played_today'] = $shared->last_active_date !== null && $shared->last_active_date->isToday();
                $data['is_at_risk'] = $shared->isAtRisk();
                $data['freezes_available'] = QuizService::supportsStreakFreezes() ? (int) $shared->freezes_available : 0;
                $data['freezes_max'] = QuizRules::int('quiz_streak_freeze_max');
            }
            $data['total_xp'] = $this->quiz->totalXp((int) $request->user()->id);
        }

        return response()->json(['success' => true, 'data' => $data]);
    }

    public function history(Request $request)
    {
        $items = StandaloneQuizAttempt::with('quiz:id,title,slug')
            ->where('user_id', $request->user()->id)
            ->latest('started_at')->paginate(20);

        return response()->json(['success' => true, 'data' => $items]);
    }

    private function savedAnswerColumns(): array
    {
        $columns = ['question_id', 'selected_option_ids', 'answer_text'];
        foreach (['time_taken_seconds', 'first_answered_at', 'answer_change_count', 'client_request_id', 'is_first_attempt', 'answer_order', 'bloom_level', 'difficulty_at_attempt', 'source'] as $optional) {
            if (\Illuminate\Support\Facades\Schema::hasColumn('standalone_quiz_answers', $optional)) {
                $columns[] = $optional;
            }
        }
        if (\App\Services\StandaloneQuiz\StandaloneQuizContent::proSupported()) $columns[] = 'answer_pairs';

        return $columns;
    }
}
