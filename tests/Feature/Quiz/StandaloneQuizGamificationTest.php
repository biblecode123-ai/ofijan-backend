<?php

namespace Tests\Feature\Quiz;

use App\Models\League;
use App\Models\LeagueLeaderboard;
use App\Models\LeagueMembership;
use App\Models\Role;
use App\Models\Streak;
use App\Models\StreakMilestone;
use App\Models\SystemSetting;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

/**
 * Streaks, freezes, league boards and the overall XP board, driven by
 * standalone quizzes (the only kind of quiz). Classic rules: 1 XP per point.
 */
class StandaloneQuizGamificationTest extends QuizTestCase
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

    private function member(User $user, League $league): void
    {
        LeagueMembership::create([
            'user_id' => $user->id, 'league_id' => $league->id, 'is_active' => true,
            'joined_at' => now(), 'total_xp_earned' => 0, 'quizzes_completed' => 0,
        ]);
    }

    /** A published quiz whose questions are worth $points each. */
    private function quiz(string $title, array $points, ?League $league = null): array
    {
        Sanctum::actingAs($this->userWithRole('admin'), ['*']);
        $questions = [];
        foreach ($points as $i => $p) {
            $questions[] = [
                'question_text' => "{$title} question {$i}",
                'question_type' => 'single_choice',
                'points' => $p,
                'options' => [
                    ['option_text' => 'Right', 'is_correct' => true],
                    ['option_text' => 'Wrong', 'is_correct' => false],
                ],
            ];
        }
        $id = $this->postJson('/api/v1/admin/standalone-quizzes', [
            'title' => $title, 'league_id' => $league?->id, 'questions' => $questions,
        ])->assertCreated()->json('data.id');
        $this->postJson("/api/v1/admin/standalone-quizzes/{$id}/publish")->assertOk();

        return $this->getJson("/api/v1/admin/standalone-quizzes/{$id}")->assertOk()->json('data');
    }

    /** Play every question right. */
    private function play(User $student, array $quiz): array
    {
        Sanctum::actingAs($student, ['*']);
        $start = $this->postJson("/api/v1/standalone-quizzes/{$quiz['id']}/start")->assertOk()->json();
        $answers = collect($quiz['questions'])->map(fn ($q) => [
            'question_id' => $q['id'],
            'selected_option_ids' => [collect($q['options'])->firstWhere('is_correct', true)['id']],
        ])->all();

        return $this->postJson("/api/v1/standalone-quizzes/attempts/{$start['attempt']['id']}/submit", ['answers' => $answers])
            ->assertOk()->json('result');
    }

    public function test_streak_resets_after_a_missed_day(): void
    {
        $user = $this->student();
        $this->play($user, $this->quiz('Day 1', [1]));

        Streak::where('user_id', $user->id)->update([
            'current_streak' => 5, 'longest_streak' => 5, 'last_active_date' => now()->subDays(3)->toDateString(),
        ]);
        $this->play($user, $this->quiz('Day 4', [1]));

        $this->assertDatabaseHas('streaks', ['user_id' => $user->id, 'current_streak' => 1, 'longest_streak' => 5]);
    }

    public function test_a_streak_freeze_from_a_milestone_covers_one_missed_day(): void
    {
        StreakMilestone::create(['required_days' => 1, 'reward_xp' => 10, 'reward_freezes' => 1, 'name' => 'First day']);
        $user = $this->student();

        $first = $this->play($user, $this->quiz('Day 1', [1]));
        $this->assertSame(1, $first['gamification']['streak_freeze_awarded']);
        $this->assertDatabaseHas('streaks', ['user_id' => $user->id, 'current_streak' => 1, 'freezes_available' => 1]);

        // Played two days ago, missed yesterday: the freeze keeps the streak.
        Streak::where('user_id', $user->id)->update(['last_active_date' => now()->subDays(2)->toDateString()]);
        $this->getJson('/api/v1/quizzes/my/streak')->assertOk()
            ->assertJsonPath('data.current_streak', 1)
            ->assertJsonPath('data.is_at_risk', true);

        $this->play($user, $this->quiz('Day 3', [1]));
        $this->assertDatabaseHas('streaks', ['user_id' => $user->id, 'current_streak' => 2, 'freezes_available' => 0]);
    }

    public function test_freezes_are_capped(): void
    {
        SystemSetting::set('quiz_streak_freeze_max', '1');
        StreakMilestone::create(['required_days' => 1, 'reward_xp' => 10, 'reward_freezes' => 3, 'name' => 'Day one']);
        $user = $this->student();
        $this->play($user, $this->quiz('Day 1', [1]));

        $this->assertDatabaseHas('streaks', ['user_id' => $user->id, 'freezes_available' => 1]);
    }

    public function test_each_league_keeps_its_own_board(): void
    {
        $science = League::create(['name' => 'Science League', 'slug' => 'science', 'is_active' => true]);
        $accounting = League::create(['name' => 'Accounting League', 'slug' => 'accounting', 'is_active' => true]);
        $a = $this->student('Abebe Kebede');
        $b = $this->student('Hana Tesfaye');
        $this->member($a, $science);
        $this->member($b, $accounting);

        $this->play($a, $this->quiz('Science', [20], $science));
        $this->play($b, $this->quiz('Accounting', [30], $accounting));

        $this->assertDatabaseHas('league_leaderboards', ['league_id' => $science->id, 'user_id' => $a->id, 'period_type' => 'all_time', 'total_xp' => 20]);
        $this->assertDatabaseMissing('league_leaderboards', ['league_id' => $science->id, 'user_id' => $b->id]);
        $this->assertDatabaseHas('league_leaderboards', ['league_id' => $accounting->id, 'user_id' => $b->id, 'period_type' => 'all_time', 'total_xp' => 30]);

        Sanctum::actingAs($a, ['*']);
        $this->getJson("/api/v1/leagues/{$science->id}/leaderboard?period=all_time")->assertOk()
            ->assertJsonPath('data.leaderboard.data.0.user_id', $a->id)
            ->assertJsonPath('data.leaderboard.data.0.rank', 1)
            ->assertJsonPath('data.me.total_xp', 20);
        $this->getJson("/api/v1/leagues/{$science->id}")->assertOk()->assertJsonPath('data.quizzes_count', 1);
    }

    public function test_board_shows_rank_movement(): void
    {
        $league = League::create(['name' => 'Science League', 'slug' => 'science', 'is_active' => true]);
        $a = $this->student('Abebe Kebede');
        $b = $this->student('Hana Tesfaye');
        $this->member($a, $league);
        $this->member($b, $league);

        $this->play($a, $this->quiz('Round 1', [1], $league));
        $this->play($b, $this->quiz('Round 2', [3, 3], $league));

        $rowA = LeagueLeaderboard::where('league_id', $league->id)->where('user_id', $a->id)->where('period_type', 'weekly')->first();
        $this->assertSame(2, $rowA->rank);
        $this->assertSame(-1, $rowA->movement());
    }

    public function test_overall_xp_board_and_rank(): void
    {
        $user = $this->student();
        $this->play($user, $this->quiz('Solo', [25]));

        $this->getJson('/api/v1/quizzes/leaderboard/xp?period=all_time')->assertOk()
            ->assertJsonFragment(['user_id' => $user->id, 'total_xp' => 25]);
        $this->getJson('/api/v1/quizzes/my/xp-rank')->assertOk()
            ->assertJsonPath('data.total_xp', 25)
            ->assertJsonPath('data.rank_all_time', 1);
        $this->getJson('/api/v1/quizzes/my/profile')->assertOk()
            ->assertJsonPath('data.lifetime_xp', 25)
            ->assertJsonPath('data.stats.quizzes_completed', 1)
            ->assertJsonPath('data.stats.correct_answers', 1);
    }

    public function test_nightly_rebuild_counts_quizzes_from_the_ledger(): void
    {
        $league = League::create(['name' => 'Science League', 'slug' => 'science', 'is_active' => true]);
        $user = $this->student();
        $this->member($user, $league);
        $this->play($user, $this->quiz('Round 1', [1, 1], $league));
        $this->play($user, $this->quiz('Round 2', [1], $league));

        $this->artisan('quiz:leaderboards')->assertSuccessful();

        $row = LeagueLeaderboard::where('league_id', $league->id)->where('user_id', $user->id)->where('period_type', 'all_time')->first();
        $this->assertSame(3, $row->total_xp);
        $this->assertSame(2, $row->quizzes_completed);
    }

    public function test_overall_board_uses_public_names_and_returns_my_standing(): void
    {
        $a = $this->student('Abebe Kebede');
        $b = $this->student('Hana Tesfaye');
        $this->play($a, $this->quiz('Big', [30, 30]));
        $this->play($b, $this->quiz('Small', [10]));

        Sanctum::actingAs($b, ['*']);
        $res = $this->getJson('/api/v1/quizzes/leaderboard/xp?period=weekly')->assertOk()->json();

        $this->assertSame('Abebe K.', $res['data'][0]['name']);
        $this->assertFalse($res['data'][0]['is_current_user']);
        $this->assertSame(1, $res['data'][0]['quizzes']);
        $this->assertSame('Hana Tesfaye', $res['data'][1]['name']);
        $this->assertTrue($res['data'][1]['is_current_user']);
        $this->assertSame(['rank' => 2, 'total_xp' => 10, 'quizzes' => 1, 'players' => 2], array_intersect_key($res['me'], array_flip(['rank', 'total_xp', 'quizzes', 'players'])));
        $this->assertSame(2, $res['players']);
    }

    public function test_overall_boards_page_with_ranks_kept_across_pages(): void
    {
        // XP 30, 20, 20, 20, 10: ranks 1, 2, 2, 2, 5. Page size 2 splits the tie.
        $players = [];
        foreach ([['amare tolosa', [30]], ['Bona B', [20]], ['Chala C', [20]], ['Dawit D', [20]], ['Eden E', [10]]] as [$name, $points]) {
            $user = $this->student($name);
            $this->play($user, $this->quiz('Q '.$name, $points));
            $players[] = $user;
        }
        Sanctum::actingAs($players[4], ['*']);

        $page1 = $this->getJson('/api/v1/quizzes/leaderboard/xp?period=weekly&page=1&per_page=2')->assertOk()->json();
        $this->assertSame([1, 2], array_column($page1['data'], 'rank'));
        $this->assertSame('Amare T.', $page1['data'][0]['name'], 'lower-case names are capitalised');
        $this->assertSame(['current_page' => 1, 'per_page' => 2, 'total' => 5, 'last_page' => 3], $page1['meta']);

        $page2 = $this->getJson('/api/v1/quizzes/leaderboard/xp?period=weekly&page=2&per_page=2')->assertOk()->json();
        $this->assertSame([2, 2], array_column($page2['data'], 'rank'), 'a page that starts inside a tie keeps the tie rank');

        $page3 = $this->getJson('/api/v1/standalone-quizzes/leaderboard?period=weekly&page=3&per_page=2')->assertOk()->json();
        $this->assertSame([5], array_column($page3['data'], 'rank'));
        $this->assertTrue($page3['data'][0]['is_current_user']);
        $this->assertSame(3, $page3['meta']['last_page']);

        // No page given: the first 50, as before.
        $all = $this->getJson('/api/v1/standalone-quizzes/leaderboard?period=weekly')->assertOk()->json();
        $this->assertCount(5, $all['data']);
    }
}
