<?php

namespace App\Services\StandaloneQuiz;

use App\Models\LeagueLeaderboard;
use App\Models\StandaloneQuiz;
use App\Models\StandaloneQuizAttempt;
use App\Models\User;
use App\Models\XpAward;
use App\Services\Quiz\QuizRules;
use App\Services\Quiz\QuizService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Feeds a finished standalone quiz into the shared quiz gamification: the
 * xp_awards ledger, the daily streak (with freezes and milestones) and the
 * leaderboards of the quiz's league. The rules are the same ones the CMS
 * Quiz Rules page sets for every quiz, so a student has one XP total, one
 * streak and one board per league whichever kind of quiz they play.
 *
 *  - XP per correct answer = question points (at least 1) x the per-point rule.
 *  - "Quiz finished" XP = the quiz's own xp_reward when set, else the rule.
 *  - Answer streak, speed and perfect-score bonuses as for every quiz.
 *  - One rewarded attempt per student per quiz; later attempts still count
 *    for the daily streak but earn no XP.
 *  - League points only when the student is an active member of the
 *    quiz's league, as for exam-based quizzes.
 *
 * Ledger keys start with "squiz:{attempt}:" so they never collide with the
 * exam-based "quiz:{attempt}:" keys.
 */
class StandaloneQuizRewards
{
    public function __construct(private QuizService $quiz) {}

    /** Whether the 2026_12_20 link migration has run (league_id + ledger column). */
    public static function supported(): bool
    {
        static $supported = null;

        return $supported ??= Schema::hasColumn('xp_awards', 'standalone_quiz_id')
            && Schema::hasColumn('standalone_quizzes', 'league_id');
    }

    public function award(StandaloneQuizAttempt $attempt, StandaloneQuiz $quiz): array
    {
        if (! static::supported()) {
            return ['linked' => false];
        }

        $userId = (int) $attempt->user_id;
        $alreadyRewarded = XpAward::where('user_id', $userId)
            ->where('standalone_quiz_id', $quiz->id)
            ->where('idempotency_key', 'like', 'squiz:%')
            ->where('idempotency_key', 'not like', "squiz:{$attempt->id}:%")
            ->exists();

        // Playing counts for the daily streak even when the XP was already earned.
        $streak = $this->quiz->recordParticipation($userId);
        $milestone = $this->quiz->awardMilestone($userId, $streak, null);
        if (($milestone['freezes'] ?? 0) > 0) {
            $streak['freezes_available'] = (int) ($streak['freezes_available'] ?? 0) + (int) $milestone['freezes'];
        }

        $league = $quiz->league_id ? $this->quiz->activeLeagueFor($userId, (int) $quiz->league_id) : null;

        $questionXp = 0;
        $bonuses = [];
        $bonusXp = 0;
        $leagueResult = ['league' => null, 'points' => 0];

        if (! $alreadyRewarded) {
            $questions = $quiz->questions()->get(['id', 'points']);
            $answers = $attempt->answers()->get(['question_id', 'is_correct'])->keyBy('question_id');
            $xpPerPoint = QuizRules::int('quiz_xp_per_correct_point');

            foreach ($questions as $question) {
                $answer = $answers->get($question->id);
                if (! $answer || ! $answer->is_correct) {
                    continue;
                }
                $xp = max(1, (int) round((float) $question->points)) * $xpPerPoint;
                $questionXp += $xp;
                $this->quiz->awardXp([
                    'user_id' => $userId,
                    'source_type' => XpAward::SOURCE_QUESTION_CORRECT,
                    'source_id' => $question->id,
                    'xp_amount' => $xp,
                    'description' => 'Correct answer in "'.$quiz->title.'"',
                    'standalone_quiz_id' => $quiz->id,
                    'league_id' => $league?->id,
                    'idempotency_key' => "squiz:{$attempt->id}:question:{$question->id}",
                ]);
            }

            $plan = $this->quiz->planBonuses(
                $questions->map(fn ($q) => (bool) ($answers->get($q->id)?->is_correct))->all(),
                (int) $attempt->total_questions ?: $questions->count(),
                (int) $attempt->correct_count,
                (int) ($quiz->duration_seconds ?? 0),
                $attempt->submitted_at ? (int) $attempt->duration_seconds : null,
                (int) ($quiz->xp_reward ?? 0) > 0 ? (int) $quiz->xp_reward : null
            );

            foreach ($plan as $bonus) {
                if ($bonus['xp'] <= 0) {
                    continue;
                }
                $this->quiz->awardXp([
                    'user_id' => $userId,
                    'source_type' => $bonus['type'],
                    'source_id' => $quiz->id,
                    'xp_amount' => $bonus['xp'],
                    'description' => $bonus['label'].' in "'.$quiz->title.'"',
                    'standalone_quiz_id' => $quiz->id,
                    'league_id' => $league?->id,
                    'idempotency_key' => "squiz:{$attempt->id}:bonus:".strtolower($bonus['type']),
                ]);
                $bonuses[] = $bonus;
                $bonusXp += $bonus['xp'];
            }

            if ($league) {
                $leagueResult = $this->quiz->contributeToLeague($league, $userId, $questionXp + $bonusXp);
            }
        }

        return [
            'linked' => true,
            'awards_withheld' => $alreadyRewarded ? 'QUIZ_ALREADY_REWARDED' : null,
            'question_xp' => $questionXp,
            'bonuses' => $bonuses,
            'bonus_xp' => $bonusXp,
            'streak' => $streak,
            'streak_reward_xp' => $milestone['xp'],
            'streak_freeze_awarded' => $milestone['freezes'] ?? 0,
            'milestone' => $milestone['milestone'],
            'total_xp_this_quiz' => $questionXp + $bonusXp + $milestone['xp'],
            'total_xp' => $this->quiz->totalXp($userId),
            'league' => $leagueResult['league'] ?? ($league ? ['id' => $league->id, 'name' => $league->name, 'slug' => $league->slug] : null),
            'league_points' => $leagueResult['points'] ?? 0,
            'league_member' => $league !== null,
            'league_rank' => $league
                ? $this->quiz->leagueRank($league->id, $userId, LeagueLeaderboard::PERIOD_WEEKLY)
                : null,
            'quiz_rank' => $this->quizRank($quiz, $userId),
        ];
    }

    /**
     * Ranking for one standalone quiz: each student's first finished
     * attempt, by correct answers, then score, then less time, then who
     * finished first (a quiz-show podium).
     */
    public function quizLeaderboard(StandaloneQuiz $quiz, int $limit = 50): array
    {
        $ranked = [];
        $seen = [];
        foreach ($this->rankingQuery($quiz)->get() as $row) {
            if (isset($seen[$row->user_id])) {
                continue;
            }
            $seen[$row->user_id] = true;
            $ranked[] = $row;
        }

        $userIds = array_map(fn ($r) => (int) $r->user_id, $ranked);
        $names = User::whereIn('id', $userIds)->pluck('name', 'id');
        $xp = static::supported()
            ? XpAward::whereIn('user_id', $userIds)->where('standalone_quiz_id', $quiz->id)
                ->where('idempotency_key', 'like', 'squiz:%')
                ->selectRaw('user_id, SUM(xp_amount) as xp')->groupBy('user_id')->pluck('xp', 'user_id')
            : collect();

        $rows = [];
        foreach (array_slice($ranked, 0, max(1, min($limit, 200))) as $i => $row) {
            $rows[] = [
                'rank' => $i + 1,
                'user_id' => (int) $row->user_id,
                'name' => $names->get($row->user_id),
                'correct_answers' => (int) $row->correct_count,
                'total_questions' => (int) $row->total_questions,
                'score' => round((float) $row->score, 1),
                'time_used_seconds' => (int) $row->duration_seconds,
                'xp' => (int) ($xp[$row->user_id] ?? 0),
                'finished_at' => $row->submitted_at ? \Illuminate\Support\Carbon::parse($row->submitted_at)->toIso8601String() : null,
            ];
        }

        return ['rows' => $rows, 'total_players' => count($ranked)];
    }

    public function quizRank(StandaloneQuiz $quiz, int $userId): ?int
    {
        $position = 0;
        $seen = [];
        foreach ($this->rankingQuery($quiz)->get(['user_id']) as $row) {
            if (isset($seen[$row->user_id])) {
                continue;
            }
            $seen[$row->user_id] = true;
            $position++;
            if ((int) $row->user_id === $userId) {
                return $position;
            }
        }

        return null;
    }

    private function rankingQuery(StandaloneQuiz $quiz)
    {
        return DB::table('standalone_quiz_attempts')
            ->where('quiz_id', $quiz->id)
            ->where('status', 'completed')
            ->whereNotNull('submitted_at')
            ->select(['id', 'user_id', 'correct_count', 'total_questions', 'score', 'duration_seconds', 'submitted_at'])
            ->orderByDesc('correct_count')
            ->orderByDesc('score')
            ->orderBy('duration_seconds')
            ->orderBy('submitted_at')
            ->orderBy('id');
    }
}
