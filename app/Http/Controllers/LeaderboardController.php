<?php

namespace App\Http\Controllers;

use App\Http\Resources\LeaderboardResource;
use App\Models\Leaderboard;
use App\Models\ExamAttempt;
use App\Models\User;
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
        $leaderboard = Leaderboard::with(['user'])->orderBy('rank', 'asc')->get();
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
            'user_id' => 'required|exists:users,id',
            'exam_id' => 'nullable|exists:exams,id',
            'score' => 'required|integer|min:0',
            'time_taken' => 'nullable|integer|min:0',
            'accuracy_rate' => 'nullable|numeric|min:0|max:100',
            'leaderboard_type' => 'required|in:daily,weekly,monthly,all_time,exam_specific',
            'rank' => 'nullable|integer|min:1',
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
        $leaderboard = Leaderboard::with(['user', 'exam'])->findOrFail($id);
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
            'user_id' => 'sometimes|required|exists:users,id',
            'exam_id' => 'nullable|exists:exams,id',
            'score' => 'sometimes|required|integer|min:0',
            'time_taken' => 'nullable|integer|min:0',
            'accuracy_rate' => 'nullable|numeric|min:0|max:100',
            'leaderboard_type' => 'sometimes|required|in:daily,weekly,monthly,all_time,exam_specific',
            'rank' => 'nullable|integer|min:1',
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
            ->with(['user'])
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
            ->with(['user'])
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
            ->with(['user'])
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
            ->with(['user'])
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
            ->with(['user', 'exam'])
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
                        ->where('user_id', $userId)
                        ->where('leaderboard_type', $type);
                })
                ->count() + 1;

            $userEntry = Leaderboard::where('leaderboard_type', $type)
                ->where('user_id', $userId)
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
            ->with('user')
            ->get();

        $leaderboardEntries = [];
        $rank = 1;

        foreach ($examAttempts as $attempt) {
            $leaderboardEntry = Leaderboard::create([
                'user_id' => $attempt->student_id,
                'exam_id' => $request->exam_id,
                'score' => $attempt->score,
                'time_taken' => $attempt->time_taken,
                'accuracy_rate' => $attempt->correct_answers > 0 ? 
                    ($attempt->correct_answers / $attempt->total_questions) * 100 : 0,
                'leaderboard_type' => $request->leaderboard_type,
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

        $topPerformers = Leaderboard::with(['user'])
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

        $query = Leaderboard::with(['user'])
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
        $query = Leaderboard::with(['user']);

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
}
