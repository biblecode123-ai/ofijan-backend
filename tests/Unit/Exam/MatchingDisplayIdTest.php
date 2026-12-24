<?php

namespace Tests\Unit\Exam;

use App\Http\Controllers\Api\V1\Exam\PublicExamController;
use App\Http\Controllers\Api\V1\Exam\RealExamAttemptController;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;

class MatchingDisplayIdTest extends TestCase
{
    public function test_public_practice_matching_ids_are_stable_and_separate_sides(): void
    {
        $controller = (new ReflectionClass(PublicExamController::class))->newInstanceWithoutConstructor();
        $method = new ReflectionMethod(PublicExamController::class, 'stableMatchingDisplayId');
        $method->setAccessible(true);

        $left = $method->invoke($controller, 12, 44, 'left', 0);
        $right = $method->invoke($controller, 12, 44, 'right', 0);

        $this->assertSame($left, $method->invoke($controller, 12, 44, 'left', 0));
        $this->assertGreaterThan(0, $left);
        $this->assertLessThan(0, $right);
        $this->assertNotSame($left, $right);
    }

    public function test_real_exam_matching_ids_are_stable_for_an_attempt(): void
    {
        $controller = (new ReflectionClass(RealExamAttemptController::class))->newInstanceWithoutConstructor();
        $method = new ReflectionMethod(RealExamAttemptController::class, 'stableMatchingDisplayId');
        $method->setAccessible(true);

        $left = $method->invoke($controller, 7, 44, 'left', 1);
        $right = $method->invoke($controller, 7, 44, 'right', 1);

        $this->assertSame($left, $method->invoke($controller, 7, 44, 'left', 1));
        $this->assertGreaterThan(0, $left);
        $this->assertLessThan(0, $right);
        $this->assertNotSame($left, $right);
    }
}
