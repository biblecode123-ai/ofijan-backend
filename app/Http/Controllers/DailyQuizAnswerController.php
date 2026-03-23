<?php

namespace App\Http\Controllers;

use App\Http\Resources\DailyQuizAnswerResource;
use App\Models\DailyQuizAnswer;
use App\Models\StudentActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DailyQuizAnswerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $answers = DailyQuizAnswer::with(['student', 'dailyQuiz', 'dailyQuizQuestion', 'questionOption'])->get();
        return DailyQuizAnswerResource::collection($answers);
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
            'student_id' => 'required|exists:users,id',
            'quiz_id' => 'required|exists:daily_quizzes,id',
            'question_id' => 'required|exists:daily_quiz_questions,id',
            'selected_option_id' => 'required|exists:question_options,id',
            'answer_text' => 'nullable|string',
            'is_correct' => 'boolean',
            'time_taken' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $answer = DailyQuizAnswer::create($request->all());
        return new DailyQuizAnswerResource($answer);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $answer = DailyQuizAnswer::with(['student', 'dailyQuiz', 'dailyQuizQuestion', 'questionOption'])->findOrFail($id);
        return new DailyQuizAnswerResource($answer);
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
            'student_id' => 'sometimes|required|exists:users,id',
            'quiz_id' => 'sometimes|required|exists:daily_quizzes,id',
            'question_id' => 'sometimes|required|exists:daily_quiz_questions,id',
            'selected_option_id' => 'sometimes|required|exists:question_options,id',
            'answer_text' => 'nullable|string',
            'is_correct' => 'boolean',
            'time_taken' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $answer = DailyQuizAnswer::findOrFail($id);
        $answer->update($request->all());
        
        return new DailyQuizAnswerResource($answer);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $answer = DailyQuizAnswer::findOrFail($id);
        $answer->delete();

        return response()->json(['message' => 'Daily quiz answer deleted successfully']);
    }

    /**
     * Get answers for a specific student.
     *
     * @param  int  $studentId
     * @return \Illuminate\Http\Response
     */
    public function getStudentAnswers($studentId)
    {
        $validator = Validator::make(['student_id' => $studentId], [
            'student_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $answers = DailyQuizAnswer::where('student_id', $studentId)
            ->with(['dailyQuiz', 'dailyQuizQuestion', 'questionOption'])
            ->orderBy('created_at', 'desc')
            ->get();

        return DailyQuizAnswerResource::collection($answers);
    }

    /**
     * Get current authenticated user's daily quiz answers.
     * Secured endpoint - prevents IDOR vulnerability.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getMyAnswers(Request $request)
    {
        $user = $request->user();
        
        $answers = DailyQuizAnswer::where('student_id', $user->id)
            ->with(['dailyQuiz', 'dailyQuizQuestion', 'questionOption'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => DailyQuizAnswerResource::collection($answers),
            'message' => 'Your daily quiz answers retrieved successfully'
        ]);
    }

    /**
     * Get answers for a specific daily quiz.
     *
     * @param  int  $quizId
     * @return \Illuminate\Http\Response
     */
    public function getQuizAnswers($quizId)
    {
        $validator = Validator::make(['quiz_id' => $quizId], [
            'quiz_id' => 'required|exists:daily_quizzes,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $answers = DailyQuizAnswer::where('quiz_id', $quizId)
            ->with(['student', 'dailyQuizQuestion', 'questionOption'])
            ->orderBy('created_at', 'desc')
            ->get();

        return DailyQuizAnswerResource::collection($answers);
    }

    /**
     * Get answers for a specific question in a daily quiz.
     *
     * @param  int  $questionId
     * @return \Illuminate\Http\Response
     */
    public function getQuestionAnswers($questionId)
    {
        $validator = Validator::make(['question_id' => $questionId], [
            'question_id' => 'required|exists:daily_quiz_questions,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $answers = DailyQuizAnswer::where('question_id', $questionId)
            ->with(['student', 'dailyQuiz', 'questionOption'])
            ->orderBy('created_at', 'desc')
            ->get();

        return DailyQuizAnswerResource::collection($answers);
    }

    /**
     * Get daily quiz performance statistics.
     *
     * @param  int  $quizId
     * @return \Illuminate\Http\Response
     */
    public function getQuizStatistics($quizId)
    {
        $validator = Validator::make(['quiz_id' => $quizId], [
            'quiz_id' => 'required|exists:daily_quizzes,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $totalAnswers = DailyQuizAnswer::where('quiz_id', $quizId)->count();
        $correctAnswers = DailyQuizAnswer::where('quiz_id', $quizId)->where('is_correct', true)->count();
        $averageTime = DailyQuizAnswer::where('quiz_id', $quizId)->avg('time_taken');
        
        $answersByOption = DailyQuizAnswer::where('quiz_id', $quizId)
            ->select('selected_option_id')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('selected_option_id')
            ->with(['questionOption:id,option_text,is_correct'])
            ->get();

        $participatingStudents = DailyQuizAnswer::where('quiz_id', $quizId)
            ->distinct('student_id')
            ->count('student_id');

        return response()->json([
            'total_answers' => $totalAnswers,
            'correct_answers' => $correctAnswers,
            'accuracy_rate' => $totalAnswers > 0 ? round(($correctAnswers / $totalAnswers) * 100, 2) : 0,
            'average_time' => round($averageTime ?? 0, 2),
            'participating_students' => $participatingStudents,
            'answers_by_option' => $answersByOption,
        ]);
    }

    /**
     * Batch submit answers for a daily quiz.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function batchSubmit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:users,id',
            'quiz_id' => 'required|exists:daily_quizzes,id',
            'answers' => 'required|array|min:1',
            'answers.*.question_id' => 'required|exists:daily_quiz_questions,id',
            'answers.*.selected_option_id' => 'required|exists:question_options,id',
            'answers.*.answer_text' => 'nullable|string',
            'answers.*.time_taken' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $submittedAnswers = [];
        foreach ($request->answers as $answerData) {
            $answerData['student_id'] = $request->student_id;
            $answerData['quiz_id'] = $request->quiz_id;
            $answerData['is_correct'] = $this->checkAnswerCorrectness($answerData['selected_option_id']);
            
            $answer = DailyQuizAnswer::create($answerData);
            $submittedAnswers[] = new DailyQuizAnswerResource($answer);
        }

        // Log to Activity Log (once for the whole quiz)
        StudentActivityLog::create([
            'student_id' => $request->student_id,
            'activity_type' => 'quiz_submit',
            'description' => 'Completed a daily quiz session',
            'reference_id' => $request->quiz_id,
        ]);

        return response()->json([
            'message' => 'Daily quiz answers submitted successfully',
            'answers' => $submittedAnswers,
        ]);
    }

    /**
     * Check if the selected option is correct.
     *
     * @param  int  $optionId
     * @return bool
     */
    private function checkAnswerCorrectness($optionId)
    {
        $option = \App\Models\QuestionOption::find($optionId);
        return $option ? $option->is_correct : false;
    }
}
