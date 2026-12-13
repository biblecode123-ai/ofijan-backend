<?php

namespace Tests\Unit\Services\Telegram;

use App\Services\Telegram\DailyQuizSchedule;
use App\Services\Telegram\DailyQuizSender;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\TestCase;

/**
 * Pure-logic tests for the daily Telegram quiz (no database or HTTP needed):
 *   php vendor/bin/phpunit --bootstrap vendor/autoload.php tests/Unit/Services/Telegram/DailyQuizTest.php
 */
class DailyQuizTest extends TestCase
{
    private function addis(string $time): Carbon
    {
        return Carbon::parse("2026-12-13 {$time}", 'Africa/Addis_Ababa');
    }

    /** @test */
    public function not_due_before_send_time(): void
    {
        $this->assertFalse(DailyQuizSchedule::isDue('08:00:00', $this->addis('07:59'), 180));
    }

    /** @test */
    public function due_at_send_time_and_when_the_scheduler_ran_late(): void
    {
        // Old behaviour: only 08:00 exactly. A run at 08:07 sent nothing all day.
        $this->assertTrue(DailyQuizSchedule::isDue('08:00:00', $this->addis('08:00'), 180));
        $this->assertTrue(DailyQuizSchedule::isDue('08:00:00', $this->addis('08:07'), 180));
        $this->assertTrue(DailyQuizSchedule::isDue('08:00', $this->addis('11:00'), 180));
    }

    /** @test */
    public function not_due_after_the_catch_up_window(): void
    {
        $this->assertFalse(DailyQuizSchedule::isDue('08:00', $this->addis('11:01'), 180));
    }

    /** @test */
    public function missing_send_time_is_due_any_time_and_bad_time_never(): void
    {
        $this->assertTrue(DailyQuizSchedule::isDue(null, $this->addis('15:30'), 180));
        $this->assertFalse(DailyQuizSchedule::isDue('25:99', $this->addis('15:30'), 180));
    }

    /** @test */
    public function question_count_is_clamped_to_telegram_limits(): void
    {
        $this->assertSame(20, DailyQuizSchedule::clampCount(50, 20));
        $this->assertSame(5, DailyQuizSchedule::clampCount(null, 20));
        $this->assertSame(1, DailyQuizSchedule::clampCount(1, 20));
    }

    /** @test */
    public function normal_question_becomes_a_quiz_poll_with_the_right_answer(): void
    {
        $p = DailyQuizSender::buildQuestionPayload(
            '<p>What is 2 &amp; 2?</p>',
            [['text' => 'Three', 'is_correct' => false], ['text' => 'Four', 'is_correct' => true]],
            'Basic addition.',
            2,
            5
        );

        $this->assertSame('poll', $p['type']);
        $this->assertSame('[2/5] What is 2 & 2?', $p['question']);
        $this->assertSame(['Three', 'Four'], $p['options']);
        $this->assertSame(1, $p['correct_option_id']);
        $this->assertSame('Basic addition.', $p['explanation']);
    }

    /** @test */
    public function long_question_goes_as_text_with_answer_in_a_spoiler(): void
    {
        $p = DailyQuizSender::buildQuestionPayload(
            str_repeat('Long case study text. ', 30),
            [['text' => 'Yes', 'is_correct' => false], ['text' => 'No &lt;maybe&gt;', 'is_correct' => true]],
            null,
            1,
            5
        );

        $this->assertSame('text', $p['type']);
        $this->assertStringContainsString('<tg-spoiler>B. No &lt;maybe&gt;</tg-spoiler>', $p['text']);
        $this->assertLessThanOrEqual(4096, mb_strlen($p['text']));
    }

    /** @test */
    public function question_without_a_correct_option_is_not_a_quiz_poll(): void
    {
        $p = DailyQuizSender::buildQuestionPayload(
            'Pick one',
            [['text' => 'A', 'is_correct' => false], ['text' => 'B', 'is_correct' => false]],
            null,
            1,
            1
        );

        $this->assertSame('text', $p['type']);
        $this->assertStringNotContainsString('Answer', $p['text']);
    }

    /** @test */
    public function duplicate_option_texts_fall_back_to_text(): void
    {
        $p = DailyQuizSender::buildQuestionPayload(
            'Which?',
            [['text' => 'Same', 'is_correct' => true], ['text' => 'Same', 'is_correct' => false]],
            null,
            1,
            1
        );

        $this->assertSame('text', $p['type']);
    }
}
