<?php

namespace App\Http\Controllers\Api\V1\Curriculum;

use App\Http\Controllers\Api\V1\BaseController;
use App\Services\Curriculum\CurriculumImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CurriculumImportController extends BaseController
{
    public function store(Request $request, CurriculumImportService $importer): JsonResponse
    {
        $request->validate([
            'document.title' => 'required|string|max:255',
            'document.edition_date' => 'nullable|string|max:80',
            'document.source_file' => 'nullable|string|max:255',
            'department.name' => 'required|string|max:255',
            'department.abbreviation' => 'nullable|string|max:30',
            'department.college_name' => 'required|string|max:255',
            'department.description' => 'nullable|string',
            'courses' => 'required|array|min:1',
            'courses.*.code' => 'required|string|max:40',
            'courses.*.name' => 'required|string|max:255',
            'courses.*.description' => 'nullable|string',
            'courses.*.learning_objectives_source_text' => 'nullable|string',
            'courses.*.source_outline_text' => 'nullable|string',
            'courses.*.credit_hours' => 'nullable|integer|min:0|max:100',
            'courses.*.ects' => 'nullable|integer|min:0|max:200',
            'courses.*.year_level' => 'nullable|integer|min:1|max:8',
            'courses.*.semester' => 'nullable|integer|min:1|max:4',
            'courses.*.course_category' => 'nullable|string|max:40',
            'courses.*.contact_hours' => 'nullable|integer|min:0|max:100',
            'courses.*.lecture_hours' => 'nullable|integer|min:0|max:100',
            'courses.*.tutorial_hours' => 'nullable|integer|min:0|max:100',
            'courses.*.prerequisites' => 'nullable|string',
            'courses.*.source_pages.start' => 'nullable|integer|min:1',
            'courses.*.source_pages.end' => 'nullable|integer|min:1',
            'courses.*.chapters' => 'present|array',
            'courses.*.chapters.*.source_number' => 'nullable|string|max:30',
            'courses.*.chapters.*.source_label' => 'nullable|string|max:30',
            'courses.*.chapters.*.title' => 'required|string|max:255',
            'courses.*.chapters.*.topics' => 'present|array',
            'courses.*.chapters.*.topics.*.source_number' => 'nullable|string|max:30',
            'courses.*.chapters.*.topics.*.title' => 'required|string|max:255',
            'courses.*.chapters.*.topics.*.subtopics' => 'sometimes|array',
            'courses.*.chapters.*.topics.*.subtopics.*.source_number' => 'nullable|string|max:30',
            'courses.*.chapters.*.topics.*.subtopics.*.title' => 'required|string|max:255',
        ]);

        $result = $importer->import($request->all());

        return $this->createdResponse($result, 'Curriculum imported successfully. Existing records were not deleted.');
    }
}
