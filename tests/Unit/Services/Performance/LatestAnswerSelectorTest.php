<?php

namespace Tests\Unit\Services\Performance;

use App\Services\Performance\LatestAnswerSelector;
use PHPUnit\Framework\TestCase;

class LatestAnswerSelectorTest extends TestCase
{
    private function row(int $id, int $attemptId, int $questionId, ?int $optionId, bool $correct, ?string $text = null): object
    {
        return (object) [
            'id' => $id,
            'attempt_id' => $attemptId,
            'question_id' => $questionId,
            'selected_option_id' => $optionId,
            'selected_option' => null,
            'answer_text' => $text,
            'answered_at' => null,
            'is_correct' => $correct,
        ];
    }

    public function test_a_question_retried_in_a_later_attempt_counts_once_with_the_latest_answer(): void
    {
        $answers = [
            $this->row(1, 10, 100, 1, false),
            $this->row(2, 10, 101, 5, true),
            $this->row(3, 11, 100, 2, true), // retry, now correct
        ];

        $result = LatestAnswerSelector::select($answers, [10 => '2026-12-01 10:00:00', 11 => '2026-12-02 10:00:00']);

        $this->assertCount(2, $result['latest']);
        $this->assertTrue($result['latest'][100]->is_correct);
        $this->assertSame(3, $result['answer_rows']);
        $this->assertSame(1, $result['retried_questions']);
    }

    public function test_attempt_completion_order_wins_over_row_id(): void
    {
        // The row with the higher id belongs to the older attempt.
        $answers = [
            $this->row(9, 10, 100, 1, false),
            $this->row(3, 11, 100, 2, true),
        ];

        $result = LatestAnswerSelector::select($answers, [10 => '2026-12-01', 11 => '2026-12-05']);

        $this->assertTrue($result['latest'][100]->is_correct);
    }

    public function test_empty_rows_are_unanswered_not_incorrect(): void
    {
        $answers = [
            $this->row(1, 10, 100, null, false),          // empty autosave
            $this->row(2, 10, 101, null, false, '  '),    // blank text
            $this->row(3, 10, 102, 7, false),             // real wrong answer
        ];

        $result = LatestAnswerSelector::select($answers, [10 => '2026-12-01']);

        $this->assertCount(1, $result['latest']);
        $this->assertSame(2, $result['unanswered_questions']);
        $this->assertSame(1, $result['answered_rows']);
    }

    public function test_an_empty_row_on_retry_does_not_hide_an_earlier_answer(): void
    {
        $answers = [
            $this->row(1, 10, 100, 4, true),
            $this->row(2, 11, 100, null, false),
        ];

        $result = LatestAnswerSelector::select($answers, [10 => '2026-12-01', 11 => '2026-12-02']);

        $this->assertCount(1, $result['latest']);
        $this->assertTrue($result['latest'][100]->is_correct);
        $this->assertSame(0, $result['unanswered_questions']);
    }

    public function test_text_answers_count_as_answered(): void
    {
        $this->assertFalse(LatestAnswerSelector::isUnanswered($this->row(1, 1, 1, null, false, 'photosynthesis')));
        $this->assertTrue(LatestAnswerSelector::isUnanswered($this->row(1, 1, 1, null, false, '[]')));
    }
}
