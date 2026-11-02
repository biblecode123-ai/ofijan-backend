<?php

namespace App\Services\DocxImport;

/**
 * Turns the deterministic extraction result into editable question drafts.
 *
 * The drafter only reshapes and re-checks data the extractor produced — it
 * never invents a question, an answer or a relationship. Every uncertainty the
 * extractor reported is carried into `problems` so the review UI can surface it
 * before anything is written to the examination.
 */
class DocxDraftFactory
{
    /** Question types the examination database accepts. */
    public const TYPES = ['multiple_choice', 'true_false', 'matching', 'blank', 'essay'];

    public const DIFFICULTIES = ['easy', 'medium', 'hard'];

    /**
     * @param  array<string, mixed>  $extraction  DocxExtractionService::extract() result
     * @param  string|null  $storagePrefix  prefix stripped from extracted media paths
     * @return array<int, array<string, mixed>>
     */
    public function build(array $extraction, ?string $storagePrefix = null): array
    {
        $passages = $extraction['passages'] ?? [];
        $drafts = [];

        foreach ($extraction['questions'] ?? [] as $question) {
            $payload = $this->payload($question, $passages, $storagePrefix);
            $payload['problems'] = $this->problems($payload, $question);

            $drafts[] = $payload;
        }

        return $this->markPassageImageOwner($drafts, $passages, $storagePrefix);
    }

    /**
     * @param  array<string, mixed>  $question
     * @param  array<string, array<string, mixed>>  $passages
     * @return array<string, mixed>
     */
    private function payload(array $question, array $passages, ?string $storagePrefix): array
    {
        $type = (string) ($question['question_type'] ?? 'essay');
        $points = $question['points'] ?? null;

        $payload = [
            'position' => (int) ($question['position'] ?? 0),
            'source_number' => $question['source_number'] ?? null,
            'reference' => $question['reference'] ?? null,
            'question_type' => in_array($type, self::TYPES, true) ? $type : 'essay',
            'question_text' => trim((string) ($question['question_text'] ?? '')),
            'options' => $this->options($question['options'] ?? []),
            'answer' => $question['answer'] ?? null,
            'blank_answers' => array_values($question['blank_answers'] ?? []),
            'explanation' => $this->nullableText($question['explanation'] ?? null),
            'expected_answer' => $this->nullableText($question['expected_answer'] ?? null),
            'points' => $this->points($points),
            'points_stated' => $points !== null,
            'difficulty' => $this->difficulty($question['difficulty'] ?? null),
            'section' => $this->section($question['section'] ?? null),
            'passage_key' => $question['passage_key'] ?? null,
            'passage' => null,
            'matching' => $this->matching($question['matching_data'] ?? null),
            'images' => $this->images($question['images'] ?? [], $storagePrefix),
            'tables' => $question['tables'] ?? [],
            'source_status' => $question['status'] ?? null,
        ];

        $key = $payload['passage_key'];
        if ($key !== null && isset($passages[$key])) {
            $passage = $passages[$key];
            $payload['passage'] = [
                'key' => $key,
                'title' => $this->nullableText($passage['title'] ?? null),
                'instruction' => $this->nullableText($passage['instruction'] ?? null),
                'content' => trim((string) ($passage['content'] ?? '')),
                'images' => $this->images($passage['images'] ?? [], $storagePrefix),
                'confirmed' => (bool) ($passage['confirmed'] ?? false),
            ];
        }

        return $payload;
    }

    /**
     * Validation problems on the draft itself. Extraction issues come first and
     * stay verbatim; the checks below only add what the database will reject.
     *
     * @param  array<string, mixed>  $payload
     * @param  array<string, mixed>  $question
     * @return array<int, array{code: string, message: string}>
     */
    private function problems(array $payload, array $question): array
    {
        $problems = [];

        foreach ($question['issues'] ?? [] as $issue) {
            if (! is_array($issue) || ! isset($issue['code'])) {
                continue;
            }
            $problems[] = [
                'code' => (string) $issue['code'],
                'message' => (string) ($issue['message'] ?? ''),
            ];
        }

        if ($payload['question_text'] === '' && $payload['question_type'] !== 'matching') {
            $problems[] = $this->problem('invalid_structure', 'The question text is empty.');
        }

        if ($payload['question_type'] === 'matching') {
            if (count($payload['matching']['column_a']) < 2) {
                $problems[] = $this->problem('invalid_structure', 'A matching question needs at least two items in Column A.');
            }
            if (count($payload['matching']['column_b']) < 2) {
                $problems[] = $this->problem('invalid_structure', 'A matching question needs at least two options in Column B.');
            }
            if ($payload['matching']['pairs'] === []) {
                $problems[] = $this->problem('missing_answer', 'No correct matches were found for this matching question.');
            }
        }

        if ($payload['question_type'] === 'true_false'
            && ! in_array($payload['answer'], ['True', 'False'], true)) {
            $problems[] = $this->problem('missing_answer', 'The True/False answer is missing.');
        }

        if ($payload['question_type'] === 'blank'
            && trim((string) ($payload['answer'] ?? '')) === '') {
            $problems[] = $this->problem('missing_answer', 'The expected fill-in-the-blank answer is missing.');
        }

        if (in_array($payload['question_type'], ['multiple_choice', 'true_false'], true)) {
            if (count($payload['options']) < 2) {
                $problems[] = $this->problem('invalid_structure', 'At least two answer options are required.');
            }
            $correct = count(array_filter($payload['options'], fn ($option) => (bool) $option['is_correct']));
            if ($correct !== 1 && $payload['question_type'] === 'multiple_choice') {
                $problems[] = $this->problem(
                    'missing_answer',
                    $correct === 0
                        ? 'No correct answer option was identified.'
                        : 'More than one option is marked correct; single-answer questions need exactly one.',
                );
            }
        }

        if (! $payload['points_stated']) {
            $problems[] = $this->problem('needs_review', 'No points were stated; one mark was assumed.');
        }

        foreach ($payload['images'] as $image) {
            if (! $image['exists']) {
                $problems[] = $this->problem('missing_media', 'An attached image could not be read from the document package.');
                break;
            }
        }

        if (in_array($payload['question_type'], ['multiple_choice', 'true_false'], true)
            && $payload['tables'] !== []) {
            $problems[] = $this->problem('needs_review', 'This question contained a table; confirm the options are complete.');
        }

        return $this->uniqueProblems($problems);
    }

    /**
     * Passage images have no storage of their own in the examination schema, so
     * they ride on the first question that reads the passage.
     *
     * @param  array<int, array<string, mixed>>  $drafts
     * @param  array<string, array<string, mixed>>  $passages
     * @param  string|null  $storagePrefix
     * @return array<int, array<string, mixed>>
     */
    private function markPassageImageOwner(array $drafts, array $passages, ?string $storagePrefix): array
    {
        $claimed = [];

        foreach ($drafts as $index => $draft) {
            $key = $draft['passage_key'];
            if ($key === null || isset($claimed[$key])) {
                continue;
            }

            $images = $draft['passage']['images'] ?? [];
            if ($images === []) {
                continue;
            }

            $claimed[$key] = true;
            $drafts[$index]['passage']['images_attached_to_question'] = true;
            $drafts[$index]['images'] = array_merge($draft['images'], $images);
        }

        return $drafts;
    }

    /**
     * @param  array<int, array<string, mixed>>  $options
     * @return array<int, array{label: string, text: string, is_correct: bool}>
     */
    private function options(array $options): array
    {
        $normalised = [];
        foreach ($options as $option) {
            $text = trim((string) ($option['text'] ?? ''));
            if ($text === '') {
                continue;
            }
            $normalised[] = [
                'label' => (string) ($option['label'] ?? chr(ord('A') + count($normalised))),
                'text' => $text,
                'is_correct' => (bool) ($option['is_correct'] ?? false),
            ];
        }

        return $normalised;
    }

    /**
     * @return array{column_a: array<int, string>, column_b: array<int, string>, pairs: array<int, array{left: int, right: string}>}
     */
    private function matching(mixed $matching): array
    {
        if (! is_array($matching)) {
            return ['column_a' => [], 'column_b' => [], 'pairs' => []];
        }

        $columnA = array_values(array_map('strval', $matching['column_a'] ?? []));
        $columnB = array_values(array_map('strval', $matching['column_b'] ?? []));

        $pairs = [];
        foreach ($matching['pairs'] ?? [] as $pair) {
            if (! is_array($pair) || ! isset($pair['left'], $pair['right'])) {
                continue;
            }
            $pairs[] = ['left' => (int) $pair['left'], 'right' => (string) $pair['right']];
        }

        return ['column_a' => $columnA, 'column_b' => $columnB, 'pairs' => $pairs];
    }

    /**
     * @param  array<int, array<string, mixed>>  $images
     * @return array<int, array<string, mixed>>
     */
    private function images(array $images, ?string $storagePrefix): array
    {
        $normalised = [];

        foreach ($images as $image) {
            $path = $image['path'] ?? null;
            if (is_string($path) && $storagePrefix && str_starts_with($path, $storagePrefix)) {
                $path = ltrim(substr($path, strlen($storagePrefix)), '/\\');
            }

            $normalised[] = [
                'source' => $path,
                'filename' => $image['filename'] ?? ($path ? basename($path) : null),
                'caption' => $this->nullableText($image['caption'] ?? null),
                'alt' => $this->nullableText($image['alt'] ?? null),
                'sha256' => $image['sha256'] ?? null,
                'content_type' => $image['content_type'] ?? null,
                'exists' => (bool) ($image['exists'] ?? false) && is_string($path) && $path !== '',
            ];
        }

        return $normalised;
    }

    private function section(mixed $title): ?array
    {
        $title = $this->nullableText(is_string($title) ? $title : null);

        return $title === null ? null : ['title' => $title];
    }

    private function points(mixed $points): int
    {
        $value = is_numeric($points) ? (float) $points : 1.0;

        return max(1, (int) round($value));
    }

    private function difficulty(mixed $difficulty): ?string
    {
        $value = is_string($difficulty) ? strtolower(trim($difficulty)) : null;

        return in_array($value, self::DIFFICULTIES, true) ? $value : null;
    }

    private function nullableText(mixed $value): ?string
    {
        $text = is_string($value) ? trim($value) : '';

        return $text === '' ? null : $text;
    }

    /**
     * @return array{code: string, message: string}
     */
    private function problem(string $code, string $message): array
    {
        return ['code' => $code, 'message' => $message];
    }

    /**
     * @param  array<int, array{code: string, message: string}>  $problems
     * @return array<int, array{code: string, message: string}>
     */
    private function uniqueProblems(array $problems): array
    {
        $seen = [];
        $unique = [];

        foreach ($problems as $problem) {
            $fingerprint = $problem['code'] . '|' . $problem['message'];
            if (isset($seen[$fingerprint])) {
                continue;
            }
            $seen[$fingerprint] = true;
            $unique[] = $problem;
        }

        return $unique;
    }
}
