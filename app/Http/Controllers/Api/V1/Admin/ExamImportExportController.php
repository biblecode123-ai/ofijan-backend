<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\ApiResponseTrait;
use App\Models\Exam;
use Illuminate\Http\Request;

class ExamImportExportController extends Controller
{
    use ApiResponseTrait;

    /**
     * Preview update of existing exams.
     */
    public function previewUpdate(Request $request)
    {
        $request->validate(['json_file' => 'required|file|mimes:json']);
        $data = json_decode(file_get_contents($request->file('json_file')), true);
        
        $service = new \App\Services\ExamImportService();
        return response()->json($service->previewUpdate($data));
    }

    /**
     * Apply update to existing exams.
     */
    public function applyUpdate(Request $request)
    {
        $request->validate(['json_file' => 'required|file|mimes:json']);
        $data = json_decode(file_get_contents($request->file('json_file')), true);
        
        $service = new \App\Services\ExamImportService();
        $service->applyUpdate($data);
        
        return response()->json(['success' => true]);
    }

    /**
     * Create new exam from JSON.
     */
    public function createNew(Request $request)
    {
        $request->validate(['json_file' => 'required|file|mimes:json']);
        $data = json_decode(file_get_contents($request->file('json_file')), true);
        
        $service = new \App\Services\ExamImportService();
        $exam = $service->createNewExam($data);
        
        return response()->json(['success' => true, 'exam_id' => $exam->id]);
    }
    {
        $request->validate([
            'department_id' => 'required|integer|exists:departments,id',
        ]);

        $departmentId = $request->query('department_id');

        $exams = Exam::where('department_id', $departmentId)
            ->with(['questions.options', 'category'])
            ->get();

        $exportData = [
            'schema_version' => '1.0',
            'department_id' => (int)$departmentId,
            'exams' => $exams->map(function ($exam) {
                return [
                    'database_id' => $exam->id,
                    'external_id' => 'exam-' . $exam->id,
                    'name' => $exam->exam_title,
                    'category_id' => $exam->category_id,
                    'description' => $exam->description,
                    'questions' => $exam->questions->map(function ($question) {
                        return [
                            'database_id' => $question->id,
                            'external_id' => 'question-' . $question->id,
                            'question_text' => $question->question_text,
                            'question_type' => $question->question_type,
                            'points' => $question->points,
                            'order_number' => $question->pivot->order_number,
                            'explanation' => $question->explanation,
                            'bloom_level' => $question->bloom_level,
                            'difficulty' => $question->difficulty,
                            'completeness_report' => $this->checkCompleteness($question),
                            'options' => $question->options->map(function ($option) {
                                return [
                                    'database_id' => $option->id,
                                    'external_id' => 'option-' . $option->id,
                                    'text' => $option->option_text,
                                    'is_correct' => $option->is_correct,
                                ];
                            }),
                        ];
                    }),
                ];
            }),
        ];

        return response()->json($exportData);
    }

    /**
     * Audit question completeness.
     */
    private function checkCompleteness($question)
    {
        $report = [];
        if (empty($question->explanation)) $report[] = 'Missing explanation';
        if (empty($question->bloom_level)) $report[] = 'Missing Bloom level';
        if ($question->options->where('is_correct', true)->count() === 0) $report[] = 'Missing correct answer';
        return $report;
    }
}
