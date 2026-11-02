<?php

namespace App\Http\Controllers\Api\V1\Question;

use App\Http\Controllers\Api\V1\BaseController;
use App\Http\Resources\PassageResource;
use App\Http\Resources\QuestionResource;
use App\Models\Passage;
use App\Models\Question;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PassageController extends BaseController
{
    /**
     * Display a listing of passages created by the authenticated user.
     */
    public function index(Request $request): JsonResponse
    {
        $userId = $request->user()?->id;

        $query = Passage::select('id', 'title', 'content', 'created_by', 'created_at', 'updated_at')
            ->withCount('questions')
            ->orderBy('created_at', 'desc');

        if ($userId) {
            $query->where('created_by', $userId);
        }

        $perPage = (int) $request->input('per_page', 100);
        $passages = $query->paginate($perPage);
            
        return $this->paginatedResponse($passages, 'Passages retrieved successfully');
    }

    /**
     * Get all passages created by the authenticated user (simple list for dropdowns).
     */
    public function listAll(Request $request): JsonResponse
    {
        $userId = $request->user()?->id;

        $query = Passage::select('id', 'title', 'content', 'created_by')
            ->withCount('questions')
            ->orderBy('title', 'asc');

        if ($userId) {
            $query->where('created_by', $userId);
        }

        $passages = $query->get();
        return $this->successResponse($passages, 'Passages retrieved successfully');
    }

    /**
     * Store a newly created passage attributed to the authenticated user.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'content' => 'required|string',
            'question_ids' => 'nullable|array',
            'question_ids.*' => 'exists:questions,id',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        try {
            $result = DB::transaction(function () use ($request) {
                $passage = Passage::create([
                    'title' => $request->title,
                    'content' => $request->content,
                    'created_by' => $request->user()?->id,
                ]);

                if ($request->has('question_ids')) {
                    Question::whereIn('id', $request->question_ids)->update(['passage_id' => $passage->id]);
                }

                return new PassageResource($passage->load('questions'));
            });

            return $this->createdResponse($result, 'Passage created successfully');
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to create passage', $e);
        }
    }

    /**
     * Display the specified passage with its questions.
     */
    public function show($id): JsonResponse
    {
        try {
            $passage = Passage::with(['questions.options', 'questions.topic'])->findOrFail($id);
            return $this->successResponse(new PassageResource($passage), 'Passage retrieved successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Passage not found');
        }
    }

    /**
     * Update the specified passage.
     */
    public function update(Request $request, $id): JsonResponse
    {
        try {
            $passage = Passage::findOrFail($id);
        } catch (\Exception $e) {
            return $this->notFoundResponse('Passage not found');
        }

        $userId = $request->user()?->id;
        if ($userId && $passage->created_by && (int) $passage->created_by !== (int) $userId) {
            return $this->forbiddenResponse('You can only edit passages created by yourself.');
        }

        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'content' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $passage->update($request->only(['title', 'content']));
        
        return $this->successResponse(new PassageResource($passage), 'Passage updated successfully');
    }

    /**
     * Remove the specified passage.
     */
    public function destroy(Request $request, $id): JsonResponse
    {
        try {
            $passage = Passage::findOrFail($id);
            $userId = $request->user()?->id;

            if ($userId && $passage->created_by && (int) $passage->created_by !== (int) $userId) {
                return $this->forbiddenResponse('You can only delete passages created by yourself.');
            }

            $passage->delete();
            return $this->noContentResponse('Passage deleted successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Passage not found');
        }
    }

    /**
     * Get only questions for a specific passage.
     */
    public function getQuestions($id): JsonResponse
    {
        try {
            $passage = Passage::findOrFail($id);
            $questions = $passage->questions()->with(['options', 'topic'])->get();
            return $this->successResponse(QuestionResource::collection($questions), 'Passage questions retrieved successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Passage not found');
        }
    }
}
