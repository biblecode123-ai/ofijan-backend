<?php

namespace App\Console\Commands;

use App\Models\Question;
use App\Services\AI\OpenAIService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Throwable;

class ReviewExitExamQuestions extends Command
{
    protected $signature = 'questions:review-exit-exams
        {--limit=50 : Maximum number of questions to review}
        {--after-id=0 : Continue after this question ID}
        {--all : Review every question linked to an Exit Exam}
        {--apply : Save only high-confidence validated corrections}';

    protected $description = 'Review Exit Exam questions, add missing explanations, and flag or correct unclear question wording.';

    public function __construct(private readonly OpenAIService $ai)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        if (! $this->ai->isConfigured()) {
            $this->error('AI is not configured. No questions were changed.');
            return self::FAILURE;
        }

        $limit = max(1, min((int) $this->option('limit'), 500));
        $afterId = max(0, (int) $this->option('after-id'));
        $apply = (bool) $this->option('apply');
        $reviewAll = (bool) $this->option('all');

        $questions = Question::query()
            ->with(['options', 'exams.category'])
            ->where('id', '>', $afterId)
            ->whereHas('exams', fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', 'exit-exam')))
            ->orderBy('id')
            ->limit($limit)
            ->get();

        if ($questions->isEmpty()) {
            $this->info('No Exit Exam questions found after ID ' . $afterId . '.');
            return self::SUCCESS;
        }

        $reportPath = storage_path('logs/exit_exam_question_quality_' . now()->format('Ymd_His') . '.jsonl');
        $reviewed = $saved = $needsHuman = $failed = $skipped = 0;

        foreach ($questions as $question) {
            if (! $reviewAll && ! $this->needsReview($question)) {
                $skipped++;
                continue;
            }

            $reviewed++;
            $options = $question->options->map(fn ($option) => [
                'label' => (string) $option->option_label,
                'text' => (string) $option->option_text,
                'is_correct' => (bool) $option->is_correct,
            ])->values()->all();

            $hasAttempts = $question->studentAnswers()->exists();

            try {
                $review = $this->ai->generateStructuredResponse(
                    $this->systemPrompt(),
                    json_encode([
                        'question_id' => $question->id,
                        'question_type' => $question->question_type,
                        'question_text' => (string) $question->question_text,
                        'stored_answer' => (string) $question->answer,
                        'options' => $options,
                        'current_explanation' => (string) $question->explanation,
                    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)
                );

                $result = $this->validateReview($review, $question, $options);
                $record = [
                    'question_id' => $question->id,
                    'exam_ids' => $question->exams->pluck('id')->all(),
                    'status' => $result['status'],
                    'confidence' => $result['confidence'],
                    'has_student_answers' => $hasAttempts,
                    'original_question' => (string) $question->question_text,
                    'proposed_question' => $result['question'],
                    'original_explanation' => (string) $question->explanation,
                    'proposed_explanation' => $result['explanation'],
                    'correct_option_label' => $result['label'],
                    'issue' => $result['issue'],
                    'applied' => false,
                ];

                if ($result['status'] !== 'approved' || $result['confidence'] < 0.90) {
                    $needsHuman++;
                    $record['status'] = 'needs_human_review';
                } elseif ($apply) {
                    $updates = [];

                    // Explanations do not change marking or historical student answers.
                    if (trim((string) $question->explanation) === '') {
                        $updates['explanation'] = $result['explanation'];
                    }

                    // Never change question wording or answer keys after a student has
                    // attempted the question; preserve the historical assessment record.
                    if (! $hasAttempts) {
                        if ($result['question'] !== '' && $result['question'] !== (string) $question->question_text) {
                            $updates['question_text'] = $result['question'];
                        }

                        if ($result['label'] !== null) {
                            $matched = $question->options->first(fn ($option) =>
                                Str::lower((string) $option->option_label) === Str::lower($result['label'])
                            );
                            if ($matched) {
                                $updates['answer'] = (string) $matched->option_text;
                            }
                        }
                    }

                    if ($updates !== []) {
                        DB::transaction(function () use ($question, $updates, $result, $hasAttempts) {
                            if (! $hasAttempts && $result['label'] !== null) {
                                $matched = $question->options->first(fn ($option) =>
                                    Str::lower((string) $option->option_label) === Str::lower($result['label'])
                                );
                                if ($matched) {
                                    foreach ($question->options as $option) {
                                        $shouldBeCorrect = $option->id === $matched->id;
                                        if ((bool) $option->is_correct !== $shouldBeCorrect) {
                                            $option->is_correct = $shouldBeCorrect;
                                            $option->save();
                                        }
                                    }
                                }
                            }
                            $question->fill($updates)->save();
                        });
                        $saved++;
                        $record['applied'] = true;
                        $record['updated_fields'] = array_keys($updates);
                    }
                }

                File::append($reportPath, json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL);
                $this->line('Q#' . $question->id . ': ' . $record['status'] . ($record['applied'] ? ' — saved' : ''));
            } catch (Throwable $e) {
                $failed++;
                File::append($reportPath, json_encode([
                    'question_id' => $question->id,
                    'status' => 'error',
                    'error' => $e->getMessage(),
                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL);
                $this->warn('Q#' . $question->id . ': ' . $e->getMessage());
            }
        }

        $this->info("Reviewed: {$reviewed}; saved: {$saved}; human review: {$needsHuman}; skipped: {$skipped}; failed: {$failed}");
        $this->info('Report: ' . $reportPath);
        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function needsReview(Question $question): bool
    {
        $text = trim((string) $question->question_text);
        $explanation = trim((string) $question->explanation);

        return $text === ''
            || mb_strlen($text) < 12
            || $explanation === ''
            || mb_strlen($explanation) < 25
            || (bool) preg_match('/([a-z])\1{4,}/i', $text)
            || (bool) preg_match('/\b[a-z]{2,}(?:hj|jh|gh|nv|kj|qz|xv)[a-z]{1,}\b/i', $text);
    }

    private function systemPrompt(): string
    {
        return <<<'PROMPT'
You are a careful university-level Exit Exam editor and subject-matter reviewer.
Review exactly one question using its text, options, stored answer, and established subject knowledge.

Return JSON only, with exactly these keys:
{
  "status": "approved" or "needs_review",
  "confidence": 0.0,
  "corrected_question": "complete corrected question text",
  "explanation": "detailed educational explanation",
  "correct_option_label": "option label such as a/b/c/d, or null",
  "issue": "short description of the problem, or empty string"
}

Rules:
- Correct OCR damage, spelling, grammar, missing words, and unclear wording only if the intended question can be recovered confidently.
- The corrected question must be complete, unambiguous, and preserve the original learning objective. Never invent missing facts or assumptions.
- Verify the stored answer and option flags; do not assume they are correct.
- For MCQs, select exactly one defensible correct option. If options are incomplete, duplicated, contradictory, or no option is clearly correct, use needs_review and null label.
- Explain why the answer is correct. For calculations, show formulas and steps; for concepts, explain the governing principle and reasoning.
- The explanation must teach rather than merely repeat the answer. Aim for 2-5 useful sentences or more when a calculation needs it.
- If meaning or answer cannot be established confidently, use needs_review. Never guess.
- Use approved only when the corrected question is meaningful, the answer is defensible, and the explanation is sound.
- Confidence is numeric from 0 to 1. Be conservative.
PROMPT;
    }

    private function validateReview(array $review, Question $question, array $options): array
    {
        $status = ($review['status'] ?? null) === 'approved' ? 'approved' : 'needs_review';
        $confidence = is_numeric($review['confidence'] ?? null)
            ? max(0, min(1, (float) $review['confidence']))
            : 0.0;
        $text = trim((string) ($review['corrected_question'] ?? ''));
        $explanation = trim((string) ($review['explanation'] ?? ''));
        $label = isset($review['correct_option_label']) ? trim((string) $review['correct_option_label']) : null;

        if ($text === '' || $explanation === '' || mb_strlen($explanation) < 30) {
            $status = 'needs_review';
        }

        if ($label !== null) {
            $matches = collect($options)->filter(fn ($option) =>
                Str::lower((string) $option['label']) === Str::lower($label)
            );
            if ($matches->count() !== 1) {
                $status = 'needs_review';
                $label = null;
            }
        }

        if (in_array($question->question_type, ['multiple_choice', 'mcq'], true) && $label === null) {
            $status = 'needs_review';
        }

        return [
            'status' => $status,
            'confidence' => $confidence,
            'question' => $text,
            'explanation' => $explanation,
            'label' => $label,
            'issue' => trim((string) ($review['issue'] ?? '')),
        ];
    }
}
