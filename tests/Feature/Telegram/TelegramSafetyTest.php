<?php

namespace Tests\Feature\Telegram;

use App\Models\Department;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\TelegramDailyChallengeAnswer;
use App\Models\TelegramDailyPost;
use App\Models\User;
use App\Services\Platform\FeatureSwitches;
use App\Services\Telegram\DailyQuizSender;
use App\Services\Telegram\TelegramDailyChallengeService;
use App\Services\Telegram\TelegramLinkService;
use App\Services\TelegramService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Tests\Feature\Telegram\Concerns\SeedsReferenceData;
use Tests\TestCase;

/** Nothing here reaches Telegram: every request is faked. */
class TelegramSafetyTest extends TestCase
{
    use RefreshDatabase;
    use SeedsReferenceData;

    private const GROUP = '-1001111111111';
    private const PERSON = 777;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedReferenceData();
        RateLimiter::clear('telegram-link:'.self::PERSON);
        RateLimiter::clear('telegram-link:all');
        config([
            'services.telegram.bot_token' => '1:TEST',
            'services.telegram.bot_username' => 'test_bot',
            'services.telegram.webhook_secret' => 'secret',
            'services.telegram.test_chat_ids' => self::GROUP.','.self::PERSON,
            'services.telegram.daily_quiz_message_delay_ms' => 0,
            'features.challenge_bot_answers.default' => true,
        ]);
    }

    private function telegramAccepts(): void
    {
        Http::fake(['*' => Http::response(['ok' => true, 'result' => ['message_id' => 5]])]);
    }

    private function sent(string $method): int
    {
        return Http::recorded(fn ($request) => str_ends_with($request->url(), "/{$method}"))->count();
    }

    private function update(array $update)
    {
        static $id = 1000;

        return $this->postJson('/api/v1/telegram/webhook', ['update_id' => ++$id] + $update, ['X-Telegram-Bot-Api-Secret-Token' => 'secret']);
    }

    private function say(string $text, int $from = self::PERSON, string $chat = 'private')
    {
        return $this->update(['message' => [
            'text' => $text, 'from' => ['id' => $from], 'chat' => ['id' => $chat === 'private' ? $from : (int) self::GROUP, 'type' => $chat],
        ]]);
    }

    private function postWith(string $questionText, ?string $mode = null): TelegramDailyPost
    {
        $department = Department::factory()->create();
        $setting = \App\Models\DepartmentTelegramSetting::create(['department_id' => $department->id, 'chat_id' => self::GROUP]);
        $question = Question::factory()->create(['question_text' => $questionText, 'explanation' => null, 'approved' => true]);
        QuestionOption::factory()->create(['question_id' => $question->id, 'option_text' => 'Right', 'is_correct' => true]);
        QuestionOption::factory()->create(['question_id' => $question->id, 'option_text' => 'Wrong', 'is_correct' => false]);
        $post = TelegramDailyPost::create([
            'department_id' => $department->id, 'telegram_setting_id' => $setting->id, 'chat_id' => self::GROUP,
            'scheduled_for' => now(), 'status' => 'pending', 'question_count' => 1,
        ]);
        $post->questions()->create(['question_id' => $question->id, 'question_order' => 1, 'mode' => $mode, 'sent_at' => $mode ? now() : null]);

        return $post;
    }

    /** @test */
    public function webhook_refuses_everyone_when_no_secret_is_configured(): void
    {
        config(['services.telegram.webhook_secret' => null]);
        $this->postJson('/api/v1/telegram/webhook', ['update_id' => 1])->assertUnauthorized();
        $this->getJson('/api/v1/telegram/set-webhook')->assertUnauthorized();
    }

    /** @test */
    public function webhook_cannot_be_set_outside_production(): void
    {
        Http::fake();
        $this->getJson('/api/v1/telegram/set-webhook?secret=secret')->assertForbidden();
        Http::assertNothingSent();
    }

    /** @test */
    public function a_test_server_cannot_send_to_a_real_chat(): void
    {
        Http::fake();
        $this->assertFalse(app(TelegramService::class)->sendMessage('-1009999999999', 'hello'));
        $this->assertFalse(app(\App\Services\Telegram\TelegramService::class)->sendMessage('-1009999999999', 'hello')['success']);
        $this->assertFalse(app(\App\Services\Telegram\TelegramService::class)->call('sendPoll', ['chat_id' => '-1009999999999'])['success']);
        Http::assertNothingSent();
    }

    /** @test */
    public function the_pause_switch_stops_sending_and_is_logged(): void
    {
        Http::fake();
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin, 'sanctum')
            ->patchJson('/api/v1/admin/feature-switches/telegram_sending', ['enabled' => false])->assertOk();

        $this->assertFalse(app(TelegramService::class)->sendMessage(self::PERSON, 'hello'));
        Http::assertNothingSent();
        $this->assertDatabaseHas('admin_audit_logs', ['user_id' => $admin->id, 'action' => 'feature_switch.changed', 'subject' => 'telegram_sending']);
        $this->assertFalse(app(FeatureSwitches::class)->enabled('peer_comparison'), 'other switches keep their value');
    }

    /** @test */
    public function students_cannot_change_switches_or_start_reminders(): void
    {
        $student = User::factory()->student()->create();
        $this->actingAs($student, 'sanctum');
        $this->patchJson('/api/v1/admin/feature-switches/telegram_sending', ['enabled' => false])->assertForbidden();
        $this->postJson('/api/v1/admin/insights/reminders/process')->assertForbidden();
        $this->assertContains($this->postJson('/api/v1/insights/engagement/reminders/process')->status(), [404, 405]);
    }

    /** @test */
    public function a_poll_question_is_never_offered_in_the_bot_as_well(): void
    {
        $this->telegramAccepts();
        $post = $this->postWith('Short question?');
        app(DailyQuizSender::class)->send($post);

        $this->assertSame(1, $this->sent('sendPoll'));
        $this->assertSame(1, $this->sent('sendMessage'), 'only the header');
        $item = $post->questions()->first();
        $this->assertSame('poll', $item->mode);
        $this->assertNull(app(TelegramDailyChallengeService::class)->open($item->id, self::PERSON));
    }

    /** @test */
    public function a_long_question_becomes_a_private_link_without_its_answer(): void
    {
        $this->telegramAccepts();
        $post = $this->postWith(str_repeat('Long case study. ', 40));
        app(DailyQuizSender::class)->send($post);

        $this->assertSame(0, $this->sent('sendPoll'));
        $this->assertSame('bot', $post->questions()->first()->mode);
        $message = Http::recorded()->last()[0];
        $url = $message['reply_markup']['inline_keyboard'][0][0]['url'];
        $this->assertMatchesRegularExpression('#^https://t\.me/test_bot\?start=[A-Za-z0-9_-]{1,64}$#', $url);
        $this->assertStringNotContainsString('Right', $message['text']);
    }

    /** @test */
    public function a_question_that_fits_nowhere_is_held_and_not_cut(): void
    {
        config(['features.challenge_bot_answers.default' => false]);
        $this->telegramAccepts();
        $post = $this->postWith(str_repeat('Very long text. ', 400));
        $result = app(DailyQuizSender::class)->send($post);

        $this->assertSame('held', $post->questions()->first()->mode);
        $this->assertStringContainsString('held', $result['error']);
        $this->assertSame(1, $this->sent('sendMessage'), 'only the header');
    }

    /** @test */
    public function a_timed_out_poll_is_not_sent_again(): void
    {
        $polls = 0;
        Http::fake(function ($request) use (&$polls) {
            if (str_ends_with($request->url(), '/sendPoll')) {
                $polls++;
                throw new ConnectionException('cURL error 28: Operation timed out');
            }

            return Http::response(['ok' => true, 'result' => ['message_id' => 5]]);
        });
        $post = $this->postWith('Short question?');
        app(DailyQuizSender::class)->send($post);
        app(DailyQuizSender::class)->send($post->fresh());

        $this->assertSame(1, $polls);
        $this->assertSame('unsure', $post->questions()->first()->mode);
    }

    /** @test */
    public function only_the_first_answer_counts(): void
    {
        $item = $this->postWith('Q?', 'bot')->questions()->first();
        $options = $item->question->options->keyBy('option_text');
        $service = app(TelegramDailyChallengeService::class);

        $this->assertSame('invalid', $service->submit($item->id, self::PERSON, 999999)['status']);
        $first = $service->submit($item->id, self::PERSON, $options['Wrong']->id);
        $second = $service->submit($item->id, self::PERSON, $options['Right']->id);

        $this->assertSame(['accepted', false, false], [$first['status'], $first['is_correct'], $first['counts_for_mastery']]);
        $this->assertSame(['duplicate', false], [$second['status'], $second['is_correct']]);
        $this->expectException(\Illuminate\Database\QueryException::class);
        TelegramDailyChallengeAnswer::create(['telegram_daily_post_question_id' => $item->id, 'question_id' => $item->question_id, 'telegram_user_id' => self::PERSON]);
    }

    /** @test */
    public function a_late_answer_gets_feedback_but_is_not_stored(): void
    {
        $item = $this->postWith('Q?', 'bot')->questions()->first();
        $this->travel(25)->hours();
        $result = app(TelegramDailyChallengeService::class)->submit($item->id, self::PERSON, $item->question->options->firstWhere('is_correct', true)->id);

        $this->assertSame(['late', true, false], [$result['status'], $result['is_correct'], $result['counts_for_mastery']]);
        $this->assertSame(0, TelegramDailyChallengeAnswer::count());
    }

    /** @test */
    public function nothing_private_is_written_in_a_group(): void
    {
        $this->telegramAccepts();
        $item = $this->postWith('Q?', 'bot')->questions()->first();

        $this->say('/report', self::PERSON, 'supergroup')->assertOk();
        $this->update(['callback_query' => [
            'id' => 'x', 'from' => ['id' => self::PERSON],
            'data' => "challenge_ans:{$item->id}:{$item->question->options->first()->id}",
            'message' => ['message_id' => 1, 'chat' => ['id' => (int) self::GROUP, 'type' => 'supergroup']],
        ]])->assertOk();

        $this->assertSame(0, $this->sent('sendMessage'));
        $this->assertSame(1, $this->sent('answerCallbackQuery'));
        $this->assertSame(0, TelegramDailyChallengeAnswer::count());
    }

    /** @test */
    public function a_repeated_update_is_handled_once(): void
    {
        $this->telegramAccepts();
        $update = ['update_id' => 42, 'message' => ['text' => '/start', 'from' => ['id' => self::PERSON], 'chat' => ['id' => self::PERSON, 'type' => 'private']]];
        foreach ([1, 2] as $_) {
            $this->postJson('/api/v1/telegram/webhook', $update, ['X-Telegram-Bot-Api-Secret-Token' => 'secret'])->assertOk();
        }
        $this->assertSame(1, $this->sent('sendMessage'));
    }

    /** @test */
    public function a_link_code_works_once_and_expires(): void
    {
        $this->telegramAccepts();
        $student = User::factory()->student()->create();
        $code = $this->actingAs($student, 'sanctum')->getJson('/api/v1/user/telegram-link-code')->assertOk()->json('data.code');
        $this->assertDatabaseMissing('telegram_link_codes', ['code_hash' => $code]);

        $this->say($code)->assertOk();
        $this->assertSame($student->id, app(TelegramLinkService::class)->userFor(self::PERSON)?->id);
        $this->assertSame('invalid', app(TelegramLinkService::class)->redeem($code, ['id' => 888])['status']);

        $late = app(TelegramLinkService::class)->createCode($student)['code'];
        $this->travel(11)->minutes();
        $this->assertSame('invalid', app(TelegramLinkService::class)->redeem($late, ['id' => 888])['status']);
    }

    /** @test */
    public function guessing_codes_is_stopped_and_an_account_cannot_be_taken(): void
    {
        $links = app(TelegramLinkService::class);
        $owner = User::factory()->student()->create();
        $links->redeem($links->createCode($owner)['code'], ['id' => self::PERSON]);

        $other = User::factory()->student()->create();
        $code = $links->createCode($other)['code'];
        $this->assertSame('taken', $links->redeem($code, ['id' => self::PERSON])['status']);
        $this->assertSame($owner->id, $links->userFor(self::PERSON)->id);

        foreach (range(1, 5) as $_) {
            $links->redeem('000000', ['id' => 888]);
        }
        $this->assertSame('too_many', $links->redeem($code, ['id' => 888])['status']);
        RateLimiter::clear('telegram-link:888');
    }

    /** @test */
    public function admin_alerts_find_the_admins(): void
    {
        $this->telegramAccepts();
        User::factory()->admin()->create(['telegram_chat_id' => (string) self::PERSON]);
        app(TelegramService::class)->notifyAdmins('Test');
        $this->assertSame(1, $this->sent('sendMessage'));
    }
}
