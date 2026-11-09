<?php

namespace App\Services\Curriculum;

use App\Models\Chapter;
use App\Models\College;
use App\Models\Course;
use App\Models\Department;
use App\Models\ExamCategory;
use App\Models\SubTopic;
use App\Models\Topic;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CurriculumImportService
{
    /**
     * Import a source curriculum without deleting existing records.
     * Repeated imports update matching nodes and preserve question/material links.
     */
    public function import(array $payload): array
    {
        return DB::transaction(function () use ($payload) {
            $departmentData = $payload['department'];
            $department = Department::where('name', $departmentData['name'])->first();

            $college = College::where('name', $departmentData['college_name'] ?? '')->first();

            if ($department && $college && (int) $department->college_id !== (int) $college->id) {
                throw ValidationException::withMessages([
                    'department.college_name' => 'The existing department is attached to a different college. Resolve the department/college mapping before importing.',
                ]);
            }

            if (!$department) {
                $college = $college ?? College::where('name', $departmentData['college_name'] ?? '')->first();
                if (!$college) {
                    throw ValidationException::withMessages([
                        'department.college_name' => 'The specified college does not exist. Create or select the college before importing this department.',
                    ]);
                }

                if (!ExamCategory::where('slug', 'exit-exam')->exists()) {
                    throw ValidationException::withMessages([
                        'department' => 'The exit-exam category required by the department fallback is missing. Seed exam categories before importing.',
                    ]);
                }

                $department = new Department();
                $department->name = $departmentData['name'];
                $department->abbreviation = $departmentData['abbreviation'] ?? null;
                $department->description = $departmentData['description'] ?? null;
                $department->college_id = $college->id;
                // DepartmentObserver assigns the configured exit-exam fallback category if required.
                $department->save();
            } else {
                if (!empty($departmentData['abbreviation']) && empty($department->abbreviation)) {
                    $department->abbreviation = $departmentData['abbreviation'];
                }
                if (!empty($departmentData['description']) && empty($department->description)) {
                    $department->description = $departmentData['description'];
                }
                $department->save();
            }

            $document = $payload['document'] ?? [];
            $counts = ['courses' => 0, 'chapters' => 0, 'topics' => 0, 'subtopics' => 0];

            foreach ($payload['courses'] as $courseData) {
                $course = $this->findCourseByNormalizedCode($courseData['code']);

                $attributes = [
                    'name' => $courseData['name'],
                    'description' => $courseData['description'] ?? null,
                    'credit_hours' => $courseData['credit_hours'] ?? null,
                    'learning_objectives_source_text' => $courseData['learning_objectives_source_text'] ?? null,
                    'source_outline_text' => $courseData['source_outline_text'] ?? null,
                    'is_active' => true,
                ];

                if ($course) {
                    $course->fill($attributes);
                    $course->save();
                } else {
                    $course = Course::create(array_merge($attributes, [
                        'code' => $courseData['code'],
                    ]));
                }

                $this->upsertDepartmentOffering($course, $department, $courseData, $document);
                $counts['courses']++;

                $chapterDataList = $courseData['chapters'] ?? [];
                if (!$chapterDataList && !empty($courseData['source_outline_text'])) {
                    $chapterDataList = $this->parseFallbackChapters($courseData['source_outline_text']);
                }

                foreach ($chapterDataList as $chapterIndex => $chapterData) {
                    $chapter = $this->upsertChapter($course, $chapterData, $chapterIndex);
                    $counts['chapters']++;

                    foreach (($chapterData['topics'] ?? []) as $topicIndex => $topicData) {
                        $topic = $this->upsertTopic($chapter, $topicData, $topicIndex);
                        $counts['topics']++;

                        foreach (($topicData['subtopics'] ?? []) as $subtopicIndex => $subtopicData) {
                            $this->upsertSubtopic($topic, $subtopicData, $subtopicIndex);
                            $counts['subtopics']++;
                        }
                    }
                }
            }

            return [
                'department_id' => $department->id,
                'department_name' => $department->name,
                'counts' => $counts,
                'import_strategy' => 'upsert_only',
                'existing_records_deleted' => false,
                'source_document' => $document['source_file'] ?? null,
                'curriculum_edition' => $document['edition_date'] ?? null,
            ];
        }, 3);
    }

    private function findCourseByNormalizedCode(string $code): ?Course
    {
        $normalized = strtoupper(preg_replace('/[^A-Z0-9]/', '', $code));
        $matches = Course::query()
            ->whereRaw("UPPER(REPLACE(REPLACE(REPLACE(code, ' ', ''), '-', ''), '_', '')) = ?", [$normalized])
            ->limit(2)
            ->get();

        if ($matches->count() > 1) {
            throw ValidationException::withMessages([
                'courses' => "More than one existing course matches code {$code} after normalization. Resolve the duplicate course codes before importing.",
            ]);
        }

        return $matches->first();
    }

    private function upsertDepartmentOffering(Course $course, Department $department, array $data, array $document): void
    {
        $key = ['course_id' => $course->id, 'department_id' => $department->id];
        $existing = DB::table('course_department')->where($key)->first();
        $values = [
            'year_level' => $data['year_level'] ?? null,
            'semester' => $data['semester'] ?? null,
            'ects' => $data['ects'] ?? null,
            'course_category' => $data['course_category'] ?? null,
            'contact_hours' => $data['contact_hours'] ?? null,
            'lecture_hours' => $data['lecture_hours'] ?? null,
            'tutorial_hours' => $data['tutorial_hours'] ?? null,
            'prerequisites_source_text' => $data['prerequisites'] ?? null,
            'curriculum_edition' => $document['edition_date'] ?? null,
            'source_document' => $document['source_file'] ?? null,
            'source_pages' => isset($data['source_pages']) ? json_encode($data['source_pages']) : null,
            'updated_at' => now(),
        ];

        // Do not erase previously stored metadata when a later source omits a field.
        $values = array_filter($values, fn ($value) => $value !== null);
        if ($existing) {
            DB::table('course_department')->where($key)->update($values);
        } else {
            DB::table('course_department')->insert(array_merge($key, $values, ['created_at' => now()]));
        }
    }

    /**
     * Parse older syllabus outlines that use headings such as "Chapter One:"
     * and numbered sections instead of the standard Chapter N structure.
     * This is deliberately conservative: plain prose remains source text only.
     */
    private function parseFallbackChapters(string $sourceText): array
    {
        $chapterWords = [
            'one' => '1', 'two' => '2', 'three' => '3', 'four' => '4',
            'five' => '5', 'six' => '6', 'seven' => '7', 'eight' => '8',
            'nine' => '9', 'ten' => '10', 'eleven' => '11', 'twelve' => '12',
        ];
        $chapters = [];
        $currentTopic = null;

        foreach (preg_split('/\\R/u', $sourceText) as $line) {
            $line = trim($line);
            if ($line === '') continue;

            if (preg_match('/^Chapter\\s+([A-Za-z]+|\\d+)\\s*[:.\\-]\\s*(.+)$/i', $line, $match)) {
                $number = ctype_digit($match[1]) ? $match[1] : ($chapterWords[strtolower($match[1])] ?? null);
                if ($number === null) continue;
                $chapters[] = [
                    'source_number' => $number,
                    'source_label' => 'Chapter',
                    'title' => trim($match[2]),
                    'topics' => [],
                ];
                $currentTopic = null;
                continue;
            }

            if (!$chapters) continue;

            if (preg_match('/^(\\d+(?:\\.\\d+){1,5})[.)]?\\s+(.+)$/u', $line, $match)) {
                $number = $match[1];
                $title = trim($match[2]);
                $depth = substr_count($number, '.');
                $lastChapter = array_key_last($chapters);

                if ($depth === 1) {
                    $chapters[$lastChapter]['topics'][] = [
                        'source_number' => $number,
                        'title' => $title,
                        'subtopics' => [],
                    ];
                    $currentTopic = array_key_last($chapters[$lastChapter]['topics']);
                } else {
                    if ($currentTopic === null) {
                        $chapters[$lastChapter]['topics'][] = [
                            'source_number' => $number,
                            'title' => $title,
                            'subtopics' => [],
                        ];
                        $currentTopic = array_key_last($chapters[$lastChapter]['topics']);
                    } else {
                        $chapters[$lastChapter]['topics'][$currentTopic]['subtopics'][] = [
                            'source_number' => $number,
                            'title' => $title,
                        ];
                    }
                }
            }
        }

        foreach ($chapters as &$chapter) {
            foreach ($chapter['topics'] as &$topic) {
                if (!$topic['subtopics']) unset($topic['subtopics']);
            }
        }

        return $chapters;
    }

    private function upsertChapter(Course $course, array $data, int $index): Chapter
    {
        $query = Chapter::where('course_id', $course->id);
        if (!empty($data['source_number'])) {
            $chapter = (clone $query)->where('source_number', $data['source_number'])->first();
        } else {
            $chapter = null;
        }
        $chapter ??= (clone $query)->where('name', $data['title'])->first();
        $chapter ??= new Chapter();

        $chapter->course_id = $course->id;
        $chapter->name = $data['title'];
        $chapter->source_number = $data['source_number'] ?? null;
        $chapter->source_label = $data['source_label'] ?? null;
        $chapter->order_index = $index + 1;
        $chapter->is_active = true;
        $chapter->save();

        return $chapter;
    }

    private function upsertTopic(Chapter $chapter, array $data, int $index): Topic
    {
        $query = Topic::where('chapter_id', $chapter->id);
        if (!empty($data['source_number'])) {
            $topic = (clone $query)->where('source_number', $data['source_number'])->first();
        } else {
            $topic = null;
        }
        $topic ??= (clone $query)->where('topic_name', $data['title'])->first();
        $topic ??= new Topic();

        $topic->chapter_id = $chapter->id;
        $topic->topic_name = $data['title'];
        $topic->source_number = $data['source_number'] ?? null;
        $topic->order_index = $index + 1;
        $topic->is_active = true;
        $topic->save();

        return $topic;
    }

    private function upsertSubtopic(Topic $topic, array $data, int $index): SubTopic
    {
        $query = SubTopic::where('topic_id', $topic->id);
        if (!empty($data['source_number'])) {
            $subtopic = (clone $query)->where('source_number', $data['source_number'])->first();
        } else {
            $subtopic = null;
        }
        $subtopic ??= (clone $query)->where('name', $data['title'])->first();
        $subtopic ??= new SubTopic();

        $subtopic->topic_id = $topic->id;
        $subtopic->name = $data['title'];
        $subtopic->source_number = $data['source_number'] ?? null;
        $subtopic->sort_order = $index + 1;
        $subtopic->is_active = true;
        $subtopic->save();

        return $subtopic;
    }
}
