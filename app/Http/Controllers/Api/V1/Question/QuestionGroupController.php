<?php

namespace App\Http\Controllers\Api\V1\Question;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\QuestionGroup;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class QuestionGroupController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = QuestionGroup::query();

        if ($request->has('exam_id')) {
            $query->where('exam_id', $request->exam_id);
        }

        $groups = $query->orderBy('order_index')->get();
        return $this->successResponse($groups, 'Question groups retrieved successfully');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'exam_id' => 'required|exists:exams,id',
            'title' => 'required|string',
            'description' => 'nullable|string',
            'order_index' => 'nullable|integer',
            'heading_style' => 'nullable|string',
            'numbering_style' => 'nullable|string',
            'passage_id' => 'nullable|exists:passages,id',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $group = QuestionGroup::create($request->all());
        return $this->createdResponse($group, 'Question group created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(QuestionGroup $questionGroup): JsonResponse
    {
        return $this->successResponse($questionGroup->load(['questions', 'instructions']), 'Question group retrieved successfully');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, QuestionGroup $questionGroup): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'exam_id' => 'nullable|exists:exams,id',
            'title' => 'nullable|string',
            'description' => 'nullable|string',
            'order_index' => 'nullable|integer',
            'heading_style' => 'nullable|string',
            'numbering_style' => 'nullable|string',
            'passage_id' => 'nullable|exists:passages,id',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $questionGroup->update($request->all());
        return $this->successResponse($questionGroup, 'Question group updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(QuestionGroup $questionGroup): JsonResponse
    {
        $questionGroup->delete();
        return $this->noContentResponse('Question group deleted successfully');
    }
}