<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\StudyPlanTask;
use App\Models\StudyQuiz;
use App\Models\StudyQuizAnswer;
use App\Models\StudentRecommendation;
use App\Services\StudentLearningInsightsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudyQuizController extends Controller
{
    /**
     * Generate a study quiz for a study plan task.
     */
    public function generateQuiz(Request $request, $taskId)
    {
        $task = StudyPlanTask::with([
            'studyPlan',
            'target.course',
            'target.chapter',
            'target.topic.chapter',
            'target.subTopic.topic.chapter',
        ])->findOrFail($taskId);

        if (!$task->studyPlan || (int) $task->studyPlan->student_id !== (int) auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if (in_array($task->status, ['skipped', 'missed'], true)) {
            return response()->json(['message' => 'This session is no longer available for practice. Replan your schedule first.'], 409);
        }

        $size = (int) $request->input('size', 5);
        if (!in_array($size, [5, 10, 20], true)) {
            return response()->json(['message' => 'Invalid quiz size. Allowed sizes: 5, 10, 20'], 422);
        }

        $target = $task->target;
        if (!$target) {
            return response()->json(['message' => 'This task has no curriculum target, so a topic quiz cannot be generated.'], 422);
        }

        // Only single-answer objective questions are included. A usable study
        // question must have at least two options and exactly one correct one.
        $query = $this->eligibleStudyQuestionQuery();

        if (!$this->applyTargetScope($query, $target)) {
            return response()->json(['message' => 'The task target is not linked to a question-bearing curriculum unit.'], 422);
        }

        // Use the plan-scoped Bloom evidence to focus practice on the
        // weakest cognitive level for this task's course when the sample is
        // sufficient. If the focus has too few approved questions, fill the
        // remaining quiz slots with other questions from the same target.
        $courseId = (int) (
            $target->course_id
            ?? $target->chapter?->course_id
            ?? $target->topic?->chapter?->course_id
            ?? $target->subTopic?->topic?->chapter?->course_id
            ?? 0
        );
        $bloomFocus = null;
        $bloomFocusAccuracy = null;
        $focusedQuestions = collect();

        if ($courseId > 0 && $task->studyPlan && $task->studyPlan->purpose === 'exit_exam') {
            try {
                $evidence = app(StudentLearningInsightsService::class)->getStudyPlanAdaptiveEvidence(
                    (int) auth()->id(),
                    (int) $task->study_plan_id
                );
                $courseBloom = collect(data_get($evidence, 'bloom.by_course', []))
                    ->firstWhere('course_id', $courseId);
                $weakestLevel = collect(data_get($courseBloom, 'levels', []))
                    ->filter(fn ($level) => (int) ($level['attempted_questions'] ?? 0) >= 10
                        && is_numeric($level['accuracy_percentage'] ?? null)
                        && (float) $level['accuracy_percentage'] < 80)
                    ->sortBy('accuracy_percentage')
                    ->first();

                if ($weakestLevel) {
                    $bloomFocus = (string) $weakestLevel['level'];
                    $bloomFocusAccuracy = (float) $weakestLevel['accuracy_percentage'];
                    $bloomAliases = $this->bloomQuestionAliases($bloomFocus);
                    if ($bloomAliases) {
                        $focusedQuestions = (clone $query)
                            ->whereIn('bloom_level', $bloomAliases)
                            ->inRandomOrder()
                            ->limit($size)
                            ->with(['options' => fn ($options) => $options->select('id', 'question_id', 'option_text')])
                            ->get();
                    }
                }
            } catch (\Throwable $exception) {
                \Log::warning('Study quiz could not load Bloom focus; using balanced topic questions.', [
                    'study_plan_id' => $task->study_plan_id,
                    'task_id' => $task->id,
                    'student_id' => auth()->id(),
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        $remaining = max(0, $size - $focusedQuestions->count());
        $questions = $focusedQuestions;
        if ($remaining > 0) {
            $fallback = (clone $query)
                ->whereNotIn('id', $focusedQuestions->pluck('id')->all())
                ->inRandomOrder()
                ->limit($remaining)
                ->with(['options' => fn ($options) => $options->select('id', 'question_id', 'option_text')])
                ->get();
            $questions = $questions->concat($fallback)->values();
        }

        if ($questions->isEmpty()) {
            return response()->json(['message' => 'No approved single-answer questions are available for this topic yet.'], 404);
        }

        $quiz = StudyQuiz::create([
            'study_plan_task_id' => $task->id,
            'student_id' => auth()->id(),
            'size' => $questions->count(),
            'question_ids' => $questions->pluck('id')->map(fn ($id) => (int) $id)->values()->all(),
            'status' => 'pending',
        ]);

        $quizQuestions = $questions->map(fn ($question) => [
            'id' => $question->id,
            'question_text' => $question->question_text,
            'question_image' => $question->question_image,
            'question_type' => $question->question_type,
            'options' => $question->options->map(fn ($option) => [
                'id' => $option->id,
                'option_text' => $option->option_text,
            ])->values(),
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'quiz' => [
                    'id' => $quiz->id,
                    'size' => $quiz->size,
                    'status' => $quiz->status,
                    'task_id' => $task->id,
                ],
                'selection' => [
                    'bloom_focus' => $bloomFocus,
                    'bloom_focus_accuracy' => $bloomFocusAccuracy,
                    'bloom_focus_questions' => $focusedQuestions->count(),
                    'note' => $bloomFocus
                        ? 'Questions from your weakest measured thinking level were prioritized when available.'
                        : 'Questions were selected from this curriculum target using balanced topic practice.',
                ],
                'questions' => $quizQuestions,
            ],
        ], 201);
    }


    /**
     * Generate the fixed 15-question practice set attached to a weekly recommendation.
     */
    public function generateRecommendationQuiz(Request $request, int $recommendationId)
    {
        $recommendation = StudentRecommendation::query()
            ->where('student_id', auth()->id())
            ->findOrFail($recommendationId);
        if ($recommendation->status === 'completed') {
            return response()->json(['message' => 'This recommendation has already been completed.'], 409);
        }
        $action = data_get($recommendation->numbers_used, 'action', []);
        $ids = collect($action['question_ids'] ?? [])->map(fn ($id) => (int) $id)->unique()->values();

        if (($action['type'] ?? null) !== 'practice_set' || ! ($action['available'] ?? false) || $ids->count() !== 15) {
            return response()->json(['message' => 'A 15-question practice set is not available for this recommendation.'], 409);
        }

        $existing = StudyQuiz::query()
            ->where('recommendation_id', $recommendation->id)
            ->where('student_id', auth()->id())
            ->where('status', 'pending')
            ->first();

        $questions = $this->eligibleStudyQuestionQuery()
            ->with(['options' => fn ($options) => $options->select('id', 'question_id', 'option_text')])
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        if ($questions->count() !== 15) {
            return response()->json(['message' => 'Some recommended questions are no longer available. Refresh your weekly recommendations.'], 409);
        }

        $orderedQuestions = $ids->map(fn ($id) => $questions->get($id))->filter()->values();
        $quiz = $existing ?: StudyQuiz::create([
            'study_plan_task_id' => null,
            'recommendation_id' => $recommendation->id,
            'student_id' => auth()->id(),
            'size' => 15,
            'question_ids' => $ids->all(),
            'status' => 'pending',
        ]);

        if ($recommendation->status !== 'completed') {
            $recommendation->update(['status' => 'opened', 'opened_at' => $recommendation->opened_at ?: now()]);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'quiz' => ['id' => $quiz->id, 'size' => 15, 'status' => $quiz->status, 'recommendation_id' => $recommendation->id],
                'questions' => $orderedQuestions->map(fn ($question) => [
                    'id' => $question->id,
                    'question_text' => $question->question_text,
                    'question_image' => $question->question_image,
                    'question_type' => $question->question_type,
                    'options' => $question->options->map(fn ($option) => [
                        'id' => $option->id,
                        'option_text' => $option->option_text,
                    ])->values(),
                ])->values(),
            ],
        ], $existing ? 200 : 201);
    }

    /**
     * Submit answers for a study quiz.
     */
    public function submitQuiz(Request $request, $quizId)
    {
        $validated = $request->validate([
            'answers' => ['required', 'array', 'min:1'],
            'answers.*.question_id' => ['required', 'integer', 'distinct'],
            // A blank response is a valid incorrect answer; it must not
            // prevent the student from completing the assigned quiz.
            'answers.*.selected_option_id' => ['nullable', 'integer'],
            'answers.*.time_taken_seconds' => ['sometimes', 'integer', 'min:0', 'max:3600'],
        ]);

        return DB::transaction(function () use ($validated, $quizId) {
            $quiz = StudyQuiz::whereKey($quizId)->lockForUpdate()->firstOrFail();

            if ((int) $quiz->student_id !== (int) auth()->id()) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            // A quiz belongs either to a student-owned study-plan task or
            // to a student-owned weekly recommendation.
            $task = null;
            if ($quiz->recommendation_id) {
                $recommendation = StudentRecommendation::query()
                    ->where('student_id', $quiz->student_id)
                    ->find($quiz->recommendation_id);
                if (!$recommendation || (int) $quiz->student_id !== (int) auth()->id()) {
                    return response()->json(['message' => 'This recommendation practice set is not available.'], 409);
                }
            } else {
                $task = StudyPlanTask::with('studyPlan')->find($quiz->study_plan_task_id);
                if (!$task || (int) ($task->studyPlan?->student_id ?? 0) !== (int) $quiz->student_id) {
                    return response()->json([
                        'message' => 'This quiz is no longer linked to a valid study session.',
                    ], 409);
                }
            }

            if ($quiz->status === 'completed') {
                return response()->json(['message' => 'Quiz already submitted'], 409);
            }

            $expectedIds = collect($quiz->question_ids ?? [])->map(fn ($id) => (int) $id)->unique()->values();
            $answerRows = collect($validated['answers']);
            $submittedIds = $answerRows->pluck('question_id')->map(fn ($id) => (int) $id)->unique()->values();
            $isLegacyQuiz = $expectedIds->isEmpty();

            if ($isLegacyQuiz) {
                // Older pending quizzes predate question_ids persistence. Keep
                // them submit-able only when all submitted questions still
                // belong to this task's approved single-answer curriculum set.
                $legacyTask = $task->loadMissing('target');
                if ($submittedIds->count() !== (int) $quiz->size || !$legacyTask->target) {
                    return response()->json([
                        'message' => 'This older quiz cannot be verified. Start a new topic practice check.',
                    ], 409);
                }

                $legacyQuery = Question::query()
                    ->whereIn('id', $submittedIds)
                    ->where('approved', true)
                    ->whereRaw(
                        '(SELECT COUNT(*) FROM question_options WHERE question_options.question_id = questions.id) >= 2'
                    )
                    ->whereRaw(
                        '(SELECT COUNT(*) FROM question_options WHERE question_options.question_id = questions.id AND question_options.is_correct = 1) = 1'
                    );

                if (!$this->applyTargetScope($legacyQuery, $legacyTask->target)) {
                    return response()->json(['message' => 'The older quiz target can no longer be verified.'], 409);
                }

                $verifiedLegacyIds = $legacyQuery->pluck('id')->map(fn ($id) => (int) $id)->unique()->values();
                if ($verifiedLegacyIds->count() !== $submittedIds->count()) {
                    return response()->json([
                        'message' => 'One or more questions in this older quiz are no longer valid for its topic.',
                    ], 409);
                }

                $expectedIds = $submittedIds;
            }

            if ($submittedIds->count() !== $expectedIds->count()
                || $expectedIds->diff($submittedIds)->isNotEmpty()
                || $submittedIds->diff($expectedIds)->isNotEmpty()) {
                return response()->json([
                    'message' => 'Submit exactly one answer for every question assigned to this quiz.',
                ], 422);
            }

            // Revalidate question eligibility at submission time. A question
            // removed from approval or edited into an ambiguous answer set
            // must not be scored or added to a student's mastery evidence.
            $questions = $this->eligibleStudyQuestionQuery()
                ->with('options')
                ->whereIn('id', $expectedIds)
                ->get()
                ->keyBy('id');

            if ($questions->count() !== $expectedIds->count()) {
                return response()->json([
                    'message' => 'One or more quiz questions are no longer approved or no longer have exactly one correct answer. Start a new topic practice check.',
                ], 409);
            }

            $score = 0;
            $validatedAnswers = [];
            foreach ($answerRows as $answerData) {
                $questionId = (int) $answerData['question_id'];
                $question = $questions->get($questionId);
                $selectedOptionId = $answerData['selected_option_id'] ?? null;
                $isCorrect = false;

                if ($selectedOptionId !== null) {
                    $selectedOption = $question->options->firstWhere('id', (int) $selectedOptionId);
                    if (!$selectedOption) {
                        return response()->json([
                            'message' => 'A selected answer does not belong to its question.',
                        ], 422);
                    }
                    $isCorrect = (bool) $selectedOption->is_correct;
                }

                if ($isCorrect) {
                    $score++;
                }

                $validatedAnswers[] = [
                    'study_quiz_id' => $quiz->id,
                    'question_id' => $questionId,
                    'selected_option_id' => $selectedOptionId,
                    'is_correct' => $isCorrect,
                    'time_taken_seconds' => (int) ($answerData['time_taken_seconds'] ?? 0),
                ];
            }

            // Persist the verified submitted question set for legacy quizzes
            // only after every answer and option has passed validation.
            if ($isLegacyQuiz) {
                $quiz->question_ids = $expectedIds->all();
                $quiz->save();
            }

            foreach ($validatedAnswers as $answer) {
                StudyQuizAnswer::create($answer);
            }

            $quiz->update([
                'score' => $score,
                'status' => 'completed',
            ]);

            if ($quiz->recommendation_id) {
                $recommendation = StudentRecommendation::query()
                    ->where('id', $quiz->recommendation_id)
                    ->where('student_id', $quiz->student_id)
                    ->where('status', '!=', 'completed')
                    ->first();
                if ($recommendation) {
                    $recommendation->update([
                        'status' => 'completed',
                        'opened_at' => $recommendation->opened_at ?: now(),
                        'completed_at' => now(),
                    ]);
                }
            }

            $task = StudyPlanTask::with('studyPlan')->find($quiz->study_plan_task_id);
            if ($task && $task->status !== 'completed') {
                $task->update(['status' => 'completed']);
            }

            if (class_exists(\App\Models\UserActivityLog::class)) {
                try {
                    \App\Models\UserActivityLog::create([
                        'user_id' => $quiz->student_id,
                        'activity_type' => 'study_quiz_completed',
                        'reference_id' => $quiz->id,
                        'metadata' => [
                            'score' => $score,
                            'total' => $quiz->size,
                        ],
                    ]);
                } catch (\Throwable $exception) {
                    \Log::warning('Study quiz activity log could not be written', [
                        'quiz_id' => $quiz->id,
                        'error' => $exception->getMessage(),
                    ]);
                }
            }

            app(\App\Services\PerformanceAggregationService::class)->updateFromQuiz($quiz);

            return response()->json([
                'success' => true,
                'message' => 'Quiz submitted successfully',
                'data' => [
                    'score' => $score,
                    'total' => $quiz->size,
                    'percentage' => $quiz->size > 0 ? round(($score / $quiz->size) * 100, 2) : 0,
                ],
            ], 200);
        });
    }

    /**
     * Limit a question query to the curriculum unit that owns a study task.
     */
    private function bloomQuestionAliases(string $level): array
    {
        return match (strtolower(trim($level))) {
            'remember' => ['remember', 'remembering', 'knowledge'],
            'understand' => ['understand', 'understanding', 'comprehension'],
            'apply' => ['apply', 'applying', 'application'],
            'analyze' => ['analyze', 'analyzing', 'analysis'],
            'evaluate' => ['evaluate', 'evaluating', 'evaluation'],
            'create' => ['create', 'creating', 'creation', 'synthesis', 'creation/synthesis'],
            default => [],
        };
    }

    /**
     * Shared eligibility rules for generated, submitted and recommended quizzes.
     */
    private function eligibleStudyQuestionQuery()
    {
        return Question::query()
            ->where('approved', true)
            ->whereNull('deleted_at')
            ->where(function ($query) {
                $query->whereNull('question_type')
                    ->orWhereNotIn('question_type', ['image', 'view_only', 'view-only']);
            })
            ->where(function ($query) {
                $query->whereNull('visualization_type')
                    ->orWhereNotIn('visualization_type', ['view_only', 'view-only']);
            })
            ->whereRaw(
                '(SELECT COUNT(*) FROM question_options WHERE question_options.question_id = questions.id) >= 2'
            )
            ->whereRaw(
                '(SELECT COUNT(*) FROM question_options WHERE question_options.question_id = questions.id AND question_options.is_correct = 1) = 1'
            );
    }

    private function applyTargetScope($query, $target): bool
    {
        if (!$target) {
            return false;
        }

        if ($target->sub_topic_id) {
            $query->where('sub_topic_id', $target->sub_topic_id);
        } elseif ($target->topic_id) {
            $query->where(function ($questions) use ($target) {
                $questions->where('topic_id', $target->topic_id)
                    ->orWhereHas('subTopic', fn ($subTopics) => $subTopics->where('topic_id', $target->topic_id));
            });
        } elseif ($target->chapter_id) {
            $query->where(function ($questions) use ($target) {
                $questions->whereHas('topic', fn ($topics) => $topics->where('chapter_id', $target->chapter_id))
                    ->orWhereHas('subTopic.topic', fn ($topics) => $topics->where('chapter_id', $target->chapter_id));
            });
        } elseif ($target->course_id) {
            $query->where(function ($questions) use ($target) {
                $questions->whereHas('topic.chapter', fn ($chapters) => $chapters->where('course_id', $target->course_id))
                    ->orWhereHas('subTopic.topic.chapter', fn ($chapters) => $chapters->where('course_id', $target->course_id));
            });
        } else {
            return false;
        }

        return true;
    }

    /**
     * Get the result of a completed study quiz.
     */
    public function getQuizResult($quizId)
    {
        $quiz = StudyQuiz::with([
            'answers.question', 
            'answers.selectedOption', 
            'answers.question.options'
        ])->findOrFail($quizId);

        if ((int) $quiz->student_id !== (int) auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Results are only valid while the quiz remains attached to a study
        // task owned by the same student (including legacy quiz rows).
        $task = StudyPlanTask::with('studyPlan')->find($quiz->study_plan_task_id);
        if (!$task || (int) ($task->studyPlan?->student_id ?? 0) !== (int) $quiz->student_id) {
            return response()->json([
                'message' => 'This quiz is no longer linked to a valid study session.',
            ], 409);
        }

        if ($quiz->status !== 'completed') {
            return response()->json(['message' => 'Quiz is not completed yet'], 400);
        }

        // Format response
        $results = $quiz->answers->map(function ($answer) {
            $question = $answer->question;
            $correctOption = $question ? $question->options->where('is_correct', true)->first() : null;

            return [
                'question_id' => $answer->question_id,
                'question_text' => $question ? $question->question_text : null,
                'is_correct' => $answer->is_correct,
                'selected_option_id' => $answer->selected_option_id,
                'correct_option_id' => $correctOption ? $correctOption->id : null,
                'explanation' => $question ? $question->explanation : null,
                'options' => $question ? $question->options : []
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'quiz' => [
                    'id' => $quiz->id,
                    'score' => $quiz->score,
                    'total' => $quiz->size,
                    'percentage' => $quiz->size > 0 ? round(($quiz->score / $quiz->size) * 100, 2) : 0,
                    'created_at' => $quiz->created_at,
                ],
                'details' => $results
            ]
        ], 200);
    }
}
