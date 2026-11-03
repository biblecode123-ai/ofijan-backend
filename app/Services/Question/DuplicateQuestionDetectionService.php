<?php

namespace App\\Services\\Question;

use App\\Models\\Exam;
use App\\Models\\Question;
use Illuminate\\Support\\Collection;

class DuplicateQuestionDetectionService
{
    /**
     * Find exact and near-duplicate questions across every exam in the
     * destination exam's department. Question text is read through the model
     * so encrypted question_text values are transparently decrypted.
     */
    public function check(int $examId, string $questionText, ?int $excludeQuestionId = null): array
    {
        $exam = Exam::query()->select(['id', 'exam_title', 'department_id'])->findOrFail($examId);
        $normalized = $this->normalizeText($questionText);

        if ($normalized === '') {
            return [
                'department_id' => $exam->department_id,
                'exact_duplicates' => [],
                'possible_duplicates' => [],
                'message' => 'Question text is empty after normalization.',
            ];
        }

        if (!$exam->department_id) {
            return [
                'department_id' => null,
                'exact_duplicates' => [],
                'possible_duplicates' => [],
                'message' => 'The destination exam is not assigned to a department. Duplicate detection was skipped.',
            ];
        }

        $exact = [];
        $possible = [];

        Question::query()
            ->when($excludeQuestionId, fn ($query) => $query->where('questions.id', '!=', $excludeQuestionId))
            ->whereHas('exams', function ($query) use ($exam) {
                $query->where('exams.department_id', $exam->department_id);
            })
            ->select(['id', 'question_text', 'question_type'])
            ->with(['exams:id,exam_title'])
            ->orderBy('id')
            ->chunkById(250, function (Collection $questions) use ($normalized, &$exact, &$possible) {
                foreach ($questions as $candidate) {
                    $candidateText = $this->normalizeText((string) $candidate->question_text);
                    if ($candidateText === '') {
                        continue;
                    }

                    if ($candidateText === $normalized) {
                        $exact[] = $this->formatMatch($candidate, 100.0);
                        continue;
                    }

                    $score = $this->similarity($normalized, $candidateText);
                    if ($score >= 70.0) {
                        $possible[] = $this->formatMatch($candidate, $score);
                    }
                }
            });

        usort($possible, fn (array $a, array $b) => $b['similarity'] <=> $a['similarity']);

        return [
            'department_id' => (int) $exam->department_id,
            'exact_duplicates' => array_slice($exact, 0, 10),
            'possible_duplicates' => array_slice($possible, 0, 10),
            'message' => 'Compared against questions linked to exams in the same department.',
        ];
    }

    public function normalizeText(string $text): string
    {
        $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/[^\\p{L}\\p{N}]+/u', ' ', $text) ?? '';
        return trim(preg_replace('/\\s+/u', ' ', $text) ?? '');
    }

    private function similarity(string $left, string $right): float
    {
        $leftTokens = array_values(array_unique(explode(' ', $left)));
        $rightTokens = array_values(array_unique(explode(' ', $right)));
        $intersection = count(array_intersect($leftTokens, $rightTokens));
        $union = count(array_unique(array_merge($leftTokens, $rightTokens)));
        $tokenScore = $union > 0 ? $intersection / $union : 0.0;

        $leftGrams = $this->ngrams($left);
        $rightGrams = $this->ngrams($right);
        $gramIntersection = count(array_intersect($leftGrams, $rightGrams));
        $gramTotal = count($leftGrams) + count($rightGrams);
        $gramScore = $gramTotal > 0 ? (2 * $gramIntersection) / $gramTotal : 0.0;

        return round((($tokenScore * 0.35) + ($gramScore * 0.65)) * 100, 1);
    }

    private function ngrams(string $text): array
    {
        $padded = '  '.$text.'  ';
        $length = mb_strlen($padded, 'UTF-8');
        if ($length <= 3) {
            return [$padded];
        }

        $grams = [];
        for ($i = 0; $i <= $length - 3; $i++) {
            $grams[] = mb_substr($padded, $i, 3, 'UTF-8');
        }
        return array_values(array_unique($grams));
    }

    private function formatMatch(Question $question, float $similarity): array
    {
        return [
            'question_id' => (int) $question->id,
            'question_text' => (string) $question->question_text,
            'question_type' => $question->question_type,
            'similarity' => $similarity,
            'exams' => $question->exams->pluck('exam_title')->values()->all(),
        ];
    }
}
