<?php

namespace Tests\Unit\Services;

use App\Services\StudentDifficultyInsightService;
use Tests\TestCase;

class StudentDifficultyInsightServiceTest extends TestCase
{
    private StudentDifficultyInsightService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new StudentDifficultyInsightService();
    }

    public function test_questions_with_fewer_than_thirty_first_attempts_are_not_rated(): void
    {
        $this->assertSame('Not rated', $this->service->classifyRate(29, 29));
        $this->assertSame('Not rated', $this->service->classifyRate(0, 0));
    }

    public function test_exact_seventy_percent_is_easy(): void
    {
        $this->assertSame('Easy', $this->service->classifyRate(30, 21));
    }

    public function test_sixty_nine_percent_is_medium(): void
    {
        $this->assertSame('Medium', $this->service->classifyRate(100, 69));
    }

    public function test_exact_forty_percent_is_medium(): void
    {
        $this->assertSame('Medium', $this->service->classifyRate(30, 12));
    }

    public function test_below_forty_percent_is_difficult(): void
    {
        $this->assertSame('Difficult', $this->service->classifyRate(100, 39));
    }

    public function test_difficulty_thresholds_can_be_overridden(): void
    {
        $this->assertSame('Easy', $this->service->classifyRate(30, 18, 30, 60, 35));
        $this->assertSame('Difficult', $this->service->classifyRate(30, 10, 30, 60, 35));
    }

    public function test_accuracy_is_hidden_until_ten_answers(): void
    {
        $this->assertNull($this->service->accuracyForSample(9, 8));
        $this->assertSame(80.0, $this->service->accuracyForSample(10, 8));
    }

    public function test_accuracy_threshold_can_be_overridden(): void
    {
        $this->assertNull($this->service->accuracyForSample(4, 3, 5));
        $this->assertSame(60.0, $this->service->accuracyForSample(5, 3, 5));
    }
}
