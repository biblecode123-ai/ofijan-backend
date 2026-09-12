<?php

namespace App\Http\Controllers\Api\V1\Exam;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamAttemptEvent;
use App\Services\RealExam\RealExamPasswordService;
use App\Services\RealExam\RealExamService;
use App\Services\RealExam\RealExamSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RealExamAttemptController extends BaseController
{
    /**
     * POST /real-exams/{exam}/verify-password
     * Validate eligibility + password without creating an attempt.
     */
    public function verifyPassword(Request $request, Exam $exam): JsonResponse
    {
        $user = $request->user();

        if (!RealExamService::isRealExam($exam)) {
            return $this->errorResponse('Exam not found.', 404);
        }

        $request->validate([
            'password' => 'required|string|max:255',
        ]);

        $preflight = RealExamService::preflight($exam, $user, $request->input('password'));

        if (!($preflight['ok'] ?? false)) {
            return $this->errorResponse($preflight['reason'] ?? 'Unable to start exam.', 422);
        }

        return $this->successResponse([
            'exam_id'       => $exam->id,
            'attempt_limit' => $preflight['attempt_limit'],
            'attempts_used' => $preflight['attempts_used'],
            'settings'      => $preflight['settings'],
        ], 'Password verified.');
    }

    /**
     * POST /real-exams/{exam}/start
     * Transactional attempt creation with concurrency protection.
     */
    public function start(Request $request, Exam $exam): JsonResponse
    {
        $user = $request->user();

        if (!RealExamService::isRealExam($exam)) {
            return $this->errorResponse('Exam not found.', 404);
        }

        $request->validate([
            'password' => 'required|string|max:255',
        ]);

        $result = RealExamService::start($exam, $user, $request->input('password'));

        if (!($result['ok'] ?? false)) {
            return $this->errorResponse($result['reason'] ?? 'Unable to start exam.', 422);
        }

        /** @var ExamAttempt $attempt */
        $attempt = $result['attempt'];

        return $this->successResponse(
            RealExamService::attemptSnapshot($attempt),
            $result['resumed'] ? 'Existing attempt resumed.' : 'Exam started.'
        );
    }

    /**
     * GET /real-exam-attempts/{attempt}
     * Attempt snapshot: server clock, remaining time, answered map, settings.
     */
    public function show(Request $request, ExamAttempt $attempt): JsonResponse
    {
        $this->authorizeAttempt($attempt);

        return $this->successResponse(RealExamService::attemptSnapshot($attempt->fresh()));
    }

    /**
     * GET /real-exam-attempts/{attempt}/questions
     * Student-safe questions in the attempt's stable order. No answer key, no explanations.
     */
    public function questions(Request $request, ExamAttempt $attempt): JsonResponse
    {
        $this->authorizeAttempt($attempt);

        $fresh = $attempt->fresh();

        if (RealExamService::isExpired($fresh)) {
            RealExamService::finalizeExpired($fresh);

            return $this->errorResponse('This exam attempt has expired.', 423);
        }

        $order = $fresh->question_order ?: [];
        $byId = $fresh->exam->questions->getDictionary();

        $questions = [];
        foreach ($order as $index => $qid) {
            /** @var \App\Models\Question|null $q */
            $q = $byId[$qid] ?? null;
            if (!$q) {
                continue;
            }

            $options = $q->options->map(fn ($o) => [
                'id'          => $o->id,
                'option_text' => $o->option_text,
            ])->values();

            $questions[] = [
                'id'            => $q->id,
                'order_number'  => $index + 1,
                'question_text' => $q->question_text,
                'question_type' => $q->question_type,
                'points'        => $q->points ?? 1,
                'options'       => $options,
            ];
        }

        return $this->successResponse([
            'exam_id'   => $fresh->exam_id,
            'attempt_id' => $fresh->id,
            'questions' => $questions,
        ]);
    }

    /**
     * POST /real-exam-attempts/{attempt}/answers
     * Idempotent progressive answer save (upsert).
     */
    public function saveAnswer(Request $request, ExamAttempt $attempt): JsonResponse
    {
        $this->authorizeAttempt($attempt);

        $request->validate([
            'question_id' => 'required|integer',
            'option_id'   => 'nullable|integer',
            'answer_text' => 'nullable|string|max:10000',
        ]);

        $result = RealExamService::saveAnswer(
            $attempt->fresh(),
            $request->user(),
            (int) $request->input('question_id'),
            $request->filled('option_id') ? (int) $request->input('option_id') : null,
            $request->input('answer_text')
        );

        if (!($result['ok'] ?? false)) {
            return $this->errorResponse($result['reason'] ?? 'Unable to save answer.', 422);
        }

        return $this->successResponse([
            'attempt_id'  => $attempt->id,
            'question_id' => (int) $request->input('question_id'),
            'answered'    => true,
        ], 'Answer saved.');
    }

    /**
     * POST /real-exam-attempts/{attempt}/heartbeat
     * Update last_activity_at; server validates state and remaining time.
     */
    public function heartbeat(Request $request, ExamAttempt $attempt): JsonResponse
    {
        $this->authorizeAttempt($attempt);

        $fresh = $attempt->fresh();

        if (RealExamService::isExpired($fresh)) {
            RealExamService::finalizeExpired($fresh);

            return $this->errorResponse('This exam attempt has expired.', 423);
        }

        $fresh->forceFill(['last_activity_at' => now()])->save();

        return $this->successResponse([
            'attempt_id'      => $fresh->id,
            'server_time'     => now()->toIso8601String(),
            'expires_at'      => optional($fresh->expires_at)->toIso8601String(),
            'remaining_seconds' => $fresh->getRemainingTime(),
            'status'          => $fresh->status,
        ]);
    }

    /**
     * POST /real-exam-attempts/{attempt}/events
     * Anti-cheating event reporting from the student client.
     */
    public function reportEvent(Request $request, ExamAttempt $attempt): JsonResponse
    {
        $this->authorizeAttempt($attempt);

        $request->validate([
            'event_type' => 'required|string|max:64',
            'metadata'   => 'nullable|array|max:20',
        ]);

        $fresh = $attempt->fresh();

        if (!in_array($fresh->status, ['in_progress', 'IN_PROGRESS'], true)) {
            return $this->errorResponse('Attempt is not active.', 422);
        }

        $event = RealExamService::recordEvent(
            $fresh,
            $request->input('event_type'),
            $request->input('metadata', []),
            'client'
        );

        if ($event === null) {
            return $this->errorResponse('Unknown event type.', 422);
        }

        return $this->successResponse([
            'recorded'         => true,
            'violation_score'  => (int) $fresh->fresh()->violation_score,
            'threshold'        => (int) (RealExamSettings::for($fresh->exam)->violationThreshold()),
        ], 'Event recorded.');
    }

    /**
     * POST /real-exam-attempts/{attempt}/submit
     * Final submission; backend grades. Idempotent.
     */
    public function submit(Request $request, ExamAttempt $attempt): JsonResponse
    {
        $this->authorizeAttempt($attempt);

        $result = RealExamService::submit($attempt->fresh(), $request->user());

        if (!($result['ok'] ?? false)) {
            return $this->errorResponse($result['reason'] ?? 'Unable to submit exam.', 422);
        }

        return $this->successResponse($result['result'], 'Exam submitted.');
    }

    /**
     * Ownership + validity guard. 404 (not 403) to avoid revealing
     * other students' attempt ids.
     */
    private function authorizeAttempt(ExamAttempt $attempt): void
    {
        abort_unless(
            $attempt->student_id === auth()->id(),
            404,
            'Attempt not found.'
        );

        abort_unless(
            RealExamService::isRealExam($attempt->exam),
            404,
            'Attempt not found.'
        );
    }
}
