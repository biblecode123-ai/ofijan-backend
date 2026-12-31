<?php

namespace Tests\Unit\Services;

use App\Services\QuestionDifficultyClassifier;
use PHPUnit\Framework\TestCase;

class QuestionDifficultyClassifierTest extends TestCase
{
    public function test_small_samples_are_not_given_a_difficulty_label(): void
    {
        $result = QuestionDifficultyClassifier::classify(4, 4);

        $this->assertNull($result['difficulty']);
        $this->assertSame('not_enough_data', $result['sample_status']);
        $this->assertSame(100.0, $result['raw_correct_rate']);
        $this->assertSame(83.3, $result['adjusted_correct_rate']);
    }

    public function test_sample_confidence_bands_are_assigned_correctly(): void
    {
        $this->assertSame('early_signal', QuestionDifficultyClassifier::classify(4, 5)['sample_status']);
        $this->assertSame('preliminary_estimate', QuestionDifficultyClassifier::classify(8, 10)['sample_status']);
        $this->assertSame('estimated', QuestionDifficultyClassifier::classify(16, 20)['sample_status']);
        $this->assertSame('high_confidence', QuestionDifficultyClassifier::classify(40, 50)['sample_status']);
    }

    public function test_difficulty_uses_smoothed_student_correct_rate(): void
    {
        $this->assertSame('very_difficult', QuestionDifficultyClassifier::classify(10, 100)['difficulty']);
        $this->assertSame('difficult', QuestionDifficultyClassifier::classify(30, 100)['difficulty']);
        $this->assertSame('medium', QuestionDifficultyClassifier::classify(65, 100)['difficulty']);
        $this->assertSame('easy', QuestionDifficultyClassifier::classify(80, 100)['difficulty']);
    }

    public function test_duplicate_or_invalid_counts_cannot_exceed_attempt_count(): void
    {
        $result = QuestionDifficultyClassifier::classify(12, 10);

        $this->assertSame(10, $result['correct_count']);
        $this->assertSame(100.0, $result['raw_correct_rate']);
    }

    public function test_minimum_sample_can_be_configured(): void
    {
        $result = QuestionDifficultyClassifier::classify(8, 8, ['minimum_sample' => 10]);

        $this->assertNull($result['difficulty']);
        $this->assertSame('early_signal', $result['sample_status']);
    }
}
