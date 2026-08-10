<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\PointsSetting;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\QuestionStat;
use App\Models\QuizEngine\Attempt;
use App\Models\QuizEngine\League;
use App\Models\QuizEngine\LeagueLeaderboard;
use App\Models\QuizEngine\Quiz;
use App\Models\QuizEngine\QuizQuestion;
use App\Models\QuizEngine\Streak;
use App\Models\QuizEngine\XpAward;
use App\Models\User;
use App\Services\PointService;
use App\Services\QuizEngine\QuizEngineService;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

/**
 * Quiz engine gamification domain tests (MySQL, transactional rollback).
 */
class QuizEngineGamificationTest extends BaseTestCase
{
    use \Tests\CreatesApplication;

    protected QuizEngineService $engine;

    protected function setUp(): void
    {
        parent::setUp();
        DB::beginTransaction();
        $this->engine = app(QuizEngineService::class);

        // Speed XP is opt-in via points_settings. Existing XP-composition
        // assertions expect the pre-speed totals, so pin it OFF here; the
        // dedicated speed tests re-enable it with controlled timestamps.
        PointsSetting::updateOrCreate(
            ['key' => 'xp_speed_enabled'],
            ['value' => '0', 'group' => 'learning', 'is_active' => true]
        );
        app(PointService::class)->clearSettingsCache();
    }

    protected function tearDown(): void
    {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        parent::tearDown();
    }

    // ------------------------------------------------------------------
    // Helpers
    // ------------------------------------------------------------------

    private function makeAdmin(): User
    {
        return User::factory()->admin()->create();
    }

    private function makeStudent(): User
    {
        return User::factory()->student()->create();
    }

    private function makeQuestion(): int
    {
        $question = Question::create([
            'question_text' => 'Question ' . uniqid(),
            'question_type' => 'multiple_choice',
            'created_by' => $this->makeAdmin()->id,
            'approved' => true,
        ]);

        QuestionOption::create([
            'question_id' => $question->id,
            'option_text' => 'Option A',
            'is_correct' => false,
        ]);
        QuestionOption::create([
            'question_id' => $question->id,
            'option_text' => 'Option B',
            'is_correct' => true,
        ]);

        return $question->id;
    }

    /**
     * Attach legacy question_stats so the computed Question::difficulty_level
     * accessor returns a deterministic level (correctRate 0..1).
     */
    private function makeQuestionWithDifficulty(float $correctRate): int
    {
        $questionId = $this->makeQuestion();

        $category = ExamCategory::firstOrCreate(
            ['slug' => ExamCategory::QUIZ_SLUG],
            ['name' => 'Quiz Category']
        );
        $exam = Exam::create([
            'exam_title' => 'Stats Exam ' . uniqid(),
            'category_id' => $category->id,
            'created_by' => $this->makeAdmin()->id,
        ]);

        QuestionStat::create([
            'exam_id' => $exam->id,
            'question_id' => $questionId,
            'total_attempts' => 100,
            'correct_answers' => (int) round(100 * $correctRate),
            'wrong_answers' => 100 - (int) round(100 * $correctRate),
            'skipped_answers' => 0,
            'average_score' => 0,
            'unique_users_count' => 0,
            'difficulty_index' => $correctRate,
        ]);

        return $questionId;
    }

    private function makePublishedQuiz(array $questionIds = [], int $duration = 30, ?League $league = null): Quiz
    {
        $admin = $this->makeAdmin();
        $quiz = Quiz::create([
            'title' => 'Gamified Quiz ' . uniqid(),
            'description' => 'desc',
            'status' => Quiz::STATUS_DRAFT,
            'duration_minutes' => $duration,
            'created_by' => $admin->id,
            'league_id' => $league?->id,
        ]);

        foreach ($questionIds as $i => $questionId) {
            QuizQuestion::create(['quiz_id' => $quiz->id, 'question_id' => $questionId, 'position' => $i]);
        }

        return $this->engine->publish($quiz, $admin->id);
    }

    private function correctOption(int $questionId): int
    {
        return QuestionOption::where('question_id', $questionId)->where('is_correct', true)->firstOrFail()->id;
    }

    private function completeAttempt(Quiz $quiz, User $student, array $questionIds, float $correctShare): Attempt
    {
        $attempt = $this->engine->startAttempt($quiz, $student->id);
        $correct = max(1, (int) round(count($questionIds) * $correctShare));

        foreach ($questionIds as $i => $questionId) {
            if ($i < $correct) {
                $this->engine->saveAnswer($attempt, $questionId, $this->correctOption($questionId), $student->id);
            } else {
                $wrong = QuestionOption::where('question_id', $questionId)->where('is_correct', false)->firstOrFail()->id;
                $this->engine->saveAnswer($attempt, $questionId, $wrong, $student->id);
            }
        }

        return $this->engine->submitAttempt($attempt, $student->id);
    }

    // ------------------------------------------------------------------
    // XP award: idempotency
    // ------------------------------------------------------------------

    public function test_award_xp_created_exactly_once_per_attempt()
    {
        [$q1, $q2] = [$this->makeQuestion(), $this->makeQuestion()];
        $quiz = $this->makePublishedQuiz([$q1, $q2]);
        $student = $this->makeStudent();

        $attempt = $this->completeAttempt($quiz, $student, [$q1, $q2], 1.0);

        // Direct re-award attempts must be idempotent.
        $again = $this->engine->awardXp($attempt->refresh());

        $this->assertSame(1, XpAward::where('attempt_id', $attempt->id)->count());
        $this->assertSame($again->id, XpAward::where('attempt_id', $attempt->id)->first()->id);
    }

    public function test_award_xp_skipped_while_in_progress()
    {
        [$q1] = [$this->makeQuestion()];
        $quiz = $this->makePublishedQuiz([$q1]);
        $student = $this->makeStudent();
        $attempt = $this->engine->startAttempt($quiz, $student->id);

        $this->assertNull($this->engine->awardXp($attempt));
    }

    // ------------------------------------------------------------------
    // Speed XP (server timestamps + configurable bands)
    // ------------------------------------------------------------------

    public function test_award_xp_speed_bonus_uses_server_timestamps_and_bands()
    {
        // Re-enable speed XP (setUp pins it off) and rely on the default
        // bands (0-5s → 5, 6-10s → 3, 11-20s → 1) so the math is explicit.
        PointsSetting::updateOrCreate(
            ['key' => 'xp_speed_enabled'],
            ['value' => '1', 'group' => 'learning', 'is_active' => true]
        );
        app(PointService::class)->clearSettingsCache();

        [$q1, $q2] = [$this->makeQuestion(), $this->makeQuestion()];
        $quiz = $this->makePublishedQuiz([$q1, $q2]);
        $student = $this->makeStudent();

        $this->travelTo('2026-08-01 09:00:00');
        $attempt = $this->engine->startAttempt($quiz, $student->id);

        // First answer measured from attempt start: +2s → band 1 (+5).
        $this->travelTo('2026-08-01 09:00:02');
        $this->engine->saveAnswer($attempt, $q1, $this->correctOption($q1), $student->id);

        // Second answer measured from the previous answer: +10s → band 2 (+3).
        $this->travelTo('2026-08-01 09:00:12');
        $this->engine->saveAnswer($attempt, $q2, $this->correctOption($q2), $student->id);

        $attempt = $this->engine->submitAttempt($attempt, $student->id);

        $award = XpAward::where('attempt_id', $attempt->id)->firstOrFail();

        $this->assertSame(8, $award->speed_bonus_xp, '2s→5 + 10s→3 = 8 speed XP.');
        // base 10+10 + difficulty 0 + completion 25 + accuracy 15 + speed 8.
        $this->assertSame(68, $award->total_xp);
    }

    public function test_award_xp_speed_bonus_respects_per_question_flag()
    {
        PointsSetting::updateOrCreate(
            ['key' => 'xp_speed_enabled'],
            ['value' => '1', 'group' => 'learning', 'is_active' => true]
        );
        app(PointService::class)->clearSettingsCache();

        $q1 = $this->makeQuestion();
        $q2 = $this->makeQuestion();
        $admin = $this->makeAdmin();

        $quiz = Quiz::create([
            'title' => 'Flagged Quiz ' . uniqid(),
            'status' => Quiz::STATUS_DRAFT,
            'duration_minutes' => 30,
            'created_by' => $admin->id,
        ]);
        // q1: speed XP allowed (default true). q2: explicitly disabled.
        QuizQuestion::create(['quiz_id' => $quiz->id, 'question_id' => $q1, 'position' => 0]);
        QuizQuestion::create([
            'quiz_id' => $quiz->id,
            'question_id' => $q2,
            'position' => 1,
            'speed_xp_enabled' => false,
        ]);
        $quiz = $this->engine->publish($quiz, $admin->id);
        $student = $this->makeStudent();

        $this->travelTo('2026-08-01 09:00:00');
        $attempt = $this->engine->startAttempt($quiz, $student->id);

        // Both answered within 5s — only q1 earns the band bonus.
        $this->travelTo('2026-08-01 09:00:02');
        $this->engine->saveAnswer($attempt, $q1, $this->correctOption($q1), $student->id);
        $this->travelTo('2026-08-01 09:00:04');
        $this->engine->saveAnswer($attempt, $q2, $this->correctOption($q2), $student->id);

        $attempt = $this->engine->submitAttempt($attempt, $student->id);

        $award = XpAward::where('attempt_id', $attempt->id)->firstOrFail();
        $this->assertSame(5, $award->speed_bonus_xp, 'Only the speed-enabled question earns bonus.');
    }

    public function test_award_xp_speed_bonus_never_awarded_for_wrong_answers()
    {
        PointsSetting::updateOrCreate(
            ['key' => 'xp_speed_enabled'],
            ['value' => '1', 'group' => 'learning', 'is_active' => true]
        );
        app(PointService::class)->clearSettingsCache();

        [$q1] = [$this->makeQuestion()];
        $quiz = $this->makePublishedQuiz([$q1]);
        $student = $this->makeStudent();

        $this->travelTo('2026-08-01 09:00:00');
        $attempt = $this->engine->startAttempt($quiz, $student->id);

        $this->travelTo('2026-08-01 09:00:01'); // Fast… but wrong.
        $wrong = QuestionOption::where('question_id', $q1)->where('is_correct', false)->firstOrFail()->id;
        $this->engine->saveAnswer($attempt, $q1, $wrong, $student->id);

        $attempt = $this->engine->submitAttempt($attempt, $student->id);

        $award = XpAward::where('attempt_id', $attempt->id)->firstOrFail();
        $this->assertSame(0, $award->speed_bonus_xp, 'Wrong answers never earn speed XP.');
        $this->assertSame(0, $award->base_xp);
    }

    // ------------------------------------------------------------------
    // XP composition
    // ------------------------------------------------------------------

    public function test_award_xp_base_plus_completion_bonus()
    {
        [$q1, $q2] = [$this->makeQuestion(), $this->makeQuestion()];
        $quiz = $this->makePublishedQuiz([$q1, $q2]);
        $student = $this->makeStudent();

        $attempt = $this->completeAttempt($quiz, $student, [$q1, $q2], 1.0);

        $award = XpAward::where('attempt_id', $attempt->id)->firstOrFail();

        // unknown difficulty → 1.0×: base 10 per correct answer.
        $this->assertSame(20, $award->base_xp);
        // completion bonus 25 (default), accuracy >= 90% → +15.
        $this->assertSame(40, $award->completion_bonus_xp);
        $this->assertSame(0, $award->difficulty_bonus_xp);
        $this->assertSame(60, $award->total_xp);
        $this->assertNotNull($award->awarded_at);
    }

    public function test_award_xp_difficulty_weighting_hard_question_pays_more()
    {
        $hard = $this->makeQuestionWithDifficulty(0.20); // index 0.2 → hard (1.5×)
        $easy = $this->makeQuestionWithDifficulty(0.90); // index 0.9 → easy (1.0×)
        $quiz = $this->makePublishedQuiz([$hard, $easy]);
        $student = $this->makeStudent();

        $attempt = $this->completeAttempt($quiz, $student, [$hard, $easy], 1.0);

        $award = XpAward::where('attempt_id', $attempt->id)->firstOrFail();

        // base 10 each; hard adds +5 (10×1.5), easy +0.
        $this->assertSame(20, $award->base_xp);
        $this->assertSame(5, $award->difficulty_bonus_xp);
        $this->assertSame(25 + 15, $award->completion_bonus_xp);
    }

    public function test_award_xp_no_accuracy_bonus_below_90_percent()
    {
        [$q1, $q2] = [$this->makeQuestion(), $this->makeQuestion()];
        $quiz = $this->makePublishedQuiz([$q1, $q2]);
        $student = $this->makeStudent();

        $attempt = $this->completeAttempt($quiz, $student, [$q1, $q2], 0.5); // 50%

        $award = XpAward::where('attempt_id', $attempt->id)->firstOrFail();

        $this->assertSame(10, $award->base_xp);
        $this->assertSame(25, $award->completion_bonus_xp); // no accuracy bonus
    }

    // ------------------------------------------------------------------
    // Streaks
    // ------------------------------------------------------------------

    public function test_streak_advances_on_consecutive_days()
    {
        [$q1] = [$this->makeQuestion()];
        $student = $this->makeStudent();

        $this->travelTo('2026-08-01 09:00:00');
        $day1 = $this->makePublishedQuiz([$q1], 30);
        $this->completeAttempt($day1, $student, [$q1], 1.0);

        $this->travelTo('2026-08-02 09:00:00');
        $q2 = $this->makeQuestion();
        $day2 = $this->makePublishedQuiz([$q2], 30);
        $this->completeAttempt($day2, $student, [$q2], 1.0);

        $streak = Streak::where('user_id', $student->id)->firstOrFail();
        $this->assertSame(2, $streak->current_streak);
        $this->assertSame(2, $streak->longest_streak);
        $this->assertEquals('2026-08-02', $streak->last_active_date->toDateString());
    }

    public function test_streak_resets_after_a_gap()
    {
        [$q1] = [$this->makeQuestion()];
        $student = $this->makeStudent();

        $this->travelTo('2026-08-01 09:00:00');
        $this->completeAttempt($this->makePublishedQuiz([$q1], 30), $student, [$q1], 1.0);

        // Gap: skip Aug 2.
        $this->travelTo('2026-08-03 09:00:00');
        $q2 = $this->makeQuestion();
        $this->completeAttempt($this->makePublishedQuiz([$q2], 30), $student, [$q2], 1.0);

        $streak = Streak::where('user_id', $student->id)->firstOrFail();
        $this->assertSame(1, $streak->current_streak, 'Streak must reset after a missed day.');
        $this->assertSame(1, $streak->longest_streak);
    }

    public function test_streak_milestone_bonus_awarded_on_day_3()
    {
        $student = $this->makeStudent();

        foreach ([1, 2, 3] as $day) {
            $this->travelTo("2026-08-{$day} 09:00:00");
            $q = $this->makeQuestion();
            $attempt = $this->completeAttempt(
                $this->makePublishedQuiz([$q], 30),
                $student,
                [$q],
                1.0
            );
            $award = XpAward::where('attempt_id', $attempt->id)->first();
            if ($day === 3) {
                $this->assertNotNull($award, 'Day-3 attempt must have an award.');
                $this->assertSame(50, $award->streak_bonus_xp, 'Day 3 milestone bonus (default 50).');
            }
        }
    }

    public function test_streak_milestone_bonus_honors_configured_non_default_day()
    {
        // A brand-new milestone (day 14) and an override of a default day —
        // both pure points_settings configuration, zero code changes.
        // group is a strict ENUM (referral|learning|social|session|limits|premium).
        PointsSetting::create([
            'key' => 'xp_streak_day_14',
            'value' => '250',
            'group' => 'learning',
            'is_active' => true,
        ]);
        PointsSetting::create([
            'key' => 'xp_streak_day_3',
            'value' => '99',
            'group' => 'learning',
            'is_active' => true,
        ]);
        // Explicit 0 disables a milestone (no fallback to the 150 default).
        PointsSetting::create([
            'key' => 'xp_streak_day_7',
            'value' => '0',
            'group' => 'learning',
            'is_active' => true,
        ]);

        $student = $this->makeStudent();

        foreach (range(1, 14) as $day) {
            $this->travelTo("2026-08-{$day} 09:00:00");
            $q = $this->makeQuestion();
            $attempt = $this->completeAttempt(
                $this->makePublishedQuiz([$q], 30),
                $student,
                [$q],
                1.0
            );
            $award = XpAward::where('attempt_id', $attempt->id)->first();

            if ($day === 3) {
                $this->assertNotNull($award, 'Day-3 attempt must have an award.');
                $this->assertSame(99, $award->streak_bonus_xp, 'Configured xp_streak_day_3 override (99) must win over the 50 default.');
            }
            if ($day === 7) {
                $this->assertNotNull($award, 'Day-7 attempt must have an award.');
                $this->assertSame(0, $award->streak_bonus_xp, 'Configured 0 must disable the day-7 milestone (no default fallback).');
            }
            if ($day === 14) {
                $this->assertNotNull($award, 'Day-14 attempt must have an award.');
                $this->assertSame(250, $award->streak_bonus_xp, 'Configured day-14 milestone (250) must be paid with no code change.');
            }
        }
    }

    // ------------------------------------------------------------------
    // League leaderboards command
    // ------------------------------------------------------------------

    public function test_leaderboard_command_builds_ranked_rows_per_league()
    {
        $league = League::create([
            'name' => 'Bronze League',
            'slug' => 'bronze',
            'tier_order' => 1,
            'min_xp' => 0,
            'is_active' => true,
        ]);

        [$q1, $q2] = [$this->makeQuestion(), $this->makeQuestion()];
        $quiz = $this->makePublishedQuiz([$q1, $q2], 30, $league);
        $winner = $this->makeStudent();
        $loser = $this->makeStudent();

        $this->completeAttempt($quiz, $winner, [$q1, $q2], 1.0);
        $this->completeAttempt($quiz, $loser, [$q1, $q2], 0.5);

        $this->artisan('quiz-engine:leaderboards')->assertExitCode(0);

        $rows = LeagueLeaderboard::where('league_id', $league->id)
            ->where('period_type', LeagueLeaderboard::PERIOD_ALL_TIME)
            ->orderBy('rank')
            ->get();

        $this->assertCount(2, $rows);
        $this->assertEquals($winner->id, $rows->first()->user_id, 'Higher XP must rank first.');
        $this->assertGreaterThan($rows->last()->total_xp, $rows->first()->total_xp);
        $this->assertSame(1, $rows->first()->rank);
        $this->assertSame(2, $rows->last()->rank);
    }

    public function test_league_for_student_uses_lifetime_xp_thresholds()
    {
        $bronze = League::create(['name' => 'Bronze', 'slug' => 'bronze', 'tier_order' => 1, 'min_xp' => 0, 'is_active' => true]);
        $gold = League::create(['name' => 'Gold', 'slug' => 'gold', 'tier_order' => 2, 'min_xp' => 100, 'is_active' => true]);

        $student = $this->makeStudent();

        // No XP → bronze.
        $this->assertEquals($bronze->id, League::forStudent($student)?->id);

        // Two fully-correct 2-question quizzes earn 60 XP each via the real
        // award path (base 20 + completion 25 + accuracy 15) = 120 XP ≥ 100.
        $a = $this->makeQuestion();
        $b = $this->makeQuestion();
        $this->completeAttempt($this->makePublishedQuiz([$a, $b], 30), $student, [$a, $b], 1.0);

        $c = $this->makeQuestion();
        $d = $this->makeQuestion();
        $this->completeAttempt($this->makePublishedQuiz([$c, $d], 30), $student, [$c, $d], 1.0);

        $this->assertSame(120, (int) XpAward::where('user_id', $student->id)->sum('total_xp'));
        $this->assertEquals($gold->id, League::forStudent($student)?->id);
    }
}
