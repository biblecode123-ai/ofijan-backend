<?php

namespace Tests\Unit\Services\Performance;

use App\Services\Performance\AttemptPerformanceMath;
use PHPUnit\Framework\TestCase;

class AttemptPerformanceMathTest extends TestCase
{
    public function test_percent_is_correct_over_total_questions(): void
    {
        $this->assertSame(40.0, AttemptPerformanceMath::percent(4, 10));
        $this->assertSame(0.0, AttemptPerformanceMath::percent(0, 0));
    }

    public function test_blank_autosaves_are_skipped_not_incorrect(): void
    {
        $this->assertSame('skipped', AttemptPerformanceMath::answerStatus((object) [
            'selected_option_id' => null,
            'selected_option' => '[]',
            'answer_text' => 'null',
            'is_correct' => false,
        ]));
    }

    public function test_answered_incorrect_responses_are_not_skipped(): void
    {
        $this->assertSame('incorrect', AttemptPerformanceMath::answerStatus((object) [
            'selected_option_id' => 12,
            'selected_option' => null,
            'answer_text' => null,
            'is_correct' => false,
        ]));
    }

    public function test_score_bands_use_the_requested_boundaries(): void
    {
        $this->assertSame('0-20', AttemptPerformanceMath::scoreBand(20));
        $this->assertSame('21-40', AttemptPerformanceMath::scoreBand(21));
        $this->assertSame('41-60', AttemptPerformanceMath::scoreBand(60));
        $this->assertSame('61-80', AttemptPerformanceMath::scoreBand(80));
        $this->assertSame('81-100', AttemptPerformanceMath::scoreBand(81));
    }

    public function test_percentile_uses_only_other_students_and_hides_small_groups(): void
    {
        $this->assertFalse(AttemptPerformanceMath::comparisonAvailable(9));
        $this->assertTrue(AttemptPerformanceMath::comparisonAvailable(10));
        $this->assertSame(40.0, AttemptPerformanceMath::percentile(4, 10));
        $this->assertNull(AttemptPerformanceMath::percentile(0, 0));
    }
}
