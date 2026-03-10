<?php

namespace App\Http\Controllers;

use App\Http\Resources\ExamResource;
use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ExamController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $exams = Exam::with(['category', 'creator', 'examQuestions'])->get();
        return ExamResource::collection($exams);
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
            'exam_title' => 'required|string|max:255',
            'exam_type' => 'required|in:normal,gaming',
            'total_time' => 'required|integer|min:1',
            'points_per_question' => 'required|integer|min:1',
            'category_id' => 'required|exists:exam_categories,id',
            'created_by' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $exam = Exam::create($request->all());
        return new ExamResource($exam);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $exam = Exam::with(['category', 'creator', 'examQuestions'])->findOrFail($id);
        return new ExamResource($exam);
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
            'exam_title' => 'sometimes|required|string|max:255',
            'exam_type' => 'sometimes|required|in:normal,gaming',
            'total_time' => 'sometimes|required|integer|min:1',
            'points_per_question' => 'sometimes|required|integer|min:1',
            'category_id' => 'sometimes|required|exists:exam_categories,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $exam = Exam::findOrFail($id);
        $exam->update($request->all());
        
        return new ExamResource($exam);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $exam = Exam::findOrFail($id);
        $exam->delete();

        return response()->json(['message' => 'Exam deleted successfully']);
    }

    /**
     * Get exams by category.
     *
     * @param  int  $categoryId
     * @return \Illuminate\Http\Response
     */
    public function getByCategory($categoryId)
    {
        $validator = Validator::make(['category_id' => $categoryId], [
            'category_id' => 'required|exists:exam_categories,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $exams = Exam::where('category_id', $categoryId)
            ->with(['category', 'creator', 'examQuestions'])
            ->orderBy('created_at', 'desc')
            ->get();

        return ExamResource::collection($exams);
    }

    /**
     * Get exams by type.
     *
     * @param  string  $type
     * @return \Illuminate\Http\Response
     */
    public function getByType($type)
    {
        $validator = Validator::make(['exam_type' => $type], [
            'exam_type' => 'required|in:normal,gaming',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $exams = Exam::where('exam_type', $type)
            ->with(['category', 'creator', 'examQuestions'])
            ->orderBy('created_at', 'desc')
            ->get();

        return ExamResource::collection($exams);
    }

    /**
     * Get exams with statistics.
     *
     * @return \Illuminate\Http\Response
     */
    public function getWithStatistics()
    {
        $exams = Exam::withCount(['examQuestions', 'examAttempts'])
            ->with(['category', 'creator'])
            ->orderBy('created_at', 'desc')
            ->get();

        return ExamResource::collection($exams);
    }

    /**
     * Search exams by title.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'query' => 'required|string|min:2',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $exams = Exam::where('exam_title', 'like', '%' . $request->query . '%')
            ->with(['category', 'creator', 'examQuestions'])
            ->orderBy('created_at', 'desc')
            ->get();

        return ExamResource::collection($exams);
    }

    /**
     * Get exams with full details including questions.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getWithQuestions($id)
    {
        $exam = Exam::with([
            'category', 
            'creator', 
            'examQuestions.question',
            'examQuestions.question.questionOptions'
        ])->findOrFail($id);

        return new ExamResource($exam);
    }

    /**
     * Get available exams for students.
     *
     * @return \Illuminate\Http\Response
     */
    public function getAvailableExams()
    {
        $exams = Exam::with(['category', 'creator', 'examQuestions'])
            ->withCount(['examQuestions'])
            ->orderBy('created_at', 'desc')
            ->get();

        return ExamResource::collection($exams);
    }

    /**
     * Get exam dashboard overview.
     *
     * @return \Illuminate\Http\Response
     */
    public function getDashboardOverview()
    {
        $totalExams = Exam::count();
        $examsByType = Exam::select('exam_type')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('exam_type')
            ->get();

        $examsByCategory = Exam::select('category_id')
            ->selectRaw('COUNT(*) as count')
            ->with(['category:id,name'])
            ->groupBy('category_id')
            ->get();

        $recentExams = Exam::with(['category', 'creator'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $popularExams = Exam::withCount(['examAttempts'])
            ->with(['category', 'creator'])
            ->orderBy('exam_attempts_count', 'desc')
            ->limit(5)
            ->get();

        return response()->json([
            'total_exams' => $totalExams,
            'exams_by_type' => $examsByType,
            'exams_by_category' => $examsByCategory,
            'recent_exams' => ExamResource::collection($recentExams),
            'popular_exams' => ExamResource::collection($popularExams),
        ]);
    }

    /**
     * Get exam performance statistics.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getPerformanceStatistics($id)
    {
        $exam = Exam::findOrFail($id);
        
        $totalAttempts = \App\Models\ExamAttempt::where('exam_id', $id)->count();
        $averageScore = \App\Models\ExamAttempt::where('exam_id', $id)->avg('score');
        $averageTime = \App\Models\ExamAttempt::where('exam_id', $id)->avg('time_taken');

        return response()->json([
            'exam' => new ExamResource($exam),
            'total_attempts' => $totalAttempts,
            'average_score' => round($averageScore ?? 0, 2),
            'average_time' => round($averageTime ?? 0, 2),
        ]);
    }

    /**
     * Get exams created by a specific user.
     *
     * @param  int  $userId
     * @return \Illuminate\Http\Response
     */
    public function getByCreator($userId)
    {
        $validator = Validator::make(['created_by' => $userId], [
            'created_by' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $exams = Exam::where('created_by', $userId)
            ->with(['category', 'creator', 'examQuestions'])
            ->orderBy('created_at', 'desc')
            ->get();

        return ExamResource::collection($exams);
    }

    /**
     * Get exams with question count filtering.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getByQuestionCount(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'min_questions' => 'nullable|integer|min:0',
            'max_questions' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $query = Exam::with(['category', 'creator', 'examQuestions'])
            ->withCount('examQuestions');

        if ($request->has('min_questions')) {
            $query->having('exam_questions_count', '>=', $request->min_questions);
        }

        if ($request->has('max_questions')) {
            $query->having('exam_questions_count', '<=', $request->max_questions);
        }

        $exams = $query->orderBy('exam_questions_count', 'desc')->get();

        return ExamResource::collection($exams);
    }
}
