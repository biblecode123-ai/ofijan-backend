<?php

namespace App\Http\Controllers;

use App\Http\Resources\ExamQuestionResource;
use App\Models\ExamQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ExamQuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $examQuestions = ExamQuestion::with(['exam', 'question'])->get();
        return ExamQuestionResource::collection($examQuestions);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'exam_id' => 'required|exists:exams,id',
            'question_id' => 'required|exists:questions,id',
            'order_number' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $examQuestion = ExamQuestion::create($request->all());
        return new ExamQuestionResource($examQuestion);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $examQuestion = ExamQuestion::with(['exam', 'question'])->findOrFail($id);
        return new ExamQuestionResource($examQuestion);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'exam_id' => 'sometimes|required|exists:exams,id',
            'question_id' => 'sometimes|required|exists:questions,id',
            'order_number' => 'sometimes|required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $examQuestion = ExamQuestion::findOrFail($id);
        $examQuestion->update($request->all());
        
        return new ExamQuestionResource($examQuestion);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $examQuestion = ExamQuestion::findOrFail($id);
        $examQuestion->delete();

        return response()->json(['message' => 'Exam question deleted successfully']);
    }

    /**
     * Get questions for a specific exam.
     *
     * @param  int  $examId
     * @return \Illuminate\Http\Response
     */
    public function getExamQuestions($examId)
    {
        $validator = Validator::make(['exam_id' => $examId], [
            'exam_id' => 'required|exists:exams,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $examQuestions = ExamQuestion::where('exam_id', $examId)
            ->with(['exam', 'question.options'])
            ->orderBy('order_number', 'asc')
            ->get();

        return ExamQuestionResource::collection($examQuestions);
    }

    /**
     * Get exam questions with full question details.
     *
     * @param  int  $examId
     * @return \Illuminate\Http\Response
     */
    public function getExamQuestionsWithDetails($examId)
    {
        $validator = Validator::make(['exam_id' => $examId], [
            'exam_id' => 'required|exists:exams,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $examQuestions = ExamQuestion::where('exam_id', $examId)
            ->with(['exam', 'question.options', 'question.topic'])
            ->orderBy('order_number', 'asc')
            ->get();

        return ExamQuestionResource::collection($examQuestions);
    }

    /**
     * Add multiple questions to an exam.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function batchAddQuestions(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'exam_id' => 'required|exists:exams,id',
            'question_ids' => 'required|array|min:1',
            'question_ids.*' => 'required|exists:questions,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $addedQuestions = [];
        $orderNumber = ExamQuestion::where('exam_id', $request->exam_id)->max('order_number') ?? 0;

        foreach ($request->question_ids as $index => $questionId) {
            // Check if question already exists in this exam
            $exists = ExamQuestion::where('exam_id', $request->exam_id)
                ->where('question_id', $questionId)
                ->exists();

            if (!$exists) {
                $examQuestion = ExamQuestion::create([
                    'exam_id' => $request->exam_id,
                    'question_id' => $questionId,
                    'order_number' => $orderNumber + $index + 1,
                ]);
                $addedQuestions[] = new ExamQuestionResource($examQuestion);
            }
        }

        return response()->json([
            'message' => 'Questions added to exam successfully',
            'added_questions' => $addedQuestions,
            'total_added' => count($addedQuestions),
        ]);
    }

    /**
     * Remove multiple questions from an exam.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function batchRemoveQuestions(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'exam_id' => 'required|exists:exams,id',
            'question_ids' => 'required|array|min:1',
            'question_ids.*' => 'required|exists:questions,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $deletedCount = ExamQuestion::where('exam_id', $request->exam_id)
            ->whereIn('question_id', $request->question_ids)
            ->delete();

        // Reorder remaining questions
        $this->reorderExamQuestions($request->exam_id);

        return response()->json([
            'message' => 'Questions removed from exam successfully',
            'deleted_count' => $deletedCount,
        ]);
    }

    /**
     * Reorder questions in an exam.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function reorderQuestions(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'exam_id' => 'required|exists:exams,id',
            'question_orders' => 'required|array|min:1',
            'question_orders.*.question_id' => 'required|exists:questions,id',
            'question_orders.*.order' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $updatedCount = 0;
        foreach ($request->question_orders as $orderData) {
            $updated = ExamQuestion::where('exam_id', $request->exam_id)
                ->where('question_id', $orderData['question_id'])
                ->update(['order_number' => $orderData['order']]);
            
            if ($updated) {
                $updatedCount++;
            }
        }

        return response()->json([
            'message' => 'Questions reordered successfully',
            'updated_count' => $updatedCount,
        ]);
    }

    /**
     * Get exam question statistics.
     *
     * @param  int  $examId
     * @return \Illuminate\Http\Response
     */
    public function getExamQuestionStatistics($examId)
    {
        $validator = Validator::make(['exam_id' => $examId], [
            'exam_id' => 'required|exists:exams,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $totalQuestions = ExamQuestion::where('exam_id', $examId)->count();
        
        $questionsByType = ExamQuestion::where('exam_id', $examId)
            ->join('questions', 'exam_questions.question_id', '=', 'questions.id')
            ->select('questions.question_type')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('questions.question_type')
            ->get();

        $questionsByTopic = ExamQuestion::where('exam_id', $examId)
            ->join('questions', 'exam_questions.question_id', '=', 'questions.id')
            ->join('topics', 'questions.topic_id', '=', 'topics.id')
            ->select('topics.subject', 'topics.topic_name')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('topics.id', 'topics.subject', 'topics.topic_name')
            ->get();

        $questionsByDifficulty = ExamQuestion::where('exam_id', $examId)
            ->join('questions', 'exam_questions.question_id', '=', 'questions.id')
            ->select('questions.topic_id')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('questions.topic_id')
            ->get();

        return response()->json([
            'total_questions' => $totalQuestions,
            'questions_by_type' => $questionsByType,
            'questions_by_topic' => $questionsByTopic,
            'questions_by_topic_count' => $questionsByDifficulty,
        ]);
    }

    /**
     * Get questions that are not in a specific exam.
     *
     * @param  int  $examId
     * @return \Illuminate\Http\Response
     */
    public function getAvailableQuestions($examId)
    {
        $validator = Validator::make(['exam_id' => $examId], [
            'exam_id' => 'required|exists:exams,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $exam = \App\Models\Exam::findOrFail($examId);
        
        $availableQuestions = \App\Models\Question::whereHas('topic', function ($query) use ($exam) {
            $query->where('category_id', $exam->category_id);
        })
            ->whereNotIn('id', function ($query) use ($examId) {
                $query->select('question_id')
                    ->from('exam_questions')
                    ->where('exam_id', $examId);
            })
            ->with(['topic', 'options'])
            ->get();

        return response()->json([
            'available_questions' => $availableQuestions,
            'total_available' => $availableQuestions->count(),
        ]);
    }

    /**
     * Duplicate questions from one exam to another.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function duplicateQuestions(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'source_exam_id' => 'required|exists:exams,id',
            'target_exam_id' => 'required|exists:exams,id|different:source_exam_id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $sourceQuestions = ExamQuestion::where('exam_id', $request->source_exam_id)
            ->orderBy('order_number', 'asc')
            ->get();

        $duplicatedCount = 0;
        foreach ($sourceQuestions as $sourceQuestion) {
            // Check if question already exists in target exam
            $exists = ExamQuestion::where('exam_id', $request->target_exam_id)
                ->where('question_id', $sourceQuestion->question_id)
                ->exists();

            if (!$exists) {
                ExamQuestion::create([
                    'exam_id' => $request->target_exam_id,
                    'question_id' => $sourceQuestion->question_id,
                    'order_number' => $sourceQuestion->order_number,
                ]);
                $duplicatedCount++;
            }
        }

        return response()->json([
            'message' => 'Questions duplicated successfully',
            'duplicated_count' => $duplicatedCount,
            'total_source_questions' => $sourceQuestions->count(),
        ]);
    }

    /**
     * Helper method to reorder exam questions after deletion.
     *
     * @param  int  $examId
     * @return void
     */
    private function reorderExamQuestions($examId)
    {
        $questions = ExamQuestion::where('exam_id', $examId)
            ->orderBy('order_number', 'asc')
            ->get();

        foreach ($questions as $index => $question) {
            $question->update(['order_number' => $index + 1]);
        }
    }
}
