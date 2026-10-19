<?php

namespace App\Http\Controllers\Api\V1\Exam;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExamSectionRequest;
use App\Http\Resources\ExamSectionResource;
use App\Models\Exam;
use App\Models\ExamSection;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ExamSectionController extends Controller
{
    /**
     * Store a newly created section for an exam.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $examId
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request, int $examId): JsonResponse
    {
        $exam = Exam::findOrFail($examId);

        // Authorization check: only exam owner or admin can create sections
        $this->authorize('update', $exam);

        // Active exam protection: reject if exam has started attempts
        if ($exam->isOpenForAttempts() && $exam->examAttempts()->where('status', '!=', 'completed')->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot modify exam structure while attempts are in progress.',
            ], 423);
        }

        $validated = $request->validate([
            'heading_style' => 'required|in:part,section,custom',
            'numbering_style' => 'required|in:roman,arabic,none',
            'title' => 'required|string|max:255',
            'instructions' => 'nullable|string',
            'shared_material_type' => 'required|in:none,passage,scenario,table,diagram,other',
            'shared_material_content' => 'nullable|string',
            'media_references' => 'nullable|array',
            'order' => 'required|integer|min:0',
        ]);

        $section = $exam->sections()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Section created successfully.',
            'data' => new ExamSectionResource($section),
        ], 201);
    }

    /**
     * Update the specified section.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $examId
     * @param  int  $sectionId
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, int $examId, int $sectionId): JsonResponse
    {
        $exam = Exam::findOrFail($examId);
        $section = $exam->sections()->findOrFail($sectionId);

        // Authorization check
        $this->authorize('update', $exam);

        // Active exam protection
        if ($exam->isOpenForAttempts() && $exam->examAttempts()->where('status', '!=', 'completed')->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot modify exam structure while attempts are in progress.',
            ], 423);
        }

        $validated = $request->validate([
            'heading_style' => 'sometimes|required|in:part,section,custom',
            'numbering_style' => 'sometimes|required|in:roman,arabic,none',
            'title' => 'sometimes|required|string|max:255',
            'instructions' => 'nullable|string',
            'shared_material_type' => 'sometimes|required|in:none,passage,scenario,table,diagram,other',
            'shared_material_content' => 'nullable|string',
            'media_references' => 'nullable|array',
            'order' => 'sometimes|required|integer|min:0',
        ]);

        $section->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Section updated successfully.',
            'data' => new ExamSectionResource($section),
        ]);
    }

    /**
     * Remove the specified section.
     *
     * @param  int  $examId
     * @param  int  $sectionId
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(int $examId, int $sectionId): JsonResponse
    {
        $exam = Exam::findOrFail($examId);
        $section = $exam->sections()->findOrFail($sectionId);

        // Authorization check
        $this->authorize('update', $exam);

        // Active exam protection
        if ($exam->isOpenForAttempts() && $exam->examAttempts()->where('status', '!=', 'completed')->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot modify exam structure while attempts are in progress.',
            ], 423);
        }

        $section->delete();

        return response()->json([
            'success' => true,
            'message' => 'Section deleted successfully.',
        ]);
    }

    /**
     * Reorder sections for an exam.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $examId
     * @return \Illuminate\Http\JsonResponse
     */
    public function reorder(Request $request, int $examId): JsonResponse
    {
        $exam = Exam::findOrFail($examId);

        // Authorization check
        $this->authorize('update', $exam);

        // Active exam protection
        if ($exam->isOpenForAttempts() && $exam->examAttempts()->where('status', '!=', 'completed')->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot modify exam structure while attempts are in progress.',
            ], 423);
        }

        $validated = $request->validate([
            'section_orders' => 'required|array',
            'section_orders.*.section_id' => 'required|integer|exists:exam_sections,id',
            'section_orders.*.order' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($validated, $exam) {
            foreach ($validated['section_orders'] as $item) {
                $section = $exam->sections()->findOrFail($item['section_id']);
                $section->order = $item['order'];
                $section->save();
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Sections reordered successfully.',
        ]);
    }

    /**
     * Add a question to a section.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $sectionId
     * @return \Illuminate\Http\JsonResponse
     */
    public function addQuestion(Request $request, int $sectionId): JsonResponse
    {
        $section = ExamSection::findOrFail($sectionId);
        $exam = $section->exam;

        // Authorization check
        $this->authorize('update', $exam);

        // Active exam protection
        if ($exam->isOpenForAttempts() && $exam->examAttempts()->where('status', '!=', 'completed')->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot modify exam structure while attempts are in progress.',
            ], 423);
        }

        $validated = $request->validate([
            'question_id' => 'required|integer|exists:questions,id',
            'order' => 'required|integer|min:0',
        ]);

        // Check if question is already in this section
        if ($section->questions()->where('question_id', $validated['question_id'])->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Question is already in this section.',
            ], 422);
        }

        // Check if question is already in another section of this exam or standalone
        $existingInExam = DB::table('section_questions as sq')
            ->join('exam_sections as es', 'sq.section_id', '=', 'es.id')
            ->where('es.exam_id', $exam->id)
            ->where('sq.question_id', $validated['question_id'])
            ->exists();

        $existingStandalone = DB::table('exam_questions')
            ->where('exam_id', $exam->id)
            ->where('question_id', $validated['question_id'])
            ->exists();

        if ($existingInExam || $existingStandalone) {
            return response()->json([
                'success' => false,
                'message' => 'Question is already associated with this exam. Remove it from its current location first.',
            ], 422);
        }

        $section->questions()->attach($validated['question_id'], ['order' => $validated['order']]);

        return response()->json([
            'success' => true,
            'message' => 'Question added to section successfully.',
        ]);
    }

    /**
     * Remove a question from a section.
     *
     * @param  int  $sectionId
     * @param  int  $questionId
     * @return \Illuminate\Http\JsonResponse
     */
    public function removeQuestion(int $sectionId, int $questionId): JsonResponse
    {
        $section = ExamSection::findOrFail($sectionId);
        $exam = $section->exam;

        // Authorization check
        $this->authorize('update', $exam);

        // Active exam protection
        if ($exam->isOpenForAttempts() && $exam->examAttempts()->where('status', '!=', 'completed')->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot modify exam structure while attempts are in progress.',
            ], 423);
        }

        $section->questions()->detach($questionId);

        return response()->json([
            'success' => true,
            'message' => 'Question removed from section successfully.',
        ]);
    }

    /**
     * Reorder questions within a section.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $sectionId
     * @return \Illuminate\Http\JsonResponse
     */
    public function reorderQuestions(Request $request, int $sectionId): JsonResponse
    {
        $section = ExamSection::findOrFail($sectionId);
        $exam = $section->exam;

        // Authorization check
        $this->authorize('update', $exam);

        // Active exam protection
        if ($exam->isOpenForAttempts() && $exam->examAttempts()->where('status', '!=', 'completed')->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot modify exam structure while attempts are in progress.',
            ], 423);
        }

        $validated = $request->validate([
            'question_orders' => 'required|array',
            'question_orders.*.question_id' => 'required|integer|exists:questions,id',
            'question_orders.*.order' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($validated, $section) {
            foreach ($validated['question_orders'] as $item) {
                $section->questions()->updateExistingPivot($item['question_id'], ['order' => $item['order']]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Questions reordered successfully.',
        ]);
    }
}
