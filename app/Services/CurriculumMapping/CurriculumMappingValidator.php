<?php

namespace App\Services\CurriculumMapping;

/**
 * Checks a question → curriculum mapping file against one department's real
 * curriculum. Pure PHP (no database), so the rules are unit-tested directly.
 *
 * Rules:
 *  - The question must exist and belong to the department.
 *  - Every given ID must exist in this department's curriculum.
 *  - The chain must be consistent: sub-topic → topic → chapter → course → department.
 *  - Missing parents are filled in automatically from the lowest level given
 *    (giving only a topic_id fills chapter_id and course_id).
 *  - A row with no IDs at all is skipped (left unchanged).
 *  - A row whose result equals what the question already has is "unchanged".
 */
class CurriculumMappingValidator
{
    public const FIELDS = ['course_id', 'chapter_id', 'topic_id', 'sub_topic_id'];

    /**
     * @param  array<int, bool>  $courses      course_id => true (courses linked to the department)
     * @param  array<int, int>   $chapters     chapter_id => course_id
     * @param  array<int, int>   $topics       topic_id => chapter_id
     * @param  array<int, int>   $subTopics    sub_topic_id => topic_id
     * @param  array<int, array> $questions    question_id => current [course_id, chapter_id, topic_id, sub_topic_id]
     */
    public function __construct(
        protected array $courses,
        protected array $chapters,
        protected array $topics,
        protected array $subTopics,
        protected array $questions,
    ) {
    }

    /**
     * @param  array<int, array>  $rows  items from the file's "questions" array
     * @return array{summary: array, rows: array<int, array>}
     */
    public function validate(array $rows): array
    {
        $results = [];
        $seen = [];
        $summary = ['total' => 0, 'will_update' => 0, 'unchanged' => 0, 'skipped' => 0, 'errors' => 0];

        foreach (array_values($rows) as $index => $row) {
            $summary['total']++;
            $result = $this->validateRow(is_array($row) ? $row : [], $index, $seen);
            if (isset($result['question_id']) && is_int($result['question_id'])) {
                $seen[$result['question_id']] = true;
            }
            $summary[$result['status'] === 'error' ? 'errors' : $result['status']]++;
            $results[] = $result;
        }

        return ['summary' => $summary, 'rows' => $results];
    }

    protected function validateRow(array $row, int $index, array $seen): array
    {
        $qid = $this->toId($row['question_id'] ?? $row['id'] ?? null);
        $base = ['row' => $index + 1, 'question_id' => $qid];

        if ($qid === null) {
            return $base + $this->error('Missing or invalid question_id.');
        }
        if (isset($seen[$qid])) {
            return $base + $this->error('This question appears more than once in the file.');
        }
        if (! array_key_exists($qid, $this->questions)) {
            return $base + $this->error('Question not found in this department.');
        }

        $mapping = is_array($row['mapping'] ?? null) ? $row['mapping'] : $row;
        $given = [];
        foreach (self::FIELDS as $field) {
            $raw = $mapping[$field] ?? ($field === 'sub_topic_id' ? ($mapping['subtopic_id'] ?? null) : null);
            if ($raw !== null && $raw !== '' && $this->toId($raw) === null) {
                return $base + $this->error("{$field} must be a positive whole number.");
            }
            $given[$field] = $this->toId($raw);
        }

        $current = $this->normaliseCurrent($this->questions[$qid]);
        $extra = [
            'confidence' => $this->cleanString($mapping['confidence'] ?? null, 20),
            'note' => $this->cleanString($mapping['note'] ?? ($mapping['reason'] ?? null), 500),
        ];

        if (count(array_filter($given)) === 0) {
            return $base + ['status' => 'skipped', 'message' => 'No mapping given.', 'current' => $current] + $extra;
        }

        [$resolved, $error] = $this->resolveChain($given);
        if ($error !== null) {
            return $base + $this->error($error) + ['current' => $current, 'given' => $given];
        }

        if ($resolved === $current) {
            return $base + ['status' => 'unchanged', 'message' => 'Already mapped this way.', 'current' => $current, 'new' => $resolved] + $extra;
        }

        return $base + ['status' => 'will_update', 'message' => null, 'current' => $current, 'new' => $resolved] + $extra;
    }

    /**
     * Fill missing parents from the lowest level and check every link.
     *
     * @return array{0: array|null, 1: string|null}
     */
    protected function resolveChain(array $given): array
    {
        $out = $given;

        if ($out['sub_topic_id'] !== null) {
            if (! isset($this->subTopics[$out['sub_topic_id']])) {
                return [null, "sub_topic_id {$out['sub_topic_id']} does not exist in this department's curriculum."];
            }
            $parentTopic = $this->subTopics[$out['sub_topic_id']];
            if ($out['topic_id'] !== null && $out['topic_id'] !== $parentTopic) {
                return [null, "sub_topic_id {$out['sub_topic_id']} belongs to topic {$parentTopic}, not topic {$out['topic_id']}."];
            }
            $out['topic_id'] = $parentTopic;
        }

        if ($out['topic_id'] !== null) {
            if (! isset($this->topics[$out['topic_id']])) {
                return [null, "topic_id {$out['topic_id']} does not exist in this department's curriculum."];
            }
            $parentChapter = $this->topics[$out['topic_id']];
            if ($out['chapter_id'] !== null && $out['chapter_id'] !== $parentChapter) {
                return [null, "topic_id {$out['topic_id']} belongs to chapter {$parentChapter}, not chapter {$out['chapter_id']}."];
            }
            $out['chapter_id'] = $parentChapter;
        }

        if ($out['chapter_id'] !== null) {
            if (! isset($this->chapters[$out['chapter_id']])) {
                return [null, "chapter_id {$out['chapter_id']} does not exist in this department's curriculum."];
            }
            $parentCourse = $this->chapters[$out['chapter_id']];
            if ($out['course_id'] !== null && $out['course_id'] !== $parentCourse) {
                return [null, "chapter_id {$out['chapter_id']} belongs to course {$parentCourse}, not course {$out['course_id']}."];
            }
            $out['course_id'] = $parentCourse;
        }

        if ($out['course_id'] === null || ! isset($this->courses[$out['course_id']])) {
            return [null, "course_id {$out['course_id']} is not a course of this department."];
        }

        return [$out, null];
    }

    protected function normaliseCurrent(array $current): array
    {
        $out = [];
        foreach (self::FIELDS as $field) {
            $out[$field] = $this->toId($current[$field] ?? null);
        }

        return $out;
    }

    protected function error(string $message): array
    {
        return ['status' => 'error', 'message' => $message];
    }

    protected function toId($value): ?int
    {
        if (is_int($value)) {
            return $value > 0 ? $value : null;
        }
        if (is_string($value) && preg_match('/^\s*\d+\s*$/', $value)) {
            $n = (int) trim($value);

            return $n > 0 ? $n : null;
        }
        if (is_float($value) && floor($value) === $value && $value > 0) {
            return (int) $value;
        }

        return null;
    }

    protected function cleanString($value, int $max): ?string
    {
        if (! is_scalar($value) || trim((string) $value) === '') {
            return null;
        }

        return mb_substr(trim((string) $value), 0, $max);
    }
}
