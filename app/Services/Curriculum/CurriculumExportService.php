<?php

namespace App\Services\Curriculum;

use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Eloquent\Collection;

/**
 * Builds versioned department-based curriculum JSON documents.
 *
 * The department is the root entity of the export.
 * Courses, chapters, topics, and subtopics are strictly scoped to the department.
 */
class CurriculumExportService
{
    public const SCHEMA_VERSION = '1.0';
    public const SUPPORTED_VERSIONS = ['1.0'];
    public const TYPE_DEPARTMENT = 'ofijan_department_curriculum';
    public const TYPE_BUNDLE = 'ofijan_department_curriculum_bundle';
    public const TYPE_LEGACY = 'ofijan_curriculum';

    /**
     * Export all courses, chapters, topics, and subtopics belonging to a specific department.
     */
    public function exportDepartment(int $departmentId): array
    {
        $department = Department::query()->findOrFail($departmentId);

        $courses = Course::query()
            ->whereHas('departments', fn ($q) => $q->where('departments.id', $departmentId))
            ->with([
                'chapters' => fn ($query) => $query->orderBy('order_index')->orderBy('id'),
                'chapters.topics' => fn ($query) => $query->orderBy('order_index')->orderBy('id'),
                'chapters.topics.subtopics' => fn ($query) => $query->orderBy('sort_order')->orderBy('id'),
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->orderBy('id')
            ->get();

        return [
            'schema_version' => self::SCHEMA_VERSION,
            'type' => self::TYPE_DEPARTMENT,
            'exported_at' => now()->toIso8601String(),
            'department' => [
                'id' => $department->id,
                'name' => $department->name,
                'abbreviation' => $department->abbreviation,
            ],
            'courses' => $courses->map(fn (Course $course) => $this->courseNode($course))->values()->all(),
        ];
    }

    /**
     * Export all departments and their complete curricula as a bundle.
     */
    public function exportAllDepartments(): array
    {
        $departments = Department::query()->orderBy('name')->get();

        $bundle = [];
        foreach ($departments as $department) {
            $courses = Course::query()
                ->whereHas('departments', fn ($q) => $q->where('departments.id', $department->id))
                ->with([
                    'chapters' => fn ($query) => $query->orderBy('order_index')->orderBy('id'),
                    'chapters.topics' => fn ($query) => $query->orderBy('order_index')->orderBy('id'),
                    'chapters.topics.subtopics' => fn ($query) => $query->orderBy('sort_order')->orderBy('id'),
                ])
                ->orderBy('sort_order')
                ->orderBy('name')
                ->orderBy('id')
                ->get();

            $bundle[] = [
                'department' => [
                    'id' => $department->id,
                    'name' => $department->name,
                    'abbreviation' => $department->abbreviation,
                ],
                'courses' => $courses->map(fn (Course $course) => $this->courseNode($course))->values()->all(),
            ];
        }

        return [
            'schema_version' => self::SCHEMA_VERSION,
            'type' => self::TYPE_BUNDLE,
            'exported_at' => now()->toIso8601String(),
            'departments' => $bundle,
        ];
    }

    /**
     * General export endpoint supporting either a specific department or all departments.
     */
    public function exportAll(?int $departmentId = null): array
    {
        if ($departmentId !== null && $departmentId > 0) {
            return $this->exportDepartment($departmentId);
        }

        return $this->exportAllDepartments();
    }

    /**
     * Export a single course with its chapters, topics, and subtopics.
     */
    public function exportCourse(int $courseId): array
    {
        $course = Course::query()
            ->with([
                'departments:id,name,abbreviation',
                'chapters' => fn ($query) => $query->orderBy('order_index')->orderBy('id'),
                'chapters.topics' => fn ($query) => $query->orderBy('order_index')->orderBy('id'),
                'chapters.topics.subtopics' => fn ($query) => $query->orderBy('sort_order')->orderBy('id'),
            ])
            ->findOrFail($courseId);

        $department = $course->departments->first();

        return [
            'schema_version' => self::SCHEMA_VERSION,
            'type' => self::TYPE_DEPARTMENT,
            'exported_at' => now()->toIso8601String(),
            'department' => $department ? [
                'id' => $department->id,
                'name' => $department->name,
                'abbreviation' => $department->abbreviation,
            ] : null,
            'courses' => [$this->courseNode($course)],
        ];
    }

    private function courseNode(Course $course): array
    {
        return [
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
            'chapters' => $course->chapters->map(function ($chapter) {
                return [
                    'id' => $chapter->id,
                    'name' => $chapter->name ?: $chapter->getAttribute('title'),
                    'description' => $chapter->description,
                    'learning_objectives' => $chapter->learning_objectives,
                    'order_index' => $chapter->order_index,
                    'sort_order' => $chapter->getAttribute('sort_order') ?? $chapter->order_index,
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
                            'sort_order' => $topic->getAttribute('sort_order') ?? $topic->order_index,
                            'source_number' => $topic->getAttribute('source_number'),
                            'is_active' => (bool) $topic->is_active,
                            'subtopics' => $topic->subtopics->map(function ($subtopic) {
                                return [
                                    'id' => $subtopic->id,
                                    'name' => $subtopic->name ?: $subtopic->getAttribute('title'),
                                    'title' => $subtopic->getAttribute('title'),
                                    'description' => $subtopic->description,
                                    'content' => $subtopic->content,
                                    'sort_order' => $subtopic->getAttribute('sort_order') ?? $subtopic->order_index,
                                    'order_index' => $subtopic->order_index,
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
}
