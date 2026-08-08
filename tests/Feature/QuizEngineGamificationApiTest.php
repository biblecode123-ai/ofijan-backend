<?php

namespace Tests\Feature;

use App\Models\PointsSetting;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\QuizEngine\League;
use App\Models\QuizEngine\LeagueLeaderboard;
use App\Models\QuizEngine\Quiz;
use App\Models\QuizEngine\QuizQuestion;
use App\Models\QuizEngine\Streak;
use App\Models\QuizEngine\XpAward;
use App\Models\User;
use App\Services\QuizEngine\QuizEngineService;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

/**
 * HTTP contract tests for the gamification read endpoints:
 * GET /quiz-engine/leagues, GET /quiz-engine/leaderboard, GET /quiz-engine/me.
 * (MySQL, transactional rollback — mirrors QuizEngineGamificationTest.)
 */
class QuizEngineGamificationApiTest extends BaseTestCase
{
    use \Tests\CreatesApplication;

    protected QuizEngineService $engine;

    protected function setUp(): void
    {
        parent::setUp();
        DB::beginTransaction();
        $this->engine = app(QuizEngineService::class);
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

    private function makeStudent(): User
    {
        return User::factory()->student()->create();
    }

    private function makeAdmin(): User
    {
        return User::factory()->admin()->create();
    }

    private function makeLeague(string $name, string $slug, int $tierOrder, int $minXp, bool $active = true): League
    {
        return League::create([
            'name' => $name,
            'slug' => $slug,
            'tier_order' => $tierOrder,
            'min_xp' => $minXp,
            'is_active' => $active,
        ]);
    }

    private function makeQuestion(): int
    {
        $question = Question::create([
            'question_text' => 'Api Question ' . uniqid(),
            'question_type' => 'multiple_choice',
            'created_by' => $this->makeAdmin()->id,
            'approved' => true,
        ]);

        QuestionOption::create(['question_id' => $question->id, 'option_text' => 'Wrong', 'is_correct' => false]);
        QuestionOption::create(['question_id' => $question->id, 'option_text' => 'Right', 'is_correct' => true]);

        return $question->id;
    }

    private function correctOption(int $questionId): int
    {
        return QuestionOption::where('question_id', $questionId)->where('is_correct', true)->firstOrFail()->id;
    }

    private function makePublishedQuiz(array $questionIds, ?League $league = null): Quiz
    {
        $quiz = Quiz::create([
            'title' => 'Gamified Quiz ' . uniqid(),
            'status' => Quiz::STATUS_DRAFT,
            'duration_minutes' => 30,
            'created_by' => $this->makeAdmin()->id,
            'league_id' => $league?->id,
        ]);

        foreach ($questionIds as $i => $questionId) {
            QuizQuestion::create(['quiz_id' => $quiz->id, 'question_id' => $questionId, 'position' => $i]);
        }

        return $this->engine->publish($quiz, $this->makeAdmin()->id);
    }

    private function completeAttempt(Quiz $quiz, User $student, array $questionIds): void
    {
        $attempt = $this->engine->startAttempt($quiz, $student->id);
        foreach ($questionIds as $questionId) {
            $this->engine->saveAnswer($attempt, $questionId, $this->correctOption($questionId), $student->id);
        }
        $this->engine->submitAttempt($attempt, $student->id);
    }

    private function boardRow(int $leagueId, int $userId, string $period, string $periodStart, string $periodEnd, int $xp, int $quizzes = 1): LeagueLeaderboard
    {
        return LeagueLeaderboard::create([
            'league_id' => $leagueId,
            'user_id' => $userId,
            'period_type' => $period,
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
            'total_xp' => $xp,
            'quizzes_completed' => $quizzes,
        ]);
    }

    // ------------------------------------------------------------------
    // Auth
    // ------------------------------------------------------------------

    public function test_all_gamification_endpoints_require_authentication()
    {
        $this->getJson('/api/v1/quiz-engine/leagues')->assertStatus(401);
        $this->getJson('/api/v1/quiz-engine/leaderboard')->assertStatus(401);
        $this->getJson('/api/v1/quiz-engine/me')->assertStatus(401);
    }

    // ------------------------------------------------------------------
    // GET /quiz-engine/leagues
    // ------------------------------------------------------------------

    public function test_leagues_lists_tiers_and_student_progression()
    {
        $bronze = $this->makeLeague('Bronze', 'bronze', 1, 0);
        $silver = $this->makeLeague('Silver', 'silver', 2, 100);
        $student = $this->makeStudent();

        // One fully-correct 2-question quiz earns 60 XP (below Silver's 100).
        $a = $this->makeQuestion();
        $b = $this->makeQuestion();
        $this->completeAttempt($this->makePublishedQuiz([$a, $b], $bronze), $student, [$a, $b]);

        $response = $this->actingAs($student, 'sanctum')->getJson('/api/v1/quiz-engine/leagues');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.lifetime_xp', 60)
            ->assertJsonPath('data.my_league.slug', 'bronze')
            ->assertJsonPath('data.next_league.slug', 'silver')
            ->assertJsonPath('data.xp_to_next_league', 40)
            ->assertJsonStructure([
                'data' => [
                    'leagues' => [
                        '*' => ['id', 'name', 'slug', 'tier_order', 'min_xp', 'icon'],
                    ],
                    'lifetime_xp',
                    'my_league',
                    'next_league',
                    'xp_to_next_league',
                ],
            ]);

        $this->assertCount(2, $response->json('data.leagues'));
    }

    public function test_leagues_top_tier_has_null_next_league()
    {
        $gold = $this->makeLeague('Gold', 'gold', 1, 0);
        $student = $this->makeStudent();

        // A real attempt earns the student some XP — enough to stay in Gold.
        $q = $this->makeQuestion();
        $this->completeAttempt($this->makePublishedQuiz([$q], $gold), $student, [$q]);

        $response = $this->actingAs($student, 'sanctum')->getJson('/api/v1/quiz-engine/leagues');

        $response->assertStatus(200)
            ->assertJsonPath('data.my_league.slug', 'gold');
        $this->assertNull($response->json('data.next_league'), 'Top tier must have no next league.');
        $this->assertNull($response->json('data.xp_to_next_league'));
    }

    public function test_leagues_below_every_threshold_points_to_first_tier_as_next()
    {
        // Only Silver exists (min_xp 100) and the student has 0 XP → no
        // my_league, but the UI must still show a next milestone.
        $this->makeLeague('Silver', 'silver', 1, 100);
        $student = $this->makeStudent();

        $response = $this->actingAs($student, 'sanctum')->getJson('/api/v1/quiz-engine/leagues');

        $response->assertStatus(200);
        $this->assertNull($response->json('data.my_league'), '0 XP below every threshold → no league yet.');
        $this->assertEquals('silver', $response->json('data.next_league.slug'), 'First tier must be the next milestone.');
        $this->assertSame(100, $response->json('data.xp_to_next_league'));
    }

    // ------------------------------------------------------------------
    // GET /quiz-engine/leaderboard
    // ------------------------------------------------------------------

    public function test_leaderboard_returns_ranked_rows_and_me_block()
    {
        $league = $this->makeLeague('Bronze', 'bronze', 1, 0);
        $winner = $this->makeStudent();
        $loser = $this->makeStudent();

        $today = now()->toDateString();
        $this->boardRow($league->id, $winner->id, 'all_time', today()->subYears(10)->toDateString(), $today, 300, 3);
        $this->boardRow($league->id, $loser->id, 'all_time', today()->subYears(10)->toDateString(), $today, 100, 1);

        $response = $this->actingAs($winner, 'sanctum')->getJson('/api/v1/quiz-engine/leaderboard');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.league_id', $league->id)
            ->assertJsonPath('data.period', 'all_time')
            ->assertJsonPath('data.leaderboard.total', 2)
            ->assertJsonPath('data.leaderboard.data.0.rank', 1)
            ->assertJsonPath('data.leaderboard.data.0.user_id', $winner->id)
            ->assertJsonPath('data.leaderboard.data.1.rank', 2)
            ->assertJsonPath('data.me.rank', 1)
            ->assertJsonPath('data.me.total_xp', 300);
        $this->assertNull($response->json('data.me.rank_delta'), 'all_time has no previous window → null delta.');
        $response->assertJsonStructure([
                'data' => [
                    'league_id',
                    'period',
                    'period_start',
                    'period_end',
                    'leaderboard' => ['current_page', 'per_page', 'total', 'total_pages', 'data'],
                    'me' => ['user_id', 'rank', 'total_xp', 'rank_delta', 'is_current_user'],
                ],
            ]);
    }

    public function test_leaderboard_computes_previous_window_rank_delta()
    {
        $league = $this->makeLeague('Bronze', 'bronze', 1, 0);
        $climber = $this->makeStudent(); // was 2nd last week, 1st this week
        $faller = $this->makeStudent();  // was 1st last week, 2nd this week

        $thisWeek = now()->startOfWeek()->toDateString();
        $lastWeek = now()->subWeek()->startOfWeek()->toDateString();

        // Previous week: faller 1st (200 XP), climber 2nd (100 XP).
        $this->boardRow($league->id, $faller->id, 'weekly', $lastWeek, $lastWeek, 200, 2);
        $this->boardRow($league->id, $climber->id, 'weekly', $lastWeek, $lastWeek, 100, 1);

        // This week: climber 1st (150 XP), faller 2nd (90 XP).
        $this->boardRow($league->id, $climber->id, 'weekly', $thisWeek, $thisWeek, 150, 2);
        $this->boardRow($league->id, $faller->id, 'weekly', $thisWeek, $thisWeek, 90, 1);

        $climberRes = $this->actingAs($climber, 'sanctum')
            ->getJson('/api/v1/quiz-engine/leaderboard?period=weekly&league_id=' . $league->id);
        $climberRes->assertStatus(200)
            ->assertJsonPath('data.me.rank', 1)
            ->assertJsonPath('data.me.rank_delta', 1, 'Previous rank 2 − current 1 = +1 climbed.');

        $fallerRes = $this->actingAs($faller, 'sanctum')
            ->getJson('/api/v1/quiz-engine/leaderboard?period=weekly&league_id=' . $league->id);
        $fallerRes->assertStatus(200)
            ->assertJsonPath('data.me.rank', 2)
            ->assertJsonPath('data.me.rank_delta', -1, 'Previous rank 1 − current 2 = −1 fell.');
    }

    public function test_leaderboard_new_user_with_no_previous_rank_gets_null_delta()
    {
        $league = $this->makeLeague('Bronze', 'bronze', 1, 0);
        $veteran = $this->makeStudent();
        $newcomer = $this->makeStudent();

        $thisWeek = now()->startOfWeek()->toDateString();
        $lastWeek = now()->subWeek()->startOfWeek()->toDateString();

        // Veteran was on the board last week and this week.
        $this->boardRow($league->id, $veteran->id, 'weekly', $lastWeek, $lastWeek, 200, 2);
        $this->boardRow($league->id, $veteran->id, 'weekly', $thisWeek, $thisWeek, 150, 2);
        // Newcomer only appears this week — absent last week.
        $this->boardRow($league->id, $newcomer->id, 'weekly', $thisWeek, $thisWeek, 100, 1);

        $response = $this->actingAs($newcomer, 'sanctum')
            ->getJson('/api/v1/quiz-engine/leaderboard?period=weekly&league_id=' . $league->id);

        $response->assertStatus(200)
            ->assertJsonPath('data.me.rank', 2);
        $this->assertNull($response->json('data.me.rank_delta'), 'Absent last week → null delta, not a fake 0.');
    }

    public function test_leaderboard_empty_board_returns_empty_rows_and_null_me_rank()
    {
        $league = $this->makeLeague('Bronze', 'bronze', 1, 0);
        $student = $this->makeStudent();

        $response = $this->actingAs($student, 'sanctum')
            ->getJson('/api/v1/quiz-engine/leaderboard?league_id=' . $league->id);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.leaderboard.data', [])
            ->assertJsonPath('data.leaderboard.total', 0)
            ->assertJsonPath('data.leaderboard.total_pages', 0);
        $this->assertNull($response->json('data.me.rank'), 'No rows → me.rank null (frontend renders "No scores yet").');
        $this->assertNull($response->json('data.me.rank_delta'));
    }

    public function test_leaderboard_auto_resolves_students_league_when_not_given()
    {
        $league = $this->makeLeague('Bronze', 'bronze', 1, 0);
        $student = $this->makeStudent();

        // 0 XP student → League::forStudent returns the Bronze tier (min_xp 0).
        // all_time window start mirrors the command/controller: now() − 10 years.
        $this->boardRow($league->id, $student->id, 'all_time', now()->subYears(10)->toDateString(), now()->toDateString(), 10, 1);

        $response = $this->actingAs($student, 'sanctum')->getJson('/api/v1/quiz-engine/leaderboard');

        $response->assertStatus(200)
            ->assertJsonPath('data.league_id', $league->id)
            ->assertJsonPath('data.me.rank', 1);
    }

    public function test_leaderboard_validates_period_and_league()
    {
        $league = $this->makeLeague('Bronze', 'bronze', 1, 0);
        $student = $this->makeStudent();

        $badPeriod = $this->actingAs($student, 'sanctum')
            ->getJson('/api/v1/quiz-engine/leaderboard?period=yearly&league_id=' . $league->id);
        $badPeriod->assertStatus(422)
            ->assertJsonPath('message', 'Validation failed')
            ->assertJsonStructure(['errors' => ['period']]);

        $badLeague = $this->actingAs($student, 'sanctum')
            ->getJson('/api/v1/quiz-engine/leaderboard?league_id=999999');
        $badLeague->assertStatus(422)
            ->assertJsonStructure(['errors' => ['league_id']]);
    }

    public function test_leaderboard_rejects_when_student_has_no_league()
    {
        // No leagues seeded and no league_id given → LEAGUE_NOT_FOUND (422).
        $student = $this->makeStudent();

        $response = $this->actingAs($student, 'sanctum')->getJson('/api/v1/quiz-engine/leaderboard');

        $response->assertStatus(422)
            ->assertJsonPath('message', 'LEAGUE_NOT_FOUND');
    }

    // ------------------------------------------------------------------
    // GET /quiz-engine/me
    // ------------------------------------------------------------------

    public function test_me_returns_xp_league_and_streak_chips()
    {
        $bronze = $this->makeLeague('Bronze', 'bronze', 1, 0);
        $silver = $this->makeLeague('Silver', 'silver', 2, 100);
        $student = $this->makeStudent();

        $a = $this->makeQuestion();
        $b = $this->makeQuestion();
        $this->completeAttempt($this->makePublishedQuiz([$a, $b], $bronze), $student, [$a, $b]);

        $response = $this->actingAs($student, 'sanctum')->getJson('/api/v1/quiz-engine/me');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.lifetime_xp', 60)
            ->assertJsonPath('data.xp_earned_today', 60)
            ->assertJsonPath('data.my_league.slug', 'bronze')
            ->assertJsonPath('data.next_league.slug', 'silver')
            ->assertJsonPath('data.xp_to_next_league', 40)
            ->assertJsonPath('data.streak.current_streak', 1)
            ->assertJsonPath('data.streak.is_at_risk', false)
            ->assertJsonPath('data.streak.next_milestone.day', 3)
            ->assertJsonStructure([
                'data' => [
                    'lifetime_xp',
                    'xp_earned_today',
                    'my_league',
                    'next_league',
                    'xp_to_next_league',
                    'streak' => [
                        'current_streak',
                        'longest_streak',
                        'last_active_date',
                        'is_at_risk',
                        'next_milestone',
                    ],
                ],
            ]);
    }

    public function test_me_next_milestone_reads_configured_non_default_day()
    {
        $this->makeLeague('Bronze', 'bronze', 1, 0);
        $student = $this->makeStudent();

        // Day-14 milestone configured in points_settings — /me must surface it
        // as the next milestone without any code change (current 10 < 14).
        PointsSetting::create([
            'key' => 'xp_streak_day_14',
            'value' => '250',
            'group' => 'learning',
            'is_active' => true,
        ]);

        Streak::create([
            'user_id' => $student->id,
            'current_streak' => 10,
            'longest_streak' => 10,
            'last_active_date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($student, 'sanctum')->getJson('/api/v1/quiz-engine/me');

        $response->assertStatus(200)
            ->assertJsonPath('data.streak.current_streak', 10)
            ->assertJsonPath('data.streak.next_milestone.day', 14)
            ->assertJsonPath('data.streak.next_milestone.bonus_xp', 250);
    }

    public function test_me_marks_streak_at_risk_when_last_active_yesterday()
    {
        $this->makeLeague('Bronze', 'bronze', 1, 0);
        $student = $this->makeStudent();

        Streak::create([
            'user_id' => $student->id,
            'current_streak' => 4,
            'longest_streak' => 6,
            'last_active_date' => now()->subDay()->toDateString(),
        ]);

        $response = $this->actingAs($student, 'sanctum')->getJson('/api/v1/quiz-engine/me');

        $response->assertStatus(200)
            ->assertJsonPath('data.streak.current_streak', 4)
            ->assertJsonPath('data.streak.is_at_risk', true, 'Active yesterday, not yet today → at risk.')
            ->assertJsonPath('data.streak.next_milestone.day', 7);
    }
}
