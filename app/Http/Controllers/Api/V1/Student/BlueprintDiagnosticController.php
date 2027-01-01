<?php

namespace App\Http\Controllers\Api\V1\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamCategory;
use App\Models\ExamMode;
use App\Models\Course;
use App\Models\Question;
use App\Models\StudentAnswer;
use App\Services\Diagnostic\BlueprintDiagnosticService;
use App\Services\Performance\AttemptQuestionSnapshotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Throwable;

class BlueprintDiagnosticController extends Controller
{
    public function __construct(private BlueprintDiagnosticService $diagnostics)
    {
    }

    /**
     * Read diagnostic onboarding state without creating an exam or attempt.
     * GET /student/diagnostic/status
     */
    public function status(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user || ! $user->department_id) {
            return response()->json([
                'success' => true,
                'status' => 'department_required',
            ]);
        }

        $categoryId = ExamCategory::query()
            ->where('slug', 'ofijan-diagnostic')
            ->value('id');

        $exam = $categoryId
            ? Exam::query()
                ->where('department_id', $user->department_id)
                ->where('category_id', $categoryId)
                ->where('exam_title', 'Ofijan Diagnostic Assessment - Department '.(int) $user->department_id)
                ->first()
            : null;

        $attempt = $exam
            ? ExamAttempt::query()
                ->where('user_id', $user->id)
                ->where('exam_id', $exam->id)
                ->where('source', 'diagnostic')
                ->latest('id')
                ->first()
            : null;

        $status = ! $attempt
            ? ($this->diagnostics->settings()['enabled'] ? 'not_started' : 'disabled')
            : (in_array($attempt->status, ['started', 'in_progress'], true) ? 'in_progress' : 'completed');

        return response()->json([
            'success' => true,
            'status' => $status,
            'attempt_id' => $attempt?->id,
            'coverage' => $attempt?->diagnostic_course_coverage,
        ]);
    }

    /**
     * Start or resume the student's one-time first-registration diagnostic.
     * POST /student/diagnostic/start
     */
    public function start(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user || ! $user->department_id) {
            return response()->json([
                'success' => false,
                'message' => 'Select your department before starting the diagnostic.',
                'error_code' => 'DEPARTMENT_REQUIRED',
            ], 422);
        }

        try {
            $exam = $this->diagnostics->getOrCreatePrivateExam($user);
            $existing = ExamAttempt::query()
                ->where('user_id', $user->id)
                ->where('exam_id', $exam->id)
                ->where('source', 'diagnostic')
                ->latest('id')
                ->first();

            if ($existing) {
                if (in_array($existing->status, ['started', 'in_progress'], true)) {
                    return response()->json([
                        'success' => true,
                        'resumed' => true,
                        'attempt' => $this->attemptPayload($existing),
                    ]);
                }

                return response()->json([
                    'success' => false,
                    'message' => 'Your initial diagnostic has already been completed.',
                    'error_code' => 'DIAGNOSTIC_ALREADY_COMPLETED',
                    'attempt_id' => $existing->id,
                ], 409);
            }

            // Existing attempts remain resumable even if an administrator
            // temporarily disables new diagnostics or edits the blueprint.
            $this->diagnostics->assertEnabled();
            $courses = $this->diagnostics->blueprintCourses((int) $user->department_id);
            $selection = $this->diagnostics->selectQuestions($courses);
            $selected = $selection['questions'];

            if ($selected->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'There are no approved four-option questions available for the courses in this blueprint yet.',
                    'error_code' => 'DIAGNOSTIC_QUESTION_BANK_EMPTY',
                    'coverage' => $selection['coverage'],
                ], 422);
            }

            $poolCount = $this->diagnostics->attachQuestionPool($exam, $courses);
            $studyMode = ExamMode::query()->where('name', 'study')->first();
            if (! $studyMode) {
                return response()->json([
                    'success' => false,
                    'message' => 'The study attempt mode is not configured.',
                    'error_code' => 'EXAM_MODE_NOT_CONFIGURED',
                ], 503);
            }

            $selectedIds = $selected->pluck('id')->map(fn ($id) => (int) $id)->values()->all();

            $result = DB::transaction(function () use ($user, $exam, $studyMode, $selectedIds, $selection, $poolCount) {
                // Serialize simultaneous start requests for the same student.
                // This prevents two browser tabs from creating separate first
                // diagnostics with different question sets.
                DB::table('users')->where('id', $user->id)->lockForUpdate()->first();

                $existing = ExamAttempt::query()
                    ->where('user_id', $user->id)
                    ->where('exam_id', $exam->id)
                    ->where('source', 'diagnostic')
                    ->latest('id')
                    ->first();

                if ($existing) {
                    return [
                        'attempt' => $existing,
                        'resumed' => in_array($existing->status, ['started', 'in_progress'], true),
                    ];
                }

                $attempt = ExamAttempt::create([
                    'user_id' => $user->id,
                    'exam_id' => $exam->id,
                    'exam_mode_id' => $studyMode->id,
                    'mode' => 'study',
                    'source' => 'diagnostic',
                    'start_time' => now(),
                    'expires_at' => now()->addYear(),
                    'status' => 'started',
                    'attempt_status' => 'active',
                    'total_questions' => count($selectedIds),
                    'original_exam_question_count' => $poolCount,
                    'access_question_ids' => $selectedIds,
                    'question_order' => $selectedIds,
                    'diagnostic_course_coverage' => $selection['coverage'],
                    'time_taken' => 0,
                ]);

                app(AttemptQuestionSnapshotService::class)->captureForAttempt($attempt);

                return ['attempt' => $attempt, 'resumed' => false];
            });

            $attempt = $result['attempt'];
            if (! $result['resumed'] && ! in_array($attempt->status, ['started', 'in_progress'], true)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your initial diagnostic has already been completed.',
                    'error_code' => 'DIAGNOSTIC_ALREADY_COMPLETED',
                    'attempt_id' => $attempt->id,
                ], 409);
            }

            return response()->json([
                'success' => true,
                'resumed' => $result['resumed'],
                'attempt' => $this->attemptPayload($attempt),
            ], $result['resumed'] ? 200 : 201);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'success' => false,
                'message' => $exception instanceof \RuntimeException
                    ? $exception->getMessage()
                    : 'The diagnostic could not be started. Please try again.',
                'error_code' => 'DIAGNOSTIC_START_FAILED',
            ], 503);
        }
    }

    /**
     * Fetch only the questions selected for this student's attempt. Correct
     * answers and explanations are deliberately withheld until submission.
     * GET /student/diagnostic/attempts/{attempt}/questions
     */
    public function questions(Request $request, int $attemptId): JsonResponse
    {
        $attempt = ExamAttempt::query()->findOrFail($attemptId);
        if ((int) $attempt->user_id !== (int) $request->user()->id || $attempt->source !== 'diagnostic') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $snapshots = DB::table('exam_attempt_question_snapshots')
            ->where('attempt_id', $attempt->id)
            ->orderBy('question_order')
            ->get(['question_id', 'course_id', 'bloom_level', 'difficulty', 'points', 'content_snapshot']);

        $ids = $snapshots->pluck('question_id')->map(fn ($id) => (int) $id)->all();
        $questions = Question::query()
            ->with(['options', 'images', 'course:id,name'])
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        $answers = StudentAnswer::query()
            ->where('attempt_id', $attempt->id)
            ->get(['question_id', 'selected_option_id', 'selected_option', 'answer_text', 'version'])
            ->keyBy('question_id');

        $courseNamesByQuestion = collect($attempt->diagnostic_course_coverage['courses'] ?? [])
            ->filter(fn ($course) => ($course['status'] ?? null) === 'tested' && ! empty($course['question_id']))
            ->mapWithKeys(fn ($course) => [(int) $course['question_id'] => $course['course_name'] ?? null]);

        $items = $snapshots->map(function ($snapshot) use ($questions, $answers, $courseNamesByQuestion) {
            $question = $questions->get((int) $snapshot->question_id);
            if (! $question) {
                return null;
            }
            $answer = $answers->get((int) $snapshot->question_id);

            // Serve immutable content captured at attempt start. Correct
            // answers and explanations are deliberately omitted pre-submit.
            $content = [];
            try {
                $content = json_decode(Crypt::decryptString((string) $snapshot->content_snapshot), true) ?: [];
            } catch (Throwable $exception) {
                $content = [];
            }

            $snapshotOptions = collect($content['options'] ?? []);
            $options = $snapshotOptions->isNotEmpty()
                ? $snapshotOptions->map(fn ($option) => [
                    'id' => (int) ($option['id'] ?? 0),
                    'label' => $option['label'] ?? null,
                    'text' => $option['text'] ?? '',
                    'option_text' => $option['text'] ?? '',
                ])->values()
                : $question->options->map(fn ($option) => [
                    'id' => (int) $option->id,
                    'text' => $option->option_text,
                    'option_text' => $option->option_text,
                ])->values();

            $courseId = (int) ($snapshot->course_id ?? data_get($content, 'curriculum.course_id') ?? $question->course_id);

            return [
                'id' => (int) $question->id,
                'question_id' => (int) $question->id,
                'question_text' => $content['question_text'] ?? $question->question_text,
                'question_type' => $content['question_type'] ?? $question->question_type,
                'points' => (int) $snapshot->points,
                'course_id' => (int) ($snapshot->course_id ?? $question->course_id),
                'course_name' => $courseNamesByQuestion->get((int) $snapshot->question_id) ?: $question->course?->name,
                'difficulty' => $snapshot->difficulty,
                'bloom_level' => $snapshot->bloom_level,
                'question_image' => $content['question_image'] ?? $question->question_image,
                'images' => $question->images->map(fn ($image) => ['url' => $image->image_url])->values(),
                'options' => $options,
                'student_answer' => $answer ? [
                    'selected_option_id' => $answer->selected_option_id,
                    'selected_option' => $answer->selected_option,
                    'answer_text' => $answer->answer_text,
                    'version' => (int) ($answer->version ?? 1),
                ] : null,
            ];
        })->filter()->values();

        return response()->json([
            'success' => true,
            'attempt' => $this->attemptPayload($attempt),
            'questions' => $items,
            'coverage' => $attempt->diagnostic_course_coverage,
        ]);
    }

    private function attemptPayload(ExamAttempt $attempt): array
    {
        return [
            'id' => $attempt->id,
            'exam_id' => $attempt->exam_id,
            'source' => 'diagnostic',
            'status' => $attempt->status,
            'total_questions' => (int) $attempt->total_questions,
            'start_time' => $attempt->start_time,
            'completed_at' => $attempt->completed_at,
            'coverage' => $attempt->diagnostic_course_coverage,
        ];
    }
}
