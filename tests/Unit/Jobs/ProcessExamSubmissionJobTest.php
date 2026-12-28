<?php

namespace Tests\Unit\Jobs;

use App\Jobs\ProcessExamSubmissionJob;
use App\Jobs\SendNotificationJob;
use App\Models\ExamAttempt;
use App\Services\ExamSubmissionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Mockery;
use Tests\TestCase;

class ProcessExamSubmissionJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_uses_student_answers_relation_and_grading_service_contract(): void
    {
        $attempt = ExamAttempt::factory()->create([
            'status' => 'in_progress',
            'passed' => true,
        ]);

        Bus::fake();

        $service = Mockery::mock(ExamSubmissionService::class);
        $service->shouldReceive('processSubmission')
            ->once()
            ->withArgs(function ($receivedAttempt, $answers) use ($attempt) {
                return $receivedAttempt->id === $attempt->id
                    && $receivedAttempt->relationLoaded('studentAnswers')
                    && $answers === [];
            })
            ->andReturnUsing(function ($receivedAttempt, $answers) {
                $receivedAttempt->update([
                    'status' => 'completed',
                    'score' => 85,
                    'completed_at' => now(),
                ]);

                return [
                    'score' => 85,
                    'correct_answers' => 17,
                    'wrong_answers' => 3,
                    'skipped_answers' => 0,
                    'total_questions' => 20,
                ];
            });

        (new ProcessExamSubmissionJob($attempt->id))->handle($service);

        $this->assertSame('completed', $attempt->fresh()->status);
        Bus::assertDispatched(SendNotificationJob::class);
    }

    public function test_completed_attempt_is_not_processed_again(): void
    {
        $attempt = ExamAttempt::factory()->create(['status' => 'completed']);

        $service = Mockery::mock(ExamSubmissionService::class);
        $service->shouldNotReceive('processSubmission');

        (new ProcessExamSubmissionJob($attempt->id))->handle($service);

        $this->assertSame('completed', $attempt->fresh()->status);
    }
}
