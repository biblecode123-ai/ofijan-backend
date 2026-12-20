<?php

namespace Tests\Feature\Quiz;

use App\Models\League;
use App\Models\LeagueMembership;
use App\Models\LiveQuizSession;
use App\Models\Role;
use App\Models\User;
use App\Models\XpAward;
use App\Services\LiveQuiz\LiveQuizService;
use Laravel\Sanctum\Sanctum;

/**
 * Live quiz show for TikTok Live: host-paced questions, answers from the
 * web and from the TikTok bridge, Kahoot-style points, and XP at the end.
 */
class LiveQuizShowTest extends QuizTestCase
{
    private function userWithRole(string $slug, array $attributes = []): User
    {
        $role = Role::firstOrCreate(['slug' => $slug], ['name' => ucfirst($slug), 'description' => ucfirst($slug)]);

        return User::factory()->create(array_merge(['role_id' => $role->id], $attributes));
    }

    private function admin(): User
    {
        return $this->userWithRole('admin');
    }

    private function student(string $name): User
    {
        return $this->userWithRole('student', ['name' => $name, 'department_id' => $this->testDepartment()->id]);
    }

    private function league(): League
    {
        return League::create(['name' => 'Computer Science', 'slug' => 'computer-science', 'is_active' => true]);
    }

    /** Two live-ready questions (right answer first, so it is "A") and one fill-in-the-blank. */
    private function quiz(?League $league, User $admin, array $extra = []): int
    {
        Sanctum::actingAs($admin, ['*']);
        $questions = [];
        foreach (['What does CPU stand for?', 'Binary of 2?'] as $i => $text) {
            $questions[] = [
                'question_text' => $text,
                'question_type' => 'single_choice',
                'points' => 2,
                'time_limit_seconds' => $i === 0 ? 15 : null,
                'options' => [
                    ['option_text' => 'Right '.$i, 'is_correct' => true],
                    ['option_text' => 'Wrong '.$i, 'is_correct' => false],
                    ['option_text' => 'Also wrong '.$i, 'is_correct' => false],
                ],
            ];
        }
        $questions[] = [
            'question_text' => 'Type the word ____',
            'question_type' => 'fill_blank',
            'accepted_answers' => ['word'],
        ];

        return $this->postJson('/api/v1/admin/standalone-quizzes', array_merge([
            'title' => 'CS Live Night',
            'league_id' => $league?->id,
            'questions' => $questions,
        ], $extra))->assertCreated()->json('data.id');
    }

    private function createShow(User $admin, int $quizId, array $extra = []): array
    {
        Sanctum::actingAs($admin, ['*']);

        return $this->postJson('/api/v1/admin/live-quiz', array_merge([
            'quiz_id' => $quizId,
            'default_seconds' => 20,
            'allow_tiktok' => true,
            'tiktok_delay_seconds' => 5,
            'auto_advance' => false,
        ], $extra))->assertCreated()->json();
    }

    public function test_points_and_comment_letters(): void
    {
        $this->assertSame(1000, LiveQuizService::points(1, 0, 20000, 1));
        $this->assertSame(500, LiveQuizService::points(1, 20000, 20000, 1));
        $this->assertSame(750 + 200, LiveQuizService::points(1, 10000, 20000, 3));
        $this->assertSame(2000 + 500, LiveQuizService::points(2, 0, 20000, 9));

        $this->assertSame(0, LiveQuizService::letterIndex('A'));
        $this->assertSame(1, LiveQuizService::letterIndex(' b! '));
        $this->assertSame(2, LiveQuizService::letterIndex('3'));
        $this->assertSame(3, LiveQuizService::letterIndex('d 🔥'));
        $this->assertNull(LiveQuizService::letterIndex('Abebe'));
        $this->assertNull(LiveQuizService::letterIndex('100'));
        $this->assertNull(LiveQuizService::letterIndex('G'));
        $this->assertNull(LiveQuizService::letterIndex(''));
    }

    public function test_question_timer_is_saved_from_the_cms(): void
    {
        $admin = $this->admin();
        $quizId = $this->quiz(null, $admin);

        $questions = $this->getJson("/api/v1/admin/standalone-quizzes/{$quizId}")->assertOk()->json('data.questions');
        $this->assertSame(15, $questions[0]['time_limit_seconds']);
        $this->assertNull($questions[1]['time_limit_seconds']);
    }

    public function test_full_show_with_web_and_tiktok_players(): void
    {
        $admin = $this->admin();
        $league = $this->league();
        $quizId = $this->quiz($league, $admin);
        $abebe = $this->student('Abebe Kebede');
        $sara = $this->student('Sara Tesfaye');
        LeagueMembership::create([
            'user_id' => $abebe->id, 'league_id' => $league->id, 'is_active' => true,
            'joined_at' => now(), 'total_xp_earned' => 0, 'quizzes_completed' => 0,
        ]);

        $created = $this->createShow($admin, $quizId);
        $this->assertSame(1, $created['skipped_questions'], 'The fill-in-the-blank question is left out.');
        $this->assertNotEmpty($created['bridge_token']);
        $id = $created['data']['id'];
        $code = $created['data']['code'];
        $this->assertSame('lobby', $created['data']['status']);
        $this->assertSame(2, $created['data']['question_count']);
        $this->assertSame($league->id, $created['data']['league']['id']);

        // The league's live page points at the show.
        $this->getJson("/api/v1/leagues/{$league->id}/live")->assertOk()->assertJsonPath('data.live_show.code', $code);

        // Lobby: nothing to answer yet.
        $this->getJson("/api/v1/live-quiz/{$code}/state")->assertOk()
            ->assertJsonPath('data.status', 'lobby')
            ->assertJsonPath('data.question', null);

        Sanctum::actingAs($abebe, ['*']);
        $this->postJson("/api/v1/live-quiz/{$code}/join")->assertOk()->assertJsonPath('data.joined', true);

        // Host starts question 1.
        Sanctum::actingAs($admin, ['*']);
        $host = $this->postJson("/api/v1/admin/live-quiz/{$id}/next")->assertOk()->json('data');
        $this->assertSame('question', $host['status']);
        $this->assertSame(['A'], $host['host']['current_answer']['letters']);
        $this->assertSame(15, $host['question']['seconds'], 'Question timer from the CMS.');

        $state = $this->getJson("/api/v1/live-quiz/{$code}/state")->assertOk()->json('data');
        $this->assertSame('question', $state['status']);
        $this->assertNull($state['reveal'], 'The answer is never public before the reveal.');
        $this->assertStringNotContainsString('is_correct', json_encode($state));
        $questionId = $state['question']['id'];
        [$right, $wrong] = [$state['question']['options'][0], $state['question']['options'][1]];
        $this->assertSame('A', $right['letter']);

        // Abebe answers right straight away; a second tap does not count.
        Sanctum::actingAs($abebe, ['*']);
        $this->postJson("/api/v1/live-quiz/{$code}/answer", ['question_id' => $questionId, 'option_id' => $right['id']])
            ->assertOk()->assertJsonPath('success', true)
            ->assertJsonPath('data.answer.is_correct', null);
        $this->postJson("/api/v1/live-quiz/{$code}/answer", ['question_id' => $questionId, 'option_id' => $wrong['id']])
            ->assertOk()->assertJsonPath('reason', 'already_answered');

        // Sara joins by answering, and gets it wrong.
        Sanctum::actingAs($sara, ['*']);
        $this->postJson("/api/v1/live-quiz/{$code}/answer", ['question_id' => $questionId, 'option_id' => $wrong['id']])->assertOk();

        // TikTok bridge: a wrong token is refused; comments are parsed by letter.
        $this->postJson("/api/v1/live-quiz/{$code}/tiktok", ['answers' => []], ['X-Live-Bridge-Token' => 'nope'])->assertStatus(401);
        $this->postJson("/api/v1/live-quiz/{$code}/tiktok", ['answers' => [
            ['user_id' => 't1', 'unique_id' => 'hanna', 'nickname' => 'Hanna 🌸', 'comment' => 'a'],
            ['user_id' => 't1', 'unique_id' => 'hanna', 'nickname' => 'Hanna 🌸', 'comment' => 'B'],
            ['user_id' => 't2', 'unique_id' => 'dawit', 'nickname' => 'Dawit', 'comment' => 'c'],
            ['user_id' => 't3', 'unique_id' => 'lol', 'nickname' => 'Lol', 'comment' => 'hello'],
        ]], ['X-Live-Bridge-Token' => $created['bridge_token']])
            ->assertOk()->assertJsonPath('data.accepted', 2)->assertJsonPath('data.ignored', 2);

        // Host reveals.
        Sanctum::actingAs($admin, ['*']);
        $host = $this->postJson("/api/v1/admin/live-quiz/{$id}/next")->assertOk()->json('data');
        $this->assertSame('reveal', $host['status']);
        $this->assertSame(['A'], $host['reveal']['correct_letters']);
        $this->assertSame(2, $host['reveal']['counts'][(string) $right['id']]);
        $this->assertSame(1, $host['reveal']['counts'][(string) $wrong['id']]);
        $this->assertSame(2, $host['reveal']['correct_count']);
        $this->assertCount(2, $host['leaderboard'], 'Only players with points are listed.');
        $names = array_column($host['leaderboard'], 'name');
        sort($names);
        $this->assertSame(['Abebe K.', 'Hanna 🌸'], $names);
        $this->assertSame(['tiktok', 'web'], collect($host['leaderboard'])->pluck('source')->sort()->values()->all());
        $this->assertGreaterThanOrEqual(1900, $host['leaderboard'][1]['score']);

        Sanctum::actingAs($abebe, ['*']);
        $me = $this->getJson("/api/v1/live-quiz/{$code}/me")->assertOk()->json('data');
        $this->assertTrue($me['answer']['is_correct']);
        $this->assertContains($me['rank'], [1, 2]);
        $this->assertGreaterThanOrEqual(1900, $me['score']);

        // Leaderboard, then question 2 (default 20 s), then reveal and end.
        Sanctum::actingAs($admin, ['*']);
        $this->postJson("/api/v1/admin/live-quiz/{$id}/next")->assertOk()->assertJsonPath('data.status', 'leaderboard');
        $q2 = $this->postJson("/api/v1/admin/live-quiz/{$id}/next")->assertOk()->json('data');
        $this->assertSame('question', $q2['status']);
        $this->assertSame(1, $q2['question_index']);
        $this->assertSame(20, $q2['question']['seconds']);

        Sanctum::actingAs($abebe, ['*']);
        $this->postJson("/api/v1/live-quiz/{$code}/answer", [
            'question_id' => $q2['question']['id'], 'option_id' => $q2['question']['options'][0]['id'],
        ])->assertOk();

        Sanctum::actingAs($admin, ['*']);
        $this->postJson("/api/v1/admin/live-quiz/{$id}/next")->assertOk()->assertJsonPath('data.status', 'reveal');
        $final = $this->postJson("/api/v1/admin/live-quiz/{$id}/next")->assertOk()->json('data');
        $this->assertSame('ended', $final['status']);
        $this->assertTrue($final['host']['xp_awarded']);

        // XP: 2 correct answers x 2 points x 1 XP (classic rules), stamped with the league.
        $xp = XpAward::where('user_id', $abebe->id)->where('idempotency_key', 'like', 'live:%')->get();
        $this->assertCount(2, $xp);
        $this->assertSame(4, (int) $xp->sum('xp_amount'));
        $this->assertSame($league->id, (int) $xp->first()->league_id);
        $this->assertSame(4, (int) LeagueMembership::where('user_id', $abebe->id)->value('total_xp_earned'));
        $this->assertSame(0, XpAward::where('user_id', $sara->id)->where('idempotency_key', 'like', 'live:%')->count());

        // Ending again does not pay twice.
        $this->postJson("/api/v1/admin/live-quiz/{$id}/end")->assertOk();
        $this->assertSame(2, XpAward::where('user_id', $abebe->id)->where('idempotency_key', 'like', 'live:%')->count());

        $this->getJson("/api/v1/leagues/{$league->id}/live")->assertOk()->assertJsonPath('data.live_show', null);
    }

    public function test_time_up_reveals_and_auto_advance_moves_on(): void
    {
        $admin = $this->admin();
        $quizId = $this->quiz(null, $admin);
        $created = $this->createShow($admin, $quizId, ['allow_tiktok' => false, 'auto_advance' => true]);
        $id = $created['data']['id'];
        $code = $created['data']['code'];

        $this->postJson("/api/v1/admin/live-quiz/{$id}/next")->assertOk()->assertJsonPath('data.status', 'question');

        $student = $this->student('Late Player');
        $this->travel(16)->seconds();
        Sanctum::actingAs($student, ['*']);
        $state = $this->getJson("/api/v1/live-quiz/{$code}/state")->assertOk()->json('data');
        $this->assertSame('reveal', $state['status'], 'Time up reveals the answer by itself.');
        $this->postJson("/api/v1/live-quiz/{$code}/answer", [
            'question_id' => $state['question']['id'], 'option_id' => $state['question']['options'][0]['id'],
        ])->assertStatus(409)->assertJsonPath('reason', 'closed');

        $this->travel(LiveQuizService::REVEAL_SECONDS + 1)->seconds();
        $this->assertSame('leaderboard', $this->getJson("/api/v1/live-quiz/{$code}/state")->json('data.status'));
        $this->travel(LiveQuizService::LEADERBOARD_SECONDS + 1)->seconds();
        $state = $this->getJson("/api/v1/live-quiz/{$code}/state")->json('data');
        $this->assertSame('question', $state['status']);
        $this->assertSame(1, $state['question_index']);
    }

    public function test_everyone_answered_reveals_early_on_web_only_shows(): void
    {
        $admin = $this->admin();
        $quizId = $this->quiz(null, $admin);
        $created = $this->createShow($admin, $quizId, ['allow_tiktok' => false]);
        $code = $created['data']['code'];
        $this->postJson("/api/v1/admin/live-quiz/{$created['data']['id']}/next")->assertOk();

        $student = $this->student('Fast Player');
        Sanctum::actingAs($student, ['*']);
        $state = $this->getJson("/api/v1/live-quiz/{$code}/state")->json('data');
        $this->postJson("/api/v1/live-quiz/{$code}/answer", [
            'question_id' => $state['question']['id'], 'option_id' => $state['question']['options'][0]['id'],
        ])->assertOk();

        $this->travel(2)->seconds();
        $this->assertSame('reveal', $this->getJson("/api/v1/live-quiz/{$code}/state")->json('data.status'));
    }

    public function test_tiktok_answers_get_the_stream_delay(): void
    {
        $admin = $this->admin();
        $quizId = $this->quiz(null, $admin);
        $created = $this->createShow($admin, $quizId, ['tiktok_delay_seconds' => 5]);
        $code = $created['data']['code'];
        $this->postJson("/api/v1/admin/live-quiz/{$created['data']['id']}/next")->assertOk();

        // 3 s after the 15 s timer, still inside the 5 s stream delay.
        $this->travel(18)->seconds();
        $this->postJson("/api/v1/live-quiz/{$code}/tiktok", ['answers' => [
            ['user_id' => 't9', 'nickname' => 'Late but fair', 'comment' => 'A'],
        ]], ['X-Live-Bridge-Token' => $created['bridge_token']])->assertOk()->assertJsonPath('data.accepted', 1);

        $this->travel(3)->seconds();
        $this->postJson("/api/v1/live-quiz/{$code}/tiktok", ['answers' => [
            ['user_id' => 't10', 'nickname' => 'Too late', 'comment' => 'A'],
        ]], ['X-Live-Bridge-Token' => $created['bridge_token']])->assertOk()->assertJsonPath('data.accepted', 0);
    }

    public function test_only_staff_host_and_quiz_needs_live_questions(): void
    {
        $admin = $this->admin();
        Sanctum::actingAs($admin, ['*']);
        $quizId = $this->postJson('/api/v1/admin/standalone-quizzes', [
            'title' => 'Blanks only',
            'questions' => [['question_text' => 'Fill ____', 'question_type' => 'fill_blank', 'accepted_answers' => ['x']]],
        ])->assertCreated()->json('data.id');

        $this->postJson('/api/v1/admin/live-quiz', ['quiz_id' => $quizId])->assertStatus(422)->assertJsonValidationErrors('quiz_id');

        Sanctum::actingAs($this->student('Not Staff'), ['*']);
        $this->postJson('/api/v1/admin/live-quiz', ['quiz_id' => $quizId])->assertForbidden();
        $this->getJson('/api/v1/live-quiz/NOPE99/state')->assertNotFound();
    }
}
