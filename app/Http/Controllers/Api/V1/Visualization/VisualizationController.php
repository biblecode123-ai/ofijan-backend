<?php

namespace App\Http\Controllers\Api\V1\Visualization;

use App\Http\Controllers\Api\V1\BaseController;
use App\Jobs\GenerateVisualizationJob;
use App\Models\Question;
use App\Models\SourceDocument;
use App\Services\AIImport\VisualizationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VisualizationController extends BaseController
{
    public function getByQuestion(int $id): JsonResponse
    {
        try {
            $question = Question::with(['options', 'topic', 'chapter', 'course'])
                ->findOrFail($id);

            return $this->successResponse([
                'id' => $question->id,
                'visualization_type' => $question->visualization_type,
                'visualization_data' => $question->visualization_data,
                'visualization_image_prompt' => $question->visualization_image_prompt,
                'visualization_generated' => $question->visualization_generated,
            ]);
        } catch (\Throwable $e) {
            return $this->notFoundResponse('Question not found');
        }
    }

    public function generateForQuestion(int $id): JsonResponse
    {
        try {
            $question = Question::with(['options', 'topic', 'chapter', 'course'])
                ->findOrFail($id);

            $service = new VisualizationService();
            $visualization = $service->generateForQuestion($question);

            return $this->successResponse($visualization, 'Visualization generated successfully');
        } catch (\Throwable $e) {
            return $this->serverErrorResponse('Failed to generate visualization', $e);
        }
    }

    public function batchGenerate(Request $request): JsonResponse
    {
        $request->validate([
            'question_ids' => 'required|array|max:50',
            'question_ids.*' => 'integer|exists:questions,id',
            'async' => 'nullable|boolean',
        ]);

        $questionIds = $request->input('question_ids');
        $async = $request->boolean('async', false);

        if ($async) {
            foreach ($questionIds as $questionId) {
                GenerateVisualizationJob::dispatch($questionId);
            }
            return $this->acceptedResponse(null, 'Visualization generation queued for ' . count($questionIds) . ' questions');
        }

        $questions = Question::with(['options', 'topic', 'chapter', 'course'])
            ->whereIn('id', $questionIds)
            ->get();

        $service = new VisualizationService();
        $results = $service->generateForQuestions($questions);

        return $this->successResponse($results, 'Batch visualization complete');
    }

    public function generateForImport(int $documentId): JsonResponse
    {
        try {
            $document = SourceDocument::findOrFail($documentId);

            $questions = Question::whereHas('exams', function ($query) use ($document) {
                $query->whereIn('exam_id', $document->settings['exam_id'] ?? []);
            })->where('visualization_generated', false)
              ->with(['options', 'topic', 'chapter', 'course'])
              ->limit(50)
              ->get();

            if ($questions->isEmpty()) {
                $questions = Question::where('visualization_generated', false)
                    ->where('created_by', auth()->id())
                    ->with(['options', 'topic', 'chapter', 'course'])
                    ->limit(50)
                    ->get();
            }

            foreach ($questions as $question) {
                GenerateVisualizationJob::dispatch($question->id);
            }

            return $this->acceptedResponse(null, 'Visualization generation queued for ' . $questions->count() . ' imported questions');
        } catch (\Throwable $e) {
            return $this->serverErrorResponse('Failed to queue visualization for import', $e);
        }
    }

    protected function acceptedResponse($data = null, string $message = 'Accepted'): JsonResponse
    {
        return $this->successResponse($data, $message, 202);
    }
}
