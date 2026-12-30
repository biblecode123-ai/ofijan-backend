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
     * Helper to parse data from either multipart file upload or JSON payload.
     */
    private function parseInputData(Request $request): array
    {
        if ($request->hasFile('json_file')) {
            $content = file_get_contents($request->file('json_file')->getRealPath());
            $data = json_decode($content, true);
            if (!is_array($data)) {
                throw new \InvalidArgumentException('Uploaded file is not valid JSON.');
            }
            return $data;
        }

        if ($request->isJson() || $request->header('Content-Type') === 'application/json') {
            $data = $request->json()->all() ?: json_decode($request->getContent(), true);
            if (is_array($data)) {
                return $data;
            }
        }

        // Check if raw string or text field contains json
        if ($request->has('data')) {
            $val = $request->input('data');
            $data = is_string($val) ? json_decode($val, true) : $val;
            if (is_array($data)) return $data;
        }

        return $request->all();
    }

    /**
     * Preview update of existing exams.
     */
    public function previewUpdate(Request $request)
    {
        try {
            $data = $this->parseInputData($request);
            $service = new \App\Services\ExamImportService();
            return response()->json($service->previewUpdate($data));
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Apply update to existing exams.
     */
    public function applyUpdate(Request $request)
    {
        try {
            $data = $this->parseInputData($request);
            $service = new \App\Services\ExamImportService();
            $service->applyUpdate($data);
            return response()->json(['success' => true]);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage(), 'message' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Validate new exam JSON before creation.
     */
    public function validateNew(Request $request)
    {
        try {
            $data = $this->parseInputData($request);
            $service = new \App\Services\ExamImportService();
            // Optional: re-check the file against the department/course chosen in the form.
            $deptId = $request->filled('department_id') && is_numeric($request->input('department_id'))
                ? (int) $request->input('department_id') : null;
            $courseId = $request->filled('course_id') && is_numeric($request->input('course_id'))
                ? (int) $request->input('course_id') : null;
            return response()->json($service->validatePayload($data, $deptId, $courseId));
        } catch (\Exception $e) {
            return response()->json([
                'valid' => false,
                'errors' => [$e->getMessage()],
            ], 200);
        }
    }

    /**
     * Create new exam from JSON with full administrator configuration.
     */
    public function createNew(Request $request)
    {
        try {
            $data = $this->parseInputData($request);

            // The CMS sends configuration in two supported forms:
            // 1) JSON requests: { exam: {...}, questions: [...], config: {...} }
            // 2) Multipart requests: config JSON plus individual form fields.
            // Read the JSON config first, then let explicit multipart fields win.
            $payloadConfig = $data['config'] ?? $request->input('config');
            if (is_string($payloadConfig)) {
                $decodedConfig = json_decode($payloadConfig, true);
                $payloadConfig = is_array($decodedConfig) ? $decodedConfig : [];
            }
            $overrides = is_array($payloadConfig) ? $payloadConfig : [];

            $fields = [
                'exam_title', 'description', 'category_id', 'department_id',
                'course_id', 'academic_year', 'total_time', 'duration_minutes',
                'passing_percentage', 'is_active', 'is_premium', 'audience', 'password', 'instructions'
            ];
            foreach ($fields as $field) {
                if (!$request->has($field) || $request->input($field) === null || $request->input($field) === '') {
                    continue;
                }

                $value = $request->input($field);
                if (in_array($field, ['is_active', 'is_premium'], true)) {
                    // PHP treats the non-empty string "false" as true.
                    // Convert multipart boolean strings before they reach the service.
                    $value = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
                    if ($value === null) {
                        throw new \InvalidArgumentException("{$field} must be true or false.");
                    }
                } elseif ($field === 'instructions' && is_string($value)) {
                    $decodedInstructions = json_decode($value, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decodedInstructions)) {
                        $value = $decodedInstructions;
                    }
                }

                $overrides[$field] = $value;
            }

            $examFields = array_flip($fields);
            $examBase = isset($data['exam']) && is_array($data['exam'])
                ? $data['exam']
                : array_intersect_key($data, $examFields);

            if (!empty($overrides)) {
                // Explicit CMS settings override metadata embedded in the file.
                $data['exam'] = array_merge($examBase, $overrides);
            } elseif (!isset($data['exam']) && !empty($examBase)) {
                $data['exam'] = $examBase;
            }

            $service = new \App\Services\ExamImportService();
            $result = $service->createNewExam($data);

            return response()->json($result, 201);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'message' => 'Failed to create exam from JSON: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create many exams in one request with full rollback on failure.
     */
    public function createMany(Request $request)
    {
        try {
            $data = $this->parseInputData($request);

            $service = new \App\Services\ExamImportService();
            $result = $service->createManyExams($data);

            return response()->json($result, 201);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'message' => 'Failed to create exams from JSON: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Export exams.
     */
    public function export(Request $request)
    {
        $examIds = $request->query('exam_ids');
        if (is_string($examIds)) {
            $examIds = explode(',', $examIds);
        }

        $departmentId = $request->query('department_id');

        $query = Exam::query();
        if (!empty($examIds) && is_array($examIds)) {
            $query->whereIn('id', array_filter(array_map('intval', $examIds)));
        }
        if (!empty($departmentId)) {
            $query->where('department_id', (int)$departmentId);
        }

        $exams = $query->with(['questions.questionOptions', 'category', 'department'])
            ->get();

        $exportData = [
            'schema_version' => '1.0',
            'exported_at' => now()->toISOString(),
            'total_exams' => $exams->count(),
            'exams' => $exams->map(function ($exam) {
                return [
                    'database_id' => $exam->id,
                    'external_id' => 'exam-' . $exam->id,
                    'exam_title' => $exam->exam_title,
                    'name' => $exam->exam_title,
                    'category_id' => $exam->category_id,
                    'category_name' => $exam->category?->name,
                    'department_id' => $exam->department_id,
                    'department_name' => $exam->department?->name,
                    // The exam's curriculum course, so a re-import keeps the link.
                    'course_id' => $exam->course_id,
                    'total_time' => $exam->total_time,
                    'passing_percentage' => $exam->passing_percentage,
                    'is_active' => (bool)$exam->is_active,
                    'is_premium' => (bool)$exam->is_premium,
                    'audience' => $exam->audience,
                    'academic_year' => $exam->academic_year,
                    'description' => $exam->description,
                    'questions' => $exam->questions->map(function ($question) {
                        return [
                            'database_id' => $question->id,
                            'external_id' => 'question-' . $question->id,
                            'question_text' => $question->question_text,
                            'question_type' => $question->question_type,
                            'points' => $question->pivot->points ?? $question->points ?? 1,
                            'marks' => $question->pivot->points ?? $question->points ?? 1,
                            'order_number' => $question->pivot->order_number ?? $question->order_number ?? 0,
                            'explanation' => $question->explanation,
                            'answer' => $question->answer,
                            'domain' => $question->domain,
                            'knowledge_domain' => $question->knowledge_domain,
                            'bloom_level' => $question->bloom_level,
                            'difficulty' => $question->difficulty,
                            // Curriculum placement (so exports show where each question sits).
                            'course_id' => $question->course_id,
                            'chapter_id' => $question->chapter_id,
                            'topic_id' => $question->topic_id,
                            'sub_topic_id' => $question->sub_topic_id,
                            'options' => $question->questionOptions->map(function ($option) {
                                return [
                                    'database_id' => $option->id,
                                    'external_id' => 'option-' . $option->id,
                                    'option_label' => $option->option_label,
                                    'label' => $option->option_label,
                                    'option_text' => $option->option_text,
                                    'text' => $option->option_text,
                                    'is_correct' => (bool)$option->is_correct,
                                ];
                            }),
                        ];
                    }),
                ];
            }),
        ];

        return response()->json($exportData);
    }
}
