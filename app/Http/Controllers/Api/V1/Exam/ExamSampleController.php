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
        if (! $exam || ! self::isFree($exam)) {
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
        $generalInstructions = app(\App\Services\InstructionService::class)
            ->getExamInstructions($exam)
            ->pluck('content')
            ->map(fn ($content) => \App\Services\Exam\ExamContentSanitizer::clean($content))
            ->filter()
            ->implode("\n");

        // Scan in bounded batches until enough usable questions are found. A
        // fixed limit can incorrectly hide a valid sample when early records
        // contain malformed or incomplete options.
        $exam->questions()
            ->with([
                'questionOptions' => fn ($q) => $q->orderBy('option_label')->orderBy('id'),
                'images',
                'passage.instructions',
                'matchingPairs',
                'instructions',
                'group.instructions',
                'group.passage',
            ])
            ->orderBy('questions.id')
            ->chunk(50, function ($questions) use (&$sample, $size, $exam) {
                foreach ($questions as $question) {
                    $text = \App\Services\Exam\ExamContentSanitizer::clean((string) $question->question_text);
                    $options = $question->questionOptions
                        ->filter(fn ($o) => trim((string) $o->option_text) !== '')
                        ->values();
                    $correct = $options->where('is_correct', true);
                    // Single-answer questions with text only: the sample must stand on its own.
                    if (trim(strip_tags($text)) === '' || $options->count() < 2 || $correct->count() !== 1) {
                        continue;
                    }

                    $questionInstructions = app(\App\Services\InstructionService::class)
                        ->getMergedInstructions($question, $exam)
                        ->reject(fn ($instruction) => in_array($instruction['type'] ?? null, ['global', 'exam', 'passage', 'group'], true))
                        ->map(fn ($instruction) => [
                            'id' => $instruction['id'] ?? null,
                            'content' => \App\Services\Exam\ExamContentSanitizer::clean($instruction['content'] ?? ''),
                            'type' => $instruction['type'] ?? 'question',
                            'order_index' => $instruction['order_index'] ?? 0,
                        ])
                        ->filter(fn ($instruction) => trim(strip_tags($instruction['content'])) !== '')
                        ->values()
                        ->all();

                    $passage = $question->passage ? [
                        'id' => $question->passage->id,
                        'title' => $question->passage->title,
                        'content' => \App\Services\Exam\ExamContentSanitizer::clean($question->passage->content),
                        'instructions' => $question->passage->instructions
                            ->where('is_active', true)
                            ->sortBy('order_index')
                            ->map(fn ($instruction) => \App\Services\Exam\ExamContentSanitizer::clean($instruction->content))
                            ->filter()
                            ->values()
                            ->all(),
                    ] : null;

                    $group = $question->group ? [
                        'id' => $question->group->id,
                        'title' => $question->group->title,
                        'description' => \App\Services\Exam\ExamContentSanitizer::clean($question->group->description),
                        'passage_content' => \App\Services\Exam\ExamContentSanitizer::clean($question->group->passage?->content),
                        'instructions' => $question->group->instructions
                            ->where('is_active', true)
                            ->sortBy('order_index')
                            ->map(fn ($instruction) => \App\Services\Exam\ExamContentSanitizer::clean($instruction->content))
                            ->filter()
                            ->values()
                            ->all(),
                    ] : null;

                    $sample[] = [
                        'number' => count($sample) + 1,
                        'question' => $text,
                        'question_image' => $question->question_image,
                        'images' => $question->images->map(fn ($image) => [
                            'id' => $image->id,
                            'url' => preg_match('/^https?:\\/\\//i', (string) $image->image_url)
                                ? $image->image_url
                                : asset('storage/'.ltrim((string) $image->image_url, '/')),
                            'alt_text' => $image->alt_text ?? null,
                            'sort_order' => $image->sort_order ?? 0,
                        ])->values()->all(),
                        'visualization_type' => $question->visualization_type,
                        'visualization_data' => $question->visualization_data,
                        'instructions' => $questionInstructions,
                        'passage' => $passage,
                        'group' => $group,
                        'options' => $options->map(fn ($o) => [
                            'label' => (string) ($o->option_label ?: ''),
                            'text' => \App\Services\Exam\ExamContentSanitizer::clean((string) $o->option_text),
                            'image_url' => $o->image_url ?? null,
                            'is_correct' => (bool) $o->is_correct,
                        ])->all(),
                        'explanation' => \App\Services\Exam\ExamContentSanitizer::clean((string) ($question->explanation ?? '')) ?: null,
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
            'general_instructions' => $generalInstructions !== '' ? $generalInstructions : null,
            'questions' => $sample,
        ];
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
