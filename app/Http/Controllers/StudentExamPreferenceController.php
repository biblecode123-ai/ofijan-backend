<?php

namespace App\Http\Controllers;

use App\Http\Resources\StudentExamPreferenceResource;
use App\Models\StudentExamPreference;
use App\Models\User;
use App\Models\ExamCategory;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentExamPreferenceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $examPreferences = StudentExamPreference::with(['student', 'category', 'topic'])->orderBy('created_at', 'desc')->get();
        return StudentExamPreferenceResource::collection($examPreferences);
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
            'exam_category_id' => 'nullable|exists:exam_categories,id',
            'topic_id' => 'nullable|exists:topics,id',
            'preferred_difficulty' => 'nullable|in:easy,medium,hard',
            'preferred_time_limit' => 'nullable|integer|min:1|max:300',
            'preferred_question_count' => 'nullable|integer|min:1|max:100',
            'preferred_exam_type' => 'nullable|in:practice,competitive,assessment',
            'notification_preferences' => 'nullable|array',
            'study_reminder_time' => 'nullable|string|max:50',
            'auto_submit_enabled' => 'boolean',
            'show_hints_enabled' => 'boolean',
            'allow_review_enabled' => 'boolean',
            'randomize_questions_enabled' => 'boolean',
            'metadata' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Validate that at least one category or topic is provided
        if (!$request->has('exam_category_id') && !$request->has('topic_id')) {
            return response()->json(['errors' => ['Either exam_category_id or topic_id is required']], 422);
        }

        // Check if preference already exists for this student and combination
        $existingPreference = StudentExamPreference::where('student_id', $request->student_id)
            ->where('exam_category_id', $request->exam_category_id)
            ->where('topic_id', $request->topic_id)
            ->first();

        if ($existingPreference) {
            return response()->json([
                'message' => 'Preference already exists for this student and category/topic combination',
                'existing_preference' => new StudentExamPreferenceResource($existingPreference)
            ], 422);
        }

        $examPreference = StudentExamPreference::create($request->all());
        return new StudentExamPreferenceResource($examPreference);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $examPreference = StudentExamPreference::with(['student', 'category', 'topic'])->findOrFail($id);
        return new StudentExamPreferenceResource($examPreference);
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
            'exam_category_id' => 'nullable|exists:exam_categories,id',
            'topic_id' => 'nullable|exists:topics,id',
            'preferred_difficulty' => 'nullable|in:easy,medium,hard',
            'preferred_time_limit' => 'nullable|integer|min:1|max:300',
            'preferred_question_count' => 'nullable|integer|min:1|max:100',
            'preferred_exam_type' => 'nullable|in:practice,competitive,assessment',
            'notification_preferences' => 'nullable|array',
            'study_reminder_time' => 'nullable|string|max:50',
            'auto_submit_enabled' => 'boolean',
            'show_hints_enabled' => 'boolean',
            'allow_review_enabled' => 'boolean',
            'randomize_questions_enabled' => 'boolean',
            'metadata' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $examPreference = StudentExamPreference::findOrFail($id);
        $examPreference->update($request->all());
        
        return new StudentExamPreferenceResource($examPreference);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $examPreference = StudentExamPreference::findOrFail($id);
        $examPreference->delete();

        return response()->json(['message' => 'Student exam preference deleted successfully']);
    }

    /**
     * Get preferences for a specific student.
     *
     * @param  int  $studentId
     * @return \Illuminate\Http\Response
     */
    public function getStudentPreferences($studentId)
    {
        $validator = Validator::make(['student_id' => $studentId], [
            'student_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $examPreferences = StudentExamPreference::where('student_id', $studentId)
            ->with(['student', 'category', 'topic'])
            ->orderBy('created_at', 'desc')
            ->get();

        return StudentExamPreferenceResource::collection($examPreferences);
    }

    /**
     * Get current authenticated user's preferences.
     * Secured endpoint - prevents IDOR vulnerability.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getMyPreferences(Request $request)
    {
        $user = $request->user();
        
        $examPreferences = StudentExamPreference::where('student_id', $user->id)
            ->with(['category', 'topic'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => StudentExamPreferenceResource::collection($examPreferences),
            'message' => 'Your exam preferences retrieved successfully'
        ]);
    }

    /**
     * Get preferences by exam category.
     *
     * @param  int  $categoryId
     * @return \Illuminate\Http\Response
     */
    public function getByCategory($categoryId)
    {
        $validator = Validator::make(['exam_category_id' => $categoryId], [
            'exam_category_id' => 'required|exists:exam_categories,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $examPreferences = StudentExamPreference::where('exam_category_id', $categoryId)
            ->with(['student', 'category', 'topic'])
            ->orderBy('created_at', 'desc')
            ->get();

        return StudentExamPreferenceResource::collection($examPreferences);
    }

    /**
     * Get preferences by topic.
     *
     * @param  int  $topicId
     * @return \Illuminate\Http\Response
     */
    public function getByTopic($topicId)
    {
        $validator = Validator::make(['topic_id' => $topicId], [
            'topic_id' => 'required|exists:topics,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $examPreferences = StudentExamPreference::where('topic_id', $topicId)
            ->with(['student', 'category', 'topic'])
            ->orderBy('created_at', 'desc')
            ->get();

        return StudentExamPreferenceResource::collection($examPreferences);
    }

    /**
     * Get preferences by difficulty level.
     *
     * @param  string  $difficulty
     * @return \Illuminate\Http\Response
     */
    public function getByDifficulty($difficulty)
    {
        $validator = Validator::make(['preferred_difficulty' => $difficulty], [
            'preferred_difficulty' => 'required|in:easy,medium,hard',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $examPreferences = StudentExamPreference::where('preferred_difficulty', $difficulty)
            ->with(['student', 'category', 'topic'])
            ->orderBy('created_at', 'desc')
            ->get();

        return StudentExamPreferenceResource::collection($examPreferences);
    }

    /**
     * Get preferences by exam type.
     *
     * @param  string  $examType
     * @return \Illuminate\Http\Response
     */
    public function getByExamType($examType)
    {
        $validator = Validator::make(['preferred_exam_type' => $examType], [
            'preferred_exam_type' => 'required|in:practice,competitive,assessment',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $examPreferences = StudentExamPreference::where('preferred_exam_type', $examType)
            ->with(['student', 'category', 'topic'])
            ->orderBy('created_at', 'desc')
            ->get();

        return StudentExamPreferenceResource::collection($examPreferences);
    }

    /**
     * Get preference statistics.
     *
     * @return \Illuminate\Http\Response
     */
    public function getStatistics()
    {
        $totalPreferences = StudentExamPreference::count();
        
        $preferencesByDifficulty = StudentExamPreference::select('preferred_difficulty')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('preferred_difficulty')
            ->get();

        $preferencesByExamType = StudentExamPreference::select('preferred_exam_type')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('preferred_exam_type')
            ->get();

        $preferencesByCategory = StudentExamPreference::select('exam_category_id')
            ->selectRaw('COUNT(*) as count')
            ->with(['category:id,name'])
            ->groupBy('exam_category_id')
            ->get();

        $preferencesByStudent = StudentExamPreference::select('student_id')
            ->selectRaw('COUNT(*) as count')
            ->with(['student:id,name'])
            ->groupBy('student_id')
            ->limit(10)
            ->get();

        $averageTimeLimit = StudentExamPreference::whereNotNull('preferred_time_limit')->avg('preferred_time_limit');
        $averageQuestionCount = StudentExamPreference::whereNotNull('preferred_question_count')->avg('preferred_question_count');

        $autoSubmitEnabled = StudentExamPreference::where('auto_submit_enabled', true)->count();
        $showHintsEnabled = StudentExamPreference::where('show_hints_enabled', true)->count();
        $allowReviewEnabled = StudentExamPreference::where('allow_review_enabled', true)->count();
        $randomizeEnabled = StudentExamPreference::where('randomize_questions_enabled', true)->count();

        return response()->json([
            'total_preferences' => $totalPreferences,
            'preferences_by_difficulty' => $preferencesByDifficulty,
            'preferences_by_exam_type' => $preferencesByExamType,
            'preferences_by_category' => $preferencesByCategory,
            'top_students_by_preferences' => $preferencesByStudent,
            'average_preferences' => [
                'average_time_limit' => round($averageTimeLimit, 2),
                'average_question_count' => round($averageQuestionCount, 2),
            ],
            'feature_usage' => [
                'auto_submit_enabled' => $autoSubmitEnabled,
                'show_hints_enabled' => $showHintsEnabled,
                'allow_review_enabled' => $allowReviewEnabled,
                'randomize_questions_enabled' => $randomizeEnabled,
            ],
        ]);
    }

    /**
     * Get student preference summary.
     *
     * @param  int  $studentId
     * @return \Illuminate\Http\Response
     */
    public function getStudentSummary($studentId)
    {
        $validator = Validator::make(['student_id' => $studentId], [
            'student_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $student = User::findOrFail($studentId);
        
        $totalPreferences = StudentExamPreference::where('student_id', $studentId)->count();
        
        $preferencesByDifficulty = StudentExamPreference::where('student_id', $studentId)
            ->select('preferred_difficulty')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('preferred_difficulty')
            ->get();

        $preferencesByExamType = StudentExamPreference::where('student_id', $studentId)
            ->select('preferred_exam_type')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('preferred_exam_type')
            ->get();

        $recentPreferences = StudentExamPreference::where('student_id', $studentId)
            ->with(['student', 'category', 'topic'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $featureUsage = StudentExamPreference::where('student_id', $studentId)
            ->selectRaw('SUM(CASE WHEN auto_submit_enabled = 1 THEN 1 ELSE 0 END) as auto_submit_enabled')
            ->selectRaw('SUM(CASE WHEN show_hints_enabled = 1 THEN 1 ELSE 0 END) as show_hints_enabled')
            ->selectRaw('SUM(CASE WHEN allow_review_enabled = 1 THEN 1 ELSE 0 END) as allow_review_enabled')
            ->selectRaw('SUM(CASE WHEN randomize_questions_enabled = 1 THEN 1 ELSE 0 END) as randomize_questions_enabled')
            ->first();

        return response()->json([
            'student' => [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
            ],
            'summary' => [
                'total_preferences' => $totalPreferences,
                'preferences_by_difficulty' => $preferencesByDifficulty,
                'preferences_by_exam_type' => $preferencesByExamType,
                'feature_usage' => [
                    'auto_submit_enabled' => $featureUsage->auto_submit_enabled ?? 0,
                    'show_hints_enabled' => $featureUsage->show_hints_enabled ?? 0,
                    'allow_review_enabled' => $featureUsage->allow_review_enabled ?? 0,
                    'randomize_questions_enabled' => $featureUsage->randomize_questions_enabled ?? 0,
                ],
            ],
            'recent_preferences' => StudentExamPreferenceResource::collection($recentPreferences),
        ]);
    }

    /**
     * Get current authenticated user's preference summary.
     * Secured endpoint - prevents IDOR vulnerability.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getMySummary(Request $request)
    {
        $user = $request->user();
        
        $totalPreferences = StudentExamPreference::where('student_id', $user->id)->count();
        
        $preferencesByDifficulty = StudentExamPreference::where('student_id', $user->id)
            ->select('preferred_difficulty')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('preferred_difficulty')
            ->get();

        $preferencesByExamType = StudentExamPreference::where('student_id', $user->id)
            ->select('preferred_exam_type')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('preferred_exam_type')
            ->get();

        $recentPreferences = StudentExamPreference::where('student_id', $user->id)
            ->with(['category', 'topic'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $featureUsage = StudentExamPreference::where('student_id', $user->id)
            ->selectRaw('SUM(CASE WHEN auto_submit_enabled = 1 THEN 1 ELSE 0 END) as auto_submit_enabled')
            ->selectRaw('SUM(CASE WHEN show_hints_enabled = 1 THEN 1 ELSE 0 END) as show_hints_enabled')
            ->selectRaw('SUM(CASE WHEN allow_review_enabled = 1 THEN 1 ELSE 0 END) as allow_review_enabled')
            ->selectRaw('SUM(CASE WHEN randomize_questions_enabled = 1 THEN 1 ELSE 0 END) as randomize_questions_enabled')
            ->first();

        return response()->json([
            'success' => true,
            'data' => [
                'summary' => [
                    'total_preferences' => $totalPreferences,
                    'preferences_by_difficulty' => $preferencesByDifficulty,
                    'preferences_by_exam_type' => $preferencesByExamType,
                    'feature_usage' => [
                        'auto_submit_enabled' => $featureUsage->auto_submit_enabled ?? 0,
                        'show_hints_enabled' => $featureUsage->show_hints_enabled ?? 0,
                        'allow_review_enabled' => $featureUsage->allow_review_enabled ?? 0,
                        'randomize_questions_enabled' => $featureUsage->randomize_questions_enabled ?? 0,
                    ],
                ],
                'recent_preferences' => StudentExamPreferenceResource::collection($recentPreferences),
            ],
            'message' => 'Your exam preference summary retrieved successfully'
        ]);
    }

    /**
     * Search preferences.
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

        $examPreferences = StudentExamPreference::whereHas('student', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->query . '%')
                    ->orWhere('email', 'like', '%' . $request->query . '%');
            })
            ->orWhereHas('category', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->query . '%');
            })
            ->orWhereHas('topic', function ($query) use ($request) {
                $query->where('topic_name', 'like', '%' . $request->query . '%');
            })
            ->with(['student', 'category', 'topic'])
            ->orderBy('created_at', 'desc')
            ->get();

        return StudentExamPreferenceResource::collection($examPreferences);
    }

    /**
     * Get dashboard overview.
     *
     * @return \Illuminate\Http\Response
     */
    public function getDashboardOverview()
    {
        $totalPreferences = StudentExamPreference::count();
        $todayPreferences = StudentExamPreference::whereDate('created_at', today())->count();
        
        $preferencesByDifficulty = StudentExamPreference::select('preferred_difficulty')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('preferred_difficulty')
            ->get();

        $preferencesByExamType = StudentExamPreference::select('preferred_exam_type')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('preferred_exam_type')
            ->get();

        $recentPreferences = StudentExamPreference::with(['student', 'category', 'topic'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $activeStudentsToday = StudentExamPreference::whereDate('created_at', today())
            ->distinct('student_id')
            ->count();

        return response()->json([
            'overview' => [
                'total_preferences' => $totalPreferences,
                'today_preferences' => $todayPreferences,
                'active_students_today' => $activeStudentsToday,
            ],
            'preferences_by_difficulty' => $preferencesByDifficulty,
            'preferences_by_exam_type' => $preferencesByExamType,
            'recent_preferences' => StudentExamPreferenceResource::collection($recentPreferences),
        ]);
    }
}
