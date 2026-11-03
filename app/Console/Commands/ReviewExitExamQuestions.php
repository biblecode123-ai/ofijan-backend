<?php

namespace App\\Console\\Commands;

use App\\Models\\Question;
use App\\Services\\AI\\OpenAIService;
use Illuminate\\Console\\Command;
use Illuminate\\Support\\Facades\\File;
use Illuminate\\Support\\Str;
use Throwable;

class ReviewExitExamQuestions extends Command
{
    protected $signature = 'questions:review-exit-exams
        {--limit=50 : Maximum number of questions to send for review}
        {--after-id=0 : Continue after this question ID}
        {--all : Review all questions in Exit Exam category, not only likely problem questions}
        {--apply : Save only high-confidence, validated corrections; without this option the command is report-only}';

    protected $description = 'Review Exit Exam questions, improve missing explanations, and identify or correct malformed question text safely.';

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

        $this->info('Scope: exams in exam category slug exit-exam.');
        $this->info('Mode: ' . ($apply ? 'APPLY approved corrections' : 'DRY RUN (no database changes)'));

        $questions = Question::query()
            ->with(['options', 'exams.category'])
            ->where('id', '>', $afterId)
            ->whereHas('exams', function ($examQuery) {
                $examQuery->whereHas('category', function ($categoryQuery) {
                    $categoryQuery->where('slug', 'exit-exam');
                });
            })
            ->orderBy('id')
            ->limit($limit)
            ->get();

        if ($questions->isEmpty()) {
            $this->info('No Exit Exam questions found after ID ' . $afterId . '.');
            return self::SUCCESS;
        }

        $reportPath = storage_path('logs/exit_exam_question_quality_' . now()->format('Ymd_His') . '.jsonl');
        $processed = 0;
        $saved = 0;
        $reviewRequired = 0;
        $failed = 0;
        $skipped = 0;

        foreach ($questions as $question) {
            if (! $reviewAll && ! $this->needsReview($question)) {
                $skipped++;
                continue;
            }

            $processed++;
            $options = $question->options->map(fn ($option) => [
                'label' => (string) $option->option_label,
                'text' => (string) $option->option_text,
                'is_correct' => (bool) $option->is_correct,
            ])->values()->all();

            $hasAttempts = $question->studentAnswers()->exists();
            $payload = [
                'question_id' => $question->id,
                'question_type' => $question->question_type,
                'question_text' => (string) $question->question_text,
                'stored_answer' => (string) $question->answer,
                'options' => $options,
                'current_explanation' => (string) $question->explanation,
                'has_student_answers' => $hasAttempts,
            ];

            try {
                $review = $this->ai->generateStructuredResponse(
                    $this->systemPrompt(),
                    json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)
                );

                $normalized = $this->validateReview($review, $question, $options);
                $record = [
                    'question_id' => $question->id,
                    'exam_ids' => $question->exams->pluck('id')->all(),
                    'status' => $normalized['status'],
                    'confidence' => $normalized['confidence'],
                    'has_student_answers' => $hasAttempts,
                    'original_question' => (string) $question->question_text,
                    'proposed_question' => $normalized['corrected_question'],
                    'original_explanation' => (string) $question->explanation,
                    'proposed_explanation' => $normalized['explanation'],
                    'issue' => $normalized['issue'],
                    'correct_option_label' => $normalized['correct_option_label'],
                    'applied' => false,
                    'reviewed_at' => now()->toISOString(),
                ];

                if ($normalized['status'] !== 'approved' || $normalized['confidence'] < 0.90) {
                    $reviewRequired++;
                    $record['status'] = 'needs_human_review';
                } elseif ($apply) {
                    $updates = [];

                    if (trim($record['original_explanation']) === '' && $normalized['explanation'] !== '') {
                        $updates['explanation'] = $normalized['explanation'];
                    }

                    // Never rewrite question wording or answer keys after students have
                    // answered it: historical attempts may depend on the old wording.
                    if (! $hasAttempts) {
                        if ($normalized['corrected_question'] !== '' &&
                            $normalized['corrected_question'] !== $record['original_question']) {
                            $updates['question_text'] = $normalized['corrected_question'];
                        }

                        if ($normalized['correct_option_label'] !== null) {
                            foreach ($question->options as $option) {
                                $isCorrect = Str::lower((string) $option->option_label) === Str::lower($normalized['correct_option_label']);
                                if ((bool) $option->is_correct !== $isCorrect) {
                                    $option->is_correct = $isCorrect;
                                    $option->save();
                                }
                                if ($isCorrect) {
                                    $updates['answer'] = (string) $option->option_text;
                                }
                            }
                        }
                    }

                    if ($updates !== []) {
                        $question->fill($updates)->save();
                        $saved++;
                        $record['applied'] = true;
                        $record['updated_fields'] = array_keys($updates);
                    }
                }

                File::append($reportPath, json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL);
                $this->line(sprintf(
                    'Q#%d: %s (confidence %.2f)%s',
                    $question->id,
                    $record['status'],
                    $normalized['confidence'],
                    $record['applied'] ? ' — saved' : ''
                ));
            } catch (Throwable $e) {
                $failed++;
                File::append($reportPath, json_encode([
                    'question_id' => $question->id,
                    'status' => 'error',
                    'error' => $e->getMessage(),
                    'reviewed_at' => now()->toISOString(),
                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL);
                $this->warn('Q#' . $question->id . ': ' . $e->getMessage());
            }
        }

        $this->newLine();
        $this->info("Reviewed: {$processed}; saved: {$saved}; needs human review: {$reviewRequired}; skipped: {$skipped}; failed: {$failed}");
        $this->info('Report: ' . $reportPath);

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function needsReview(Question $question): bool
    {
        $text = trim((string) $question->question_text);
        $explanation = trim((string) $question->explanation);

        if ($explanation === '' || mb_strlen($explanation) < 25) {
            return true;
        }

        if ($text === '' || mb_strlen($text) < 12) {
            return true;
        }

        // Detect obvious OCR/keyboard garbage without assuming that technical
        // abbreviations, code, or non-English text are invalid.
        if (preg_match('/([a-z])\\1{4,}/i', $text)) {
            return true;
        }

        if (preg_match('/\\b[a-z]{2,}(?:hj|jh|gh|nv|kj|qz|xv)[a-z]{1,}\\b/i', $text)) {
            return true;
        }

        return false;
    }

    private function systemPrompt(): string
    {
        return <<<'PROMPT'
You are a careful university-level Exit Exam editor and subject-matter reviewer.
Review exactly one question using only the supplied question, options, stored answer, and established subject knowledge.

Return one JSON object with exactly these keys:
{
  "status": "approved" or "needs_review",
  "confidence": 0.0,
  "corrected_question": "complete corrected question text, or the original text if it is already meaningful",
  "explanation": "detailed educational explanation of the correct answer",
  "correct_option_label": "option label such as a/b/c/d, or null when not applicable or uncertain",
  "issue": "short explanation of what was wrong, or empty string"
}

Rules:
- Correct spelling, OCR damage, grammar, missing words, and unclear wording only when the intended question can be recovered confidently.
- A corrected question must be complete, unambiguous, academically meaningful, and preserve the original learning objective. Do not invent missing facts, data, context, or assumptions.
- For multiple-choice questions, inspect every option. Select exactly one correct option only when the question and options support a defensible answer. If the options are incomplete, duplicated, contradictory, or no answer is clearly correct, use needs_review and correct_option_label=null.
- Treat the stored answer and is_correct flags as claims to verify, not as unquestionable truth.
- For numerical questions, show the reasoning and calculations in the explanation. For conceptual questions, explain the underlying principle and why the answer follows.
- Explanations should teach the concept, not merely repeat the answer. Aim for 2-5 clear sentences, adding steps or formulas when useful.
- If the intended meaning or correct answer cannot be established confidently, use needs_review. Never guess.
- Set status=approved only when the question is meaningful after correction (or already meaningful), the answer is defensible, and the explanation is factually sound.
- Confidence must be a number from 0 to 1. Be conservative.
- Return JSON only. No markdown fences or commentary.
PROMPT;
    }

    private function validateReview(array $review, Question $question, array $options): array
    {
        $status = ($review['status'] ?? null) === 'approved' ? 'approved' : 'needs_review';
        $confidence = is_numeric($review['confidence'] ?? null)
            ? max(0, min(1, (float) $review['confidence']))
            : 0.0;
        $correctedQuestion = trim((string) ($review['corrected_question'] ?? ''));
        $explanation = trim((string) ($review['explanation'] ?? ''));
        $label = isset($review['correct_option_label']) ? trim((string) $review['correct_option_label']) : null;

        if ($correctedQuestion === '' || $explanation === '' || mb_strlen($explanation) < 30) {
            $status = 'needs_review';
        }

        if ($label !== null) {
            $matchingLabels = collect($options)->filter(fn ($option) =>
                Str::lower((string) $option['label']) === Str::lower($label)
            );
            if ($matchingLabels->count() !== 1) {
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
            'corrected_question' => $correctedQuestion,
            'explanation' => $explanation,
            'correct_option_label' => $label,
            'issue' => trim((string) ($review['issue'] ?? '')),
        ];
    }
}
