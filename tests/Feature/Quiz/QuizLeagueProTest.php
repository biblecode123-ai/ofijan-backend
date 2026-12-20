<?php

namespace Tests\Feature\Quiz;

use App\Models\Exam;
use App\Models\League;
use App\Models\LeagueLeaderboard;
use App\Models\Role;
use App\Models\Streak;
use App\Models\StreakMilestone;
use App\Models\User;
use App\Models\XpAward;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\Sanctum;

/**
 * The "pro" quiz rules: XP bonuses (finish, answer streak, speed, perfect
 * score), streak freezes, per-quiz ranking, public league boards with rank
 * movement, the live stream view and the admin rules screen.
 */
class QuizLeagueProTest extends QuizTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->useDefaultQuizRules();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    /** Start, wait $seconds on the server clock, then submit the given answers. */
    private function play(Exam $quiz, User $user, array $questions, int $seconds = 60, array $wrong = []): array
    {
        $attemptId = $this->asUser($user)->startQuiz($quiz);
        Carbon::setTestNow(now()->addSeconds($seconds));

        $answers = $this->answersFor($questions);
        foreach ($wrong as $question) {
            $option = $question->questionOptions()->where('is_correct', false)->first();
            $answers[] = ['question_id' => $question->id, 'selected_option_id' => $option->id];
        }

        $response = $this->postJson("/api/v1/quizzes/attempts/{$attemptId}/submit", ['answers' => $answers])->assertOk();
        Carbon::setTestNow();

        return $response->json('result') ?? $response->json('data') ?? $response->json();
    }

    private function admin(): User
    {
        $role = Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Admin', 'description' => 'Administrator']);

        return User::factory()->create(['role_id' => $role->id]);
    }

    private function xp(User $user, string $source): int
    {
        return (int) XpAward::where('user_id', $user->id)->where('source_type', $source)->sum('xp_amount');
    }

    public function test_perfect_fast_quiz_earns_every_bonus(): void
    {
        $quiz = $this->makeQuiz($this->quizCategory(), ['total_time' => 10]); // 10 minutes
        $questions = [$this->addQuestion($quiz, 1), $this->addQuestion($quiz, 1), $this->addQuestion($quiz, 1), $this->addQuestion($quiz, 1)];
        $user = $this->makeStudent();

        $this->play($quiz, $user, $questions, 60);

        // 4 correct x 1 point x 10 XP.
        $this->assertSame(40, $this->xp($user, XpAward::SOURCE_QUESTION_CORRECT));
        $this->assertSame(5, $this->xp($user, XpAward::SOURCE_QUIZ_COMPLETED));
        $this->assertSame(20, $this->xp($user, XpAward::SOURCE_PERFECT_SCORE));
        // Correct answers 3 and 4 in a row: 2 x 2 XP.
        $this->assertSame(4, $this->xp($user, XpAward::SOURCE_ANSWER_STREAK));
        // 20 XP x 90% time left x 100% accuracy.
        $this->assertSame(18, $this->xp($user, XpAward::SOURCE_SPEED_BONUS));

        $attemptId = \App\Models\ExamAttempt::where('user_id', $user->id)->value('id');
        $result = $this->asUser($user)->getJson("/api/v1/quizzes/attempts/{$attemptId}/result")->assertOk()->json();
        $data = $result['result'] ?? $result['data'] ?? $result;
        $this->assertSame(40, $data['question_xp']);
        $this->assertSame(47, $data['bonus_xp']);
        $this->assertSame(87, $data['total_xp_this_quiz']);
        $this->assertSame(1, $data['quiz_rank']);
        $this->assertSame((int) $quiz->id, $data['quiz_id']);
        $this->assertCount(4, $data['bonuses']);
    }

    public function test_wrong_answers_earn_only_the_finish_xp(): void
    {
        $quiz = $this->makeQuiz($this->quizCategory());
        $q1 = $this->addQuestion($quiz, 1);
        $q2 = $this->addQuestion($quiz, 1);
        $user = $this->makeStudent();

        $this->play($quiz, $user, [], 30, [$q1, $q2]);

        $this->assertSame(0, $this->xp($user, XpAward::SOURCE_QUESTION_CORRECT));
        $this->assertSame(5, $this->xp($user, XpAward::SOURCE_QUIZ_COMPLETED));
        $this->assertSame(0, $this->xp($user, XpAward::SOURCE_SPEED_BONUS));
        $this->assertSame(0, $this->xp($user, XpAward::SOURCE_PERFECT_SCORE));
        $this->assertDatabaseHas('streaks', ['user_id' => $user->id, 'current_streak' => 1]);
    }

    public function test_admin_rules_change_the_xp(): void
    {
        $admin = $this->admin();
        Sanctum::actingAs($admin, ['*']);

        $this->getJson('/api/v1/admin/quiz-settings')->assertOk()
            ->assertJsonFragment(['key' => 'quiz_xp_per_correct_point', 'value' => 10]);

        $this->putJson('/api/v1/admin/quiz-settings', ['quiz_xp_per_correct_point' => 3, 'quiz_participation_xp' => 0])
            ->assertOk();
        $this->putJson('/api/v1/admin/quiz-settings', ['quiz_xp_per_correct_point' => 0])->assertStatus(422);
        $this->putJson('/api/v1/admin/quiz-settings', ['quiz_public_name_style' => 'nickname'])->assertStatus(422);

        $quiz = $this->makeQuiz($this->quizCategory());
        $q = $this->addQuestion($quiz, 2);
        $user = $this->makeStudent();
        $this->play($quiz, $user, [$q]);

        $this->assertSame(6, $this->xp($user, XpAward::SOURCE_QUESTION_CORRECT));
        $this->assertSame(0, $this->xp($user, XpAward::SOURCE_QUIZ_COMPLETED));

        // Students can't read or change the rules.
        Sanctum::actingAs($this->makeStudent(), ['*']);
        $this->getJson('/api/v1/admin/quiz-settings')->assertStatus(403);
    }

    public function test_streak_freeze_from_milestone_covers_a_missed_day(): void
    {
        $category = $this->quizCategory();
        StreakMilestone::create(['required_days' => 1, 'reward_xp' => 10, 'reward_freezes' => 1, 'name' => 'First day']);
        $user = $this->makeStudent();

        $quiz1 = $this->makeQuiz($category, ['exam_title' => 'Day 1']);
        $first = $this->play($quiz1, $user, [$this->addQuestion($quiz1, 1)]);
        $this->assertSame(1, $first['streak']['freezes_available']);
        $this->assertSame(1, $first['streak_freeze_awarded']);
        $this->assertDatabaseHas('streaks', ['user_id' => $user->id, 'current_streak' => 1, 'freezes_available' => 1]);

        // Played two days ago, missed yesterday: the freeze keeps the streak.
        Streak::where('user_id', $user->id)->update(['last_active_date' => now()->subDays(2)->toDateString()]);
        $this->asUser($user)->getJson('/api/v1/quizzes/my/streak')->assertOk()
            ->assertJsonPath('data.current_streak', 1)
            ->assertJsonPath('data.is_at_risk', true)
            ->assertJsonPath('data.freezes_available', 1);

        $quiz2 = $this->makeQuiz($category, ['exam_title' => 'Day 3']);
        $this->play($quiz2, $user, [$this->addQuestion($quiz2, 1)]);
        $this->assertDatabaseHas('streaks', ['user_id' => $user->id, 'current_streak' => 2, 'freezes_available' => 0, 'freezes_used_total' => 1]);

        // Missed two days with no freeze left: the streak shows 0, then restarts.
        Streak::where('user_id', $user->id)->update(['last_active_date' => now()->subDays(3)->toDateString()]);
        $this->asUser($user)->getJson('/api/v1/quizzes/my/streak')->assertOk()
            ->assertJsonPath('data.current_streak', 0);

        $quiz3 = $this->makeQuiz($category, ['exam_title' => 'Day 6']);
        $this->play($quiz3, $user, [$this->addQuestion($quiz3, 1)]);
        $this->assertDatabaseHas('streaks', ['user_id' => $user->id, 'current_streak' => 1]);
    }

    public function test_freezes_are_capped(): void
    {
        $this->putSetting('quiz_streak_freeze_max', 1);
        StreakMilestone::create(['required_days' => 1, 'reward_xp' => 10, 'reward_freezes' => 3, 'name' => 'Day one']);
        $quiz = $this->makeQuiz($this->quizCategory());
        $user = $this->makeStudent();
        $this->play($quiz, $user, [$this->addQuestion($quiz, 1)]);

        $this->assertDatabaseHas('streaks', ['user_id' => $user->id, 'freezes_available' => 1]);
    }

    public function test_quiz_ranking_orders_by_correct_then_time_and_hides_full_names(): void
    {
        $quiz = $this->makeQuiz($this->quizCategory());
        $q1 = $this->addQuestion($quiz, 1);
        $q2 = $this->addQuestion($quiz, 1);

        $slow = User::factory()->create(['name' => 'Abebe Kebede']);
        $fast = User::factory()->create(['name' => 'Hana Tesfaye']);
        $weak = User::factory()->create(['name' => 'Sara Bekele']);

        $this->play($quiz, $slow, [$q1, $q2], 300);
        $this->play($quiz, $fast, [$q1, $q2], 40);
        $this->play($quiz, $weak, [$q1], 10, [$q2]);

        // Guest view: first name + initial.
        $this->app['auth']->forgetGuards();
        $rows = $this->getJson("/api/v1/quizzes/{$quiz->id}/leaderboard")->assertOk()->json('data.rows');
        $this->assertSame(['Hana T.', 'Abebe K.', 'Sara B.'], array_column($rows, 'name'));
        $this->assertSame([1, 2, 3], array_column($rows, 'rank'));
        $this->assertSame(3, $this->getJson("/api/v1/quizzes/{$quiz->id}/leaderboard")->json('data.total_players'));

        // Signed in: own row shows the full name and comes back as "me".
        $this->asUser($slow)->getJson("/api/v1/quizzes/{$quiz->id}/leaderboard")->assertOk()
            ->assertJsonPath('data.me.rank', 2)
            ->assertJsonPath('data.me.name', 'Abebe Kebede');
    }

    public function test_leagues_list_is_public_and_shows_memberships_when_signed_in(): void
    {
        $league = League::create(['name' => 'Exit Exam League', 'slug' => 'exit-exam', 'is_active' => true, 'tier_order' => 1]);
        $quiz = $this->makeQuiz($this->quizCategory(), ['league_id' => $league->id]);

        $this->getJson('/api/v1/leagues')->assertOk()
            ->assertJsonPath('data.leagues.0.name', 'Exit Exam League')
            ->assertJsonPath('data.leagues.0.quizzes_count', 1)
            ->assertJsonPath('data.my_memberships', []);

        $user = $this->makeStudent();
        $this->asUser($user)->postJson("/api/v1/leagues/{$league->id}/join")->assertOk();
        $this->asUser($user)->getJson('/api/v1/leagues')->assertOk()
            ->assertJsonPath('data.my_memberships', [$league->id])
            ->assertJsonPath('data.leagues.0.members_count', 1);

        // Quizzes of one league.
        $this->getJson("/api/v1/quizzes/public?league_id={$league->id}")->assertOk()
            ->assertJsonPath('data.data.0.id', $quiz->id);
        $this->getJson('/api/v1/quizzes/public?league_id=999999')->assertOk()
            ->assertJsonCount(0, 'data.data');
    }

    public function test_league_board_shows_rank_movement_and_live_view(): void
    {
        $this->putSetting('quiz_speed_bonus_max_xp', 0);
        $league = League::create(['name' => 'Science League', 'slug' => 'science', 'is_active' => true]);
        $category = $this->quizCategory();
        $a = User::factory()->create(['name' => 'Abebe Kebede']);
        $b = User::factory()->create(['name' => 'Hana Tesfaye']);
        foreach ([$a, $b] as $u) {
            $this->asUser($u)->postJson("/api/v1/leagues/{$league->id}/join")->assertOk();
        }

        $quiz1 = $this->makeQuiz($category, ['exam_title' => 'Round 1', 'league_id' => $league->id]);
        $q1 = $this->addQuestion($quiz1, 1);
        $this->play($quiz1, $a, [$q1]);

        $quiz2 = $this->makeQuiz($category, ['exam_title' => 'Round 2', 'league_id' => $league->id]);
        $q2a = $this->addQuestion($quiz2, 3);
        $q2b = $this->addQuestion($quiz2, 3);
        $this->play($quiz2, $b, [$q2a, $q2b]);

        // B overtook A: A moved from 1 to 2.
        $rowA = LeagueLeaderboard::where('league_id', $league->id)->where('user_id', $a->id)->where('period_type', 'weekly')->first();
        $this->assertSame(2, $rowA->rank);
        $this->assertSame(1, $rowA->previous_rank);
        $this->assertSame(-1, $rowA->movement());

        $this->app['auth']->forgetGuards();
        $board = $this->getJson("/api/v1/leagues/{$league->id}/leaderboard?period=weekly")->assertOk()->json('data');
        $this->assertSame('Hana T.', $board['leaderboard']['data'][0]['name']);
        $this->assertSame(-1, $board['leaderboard']['data'][1]['movement']);
        $this->assertNull($board['me']);

        $live = $this->getJson("/api/v1/leagues/{$league->id}/live")->assertOk()->json('data');
        $this->assertSame('weekly', $live['period']);
        $this->assertSame(2, $live['players']);
        $this->assertSame('Hana T.', $live['rows'][0]['name']);
        $this->assertSame('active', $live['featured_quiz']['status']);
        $this->assertSame(1, $live['featured_quiz']['players']);

        $this->getJson("/api/v1/leagues/{$league->id}/leaderboard?period=yearly")->assertStatus(422);
    }

    public function test_bonuses_are_not_paid_twice_for_the_same_quiz(): void
    {
        $quiz = $this->makeQuiz($this->quizCategory());
        $q = $this->addQuestion($quiz, 1);
        $user = $this->makeStudent();
        $result = $this->play($quiz, $user, [$q]);

        // Replaying the submit changes nothing.
        $attemptId = \App\Models\ExamAttempt::where('user_id', $user->id)->value('id');
        $this->asUser($user)->postJson("/api/v1/quizzes/attempts/{$attemptId}/submit", ['answers' => $this->answersFor([$q])])->assertOk();

        $this->assertSame(1, XpAward::where('user_id', $user->id)->where('source_type', XpAward::SOURCE_QUIZ_COMPLETED)->count());
        $this->assertSame(1, XpAward::where('user_id', $user->id)->where('source_type', XpAward::SOURCE_PERFECT_SCORE)->count());
    }

    public function test_general_quiz_needs_no_department(): void
    {
        $quiz = $this->makeQuiz($this->quizCategory());
        $this->addQuestion($quiz, 1);
        $user = User::factory()->create(['department_id' => null]);

        $this->asUser($user)->postJson("/api/v1/quizzes/{$quiz->id}/start")->assertOk();
    }

    private function putSetting(string $key, int $value): void
    {
        \App\Models\SystemSetting::set($key, (string) $value);
    }
}
