<?php

namespace App\Services\Curriculum;

use App\Models\Chapter;
use App\Models\Course;
use App\Models\SubTopic;
use App\Models\Topic;
use Illuminate\Support\Facades\DB;

/**
 * Checks curriculum references against the curriculum itself, so that exams,
 * imported questions and blueprints only point at real, consistent records.
 *
 * Hierarchy: Department —(course_department)— Course → Chapter → Topic → SubTopic.
 *
 * The service never invents a topic. It only fills a missing parent when a
 * child already names it (a topic always knows its chapter), and gives a
 * question the exam's course when the question has no mapping at all.
 */
class CurriculumAlignmentService
{
    /** @var array<string, array<int, mixed>> */
    private array $cache = [];

    public function courseBelongsToDepartment(int $courseId, int $departmentId): bool
    {
        $key = "dept:{$departmentId}:{$courseId}";
        if (! array_key_exists($key, $this->cache)) {
            $this->cache[$key] = DB::table('course_department')
                ->where('course_id', $courseId)
                ->where('department_id', $departmentId)
                ->exists();
        }

        return (bool) $this->cache[$key];
    }

    /**
     * Read curriculum ids from a raw question payload. Accepts flat keys and a
     * nested "curriculum" object, plus the "subtopic_id" spelling.
     *
     * @return array{course_id: ?int, chapter_id: ?int, topic_id: ?int, sub_topic_id: ?int}
     */
    public function extractRefs(array $q): array
    {
        $src = isset($q['curriculum']) && is_array($q['curriculum']) ? array_merge($q, $q['curriculum']) : $q;

        $pick = function (string ...$keys) use ($src): ?int {
            foreach ($keys as $k) {
                if (isset($src[$k]) && $src[$k] !== '' && $src[$k] !== null) {
                    return is_numeric($src[$k]) ? (int) $src[$k] : -1; // -1 marks a non-numeric value
                }
            }

            return null;
        };

        return [
            'course_id' => $pick('course_id'),
            'chapter_id' => $pick('chapter_id'),
            'topic_id' => $pick('topic_id'),
            'sub_topic_id' => $pick('sub_topic_id', 'subtopic_id'),
        ];
    }

    /**
     * Resolve one question's mapping.
     *
     * @param  array{course_id: ?int, chapter_id: ?int, topic_id: ?int, sub_topic_id: ?int}  $refs
     * @return array{mapping: array{course_id: ?int, chapter_id: ?int, topic_id: ?int, sub_topic_id: ?int}, errors: string[], warnings: string[], status: string}
     *                                                                                                                                                  status: mapped | inherited | unmapped | invalid
     */
    public function resolveQuestion(array $refs, ?int $departmentId = null, ?int $examCourseId = null): array
    {
        $errors = [];
        $warnings = [];
        $m = $refs;

        foreach ($m as $field => $value) {
            if ($value === -1) {
                $errors[] = "{$field} must be a numeric id.";
                $m[$field] = null;
            }
        }

        // Sub-topic → topic
        if ($m['sub_topic_id']) {
            $sub = $this->find(SubTopic::class, $m['sub_topic_id']);
            if (! $sub) {
                $errors[] = "Subtopic #{$m['sub_topic_id']} does not exist in the curriculum.";
            } elseif ($m['topic_id'] && (int) $sub->topic_id !== $m['topic_id']) {
                $errors[] = "Subtopic #{$m['sub_topic_id']} belongs to topic #{$sub->topic_id}, not topic #{$m['topic_id']}.";
            } else {
                $m['topic_id'] = (int) $sub->topic_id;
            }
        }

        // Topic → chapter
        if ($m['topic_id']) {
            $topic = $this->find(Topic::class, $m['topic_id']);
            if (! $topic) {
                $errors[] = "Topic #{$m['topic_id']} does not exist in the curriculum.";
            } elseif (! $topic->chapter_id) {
                $errors[] = "Topic #{$m['topic_id']} is not attached to any chapter. Fix it in the curriculum first.";
            } elseif ($m['chapter_id'] && (int) $topic->chapter_id !== $m['chapter_id']) {
                $errors[] = "Topic #{$m['topic_id']} belongs to chapter #{$topic->chapter_id}, not chapter #{$m['chapter_id']}.";
            } else {
                $m['chapter_id'] = (int) $topic->chapter_id;
            }
        }

        // Chapter → course
        if ($m['chapter_id']) {
            $chapter = $this->find(Chapter::class, $m['chapter_id']);
            if (! $chapter) {
                $errors[] = "Chapter #{$m['chapter_id']} does not exist in the curriculum.";
            } elseif (! $chapter->course_id) {
                $errors[] = "Chapter #{$m['chapter_id']} is not attached to any course. Fix it in the curriculum first.";
            } elseif ($m['course_id'] && (int) $chapter->course_id !== $m['course_id']) {
                $errors[] = "Chapter #{$m['chapter_id']} belongs to course #{$chapter->course_id}, not course #{$m['course_id']}.";
            } else {
                $m['course_id'] = (int) $chapter->course_id;
            }
        }

        if ($m['course_id'] && ! $this->find(Course::class, $m['course_id'])) {
            $errors[] = "Course #{$m['course_id']} does not exist in the curriculum.";
        }

        $hadOwnMapping = (bool) ($m['course_id'] || $m['chapter_id'] || $m['topic_id'] || $m['sub_topic_id']);
        $status = $hadOwnMapping ? 'mapped' : 'unmapped';

        if (! $errors) {
            if ($examCourseId) {
                if (! $m['course_id']) {
                    // No mapping at all: the question takes the exam's course only.
                    $m['course_id'] = $examCourseId;
                    $status = 'inherited';
                } elseif ($m['course_id'] !== $examCourseId) {
                    $errors[] = "Mapped to course #{$m['course_id']}, but the exam is assigned to course #{$examCourseId}.";
                }
            }

            if (! $errors && $departmentId && $m['course_id'] && ! $this->courseBelongsToDepartment($m['course_id'], $departmentId)) {
                $errors[] = "Course #{$m['course_id']} is not part of department #{$departmentId}'s curriculum.";
            }
        }

        if ($errors) {
            $status = 'invalid';
        } elseif ($status === 'unmapped') {
            $warnings[] = 'No curriculum mapping (course, chapter, topic or subtopic).';
        } elseif ($status === 'mapped' && ! $m['topic_id']) {
            $warnings[] = 'Mapped to a course or chapter only; no topic.';
        }

        return ['mapping' => $m, 'errors' => $errors, 'warnings' => $warnings, 'status' => $status];
    }

    /**
     * Check every question of an import and summarise.
     *
     * @return array{valid: bool, exam_errors: string[], questions: array<int, array>, summary: array}
     */
    public function auditQuestions(array $rawQuestions, ?int $departmentId, ?int $examCourseId): array
    {
        $examErrors = $this->checkExamCourse($examCourseId, $departmentId);
        // If the exam course itself is wrong, still check questions for their own consistency.
        $effectiveCourse = $examErrors ? null : $examCourseId;

        $summary = ['total' => 0, 'mapped' => 0, 'inherited' => 0, 'unmapped' => 0, 'invalid' => 0, 'with_topic' => 0, 'by_course' => []];
        $questions = [];

        foreach (array_values($rawQuestions) as $i => $q) {
            $res = $this->resolveQuestion($this->extractRefs(is_array($q) ? $q : []), $departmentId, $effectiveCourse);
            $summary['total']++;
            $summary[$res['status']]++;
            if ($res['mapping']['topic_id'] && $res['status'] !== 'invalid') {
                $summary['with_topic']++;
            }
            if ($res['mapping']['course_id'] && $res['status'] !== 'invalid') {
                $cid = $res['mapping']['course_id'];
                $summary['by_course'][$cid] = ($summary['by_course'][$cid] ?? 0) + 1;
            }
            $questions[$i] = $res + ['number' => $i + 1];
        }

        $courseNames = $summary['by_course']
            ? Course::whereIn('id', array_keys($summary['by_course']))->pluck('name', 'id')->all()
            : [];
        $summary['by_course'] = collect($summary['by_course'])
            ->map(fn ($count, $id) => ['course_id' => (int) $id, 'course_name' => $courseNames[$id] ?? null, 'questions' => $count])
            ->values()->all();

        return [
            'valid' => ! $examErrors && $summary['invalid'] === 0,
            'exam_errors' => $examErrors,
            'questions' => $questions,
            'summary' => $summary,
        ];
    }

    /** @return string[] */
    public function checkExamCourse(?int $courseId, ?int $departmentId): array
    {
        if (! $courseId) {
            return [];
        }
        if (! $this->find(Course::class, $courseId)) {
            return ["Exam course #{$courseId} does not exist in the curriculum."];
        }
        if ($departmentId && ! $this->courseBelongsToDepartment($courseId, $departmentId)) {
            return ["Exam course #{$courseId} is not part of department #{$departmentId}'s curriculum."];
        }

        return [];
    }

    /**
     * Questions already in an exam whose course differs from $courseId.
     *
     * @return array<int, array{question_id: int, course_id: int}>
     */
    public function misalignedExamQuestions(int $examId, int $courseId): array
    {
        return DB::table('exam_questions')
            ->join('questions', 'questions.id', '=', 'exam_questions.question_id')
            ->where('exam_questions.exam_id', $examId)
            ->whereNotNull('questions.course_id')
            ->where('questions.course_id', '!=', $courseId)
            ->select('questions.id as question_id', 'questions.course_id')
            ->orderBy('questions.id')
            ->get()
            ->map(fn ($r) => ['question_id' => (int) $r->question_id, 'course_id' => (int) $r->course_id])
            ->all();
    }

    private function find(string $model, int $id): mixed
    {
        $key = "{$model}:{$id}";
        if (! array_key_exists($key, $this->cache)) {
            $found = $model::find($id);
            // Course has a deleted_at column but no SoftDeletes trait; treat those rows as gone.
            if ($found && $found->getAttribute('deleted_at')) {
                $found = null;
            }
            $this->cache[$key] = $found;
        }

        return $this->cache[$key];
    }
}
