<?php

namespace App\Http\Controllers\Api\V1\Exam;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Services\RealExam\RealExamService;
use App\Services\RealExam\RealExamSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RealExamAttemptController extends BaseController
{
    /**
     * POST /real-exams/{exam}/verify-password
     * Validate eligibility + password without creating an attempt.
     */
    public function verifyPassword(Request $request, Exam $exam): JsonResponse
    {
        if (! RealExamService::isRealExam($exam)) {
            return $this->errorResponse('Exam not found.', 404);
        }

        $request->validate([
            'password' => 'required|string|max:255',
        ]);

        [$ok, $status, $reason] = RealExamService::preflight($exam, $request->user(), (string) $request->input('password'));

        if (! $ok) {
            return $this->errorResponse($reason, $status);
        }

        $settings = new RealExamSettings($exam);

        return $this->successResponse([
            'exam_id'       => $exam->id,
            'attempt_limit' => $settings->attemptLimit(),
            'settings'      => $settings->toPublicArray(),
        ], 'Password verified.');
    }

    /**
     * POST /real-exams/{exam}/start
     * Transactional attempt creation. If an active session already exists
     * (e.g. page refresh), the existing attempt is resumed - a second
     * attempt is never created and the timer is never reset.
     */
    public function start(Request $request, Exam $exam): JsonResponse
    {
        if (! RealExamService::isRealExam($exam)) {
            return $this->errorResponse('Exam not found.', 404);
        }

        $request->validate([
            'password' => 'required|string|max:255',
        ]);

        [$ok, $status, $reason] = RealExamService::preflight($exam, $request->user(), (string) $request->input('password'));

        if (! $ok) {
            return $this->errorResponse($reason, $status);
        }

        [$status, $data, $error] = RealExamService::start($exam, $request->user());

        if ($status === 409) {
            // Active session exists: resume it (no new attempt, timer intact).
            $active = ExamAttempt::where('exam_id', $exam->id)
                ->where('user_id', $request->user()->id)
                ->where('attempt_status', 'active')
                ->first();

            if ($active) {
                [, $data, $error] = RealExamService::resume($active, $request->user());

                return $this->successResponse($data, 'Existing attempt resumed.');
            }
        }

        if ($error !== null || $data === null) {
            return $this->errorResponse($error ?? 'Unable to start exam.', $status);
        }

        return $this->successResponse($data, 'Exam started.');
    }

    /**
     * GET /real-exam-attempts/{attempt}
     * Attempt snapshot: server clock, remaining time, answered count, settings.
     */
    public function show(Request $request, ExamAttempt $attempt): JsonResponse
    {
        if ($error = $this->authorizeAttempt($attempt)) {
            return $error;
        }

        $fresh = $attempt->fresh();

        if (RealExamService::isExpired($fresh)) {
            RealExamService::finalizeExpired($fresh);
            $fresh->refresh();
        }

        return $this->successResponse(RealExamService::attemptSnapshot($fresh));
    }


    /**
     * GET /real-exam-attempts/{attempt}/questions
     * Student-safe questions in the attempt stable order.
     * Never exposes is_correct, correct answers, or explanations.
     */
    public function questions(Request $request, ExamAttempt $attempt): JsonResponse
    {
        if ($error = $this->authorizeAttempt($attempt)) {
            return $error;
        }

        $fresh = $attempt->fresh();
        $fresh->exam->load([
            'questions.options',
            'questions.topic',
            'questions.matchingPairs',
            'questions.passage.instructions',
            'questions.instructions',
            'questions.images',
            'questions.group.instructions',
            'questions.group.passage',
            'sections.questions',
            'instructions',
        ]);

        if (RealExamService::isExpired($fresh)) {
            RealExamService::finalizeExpired($fresh);

            return $this->errorResponse('This exam attempt has expired.', 423);
        }

        if ($fresh->attempt_status !== 'active') {
            return $this->errorResponse('This exam attempt has ended.', 423);
        }

        $order = $fresh->question_order ?: [];
        $byId = $fresh->exam->questions->getDictionary();

        $sections = $fresh->exam->sections->sortBy('order')->map(fn($section) => [
            'id' => $section->id,
            'title' => $section->title,
            'heading_style' => $section->heading_style,
            'numbering_style' => $section->numbering_style,
            'instructions' => $section->instructions,
            'shared_material_type' => $section->shared_material_type,
            'shared_material_content' => $section->shared_material_content,
            'media_references' => $section->media_references,
            'formatted_heading' => $section->formatted_heading,
            'question_ids' => $section->questions->pluck('id')->toArray(),
        ]);

        $questions = [];
        foreach ($order as $index => $qid) {
            $q = $byId[$qid] ?? null;
            if (! $q) {
                continue;
            }

            $qData = [
                'id'            => $q->id,
                'order_number'  => $index + 1,
                'question_text' => $q->question_text,
                'question_type' => $q->question_type,
                'points'        => $q->points ?? 1,
                'question_image'=> $q->question_image,
                'question_image_url' => $q->question_image
                    ? (preg_match('/^https?:\\/\\//i', (string) $q->question_image)
                        ? $q->question_image
                        : asset('storage/'.ltrim((string) $q->question_image, '/')))
                    : null,
                'images'        => $q->images->map(fn ($image) => [
                    'id' => $image->id,
                    'url' => preg_match('/^https?:\\/\\//i', (string) $image->image_url)
                            ? $image->image_url
                            : asset('storage/'.ltrim((string) $image->image_url, '/')),
                    'alt' => $image->alt_text ?? null,
                    'sort_order' => $image->sort_order,
                ])->values(),
                'visualization_type' => $q->visualization_type,
                'visualization_data' => $q->visualization_data,
                'instructions'  => app(\App\Services\InstructionService::class)
                    ->getMergedInstructions($q, $fresh->exam)
                    ->reject(fn ($instruction) => in_array($instruction['type'] ?? null, ['global', 'exam', 'passage'], true))
                    ->pluck('content')
                    ->filter()
                    ->implode("\n"),
                'passage'       => $q->passage ? [
                    'id' => $q->passage->id,
                    'title' => $q->passage->title,
                    'content' => $q->passage->content,
                    'instructions' => $q->passage->instructions ? $q->passage->instructions->where('is_active', true)->sortBy('order_index')->pluck('content')->filter()->values() : [],
                ] : null,
                'group' => $q->group ? [
                    'id' => $q->group->id,
                    'title' => $q->group->title,
                    'description' => $q->group->description,
                    'passage_content' => $q->group->passage?->content,
                ] : null,
                'options'       => $q->options->map(fn ($o) => [
                    'id'          => $o->id,
                    'option_text' => $o->option_text,
                ])->values(),
            ];

            if ($q->question_type === 'matching' && $q->matchingPairs && $q->matchingPairs->isNotEmpty()) {
                $leftItems = [];
                $rightItems = [];
                foreach ($q->matchingPairs as $pairIndex => $mp) {
                    // Keep the visible left/right identifiers independent. Reusing
                    // the same database pair ID on both sides reveals the answer.
                    $leftItems[] = ['id' => $this->stableMatchingDisplayId($fresh->id, $q->id, 'left', $pairIndex), 'text' => $mp->left_item];
                    $rightItems[] = ['id' => $this->stableMatchingDisplayId($fresh->id, $q->id, 'right', $pairIndex), 'text' => $mp->right_item];
                }
                // Stable shuffle: saved matching answer keys remain valid after refresh.
                usort($rightItems, fn ($a, $b) => $a['id'] <=> $b['id']);

                $qData['matching_data'] = [
                    'left_items' => $leftItems,
                    'right_options' => $rightItems,
                ];
            } elseif ($q->question_type === 'matching' && is_array($q->matching_data)) {
                $qData['matching_data'] = [
                    'left_items' => collect($q->matching_data['left_items'] ?? [])
                        ->values()->map(fn ($item, $index) => [
                            'id' => $this->stableMatchingDisplayId($fresh->id, $q->id, 'left', $index),
                            'text' => $item['text'] ?? '',
                        ])->values(),
                    'right_options' => collect($q->matching_data['right_options'] ?? [])
                        ->values()->map(fn ($item, $index) => [
                            'id' => $this->stableMatchingDisplayId($fresh->id, $q->id, 'right', $index),
                            'text' => $item['text'] ?? '',
                        ])->sortBy('id')->values(),
                ];
            }

            $questions[] = $qData;
        }

        $instructionSets = app(\App\Services\InstructionService::class)
            ->getExamInstructions($fresh->exam);
        $generalInstructions = collect($instructionSets['global'] ?? [])
            ->merge($instructionSets['exam'] ?? [])
            ->pluck('content')
            ->filter()
            ->implode("\n");

        return $this->successResponse([
            'exam_id'    => $fresh->exam_id,
            'attempt_id' => $fresh->id,
            'general_instructions' => $generalInstructions !== '' ? $generalInstructions : null,
            'questions'  => $questions,
            'sections'   => $sections,
        ]);
    }

    /**
     * POST /real-exam-attempts/{attempt}/answers
     * Idempotent progressive answer save (upsert). Network retries
     * cannot create duplicate answer rows.
     */
    public function saveAnswer(Request $request, ExamAttempt $attempt): JsonResponse
    {
        if ($error = $this->authorizeAttempt($attempt)) {
            return $error;
        }

        $request->validate([
            'question_id' => 'required|integer',
            'option_id'   => 'nullable|integer',
            'answer_text' => 'nullable|string|max:10000',
        ]);

        [$status, $data, $error] = RealExamService::saveAnswer(
            $attempt->fresh(),
            $request->user(),
            (int) $request->input('question_id'),
            $request->filled('option_id') ? (int) $request->input('option_id') : null,
            $request->input('answer_text')
        );

        if ($error !== null) {
            return $this->errorResponse($error, $status);
        }

        return $this->successResponse($data, 'Answer saved.');
    }

    /**
     * POST /real-exam-attempts/{attempt}/heartbeat
     * Update last_activity_at; response carries the authoritative
     * server clock and remaining time.
     */
    public function heartbeat(Request $request, ExamAttempt $attempt): JsonResponse
    {
        if ($error = $this->authorizeAttempt($attempt)) {
            return $error;
        }

        $fresh = $attempt->fresh();

        if (RealExamService::isExpired($fresh)) {
            RealExamService::finalizeExpired($fresh);

            return $this->errorResponse('This exam attempt has expired.', 423);
        }

        $fresh->forceFill(['last_activity_at' => now()])->save();

        return $this->successResponse([
            'attempt_id'        => $fresh->id,
            'server_time'       => now()->toIso8601String(),
            'expires_at'        => optional($fresh->expires_at)->toIso8601String(),
            'remaining_seconds' => $fresh->getRemainingTime(),
            'status'            => $fresh->attempt_status,
        ]);
    }

    /**
     * POST /real-exam-attempts/{attempt}/events
     * Anti-cheating event reporting. Weights and the auto-submit
     * threshold are evaluated server-side only.
     */
    public function reportEvent(Request $request, ExamAttempt $attempt): JsonResponse
    {
        if ($error = $this->authorizeAttempt($attempt)) {
            return $error;
        }

        $request->validate([
            'event_type' => 'required|string|max:64',
            'metadata'   => 'nullable|array|max:20',
        ]);

        $fresh = $attempt->fresh();

        if ($fresh->attempt_status !== 'active') {
            return $this->errorResponse('Attempt is not active.', 422);
        }

        [$event, $score, $error] = RealExamService::recordEvent(
            $fresh,
            $request->user(),
            (string) $request->input('event_type'),
            (array) $request->input('metadata', []),
            'client'
        );

        if ($error !== null || $event === null) {
            return $this->errorResponse($error ?? 'Unknown event type.', 422);
        }

        return $this->successResponse([
            'recorded'         => true,
            'event_type'       => $event->event_type,
            'severity'         => $event->severity,
            'violation_score'  => (int) $score,
            'auto_submitted'   => $fresh->fresh()->attempt_status !== 'active',
        ], 'Event recorded.');
    }

    /**
     * POST /real-exam-attempts/{attempt}/reauthorize
     * Unlocks an escalation-locked attempt after the student re-enters their
     * account password. The timer keeps running; the event is audited.
     */
    public function reauthorize(Request $request, ExamAttempt $attempt): JsonResponse
    {
        if ($error = $this->authorizeAttempt($attempt)) {
            return $error;
        }

        $request->validate([
            'password' => 'required|string|max:255',
        ]);

        [$status, $data, $error] = RealExamService::reauthorize(
            $attempt->fresh(),
            $request->user(),
            (string) $request->input('password')
        );

        if ($error !== null) {
            return $this->errorResponse($error, $status);
        }

        return $this->successResponse($data, 'Attempt unlocked.');
    }
    /**
     * POST /real-exam-attempts/{attempt}/submit
     * Final submission; graded by the backend. Idempotent.
     */
    public function submit(Request $request, ExamAttempt $attempt): JsonResponse
    {
        if ($error = $this->authorizeAttempt($attempt)) {
            return $error;
        }

        [$status, $data, $error] = RealExamService::submit($attempt->fresh(), $request->user());

        if ($error !== null) {
            return $this->errorResponse($error, $status);
        }

        return $this->successResponse($data, 'Exam submitted.');
    }

    /**
     * POST /real-exam-attempts/{attempt}/answers/batch
     * Batch save answers with version tracking (idempotent upsert).
     */
    public function batchSaveAnswers(Request $request, ExamAttempt $attempt): JsonResponse
    {
        if ($error = $this->authorizeAttempt($attempt)) {
            return $error;
        }

        $request->validate([
            'answers' => 'required|array|max:200',
            'answers.*.question_id' => 'required|integer',
            'answers.*.option_id' => 'nullable|integer',
            'answers.*.answer_text' => 'nullable|string|max:10000',
            'answers.*.version' => 'nullable|integer|min:1',
        ]);

        $fresh = $attempt->fresh();

        if (RealExamService::isExpired($fresh)) {
            RealExamService::finalizeExpired($fresh);

            return $this->errorResponse('This exam attempt has expired.', 423);
        }

        if ($fresh->attempt_status !== 'active') {
            return $this->errorResponse('This exam attempt has ended.', 423);
        }

        // Verify all questions belong to this exam
        $questionIds = $fresh->exam->questions()->pluck('questions.id')->toArray();
        $invalidQuestions = collect($request->answers)
            ->pluck('question_id')
            ->diff($questionIds);

        if ($invalidQuestions->isNotEmpty()) {
            return $this->errorResponse(
                'Some questions do not belong to this exam.',
                422
            );
        }

        // Prevent a valid option ID from another question being attached
        // to this answer during an offline/batch synchronization.
        $submittedOptions = collect($request->answers)
            ->filter(fn ($answer) => ! empty($answer['option_id']))
            ->values();

        if ($submittedOptions->isNotEmpty()) {
            $optionQuestionIds = DB::table('question_options')
                ->whereIn('id', $submittedOptions->pluck('option_id')->unique())
                ->pluck('question_id', 'id');

            $mismatchedOptionIds = $submittedOptions
                ->filter(fn ($answer) => (int) $optionQuestionIds->get((int) $answer['option_id']) !== (int) $answer['question_id'])
                ->pluck('option_id')
                ->unique()
                ->values();

            if ($mismatchedOptionIds->isNotEmpty()) {
                return $this->errorResponse(
                    'One or more selected options do not belong to their questions.',
                    422
                );
            }
        }

        DB::beginTransaction();
        try {
            $savedAnswers = [];
            $skippedAnswers = [];

            foreach ($request->answers as $answerData) {
                $questionId = $answerData['question_id'];
                $optionId = $answerData['option_id'] ?? null;
                $answerText = $answerData['answer_text'] ?? null;
                $clientVersion = $answerData['version'] ?? 1;

                // Skip if no value provided
                if ($optionId === null && $answerText === null) {
                    $skippedAnswers[] = $questionId;
                    continue;
                }

                // Check existing answer
                $existingAnswer = \App\Models\StudentAnswer::where('attempt_id', $fresh->id)
                    ->where('question_id', $questionId)
                    ->lockForUpdate()
                    ->first();

                // Version conflict check
                if ($existingAnswer && $existingAnswer->version > $clientVersion) {
                    // Server version is newer - skip this answer
                    $skippedAnswers[] = $questionId;
                    continue;
                }

                // Upsert with version increment
                $newVersion = $existingAnswer ? $existingAnswer->version + 1 : 1;

                \App\Models\StudentAnswer::updateOrCreate(
                    [
                        'attempt_id' => $fresh->id,
                        'question_id' => $questionId,
                    ],
                    [
                        'selected_option_id' => $optionId,
                        'answer_text' => $answerText,
                        'version' => $newVersion,
                        'last_synced_at' => now(),
                        'answered_at' => $existingAnswer?->answered_at ?? now(),
                    ]
                );

                $savedAnswers[] = [
                    'question_id' => $questionId,
                    'version' => $newVersion,
                ];
            }

            DB::commit();

            return $this->successResponse([
                'saved_count' => count($savedAnswers),
                'skipped_count' => count($skippedAnswers),
                'saved_answers' => $savedAnswers,
                'skipped_question_ids' => $skippedAnswers,
            ], 'Answers saved successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Real exam batch save answers failed: ' . $e->getMessage(), [
                'attempt_id' => $fresh->id,
                'user_id' => $request->user()->id,
            ]);

            return $this->errorResponse('Failed to save answers.', 500);
        }
    }

    /**
     * Ownership + validity guard. Returns null when authorized, otherwise
     * a 404 response (not 403) so other students attempt ids are not
     * distinguishable from nonexistent ones.
     */
    private function authorizeAttempt(ExamAttempt $attempt): ?JsonResponse
    {
        if ((int) $attempt->user_id !== (int) auth()->id()) {
            return $this->errorResponse('Attempt not found.', 404);
        }

        if (! RealExamService::isRealExam($attempt->exam)) {
            return $this->errorResponse('Attempt not found.', 404);
        }

        return null;
    }
    /**
     * Stable, independent display IDs keep saved matching answers valid on refresh.
     */
    private function stableMatchingDisplayId(int $attemptId, int $questionId, string $side, int $index): int
    {
        return (int) hexdec(substr(hash('sha256', $attemptId.':'.$questionId.':'.$side.':'.$index), 0, 8));
    }

}
