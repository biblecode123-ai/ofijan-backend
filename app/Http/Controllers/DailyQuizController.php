<?php

namespace App\Http\Controllers;

use App\Http\Resources\DailyQuizResource;
use App\Models\DailyQuiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DailyQuizController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $quizzes = DailyQuiz::with(['category', 'topic', 'creator', 'dailyQuizQuestions'])->get();
        return DailyQuizResource::collection($quizzes);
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
            'quiz_date' => 'required|date',
            'number_of_questions' => 'required|integer|min:1',
            'category_id' => 'required|exists:exam_categories,id',
            'topic_id' => 'nullable|exists:topics,id',
            'created_by' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $quiz = DailyQuiz::create($request->all());
        return new DailyQuizResource($quiz);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $quiz = DailyQuiz::with(['category', 'topic', 'creator', 'dailyQuizQuestions'])->findOrFail($id);
        return new DailyQuizResource($quiz);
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
            'quiz_date' => 'sometimes|required|date',
            'number_of_questions' => 'sometimes|required|integer|min:1',
            'category_id' => 'sometimes|required|exists:exam_categories,id',
            'topic_id' => 'nullable|exists:topics,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $quiz = DailyQuiz::findOrFail($id);
        $quiz->update($request->all());
        
        return new DailyQuizResource($quiz);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $quiz = DailyQuiz::findOrFail($id);
        $quiz->delete();

        return response()->json(['message' => 'Daily quiz deleted successfully']);
    }

    /**
     * Get active daily quizzes for today.
     *
     * @return \Illuminate\Http\Response
     */
    public function getTodayQuizzes()
    {
        $today = now()->format('Y-m-d');
        $quizzes = DailyQuiz::where('quiz_date', $today)
            ->with(['category', 'topic', 'creator', 'dailyQuizQuestions'])
            ->get();

        return DailyQuizResource::collection($quizzes);
    }

    /**
     * Get quizzes by date range.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getQuizzesByDateRange(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $quizzes = DailyQuiz::whereBetween('quiz_date', [$request->start_date, $request->end_date])
            ->with(['category', 'topic', 'creator', 'dailyQuizQuestions'])
            ->orderBy('quiz_date', 'desc')
            ->get();

        return DailyQuizResource::collection($quizzes);
    }

    /**
     * Get quizzes by category.
     *
     * @param  int  $categoryId
     * @return \Illuminate\Http\Response
     */
    public function getQuizzesByCategory($categoryId)
    {
        $validator = Validator::make(['category_id' => $categoryId], [
            'category_id' => 'required|exists:exam_categories,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $quizzes = DailyQuiz::where('category_id', $categoryId)
            ->with(['category', 'topic', 'creator', 'dailyQuizQuestions'])
            ->orderBy('quiz_date', 'desc')
            ->get();

        return DailyQuizResource::collection($quizzes);
    }

    /**
     * Get quizzes by topic.
     *
     * @param  int  $topicId
     * @return \Illuminate\Http\Response
     */
    public function getQuizzesByTopic($topicId)
    {
        $validator = Validator::make(['topic_id' => $topicId], [
            'topic_id' => 'required|exists:topics,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $quizzes = DailyQuiz::where('topic_id', $topicId)
            ->with(['category', 'topic', 'creator', 'dailyQuizQuestions'])
            ->orderBy('quiz_date', 'desc')
            ->get();

        return DailyQuizResource::collection($quizzes);
    }

    /**
     * Get daily quiz statistics.
     *
     * @return \Illuminate\Http\Response
     */
    public function getStatistics()
    {
        $totalQuizzes = DailyQuiz::count();
        $todayQuizzes = DailyQuiz::where('quiz_date', now()->format('Y-m-d'))->count();
        $thisMonthQuizzes = DailyQuiz::whereMonth('quiz_date', now()->month)
            ->whereYear('quiz_date', now()->year)
            ->count();
        
        $quizzesByCategory = DailyQuiz::select('category_id')
            ->selectRaw('COUNT(*) as count')
            ->with(['category:id,name'])
            ->groupBy('category_id')
            ->get();

        $recentQuizzes = DailyQuiz::orderBy('quiz_date', 'desc')
            ->with(['category', 'topic', 'creator'])
            ->limit(5)
            ->get();

        return response()->json([
            'total_quizzes' => $totalQuizzes,
            'today_quizzes' => $todayQuizzes,
            'this_month_quizzes' => $thisMonthQuizzes,
            'quizzes_by_category' => $quizzesByCategory,
            'recent_quizzes' => DailyQuizResource::collection($recentQuizzes),
        ]);
    }
}
