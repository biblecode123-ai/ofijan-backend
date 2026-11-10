<?php

namespace App\Services\Curriculum;

use App\Models\Course;
use Illuminate\Database\Eloquent\Collection;

/**
 * Builds the versioned curriculum JSON document used by the CMS importer.
 *
 * Only real columns are exported (see the curriculum migrations); ids are kept
 * as reference metadata and must never be reused as foreign keys on import.
 */
class CurriculumExportService
{
    public const SCHEMA_VERSION = '1.0';
    public const SUPPORTED_VERSIONS = ['1.0'];
    public const TYPE = 'ofijan_curriculum';

    public function exportAll(?int $departmentId = null): array
    {
        $query = $this->query();
        
        if ($departmentId) {
            $query->whereHas('departments', fn ($q) => $q->where('departments.id', $departmentId));
        }
        
        return $this->build($query->get());
    }

    public function exportCourse(int $courseId): array
    {
        return $this->build($this->query()->whereKey($courseId)->get());
    }

    /**
     * Eager loads the whole hierarchy in four queries and orders every level,
     * so exporting a large curriculum never falls into an N+1 pattern.
     */
    private function query()
    {
        return Course::query()
            ->with([
                'departments:id,name',
                'chapters' => fn ($query) => $query->orderBy('order_index')->orderBy('id'),
                'chapters.topics' => fn ($query) => $query->orderBy('order_index')->orderBy('id'),
                'chapters.topics.subtopics' => fn ($query) => $query->orderBy('sort_order')->orderBy('id'),
            ])
            ->orderBy('name')
            ->orderBy('id');
    }

    /**
     * @param  Collection<int, Course>  $courses
     */
    private function build(Collection $courses): array
    {
        return [
            'schema_version' => self::SCHEMA_VERSION,
            'type' => self::TYPE,
            'exported_at' => now()->toIso8601String(),
            'curriculum' => $courses->map(fn (Course $course) => $this->courseNode($course))->values()->all(),
        ];
    }

    private function courseNode(Course $course): array
    {
        $department = $course->departments->first();

        return [
            'department' => $department ? [
                'id' => $department->id,
                'name' => $department->name,
            ] : null,
            'course' => $this->onlyFilled([
                'id' => $course->id,
                'code' => $course->code,
                'name' => $course->name,
                'description' => $course->description,
                'credit_hours' => $course->credit_hours,
                'ects' => $course->getAttribute('ects'),
                'year_level' => $course->getAttribute('year_level'),
                'semester' => $course->getAttribute('semester'),
                'category' => $course->getAttribute('category'),
                'lecture_hours' => $course->getAttribute('lecture_hours'),
                'tutorial_hours' => $course->getAttribute('tutorial_hours'),
                'contact_hours' => $course->getAttribute('contact_hours'),
                'prerequisites' => $course->getAttribute('prerequisites'),
                'sort_order' => $course->getAttribute('sort_order'),
                'is_active' => (bool) $course->is_active,
            ]),
            'chapters' => $course->chapters->map(function ($chapter) {
                return [
                    'id' => $chapter->id,
                    'name' => $chapter->name ?: $chapter->getAttribute('title'),
                    'description' => $chapter->description,
                    'learning_objectives' => $chapter->learning_objectives,
                    'order_index' => $chapter->order_index,
                    'source_number' => $chapter->getAttribute('source_number'),
                    'source_label' => $chapter->getAttribute('source_label'),
                    'is_active' => (bool) $chapter->is_active,
                    'topics' => $chapter->topics->map(function ($topic) {
                        return [
                            'id' => $topic->id,
                            'name' => $topic->topic_name,
                            'description' => $topic->description,
                            'learning_objectives' => $topic->learning_objectives,
                            'order_index' => $topic->order_index,
                            'source_number' => $topic->getAttribute('source_number'),
                            'is_active' => (bool) $topic->is_active,
                            'subtopics' => $topic->subtopics->map(function ($subtopic) {
                                return [
                                    'id' => $subtopic->id,
                                    'name' => $subtopic->name ?: $subtopic->getAttribute('title'),
                                    'title' => $subtopic->getAttribute('title'),
                                    'description' => $subtopic->description,
                                    'content' => $subtopic->content,
                                    'sort_order' => $subtopic->getAttribute('sort_order'),
                                    'source_number' => $subtopic->getAttribute('source_number'),
                                    'is_active' => (bool) $subtopic->is_active,
                                ];
                            })->values()->all(),
                        ];
                    })->values()->all(),
                ];
            })->values()->all(),
        ];
    }

    private function onlyFilled(array $values): array
    {
        return array_filter($values, static fn ($value) => $value !== null);
    }
}
