<?php

namespace App\Http\Controllers;

use App\Http\Resources\DailyQuizQuestionResource;
use App\Models\DailyQuizQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DailyQuizQuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $quizQuestions = DailyQuizQuestion::with(['dailyQuiz', 'question'])->get();
        return DailyQuizQuestionResource::collection($quizQuestions);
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
            'quiz_id' => 'required|exists:daily_quizzes,id',
            'question_id' => 'required|exists:questions,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $quizQuestion = DailyQuizQuestion::create($request->all());
        return new DailyQuizQuestionResource($quizQuestion);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $quizQuestion = DailyQuizQuestion::with(['dailyQuiz', 'question'])->findOrFail($id);
        return new DailyQuizQuestionResource($quizQuestion);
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
            'quiz_id' => 'sometimes|required|exists:daily_quizzes,id',
            'question_id' => 'sometimes|required|exists:questions,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $quizQuestion = DailyQuizQuestion::findOrFail($id);
        $quizQuestion->update($request->all());
        
        return new DailyQuizQuestionResource($quizQuestion);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $quizQuestion = DailyQuizQuestion::findOrFail($id);
        $quizQuestion->delete();

        return response()->json(['message' => 'Daily quiz question deleted successfully']);
    }

    /**
     * Get questions for a specific daily quiz.
     *
     * @param  int  $quizId
     * @return \Illuminate\Http\Response
     */
    public function getQuizQuestions($quizId)
    {
        $validator = Validator::make(['quiz_id' => $quizId], [
            'quiz_id' => 'required|exists:daily_quizzes,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $quizQuestions = DailyQuizQuestion::where('quiz_id', $quizId)
            ->with(['dailyQuiz', 'question.questionOptions'])
            ->orderBy('id', 'asc')
            ->get();

        return DailyQuizQuestionResource::collection($quizQuestions);
    }

    /**
     * Get daily quiz questions with full question details.
     *
     * @param  int  $quizId
     * @return \Illuminate\Http\Response
     */
    public function getQuizQuestionsWithDetails($quizId)
    {
        $validator = Validator::make(['quiz_id' => $quizId], [
            'quiz_id' => 'required|exists:daily_quizzes,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $quizQuestions = DailyQuizQuestion::where('quiz_id', $quizId)
            ->with(['dailyQuiz', 'question.questionOptions', 'question.topic'])
            ->orderBy('id', 'asc')
            ->get();

        return DailyQuizQuestionResource::collection($quizQuestions);
    }

    /**
     * Add multiple questions to a daily quiz.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function batchAddQuestions(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'quiz_id' => 'required|exists:daily_quizzes,id',
            'question_ids' => 'required|array|min:1',
            'question_ids.*' => 'required|exists:questions,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $addedQuestions = [];
        foreach ($request->question_ids as $questionId) {
            // Check if question already exists in this quiz
            $exists = DailyQuizQuestion::where('quiz_id', $request->quiz_id)
                ->where('question_id', $questionId)
                ->exists();

            if (!$exists) {
                $quizQuestion = DailyQuizQuestion::create([
                    'quiz_id' => $request->quiz_id,
                    'question_id' => $questionId,
                ]);
                $addedQuestions[] = new DailyQuizQuestionResource($quizQuestion);
            }
        }

        return response()->json([
            'message' => 'Questions added to daily quiz successfully',
            'added_questions' => $addedQuestions,
            'total_added' => count($addedQuestions),
        ]);
    }

    /**
     * Remove multiple questions from a daily quiz.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function batchRemoveQuestions(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'quiz_id' => 'required|exists:daily_quizzes,id',
            'question_ids' => 'required|array|min:1',
            'question_ids.*' => 'required|exists:questions,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $deletedCount = DailyQuizQuestion::where('quiz_id', $request->quiz_id)
            ->whereIn('question_id', $request->question_ids)
            ->delete();

        return response()->json([
            'message' => 'Questions removed from daily quiz successfully',
            'deleted_count' => $deletedCount,
        ]);
    }

    /**
     * Get daily quiz question statistics.
     *
     * @param  int  $quizId
     * @return \Illuminate\Http\Response
     */
    public function getQuizQuestionStatistics($quizId)
    {
        $validator = Validator::make(['quiz_id' => $quizId], [
            'quiz_id' => 'required|exists:daily_quizzes,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $totalQuestions = DailyQuizQuestion::where('quiz_id', $quizId)->count();
        
        $questionsByType = DailyQuizQuestion::where('quiz_id', $quizId)
            ->join('questions', 'daily_quiz_questions.question_id', '=', 'questions.id')
            ->select('questions.question_type')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('questions.question_type')
            ->get();

        $questionsByTopic = DailyQuizQuestion::where('quiz_id', $quizId)
            ->join('questions', 'daily_quiz_questions.question_id', '=', 'questions.id')
            ->join('topics', 'questions.topic_id', '=', 'topics.id')
            ->select('topics.subject', 'topics.topic_name')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('topics.id', 'topics.subject', 'topics.topic_name')
            ->get();

        return response()->json([
            'total_questions' => $totalQuestions,
            'questions_by_type' => $questionsByType,
            'questions_by_topic' => $questionsByTopic,
        ]);
    }

    /**
     * Reorder questions in a daily quiz.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function reorderQuestions(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'quiz_id' => 'required|exists:daily_quizzes,id',
            'question_orders' => 'required|array|min:1',
            'question_orders.*.question_id' => 'required|exists:questions,id',
            'question_orders.*.order' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $updatedCount = 0;
        foreach ($request->question_orders as $orderData) {
            $updated = DailyQuizQuestion::where('quiz_id', $request->quiz_id)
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
}
