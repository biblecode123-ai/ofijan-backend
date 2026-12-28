<?php

namespace App\Jobs;

use App\Models\ExamAttempt;
use App\Models\StudentAnswer;
use App\Services\ExamSubmissionService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Queue-backed exam grading. Uses the same stored-answer contract as the
 * synchronous ExamAttemptController and ExamSubmissionService.
 */
class ProcessExamSubmissionJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 60;
    public int $timeout = 600;

    protected int $attemptId;

    public function __construct(int $attemptId)
    {
        $this->attemptId = $attemptId;
    }

    public function handle(ExamSubmissionService $submissionService): void
    {
        // Claim the attempt under a row lock. A recent processing timestamp
        // means another worker owns it; stale processing rows can be reclaimed
        // after a worker crash.
        $previousStatus = DB::transaction(function () {
            $locked = ExamAttempt::whereKey($this->attemptId)->lockForUpdate()->first();

            if (!$locked || $locked->status === 'completed') {
                return null;
            }

            if ($locked->status === 'processing'
                && $locked->updated_at
                && $locked->updated_at->gt(now()->subMinutes(15))) {
                return null;
            }

            $previous = $locked->status === 'processing'
                ? 'in_progress'
                : $locked->status;

            $locked->update(['status' => 'processing']);

            return $previous;
        });

        if ($previousStatus === null) {
            Log::info('Exam submission job skipped: missing, completed, or already processing', [
                'attempt_id' => $this->attemptId,
            ]);
            return;
        }

        $attempt = ExamAttempt::with(['exam', 'user', 'studentAnswers'])
            ->find($this->attemptId);

        if (!$attempt) {
            Log::warning('Exam attempt disappeared after claim', ['attempt_id' => $this->attemptId]);
            return;
        }

        try {
            // The model relation is studentAnswers (not answers), and the
            // grading service requires an answer payload as its second arg.
            $answers = $attempt->studentAnswers->map(
                function (StudentAnswer $answer): array {
                    return [
                        'question_id' => $answer->question_id,
                        'selected_option_id' => $answer->selected_option_id,
                        'selected_option' => $answer->selected_option,
                        'answer_text' => $answer->answer_text,
                        'time_taken_seconds' => $answer->time_taken_seconds,
                        'confidence_level' => $answer->confidence_level,
                        'metadata' => $answer->metadata,
                    ];
                }
            )->all();

            $result = $submissionService->processSubmission($attempt, $answers);
            $completedAttempt = $attempt->fresh();

            // ExamSubmissionService is responsible for persisting score,
            // pass/fail, completed_at and status. Do not write a second,
            // incompatible result shape here.
            $notificationResult = [
                'score' => $result['score'],
                'percentage' => $result['score'],
                'passed' => $completedAttempt?->passed
                    ?? $completedAttempt?->getEffectivePassed()
                    ?? false,
                'time_taken' => $completedAttempt?->time_taken,
            ];

            Log::info('Exam submission processed successfully', [
                'attempt_id' => $this->attemptId,
                'percentage' => $notificationResult['percentage'],
                'passed' => $notificationResult['passed'],
            ]);

            if ($completedAttempt) {
                $this->sendResultNotification($completedAttempt, $notificationResult);
            }
        } catch (Throwable $e) {
            Log::error('Exam submission processing failed', [
                'attempt_id' => $this->attemptId,
                'error' => $e->getMessage(),
            ]);

            // If grading committed before a listener/notification failed,
            // never roll a completed attempt back to an in-progress state.
            ExamAttempt::whereKey($this->attemptId)
                ->where('status', 'processing')
                ->update(['status' => $previousStatus]);

            throw $e;
        }
    }

    protected function sendResultNotification(ExamAttempt $attempt, array $result): void
    {
        $percentage = $result['percentage'] ?? 0;
        $message = ($result['passed'] ?? false)
            ? "Congratulations! You passed the exam with {$percentage}%"
            : "You scored {$percentage}% in the exam. Keep practicing!";

        SendNotificationJob::dispatch(
            $attempt->user_id,
            'exam_completed',
            'Exam Results Available',
            $message,
            [
                'attempt_id' => $attempt->id,
                'exam_id' => $attempt->exam_id,
                'score' => $result['score'] ?? 0,
                'percentage' => $percentage,
                'passed' => (bool) ($result['passed'] ?? false),
            ]
        )->onQueue('notifications');
    }

    public function failed(Throwable $exception): void
    {
        Log::error('ProcessExamSubmissionJob failed permanently', [
            'attempt_id' => $this->attemptId,
            'error' => $exception->getMessage(),
        ]);

        ExamAttempt::where('id', $this->attemptId)
            ->where('status', '!=', 'completed')
            ->update(['status' => 'failed']);
    }

    public function tags(): array
    {
        return [
            'exam',
            'submission',
            'attempt_id:' . $this->attemptId,
        ];
    }
}
