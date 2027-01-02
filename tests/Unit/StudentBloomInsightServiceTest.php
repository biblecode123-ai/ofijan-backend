<?php

namespace Tests\Unit;

use App\Services\StudentBloomInsightService;
use Tests\TestCase;

class StudentBloomInsightServiceTest extends TestCase
{
    public function test_no_available_questions_never_become_a_weak_status(): void
    {
        $service = app(StudentBloomInsightService::class);

        $this->assertSame('No questions yet', $service->statusFor(0, 50, 0));
    }

    public function test_fewer_than_ten_answers_show_not_enough_data(): void
    {
        $service = app(StudentBloomInsightService::class);

        $this->assertSame('Not enough data', $service->statusFor(100, 9, 0));
        $this->assertNull($service->accuracyFor(9, 8));
    }

    public function test_bloom_status_thresholds_are_exact(): void
    {
        $service = app(StudentBloomInsightService::class);

        $this->assertSame('Needs work', $service->statusFor(100, 10, 4));
        $this->assertSame('Fair', $service->statusFor(100, 10, 5));
        $this->assertSame('Fair', $service->statusFor(100, 10, 6));
        $this->assertSame('Good', $service->statusFor(100, 10, 7));
        $this->assertSame(70.0, $service->accuracyFor(10, 7));
    }

    public function test_practice_balance_uses_all_bloom_tagged_answers_as_denominator(): void
    {
        $service = app(StudentBloomInsightService::class);

        $this->assertSame(25.0, $service->practiceBalanceFor(5, 20));
        $this->assertSame(0.0, $service->practiceBalanceFor(0, 0));
    }
}
