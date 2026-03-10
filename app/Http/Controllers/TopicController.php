<?php

namespace App\Http\Controllers;

use App\Http\Resources\TopicResource;
use App\Models\Topic;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\DailyQuiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TopicController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $topics = Topic::with(['category', 'questions', 'dailyQuizzes'])->orderBy('topic_name', 'asc')->get();
        return TopicResource::collection($topics);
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
            'subject' => 'required|string|max:255',
            'topic_name' => 'required|string|max:255|unique:topics,topic_name',
            'category_id' => 'required|exists:exam_categories,id',
            'description' => 'nullable|string|max:1000',
            'difficulty_level' => 'nullable|in:beginner,intermediate,advanced',
            'estimated_hours' => 'nullable|integer|min:1|max:1000',
            'prerequisites' => 'nullable|array',
            'learning_objectives' => 'nullable|array',
            'tags' => 'nullable|array',
            'is_active' => 'boolean',
            'metadata' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $topic = Topic::create($request->all());
        return new TopicResource($topic);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $topic = Topic::with(['category', 'questions', 'dailyQuizzes'])->findOrFail($id);
        return new TopicResource($topic);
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
            'subject' => 'sometimes|required|string|max:255',
            'topic_name' => 'sometimes|required|string|max:255|unique:topics,topic_name,' . $id,
            'category_id' => 'sometimes|required|exists:exam_categories,id',
            'description' => 'nullable|string|max:1000',
            'difficulty_level' => 'nullable|in:beginner,intermediate,advanced',
            'estimated_hours' => 'nullable|integer|min:1|max:1000',
            'prerequisites' => 'nullable|array',
            'learning_objectives' => 'nullable|array',
            'tags' => 'nullable|array',
            'is_active' => 'boolean',
            'metadata' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $topic = Topic::findOrFail($id);
        $topic->update($request->all());
        
        return new TopicResource($topic);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $topic = Topic::findOrFail($id);
        $topic->delete();

        return response()->json(['message' => 'Topic deleted successfully']);
    }

    /**
     * Get topics by category.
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

        $topics = Topic::where('category_id', $categoryId)
            ->with(['category', 'questions', 'dailyQuizzes'])
            ->orderBy('topic_name', 'asc')
            ->get();

        return TopicResource::collection($topics);
    }

    /**
     * Get topics by difficulty level.
     *
     * @param  string  $difficulty
     * @return \Illuminate\Http\Response
     */
    public function getByDifficulty($difficulty)
    {
        $validator = Validator::make(['difficulty_level' => $difficulty], [
            'difficulty_level' => 'required|in:beginner,intermediate,advanced',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $topics = Topic::where('difficulty_level', $difficulty)
            ->with(['category', 'questions', 'dailyQuizzes'])
            ->orderBy('topic_name', 'asc')
            ->get();

        return TopicResource::collection($topics);
    }

    /**
     * Get active topics.
     *
     * @return \Illuminate\Http\Response
     */
    public function getActive()
    {
        $topics = Topic::where('is_active', true)
            ->with(['category', 'questions', 'dailyQuizzes'])
            ->orderBy('topic_name', 'asc')
            ->get();

        return TopicResource::collection($topics);
    }

    /**
     * Get topics by subject.
     *
     * @param  string  $subject
     * @return \Illuminate\Http\Response
     */
    public function getBySubject($subject)
    {
        $validator = Validator::make(['subject' => $subject], [
            'subject' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $topics = Topic::where('subject', $subject)
            ->with(['category', 'questions', 'dailyQuizzes'])
            ->orderBy('topic_name', 'asc')
            ->get();

        return TopicResource::collection($topics);
    }

    /**
     * Search topics.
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

        $topics = Topic::where('topic_name', 'like', '%' . $request->query . '%')
            ->orWhere('subject', 'like', '%' . $request->query . '%')
            ->orWhere('description', 'like', '%' . $request->query . '%')
            ->orWhereHas('category', function ($query) use ($request) {
                $query->where('category_name', 'like', '%' . $request->query . '%');
            })
            ->with(['category', 'questions', 'dailyQuizzes'])
            ->orderBy('topic_name', 'asc')
            ->get();

        return TopicResource::collection($topics);
    }

    /**
     * Get topic statistics.
     *
     * @return \Illuminate\Http\Response
     */
    public function getStatistics()
    {
        $totalTopics = Topic::count();
        $activeTopics = Topic::where('is_active', true)->count();
        $totalQuestions = Question::count();
        $totalQuizzes = DailyQuiz::count();

        $topicsByCategory = Topic::select('category_id')
            ->selectRaw('COUNT(*) as count')
            ->with(['category:id,category_name'])
            ->groupBy('category_id')
            ->get();

        $topicsByDifficulty = Topic::select('difficulty_level')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('difficulty_level')
            ->get();

        $topicsBySubject = Topic::select('subject')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('subject')
            ->limit(10)
            ->get();

        $recentTopics = Topic::with(['category', 'questions', 'dailyQuizzes'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'overview' => [
                'total_topics' => $totalTopics,
                'active_topics' => $activeTopics,
                'total_questions' => $totalQuestions,
                'total_quizzes' => $totalQuizzes,
            ],
            'topics_by_category' => $topicsByCategory,
            'topics_by_difficulty' => $topicsByDifficulty,
            'topics_by_subject' => $topicsBySubject,
            'recent_topics' => TopicResource::collection($recentTopics),
        ]);
    }

    /**
     * Get dashboard overview.
     *
     * @return \Illuminate\Http\Response
     */
    public function getDashboardOverview()
    {
        $totalTopics = Topic::count();
        $todayTopics = Topic::whereDate('created_at', today())->count();
        $activeTopics = Topic::where('is_active', true)->count();
        
        $topicsByCategory = Topic::select('category_id')
            ->selectRaw('COUNT(*) as count')
            ->with(['category:id,category_name'])
            ->groupBy('category_id')
            ->get();

        $topicsByDifficulty = Topic::select('difficulty_level')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('difficulty_level')
            ->get();

        $recentTopics = Topic::with(['category', 'questions', 'dailyQuizzes'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $popularTopics = Topic::with(['category', 'questions', 'dailyQuizzes'])
            ->withCount(['questions', 'dailyQuizzes'])
            ->orderBy('questions_count', 'desc')
            ->limit(5)
            ->get();

        return response()->json([
            'overview' => [
                'total_topics' => $totalTopics,
                'today_topics' => $todayTopics,
                'active_topics' => $activeTopics,
            ],
            'topics_by_category' => $topicsByCategory,
            'topics_by_difficulty' => $topicsByDifficulty,
            'recent_topics' => TopicResource::collection($recentTopics),
            'popular_topics' => TopicResource::collection($popularTopics),
        ]);
    }

    /**
     * Activate a topic.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function activate($id)
    {
        $validator = Validator::make(['id' => $id], [
            'id' => 'required|exists:topics,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $topic = Topic::findOrFail($id);
        $topic->is_active = true;
        $topic->save();

        return response()->json([
            'message' => 'Topic activated successfully',
            'topic' => new TopicResource($topic)
        ]);
    }

    /**
     * Deactivate a topic.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function deactivate($id)
    {
        $validator = Validator::make(['id' => $id], [
            'id' => 'required|exists:topics,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $topic = Topic::findOrFail($id);
        $topic->is_active = false;
        $topic->save();

        return response()->json([
            'message' => 'Topic deactivated successfully',
            'topic' => new TopicResource($topic)
        ]);
    }

    /**
     * Get topics with questions count.
     *
     * @return \Illuminate\Http\Response
     */
    public function getWithQuestionsCount()
    {
        $topics = Topic::with(['category', 'questions', 'dailyQuizzes'])
            ->withCount(['questions', 'dailyQuizzes'])
            ->orderBy('topic_name', 'asc')
            ->get();

        return TopicResource::collection($topics);
    }

    /**
     * Get topics by tags.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getByTags(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tags' => 'required|array',
            'tags.*' => 'string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $topics = Topic::whereJsonContains('tags', $request->tags)
            ->with(['category', 'questions', 'dailyQuizzes'])
            ->orderBy('topic_name', 'asc')
            ->get();

        return TopicResource::collection($topics);
    }

    /**
     * Get topic with detailed analytics.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getWithAnalytics($id)
    {
        $validator = Validator::make(['id' => $id], [
            'id' => 'required|exists:topics,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $topic = Topic::with(['category', 'questions', 'dailyQuizzes'])
            ->withCount(['questions', 'dailyQuizzes'])
            ->findOrFail($id);

        // Get question difficulty distribution
        $questionDifficultyDistribution = Question::where('topic_id', $id)
            ->select('difficulty_level')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('difficulty_level')
            ->get();

        // Get quiz statistics
        $quizStats = DailyQuiz::where('topic_id', $id)
            ->selectRaw('COUNT(*) as total_quizzes')
            ->selectRaw('AVG(score) as average_score')
            ->selectRaw('MAX(score) as highest_score')
            ->first();

        return response()->json([
            'topic' => new TopicResource($topic),
            'analytics' => [
                'question_count' => $topic->questions_count,
                'quiz_count' => $topic->daily_quizzes_count,
                'question_difficulty_distribution' => $questionDifficultyDistribution,
                'quiz_statistics' => [
                    'total_quizzes' => $quizStats->total_quizzes ?? 0,
                    'average_score' => round($quizStats->average_score ?? 0, 2),
                    'highest_score' => $quizStats->highest_score ?? 0,
                ],
                'estimated_completion_time' => $topic->estimated_hours ?? 'Not specified',
                'difficulty_level' => $topic->difficulty_level ?? 'Not specified',
            ],
        ]);
    }
}
