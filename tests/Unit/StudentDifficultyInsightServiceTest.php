<?php

namespace Tests\Unit;

use App\Services\StudentDifficultyInsightService;
use Tests\TestCase;

class StudentDifficultyInsightServiceTest extends TestCase
{
    public function test_question_is_not_rated_before_minimum_first_attempts(): void
    {
        $service = new StudentDifficultyInsightService();

        $this->assertSame('Not rated', $service->classifyRate(29, 29));
        $this->assertSame('Not rated', $service->classifyRate(0, 0));
    }

    public function test_question_difficulty_uses_configured_70_and_40_percent_boundaries(): void
    {
        $service = new StudentDifficultyInsightService();

        $this->assertSame('Easy', $service->classifyRate(30, 21));
        $this->assertSame('Medium', $service->classifyRate(30, 12));
        $this->assertSame('Difficult', $service->classifyRate(30, 11));
    }

    public function test_difficulty_boundaries_can_be_overridden_for_a_calculation(): void
    {
        $service = new StudentDifficultyInsightService();

        $this->assertSame('Easy', $service->classifyRate(20, 16, 20, 80, 50));
        $this->assertSame('Medium', $service->classifyRate(20, 10, 20, 80, 50));
        $this->assertSame('Difficult', $service->classifyRate(20, 9, 20, 80, 50));
    }

    public function test_accuracy_is_hidden_until_minimum_answer_count_is_reached(): void
    {
        $service = new StudentDifficultyInsightService();

        $this->assertNull($service->accuracyForSample(9, 9, 10));
        $this->assertSame(90.0, $service->accuracyForSample(10, 9, 10));
    }
}
