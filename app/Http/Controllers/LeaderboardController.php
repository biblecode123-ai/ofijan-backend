<?php

namespace App\Http\Controllers;

use App\Http\Resources\LeaderboardResource;
use App\Models\Leaderboard;
use App\Models\ExamAttempt;
use App\Models\User;
use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class LeaderboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $leaderboard = Leaderboard::with(['student'])->orderBy('rank', 'asc')->get();
        return LeaderboardResource::collection($leaderboard);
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
            'exam_id' => 'nullable|exists:exams,id',
            'score' => 'required|numeric|min:0',
            'time_taken' => 'nullable|integer|min:0',
            'rank' => 'nullable|integer|min:1',
            'leaderboard_type' => 'nullable|string|max:50',
            'accuracy_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $leaderboard = Leaderboard::create($request->all());
        return new LeaderboardResource($leaderboard);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $leaderboard = Leaderboard::with(['student', 'exam'])->findOrFail($id);
        return new LeaderboardResource($leaderboard);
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
            'exam_id' => 'nullable|exists:exams,id',
            'score' => 'sometimes|required|numeric|min:0',
            'time_taken' => 'nullable|integer|min:0',
            'rank' => 'nullable|integer|min:1',
            'leaderboard_type' => 'nullable|string|max:50',
            'accuracy_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $leaderboard = Leaderboard::findOrFail($id);
        $leaderboard->update($request->all());

        return new LeaderboardResource($leaderboard);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $leaderboard = Leaderboard::findOrFail($id);
        $leaderboard->delete();

        return response()->json(['message' => 'Leaderboard entry deleted successfully']);
    }

    /**
     * Get daily leaderboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function getDailyLeaderboard()
    {
        $dailyLeaderboard = Leaderboard::where('leaderboard_type', 'daily')
            ->with(['student'])
            ->orderBy('score', 'desc')
            ->orderBy('time_taken', 'asc')
            ->get()
            ->map(function ($entry, $index) {
            $entry->rank = $index + 1;
            return $entry;
        });

        return LeaderboardResource::collection($dailyLeaderboard);
    }

    /**
     * Get weekly leaderboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function getWeeklyLeaderboard()
    {
        $weeklyLeaderboard = Leaderboard::where('leaderboard_type', 'weekly')
            ->with(['student'])
            ->orderBy('score', 'desc')
            ->orderBy('time_taken', 'asc')
            ->get()
            ->map(function ($entry, $index) {
            $entry->rank = $index + 1;
            return $entry;
        });

        return LeaderboardResource::collection($weeklyLeaderboard);
    }

    /**
     * Get monthly leaderboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function getMonthlyLeaderboard()
    {
        $monthlyLeaderboard = Leaderboard::where('leaderboard_type', 'monthly')
            ->with(['student'])
            ->orderBy('score', 'desc')
            ->orderBy('time_taken', 'asc')
            ->get()
            ->map(function ($entry, $index) {
            $entry->rank = $index + 1;
            return $entry;
        });

        return LeaderboardResource::collection($monthlyLeaderboard);
    }

    /**
     * Get all-time leaderboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function getAllTimeLeaderboard()
    {
        $allTimeLeaderboard = Leaderboard::where('leaderboard_type', 'all_time')
            ->with(['student'])
            ->orderBy('score', 'desc')
            ->orderBy('time_taken', 'asc')
            ->get()
            ->map(function ($entry, $index) {
            $entry->rank = $index + 1;
            return $entry;
        });

        return LeaderboardResource::collection($allTimeLeaderboard);
    }

    /**
     * Get exam-specific leaderboard.
     *
     * @param  int  $examId
     * @return \Illuminate\Http\Response
     */
    public function getExamLeaderboard($examId)
    {
        $validator = Validator::make(['exam_id' => $examId], [
            'exam_id' => 'required|exists:exams,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $examLeaderboard = Leaderboard::where('leaderboard_type', 'exam_specific')
            ->where('exam_id', $examId)
            ->with(['student', 'exam'])
            ->orderBy('score', 'desc')
            ->orderBy('time_taken', 'asc')
            ->get()
            ->map(function ($entry, $index) {
            $entry->rank = $index + 1;
            return $entry;
        });

        return LeaderboardResource::collection($examLeaderboard);
    }

    /**
     * Get user's position in leaderboards.
     *
     * @param  int  $userId
     * @return \Illuminate\Http\Response
     */
    public function getUserPositions($userId)
    {
        $validator = Validator::make(['user_id' => $userId], [
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $userPositions = [];

        $leaderboardTypes = ['daily', 'weekly', 'monthly', 'all_time'];
        foreach ($leaderboardTypes as $type) {
            $position = Leaderboard::where('leaderboard_type', $type)
                ->where('score', '>', function ($query) use ($userId, $type) {
                $query->select('score')
                    ->from('leaderboards')
                    ->where('student_id', $userId)
                    ->where('leaderboard_type', $type);
            })
                ->count() + 1;

            $userEntry = Leaderboard::where('leaderboard_type', $type)
                ->where('student_id', $userId)
                ->first();

            $userPositions[$type] = [
                'position' => $position,
                'entry' => $userEntry ? new LeaderboardResource($userEntry) : null,
            ];
        }

        return response()->json($userPositions);
    }

    /**
     * Generate leaderboard from exam attempts.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function generateFromExamAttempts(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'exam_id' => 'required|exists:exams,id',
            'leaderboard_type' => 'required|in:daily,weekly,monthly,all_time,exam_specific',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Clear existing entries for this type and exam
        Leaderboard::where('leaderboard_type', $request->leaderboard_type)
            ->when($request->leaderboard_type === 'exam_specific', function ($query) use ($request) {
            return $query->where('exam_id', $request->exam_id);
        })
            ->delete();

        // Get exam attempts and create leaderboard entries
        $examAttempts = ExamAttempt::where('exam_id', $request->exam_id)
            ->where('status', 'completed')
            ->with('student')
            ->get();

        $leaderboardEntries = [];
        $rank = 1;

        foreach ($examAttempts as $attempt) {
            $leaderboardEntry = Leaderboard::create([
                'student_id' => $attempt->student_id,
                'exam_id' => $request->exam_id,
                'score' => $attempt->score,
                'time_taken' => $attempt->time_taken,
                'rank' => $rank++,
            ]);

            $leaderboardEntries[] = new LeaderboardResource($leaderboardEntry);
        }

        return response()->json([
            'message' => 'Leaderboard generated successfully',
            'entries' => $leaderboardEntries,
            'total_entries' => count($leaderboardEntries),
        ]);
    }

    /**
     * Get leaderboard statistics.
     *
     * @return \Illuminate\Http\Response
     */
    public function getStatistics()
    {
        $totalEntries = Leaderboard::count();
        $entriesByType = Leaderboard::select('leaderboard_type')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('leaderboard_type')
            ->get();

        $topPerformers = Leaderboard::with(['student'])
            ->orderBy('score', 'desc')
            ->limit(10)
            ->get();

        $averageScore = Leaderboard::avg('score');
        $averageTime = Leaderboard::avg('time_taken');

        return response()->json([
            'total_entries' => $totalEntries,
            'entries_by_type' => $entriesByType,
            'top_performers' => LeaderboardResource::collection($topPerformers),
            'average_score' => round($averageScore ?? 0, 2),
            'average_time' => round($averageTime ?? 0, 2),
        ]);
    }

    /**
     * Get leaderboard by date range.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getByDateRange(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'leaderboard_type' => 'nullable|in:daily,weekly,monthly,all_time,exam_specific',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $query = Leaderboard::with(['student'])
            ->whereBetween('created_at', [$request->start_date, $request->end_date]);

        if ($request->has('leaderboard_type')) {
            $query->where('leaderboard_type', $request->leaderboard_type);
        }

        $leaderboard = $query->orderBy('score', 'desc')
            ->orderBy('time_taken', 'asc')
            ->get()
            ->map(function ($entry, $index) {
            $entry->rank = $index + 1;
            return $entry;
        });

        return LeaderboardResource::collection($leaderboard);
    }

    /**
     * Get top N performers.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getTopPerformers(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'limit' => 'nullable|integer|min:1|max:100',
            'leaderboard_type' => 'nullable|in:daily,weekly,monthly,all_time,exam_specific',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $limit = $request->get('limit', 10);
        $query = Leaderboard::with(['student']);

        if ($request->has('leaderboard_type')) {
            $query->where('leaderboard_type', $request->leaderboard_type);
        }

        $topPerformers = $query->orderBy('score', 'desc')
            ->orderBy('time_taken', 'asc')
            ->limit($limit)
            ->get()
            ->map(function ($entry, $index) {
            $entry->rank = $index + 1;
            return $entry;
        });

        return LeaderboardResource::collection($topPerformers);
    }

    /**
     * Get paginated and ranked leaderboard with proper tie handling.
     *
     * This method provides:
     * - Proper ranking with ties (same score = same rank, next rank is skipped)
     * - Pagination support
     * - Total count and rank information
     * - Eager loading to avoid N+1 queries
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getRankedLeaderboard(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'leaderboard_type' => 'required|in:daily,weekly,monthly,all_time,exam_specific',
            'exam_id' => 'nullable|exists:exams,id',
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100',
            'include_user_rank' => 'nullable|boolean',
            'user_id' => 'nullable|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $type = $request->input('leaderboard_type');
        $examId = $request->input('exam_id');
        $page = $request->input('page', 1);
        $perPage = $request->input('per_page', 20);
        $includeUserRank = $request->boolean('include_user_rank', false);
        $userId = $request->input('user_id');

        // Build base query with eager loading
        $query = Leaderboard::with(['student', 'exam'])
            ->where('leaderboard_type', $type);

        // Filter by exam if exam_specific type
        if ($type === 'exam_specific' && $examId) {
            $query->where('exam_id', $examId);
        }

        // Get total count before pagination
        $totalCount = $query->count();

        // Get paginated results ordered by score (desc) then time (asc)
        $entries = $query->orderBy('score', 'desc')
            ->orderBy('time_taken', 'asc')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        // Calculate ranks with proper tie handling
        $entries = $this->calculateRanksWithTies($entries);

        // Get user's rank if requested
        $userRank = null;
        if ($includeUserRank && $userId) {
            $userRank = $this->getUserRankInLeaderboard($type, $userId, $examId);
        }

        return response()->json([
            'success' => true,
            'data' => LeaderboardResource::collection($entries),
            'meta' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $totalCount,
                'total_pages' => ceil($totalCount / $perPage),
                'leaderboard_type' => $type,
                'exam_id' => $examId,
            ],
            'user_rank' => $userRank,
        ]);
    }

    /**
     * Calculate ranks with proper tie handling.
     * Users with the same score and time get the same rank.
     * The next rank skips accordingly (e.g., 1, 2, 2, 4).
     *
     * @param  \Illuminate\Database\Eloquent\Collection  $entries
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function calculateRanksWithTies($entries)
    {
        $rank = 1;
        $prevScore = null;
        $prevTime = null;
        $position = 0;

        return $entries->map(function ($entry) use (&$rank, &$prevScore, &$prevTime, &$position) {
            $position++;

            // Check for tie (same score and time)
            if ($prevScore !== null &&
            $entry->score == $prevScore &&
            $entry->time_taken == $prevTime) {
                // Same as previous - use same rank
                $entry->calculated_rank = $rank;
            }
            else {
                // New rank
                $rank = $position;
                $entry->calculated_rank = $rank;
            }

            $prevScore = $entry->score;
            $prevTime = $entry->time_taken;

            return $entry;
        });
    }

    /**
     * Get a specific user's rank in a leaderboard.
     *
     * @param  string  $type
     * @param  int  $userId
     * @param  int|null  $examId
     * @return array|null
     */
    private function getUserRankInLeaderboard(string $type, int $userId, ?int $examId = null): ?array
    {
        $query = Leaderboard::where('leaderboard_type', $type)
            ->where('student_id', $userId);

        if ($type === 'exam_specific' && $examId) {
            $query->where('exam_id', $examId);
        }

        $userEntry = $query->orderBy('score', 'desc')
            ->orderBy('time_taken', 'asc')
            ->first();

        if (!$userEntry) {
            return null;
        }

        // Calculate how many users have a better score
        $betterCount = Leaderboard::where('leaderboard_type', $type)
            ->when($type === 'exam_specific' && $examId, function ($q) use ($examId) {
            return $q->where('exam_id', $examId);
        })
            ->where(function ($q) use ($userEntry) {
            $q->where('score', '>', $userEntry->score)
                ->orWhere(function ($q2) use ($userEntry) {
                $q2->where('score', '=', $userEntry->score)
                    ->where('time_taken', '<', $userEntry->time_taken);
            }
            );
        })
            ->count();

        return [
            'rank' => $betterCount + 1,
            'score' => $userEntry->score,
            'time_taken' => $userEntry->time_taken,
            'entry_id' => $userEntry->id,
        ];
    }

    /**
     * Get detailed leaderboard statistics.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getLeaderboardStats(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'leaderboard_type' => 'nullable|in:daily,weekly,monthly,all_time,exam_specific',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $type = $request->input('leaderboard_type');

        $query = Leaderboard::query();

        if ($type) {
            $query->where('leaderboard_type', $type);
        }

        // Basic statistics
        $stats = [
            'total_entries' => $query->count(),
            'average_score' => round($query->avg('score') ?? 0, 2),
            'average_time' => round($query->avg('time_taken') ?? 0, 0),
            'highest_score' => $query->max('score') ?? 0,
            'lowest_score' => $query->min('score') ?? 0,
            'average_accuracy' => round($query->avg('accuracy_rate') ?? 0, 2),
        ];

        // Entries by type
        $byType = Leaderboard::select('leaderboard_type')
            ->selectRaw('COUNT(*) as count')
            ->selectRaw('AVG(score) as avg_score')
            ->selectRaw('MAX(score) as max_score')
            ->selectRaw('MIN(score) as min_score')
            ->groupBy('leaderboard_type')
            ->get();

        // Top performers with proper rank calculation
        $topPerformers = Leaderboard::with(['student:id,name,email'])
            ->when($type, function ($q) use ($type) {
            return $q->where('leaderboard_type', $type);
        })
            ->orderBy('score', 'desc')
            ->orderBy('time_taken', 'asc')
            ->limit(10)
            ->get();

        // Calculate ranks for top performers
        $topPerformers = $this->calculateRanksWithTies($topPerformers);

        // User participation stats
        $uniqueUsers = Leaderboard::distinct('student_id')->count('student_id');

        return response()->json([
            'success' => true,
            'statistics' => $stats,
            'by_type' => $byType,
            'top_performers' => LeaderboardResource::collection($topPerformers),
            'unique_participants' => $uniqueUsers,
        ]);
    }

    /**
     * Get exam-specific leaderboard with full details.
     *
     * @param  int  $examId
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getExamLeaderboardWithDetails(int $examId, Request $request)
    {
        $validator = Validator::make(['exam_id' => $examId], [
            'exam_id' => 'required|exists:exams,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $page = $request->input('page', 1);
        $perPage = $request->input('per_page', 20);

        // Get exam details
        $exam = Exam::findOrFail($examId);

        // Build query with eager loading
        $query = Leaderboard::with(['student:id,name,email,avatar'])
            ->where('leaderboard_type', 'exam_specific')
            ->where('exam_id', $examId);

        $totalCount = $query->count();

        $entries = $query->orderBy('score', 'desc')
            ->orderBy('time_taken', 'asc')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        $entries = $this->calculateRanksWithTies($entries);

        return response()->json([
            'success' => true,
            'exam' => [
                'id' => $exam->id,
                'title' => $exam->title ?? $exam->exam_title,
                'exam_type' => $exam->exam_type,
            ],
            'data' => LeaderboardResource::collection($entries),
            'meta' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $totalCount,
                'total_pages' => ceil($totalCount / $perPage),
            ],
        ]);
    }
}
