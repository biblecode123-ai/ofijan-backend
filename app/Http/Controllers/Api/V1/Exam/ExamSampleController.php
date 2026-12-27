<?php

namespace App\Http\Controllers\Api\V1\Exam;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

/**
 * Public sample questions for free exams: the first few questions of an
 * exam, with their answer and explanation, so exam pages carry real content
 * for students and search engines.
 *
 * Only exams that anyone may already take for free qualify: active, public
 * audience, not premium, no access password, not a real (proctored) exam.
 * Every other exam answers 404, and no exam ever returns more than
 * SAMPLE_SIZE questions here. The question bank and the practice/answer
 * endpoints keep their own protections unchanged.
 */
class ExamSampleController extends Controller
{
    public const SAMPLE_SIZE = 5;

    private const CACHE_SECONDS = 3600;

    public function show(int $id): JsonResponse
    {
        // Re-check access eligibility on every request. Caching the complete
        // response without this check could keep exposing answers for an hour
        // after an exam is made premium, inactive, password-protected or private.
        $exam = Exam::with('category')->find($id);
        if (! $exam || ! self::isFree($exam) || self::isWithheld($exam)) {
            return response()->json(['message' => 'No public sample for this exam.'], 404);
        }

        // Version the cached sample by the exam's update timestamp so access
        // setting changes never reuse a response created under older settings.
        $version = $exam->updated_at?->format('YmdHis.u') ?? 'unknown';
        $payload = Cache::remember(
            "exam-sample:{$id}:{$version}",
            self::CACHE_SECONDS,
            fn () => self::buildSample($exam, self::SAMPLE_SIZE)
        );

        if ($payload === null) {
            return response()->json(['message' => 'No public sample for this exam.'], 404);
        }

        // Let the frontend's short revalidation window control page caching;
        // do not let browsers or intermediary proxies retain answers for an hour.
        return response()->json(['data' => $payload])
            ->header('Cache-Control', 'public, max-age=0, must-revalidate');
    }

    /**
     * The first $size usable questions of an exam with their answers, or null
     * when the exam has none. Callers decide which exams may be sampled.
     */
    public static function buildSample(Exam $exam, int $size): ?array
    {
        $total = $exam->questions()->count();
        $sample = [];

        // Scan in bounded batches until enough usable questions are found. A
        // fixed limit can incorrectly hide a valid sample when early records
        // contain malformed or incomplete options.
        $exam->questions()
            ->with(['questionOptions' => fn ($q) => $q->orderBy('option_label')->orderBy('id')])
            ->orderBy('questions.id')
            ->chunk(50, function ($questions) use (&$sample, $size) {
                foreach ($questions as $question) {
                    $text = trim(strip_tags((string) $question->question_text));
                    $options = $question->questionOptions
                        ->filter(fn ($o) => trim((string) $o->option_text) !== '')
                        ->values();
                    $correct = $options->where('is_correct', true);
                    // Single-answer questions with text only: the sample must stand on its own.
                    if ($text === '' || $options->count() < 2 || $correct->count() !== 1) {
                        continue;
                    }

                    $sample[] = [
                        'number' => count($sample) + 1,
                        'question' => $text,
                        'options' => $options->map(fn ($o) => [
                            'label' => (string) ($o->option_label ?: ''),
                            'text' => trim(strip_tags((string) $o->option_text)),
                            'is_correct' => (bool) $o->is_correct,
                        ])->all(),
                        'explanation' => trim(strip_tags((string) ($question->explanation ?? ''))) ?: null,
                    ];

                    if (count($sample) >= $size) {
                        return false;
                    }
                }

                return true;
            });

        if ($sample === []) {
            return null;
        }

        return [
            'exam_id' => $exam->id,
            'total_questions' => $total,
            'sample_size' => count($sample),
            'questions' => $sample,
        ];
    }

    /** Known to have wrong content: never shown publicly (config/exam_samples.php). */
    public static function isWithheld(Exam $exam): bool
    {
        return in_array((int) $exam->id, (array) config('exam_samples.withheld_exam_ids', []), true);
    }

    /** Free to everyone: the same exams a guest could open and take. */
    public static function isFree(Exam $exam): bool
    {
        return (bool) $exam->is_active
            && ! $exam->is_premium
            && in_array($exam->audience ?? 'public', ['public', null, ''], true)
            && trim((string) ($exam->password ?? '')) === ''
            && ! ($exam->category?->is_real_exam ?? false)
            && $exam->deleted_at === null;
    }
}
