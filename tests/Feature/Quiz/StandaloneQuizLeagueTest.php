<?php

namespace Tests\Feature\Quiz;

use App\Models\League;
use App\Models\LeagueLeaderboard;
use App\Models\LeagueMembership;
use App\Models\Role;
use App\Models\StreakMilestone;
use App\Models\User;
use App\Models\XpAward;
use Laravel\Sanctum\Sanctum;

/**
 * Standalone quizzes (CMS: /admin/standalone-quizzes) linked to a league:
 * their XP goes to the shared ledger, the shared daily streak and that
 * league's leaderboards, exactly like exam-based league quizzes.
 */
class StandaloneQuizLeagueTest extends QuizTestCase
{
    private function userWithRole(string $slug, array $attributes = []): User
    {
        $role = Role::firstOrCreate(['slug' => $slug], ['name' => ucfirst($slug), 'description' => ucfirst($slug)]);

        return User::factory()->create(array_merge(['role_id' => $role->id], $attributes));
    }

    private function student(string $name = 'Abebe Kebede'): User
    {
        return $this->userWithRole('student', ['name' => $name, 'department_id' => $this->testDepartment()->id]);
    }

    private function league(): League
    {
        return League::create(['name' => 'Exit Exam League', 'slug' => 'exit-exam-league', 'is_active' => true]);
    }

    private function join(User $user, League $league): void
    {
        LeagueMembership::create([
            'user_id' => $user->id, 'league_id' => $league->id, 'is_active' => true,
            'joined_at' => now(), 'total_xp_earned' => 0, 'quizzes_completed' => 0,
        ]);
    }

    /** Admin creates and publishes a 3-question quiz through the CMS API. */
    private function publishQuiz(?League $league, array $overrides = []): array
    {
        Sanctum::actingAs($this->userWithRole('admin'), ['*']);
        $questions = [];
        foreach (['Heart chambers?', 'Largest organ?', 'Bones in adult?'] as $i => $text) {
            $questions[] = [
                'question_text' => $text,
                'question_type' => 'single_choice',
                'points' => 2,
                'options' => [
                    ['option_text' => 'Right '.$i, 'is_correct' => true],
                    ['option_text' => 'Wrong '.$i, 'is_correct' => false],
                ],
            ];
        }

        $id = $this->postJson('/api/v1/admin/standalone-quizzes', array_merge([
            'title' => 'Anatomy Sprint',
            'league_id' => $league?->id,
            'duration_seconds' => 600,
            'questions' => $questions,
        ], $overrides))->assertCreated()
            ->assertJsonPath('data.league_id', $league?->id)
            ->json('data.id');

        $this->postJson("/api/v1/admin/standalone-quizzes/{$id}/publish")->assertOk();

        return $this->getJson("/api/v1/admin/standalone-quizzes/{$id}")->assertOk()->json('data');
    }

    private function play(User $student, array $quiz, int $correct): array
    {
        Sanctum::actingAs($student, ['*']);
        $start = $this->postJson("/api/v1/standalone-quizzes/{$quiz['id']}/start")->assertOk()->json();
        $answers = [];
        foreach ($quiz['questions'] as $i => $question) {
            $option = collect($question['options'])->firstWhere('is_correct', $i < $correct);
            $answers[] = ['question_id' => $question['id'], 'selected_option_ids' => [$option['id']]];
        }

        return $this->postJson("/api/v1/standalone-quizzes/attempts/{$start['attempt']['id']}/submit", ['answers' => $answers])
            ->assertOk()->json('result');
    }

    public function test_admin_links_a_standalone_quiz_to_a_league(): void
    {
        $league = $this->league();
        $quiz = $this->publishQuiz($league);

        $this->assertSame($league->id, $quiz['league']['id']);
        $this->getJson('/api/v1/admin/standalone-quizzes?league_id='.$league->id)
            ->assertOk()->assertJsonPath('data.data.0.league.name', 'Exit Exam League');
        $this->getJson('/api/v1/admin/leagues')->assertOk()->assertJsonPath('data.0.quizzes_count', 1);

        $this->postJson('/api/v1/admin/standalone-quizzes', ['title' => 'Bad', 'league_id' => 999999])
            ->assertStatus(422)->assertJsonValidationErrors('league_id');
    }

    public function test_member_earns_shared_xp_streak_and_league_points(): void
    {
        $league = $this->league();
        $quiz = $this->publishQuiz($league);
        $student = $this->student();
        $this->join($student, $league);

        $result = $this->play($student, $quiz, 3);
        $g = $result['gamification'];

        // Classic rules in tests: 1 XP per point, no bonuses. 3 x 2 points.
        $this->assertSame(6, $g['question_xp']);
        $this->assertSame(6, $g['xp_earned']);
        $this->assertSame($league->id, $g['league']['id']);
        $this->assertSame(6, $g['league_points']);
        $this->assertSame(1, $g['league_rank']);
        $this->assertSame(1, $g['quiz_rank']);
        $this->assertSame(1, $g['streak']['current_streak']);
        $this->assertSame($quiz['id'], $result['quiz_id']);

        $this->assertSame(3, XpAward::where('user_id', $student->id)->where('standalone_quiz_id', $quiz['id'])->where('league_id', $league->id)->count());
        $this->assertSame(6, (int) LeagueLeaderboard::where('league_id', $league->id)->where('user_id', $student->id)
            ->where('period_type', LeagueLeaderboard::PERIOD_WEEKLY)->value('total_xp'));

        // The league board, the shared streak and the overall board all show it.
        $this->getJson("/api/v1/leagues/{$league->id}/leaderboard?period=weekly")->assertOk()
            ->assertJsonPath('data.leaderboard.data.0.user_id', $student->id)
            ->assertJsonPath('data.leaderboard.data.0.total_xp', 6);
        $this->getJson('/api/v1/standalone-quizzes/my/streak')->assertOk()
            ->assertJsonPath('data.daily_participation_current', 1)
            ->assertJsonPath('data.played_today', true)
            ->assertJsonPath('data.total_xp', 6);
        $this->getJson('/api/v1/quizzes/my/streak')->assertOk()->assertJsonPath('data.current_streak', 1);
        $this->getJson('/api/v1/standalone-quizzes/leaderboard')->assertOk()
            ->assertJsonPath('data.0.user_id', $student->id)
            ->assertJsonPath('data.0.total_xp', 6);
    }

    public function test_bonuses_and_quiz_xp_reward_use_the_quiz_rules(): void
    {
        $this->useDefaultQuizRules();
        $league = $this->league();
        $quiz = $this->publishQuiz($league, ['xp_reward' => 15]);
        $student = $this->student();
        $this->join($student, $league);

        $g = $this->play($student, $quiz, 3)['gamification'];
        $types = array_column($g['bonuses'], 'xp', 'type');

        // 3 correct x 2 points x 10 XP; finish XP is the quiz's own 15.
        $this->assertSame(60, $g['question_xp']);
        $this->assertSame(15, $types['QUIZ_COMPLETED']);
        $this->assertSame(2, $types['ANSWER_STREAK']);
        $this->assertSame(20, $types['PERFECT_SCORE']);
        $this->assertArrayHasKey('SPEED_BONUS', $types);
        $this->assertSame($g['question_xp'] + $g['bonus_xp'], $g['league_points']);
    }

    public function test_non_member_gets_xp_but_no_league_points(): void
    {
        $league = $this->league();
        $quiz = $this->publishQuiz($league);
        $student = $this->student();

        $g = $this->play($student, $quiz, 2)['gamification'];

        $this->assertSame(4, $g['question_xp']);
        $this->assertFalse($g['league_member']);
        $this->assertSame(0, $g['league_points']);
        $this->assertNull($g['league_rank']);
        $this->assertSame(0, XpAward::where('user_id', $student->id)->whereNotNull('league_id')->count());
        $this->assertSame(0, LeagueLeaderboard::where('league_id', $league->id)->count());
    }

    public function test_second_attempt_earns_no_more_xp_but_counts_for_the_streak(): void
    {
        $league = $this->league();
        $quiz = $this->publishQuiz($league);
        $student = $this->student();
        $this->join($student, $league);

        $this->play($student, $quiz, 1);
        $second = $this->play($student, $quiz, 3)['gamification'];

        $this->assertSame('QUIZ_ALREADY_REWARDED', $second['awards_withheld']);
        $this->assertSame(0, $second['question_xp']);
        $this->assertSame(1, $second['streak']['current_streak']);
        $this->assertSame(2, (int) XpAward::where('user_id', $student->id)->sum('xp_amount'));
    }

    public function test_streak_milestone_counts_for_standalone_quizzes(): void
    {
        StreakMilestone::create(['name' => 'Day one', 'required_days' => 1, 'reward_xp' => 10, 'reward_freezes' => 1, 'is_active' => true]);
        $quiz = $this->publishQuiz(null);
        $student = $this->student();

        $g = $this->play($student, $quiz, 3)['gamification'];

        $this->assertSame(10, $g['streak_reward_xp']);
        $this->assertSame(1, $g['streak_freeze_awarded']);
        $this->assertSame(1, $g['streak']['freezes_available']);
        $this->assertSame(16, $g['total_xp_this_quiz']);
        $this->assertNull($g['league']);
    }

    public function test_quiz_podium_public_list_and_live_board(): void
    {
        $league = $this->league();
        $quiz = $this->publishQuiz($league);
        $abebe = $this->student('Abebe Kebede');
        $hana = $this->student('Hana Tesfaye');
        $this->join($abebe, $league);
        $this->join($hana, $league);
        $this->play($abebe, $quiz, 2);
        $this->play($hana, $quiz, 3);

        Sanctum::actingAs($abebe, ['*']);
        $this->getJson("/api/v1/standalone-quizzes/{$quiz['id']}/leaderboard")->assertOk()
            ->assertJsonPath('data.total_players', 2)
            ->assertJsonPath('data.rows.0.name', 'Hana T.')
            ->assertJsonPath('data.rows.1.name', 'Abebe Kebede')
            ->assertJsonPath('data.me.rank', 2);

        $this->app['auth']->forgetGuards();
        $public = $this->getJson('/api/v1/standalone-quizzes/public?league_id='.$league->id)->assertOk();
        $public->assertJsonPath('data.data.0.id', $quiz['id'])->assertJsonPath('data.data.0.league.id', $league->id);
        $this->assertArrayNotHasKey('questions', $public->json('data.data.0'));

        $this->getJson("/api/v1/leagues/{$league->id}")->assertOk()->assertJsonPath('data.quizzes_count', 1);
        $this->getJson("/api/v1/leagues/{$league->id}/live")->assertOk()
            ->assertJsonPath('data.featured_quiz.kind', 'standalone')
            ->assertJsonPath('data.featured_quiz.players', 2)
            ->assertJsonPath('data.rows.0.name', 'Hana T.');
    }
}
