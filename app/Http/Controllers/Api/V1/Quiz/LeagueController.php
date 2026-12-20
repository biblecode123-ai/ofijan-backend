<?php

namespace App\Http\Controllers\Api\V1\Quiz;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\League;
use App\Models\LeagueLeaderboard;
use App\Models\LeagueMembership;
use App\Models\User;
use App\Services\EntitlementService;
use App\Services\Quiz\QuizRules;
use App\Services\Quiz\QuizService;
use App\Models\StandaloneQuiz;
use App\Services\StandaloneQuiz\StandaloneQuizRewards;
use Illuminate\Http\Request;

/**
 * League API for students. A League is an admin-created competition group
 * with NO time interval of its own — each Quiz owns its availability window.
 *
 * index, show, leaderboard and live are readable without an account (the
 * live view is shown on stream); names on those boards follow the
 * quiz_public_name_style rule unless the row is the signed-in student's own.
 */
class LeagueController extends BaseController
{
    public function __construct(private QuizService $quiz)
    {
    }

    /**
     * Every active league, plus (when signed in) the student's memberships,
     * lifetime XP and the next XP tier — the shape the website's leagues
     * page reads: { leagues, my_memberships, lifetime_xp, my_league,
     * next_league, xp_to_next_league }.
     */
    public function index(Request $request)
    {
        $user = $this->viewer($request);

        $leagues = League::where('is_active', true)
            ->withCount($this->countRelations())
            ->orderBy('tier_order')
            ->orderBy('name')
            ->get();

        $data = [
            'leagues' => $leagues->map(fn (League $league) => $this->payload($league))->values(),
            'my_memberships' => [],
            'lifetime_xp' => 0,
            'my_league' => null,
            'next_league' => null,
            'xp_to_next_league' => null,
        ];

        if ($user) {
            $memberships = LeagueMembership::where('user_id', $user->id)
                ->where('is_active', true)
                ->orderByDesc('total_xp_earned')
                ->get();
            $data['my_memberships'] = $memberships->pluck('league_id')->map(fn ($id) => (int) $id)->values();

            $totalXp = $this->quiz->totalXp($user->id);
            $data['lifetime_xp'] = $totalXp;

            $top = $memberships->first();
            $mine = $top ? $leagues->firstWhere('id', $top->league_id) : null;
            $data['my_league'] = $mine ? $this->payload($mine) : null;

            $next = $leagues->filter(fn ($l) => (int) $l->min_xp > $totalXp)->sortBy('min_xp')->first();
            $data['next_league'] = $next ? $this->payload($next) : null;
            $data['xp_to_next_league'] = $next ? max(0, (int) $next->min_xp - $totalXp) : null;
        }

        return response()->json(['success' => true, 'data' => $data]);
    }

    public function show(Request $request, $id)
    {
        $league = League::withCount($this->countRelations())->findOrFail($id);

        $payload = $this->payload($league);
        $user = $this->viewer($request);

        if ($user) {
            $membership = LeagueMembership::where('user_id', $user->id)
                ->where('league_id', $league->id)
                ->first();

            $payload['my_membership'] = $membership ? [
                'is_active' => (bool) $membership->is_active,
                'joined_at' => $membership->joined_at,
                'total_xp_earned' => (int) $membership->total_xp_earned,
                'quizzes_completed' => (int) $membership->quizzes_completed,
                'rank' => $this->quiz->leagueRank($league->id, $user->id, LeagueLeaderboard::PERIOD_ALL_TIME),
            ] : null;
        }

        return response()->json(['success' => true, 'data' => $payload]);
    }

    /**
     * One league's leaderboard for a period (daily | weekly | monthly |
     * all_time), with rank movement and the viewer's own row as `me`.
     */
    public function leaderboard(Request $request, $id)
    {
        $league = League::findOrFail($id);
        $period = $request->query('period', LeagueLeaderboard::PERIOD_ALL_TIME);

        if (! in_array($period, LeagueLeaderboard::PERIODS, true)) {
            return response()->json(['success' => false, 'message' => 'Invalid period.'], 422);
        }

        $limit = (int) ($request->query('per_page') ?? $request->query('limit', 50));
        $user = $this->viewer($request);
        $board = $this->quiz->leagueBoard($league, $period, $limit ?: 50);

        $rows = array_map(fn ($row) => $this->presentRow($row, $user), $board['rows']);
        $me = $user ? $this->quiz->leagueBoardRow($league, $user->id, $period) : null;

        return response()->json([
            'success' => true,
            'data' => [
                'league_id' => $league->id,
                'league' => ['id' => $league->id, 'name' => $league->name, 'slug' => $league->slug],
                'period' => $board['period'],
                'period_start' => $board['period_start'],
                'period_end' => $board['period_end'],
                'leaderboard' => [
                    'data' => $rows,
                    'current_page' => 1,
                    'per_page' => count($rows),
                    'total' => $board['total'],
                    'total_pages' => 1,
                ],
                'me' => $me ? $this->presentRow($me, $user) : null,
            ],
        ]);
    }

    /**
     * Everything the live stream view needs in one call: the league, its
     * board for the chosen period, and the current (or latest) quiz with its
     * own top players. Public and safe to poll every few seconds.
     */
    public function live(Request $request, $id)
    {
        $league = League::where('is_active', true)->findOrFail($id);
        $period = $request->query('period', LeagueLeaderboard::PERIOD_WEEKLY);
        if (! in_array($period, LeagueLeaderboard::PERIODS, true)) {
            $period = LeagueLeaderboard::PERIOD_WEEKLY;
        }

        $size = QuizRules::int('quiz_live_board_size');
        $board = $this->quiz->leagueBoard($league, $period, $size);

        // The quiz to feature: one open right now, else the latest one.
        $quizzes = Exam::where('league_id', $league->id)
            ->where('is_active', true)
            ->whereHas('category', fn ($c) => $c->where('slug', ExamCategory::QUIZ_SLUG))
            ->where('audience', 'public')
            ->orderByDesc('active_from')
            ->orderByDesc('id')
            ->limit(20)
            ->get();
        $featured = $quizzes->first(fn (Exam $e) => $this->quiz->availabilityStatus($e) === 'active')
            ?? $quizzes->first(fn (Exam $e) => $this->quiz->availabilityStatus($e) === 'expired')
            ?? $quizzes->first();

        $featuredPayload = null;
        // An open standalone quiz beats a closed or upcoming exam-based one.
        $openStandalone = ($featured && $this->quiz->availabilityStatus($featured) === 'active') ? null : $this->openStandaloneQuiz($league);
        if ($openStandalone) {
            $quizBoard = app(StandaloneQuizRewards::class)->quizLeaderboard($openStandalone, 5);
            $featuredPayload = [
                'id' => $openStandalone->id,
                'kind' => 'standalone',
                'title' => $openStandalone->title,
                'status' => 'active',
                'starts_at' => optional($openStandalone->starts_at)->toIso8601String(),
                'ends_at' => optional($openStandalone->ends_at)->toIso8601String(),
                'players' => $quizBoard['total_players'],
                'top' => array_map(fn ($row) => $this->presentRow($row, null), $quizBoard['rows']),
            ];
        } elseif ($featured) {
            $quizBoard = $this->quiz->quizLeaderboard($featured, 5);
            $featuredPayload = [
                'id' => $featured->id,
                'kind' => 'exam',
                'title' => $featured->exam_title,
                'status' => $this->quiz->availabilityStatus($featured),
                'starts_at' => optional($featured->active_from)->toIso8601String(),
                'ends_at' => optional($featured->active_until)->toIso8601String(),
                'players' => $quizBoard['total_players'],
                'top' => array_map(fn ($row) => $this->presentRow($row, null), $quizBoard['rows']),
            ];
        }

        return response()->json([
            'success' => true,
            'data' => [
                'league' => [
                    'id' => $league->id,
                    'name' => $league->name,
                    'description' => $league->description,
                    'icon' => $league->icon,
                    'members_count' => LeagueMembership::where('league_id', $league->id)->where('is_active', true)->count(),
                ],
                'period' => $board['period'],
                'period_start' => $board['period_start'],
                'period_end' => $board['period_end'],
                'players' => $board['total'],
                'rows' => array_map(fn ($row) => $this->presentRow($row, null), $board['rows']),
                'featured_quiz' => $featuredPayload,
                // A live quiz show running for this league right now; the
                // live page switches to the game while it runs.
                'live_show' => $this->liveShow($league),
                'server_time' => now()->toIso8601String(),
                'refresh_seconds' => 15,
            ],
        ]);
    }

    /** Join a league. Only active members earn that league's points. */
    public function join(Request $request, $id)
    {
        $league = League::findOrFail($id);

        if (! $league->is_active) {
            return response()->json(['success' => false, 'message' => 'This League is not active.'], 422);
        }

        $membership = LeagueMembership::updateOrCreate(
            ['user_id' => $request->user()->id, 'league_id' => $league->id],
            ['is_active' => true, 'joined_at' => now()]
        );

        return response()->json([
            'success' => true,
            'message' => "Joined {$league->name}.",
            'data' => ['id' => $membership->id, 'league_id' => $league->id],
        ]);
    }

    /**
     * Student leaves a league. The membership row is kept (XP history stays
     * coherent) but marked inactive, so league leaderboards stop counting
     * future contributions — mirroring QuizService's is_active checks.
     */
    public function leave(Request $request, $id)
    {
        $league = League::findOrFail($id);

        $membership = LeagueMembership::where('user_id', $request->user()->id)
            ->where('league_id', $league->id)
            ->first();

        if (! $membership || ! $membership->is_active) {
            return response()->json(['success' => false, 'message' => 'You are not a member of this League.'], 422);
        }

        $membership->is_active = false;
        $membership->save();

        return response()->json([
            'success' => true,
            'message' => "Left {$league->name}.",
            'data' => ['id' => $membership->id, 'league_id' => $league->id, 'is_active' => false],
        ]);
    }

    public function myLeagues(Request $request)
    {
        $memberships = LeagueMembership::where('user_id', $request->user()->id)
            ->where('is_active', true)
            ->with('league')
            ->get()
            ->filter(fn ($m) => $m->league !== null);

        return response()->json([
            'success' => true,
            'data' => $memberships->map(fn ($membership) => [
                'league' => [
                    'id' => $membership->league->id,
                    'name' => $membership->league->name,
                    'slug' => $membership->league->slug,
                ],
                'total_xp_earned' => (int) $membership->total_xp_earned,
                'quizzes_completed' => (int) $membership->quizzes_completed,
                'rank' => $this->quiz->leagueRank($membership->league_id, $request->user()->id, LeagueLeaderboard::PERIOD_ALL_TIME),
                'weekly' => $this->quiz->leagueBoardRow($membership->league, $request->user()->id, LeagueLeaderboard::PERIOD_WEEKLY),
            ])->values(),
        ]);
    }

    /** The signed-in student on a route that also allows guests. */
    private function viewer(Request $request): ?User
    {
        return $request->user() ?? auth('sanctum')->user();
    }

    /** A board row as shown to this viewer: public name unless it's their own row. */
    private function liveShow(League $league): ?array
    {
        static $ready = null;
        $ready ??= \Illuminate\Support\Facades\Schema::hasTable('live_quiz_sessions');
        if (! $ready) {
            return null;
        }

        $session = \App\Models\LiveQuizSession::where('league_id', $league->id)
            ->where('status', '!=', \App\Models\LiveQuizSession::ENDED)
            ->where('created_at', '>=', now()->subHours(12))
            ->latest('id')
            ->first(['id', 'code', 'status']);

        return $session ? ['code' => $session->code, 'status' => $session->status] : null;
    }

    private function presentRow(array $row, ?User $viewer): array
    {
        $isMe = $viewer && (int) $row['user_id'] === (int) $viewer->id;
        $row['is_current_user'] = $isMe;
        $row['name'] = $isMe ? ($viewer->name ?: 'You') : QuizRules::publicName($row['name'] ?? null);

        return $row;
    }

    private function payload(League $league): array
    {
        return [
            'id' => $league->id,
            'name' => $league->name,
            'slug' => $league->slug,
            'description' => $league->description,
            'icon' => $league->icon,
            'tier_order' => (int) $league->tier_order,
            'min_xp' => (int) $league->min_xp,
            'is_active' => (bool) $league->is_active,
            'members_count' => (int) ($league->memberships_count ?? 0),
            // Exam-based quizzes plus published standalone quizzes.
            'quizzes_count' => (int) ($league->quizzes_count ?? 0) + (int) ($league->standalone_quizzes_count ?? 0),
        ];
    }

    /** Member and quiz counts for league lists and pages. */
    private function countRelations(): array
    {
        $counts = [
            'memberships' => fn ($q) => $q->where('is_active', true),
            'exams as quizzes_count' => fn ($q) => $q->where('is_active', true)
                ->whereHas('category', fn ($c) => $c->where('slug', ExamCategory::QUIZ_SLUG)),
        ];
        if (StandaloneQuizRewards::supported()) {
            $counts['standaloneQuizzes as standalone_quizzes_count'] = fn ($q) => $q->where('status', 'published');
        }

        return $counts;
    }

    /** A standalone quiz of this league that is open right now, if any. */
    private function openStandaloneQuiz(League $league): ?StandaloneQuiz
    {
        if (! StandaloneQuizRewards::supported()) {
            return null;
        }

        return StandaloneQuiz::where('league_id', $league->id)
            ->where('status', 'published')
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()))
            ->latest('published_at')
            ->first();
    }
}
