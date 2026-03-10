<?php

namespace App\Http\Controllers;

use App\Http\Resources\FeedbackResource;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FeedbackController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $feedback = Feedback::with(['user', 'exam', 'question'])->get();
        return FeedbackResource::collection($feedback);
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
            'question_id' => 'nullable|exists:questions,id',
            'feedback_type' => 'required|in:bug_report,suggestion,complaint,compliment,general',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'severity' => 'nullable|in:low,medium,high,critical',
            'status' => 'required|in:pending,in_progress,resolved,rejected',
            'rating' => 'nullable|integer|min:1|max:5',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $feedback = Feedback::create($request->all());
        return new FeedbackResource($feedback);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $feedback = Feedback::with(['user', 'exam', 'question'])->findOrFail($id);
        return new FeedbackResource($feedback);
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
            'question_id' => 'nullable|exists:questions,id',
            'feedback_type' => 'sometimes|required|in:bug_report,suggestion,complaint,compliment,general',
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'severity' => 'nullable|in:low,medium,high,critical',
            'status' => 'sometimes|required|in:pending,in_progress,resolved,rejected',
            'rating' => 'nullable|integer|min:1|max:5',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $feedback = Feedback::findOrFail($id);
        $feedback->update($request->all());
        
        return new FeedbackResource($feedback);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->delete();

        return response()->json(['message' => 'Feedback deleted successfully']);
    }

    /**
     * Get feedback by user.
     *
     * @param  int  $userId
     * @return \Illuminate\Http\Response
     */
    public function getUserFeedback($userId)
    {
        $validator = Validator::make(['user_id' => $userId], [
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $feedback = Feedback::where('user_id', $userId)
            ->with(['exam', 'question'])
            ->orderBy('created_at', 'desc')
            ->get();

        return FeedbackResource::collection($feedback);
    }

    /**
     * Get feedback by type.
     *
     * @param  string  $type
     * @return \Illuminate\Http\Response
     */
    public function getByType($type)
    {
        $validator = Validator::make(['feedback_type' => $type], [
            'feedback_type' => 'required|in:bug_report,suggestion,complaint,compliment,general',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $feedback = Feedback::where('feedback_type', $type)
            ->with(['user', 'exam', 'question'])
            ->orderBy('created_at', 'desc')
            ->get();

        return FeedbackResource::collection($feedback);
    }

    /**
     * Get feedback by status.
     *
     * @param  string  $status
     * @return \Illuminate\Http\Response
     */
    public function getByStatus($status)
    {
        $validator = Validator::make(['status' => $status], [
            'status' => 'required|in:pending,in_progress,resolved,rejected',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $feedback = Feedback::where('status', $status)
            ->with(['user', 'exam', 'question'])
            ->orderBy('created_at', 'desc')
            ->get();

        return FeedbackResource::collection($feedback);
    }

    /**
     * Get feedback by severity.
     *
     * @param  string  $severity
     * @return \Illuminate\Http\Response
     */
    public function getBySeverity($severity)
    {
        $validator = Validator::make(['severity' => $severity], [
            'severity' => 'required|in:low,medium,high,critical',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $feedback = Feedback::where('severity', $severity)
            ->with(['user', 'exam', 'question'])
            ->orderBy('created_at', 'desc')
            ->get();

        return FeedbackResource::collection($feedback);
    }

    /**
     * Get feedback for specific exam.
     *
     * @param  int  $examId
     * @return \Illuminate\Http\Response
     */
    public function getExamFeedback($examId)
    {
        $validator = Validator::make(['exam_id' => $examId], [
            'exam_id' => 'required|exists:exams,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $feedback = Feedback::where('exam_id', $examId)
            ->with(['user', 'question'])
            ->orderBy('created_at', 'desc')
            ->get();

        return FeedbackResource::collection($feedback);
    }

    /**
     * Get feedback for specific question.
     *
     * @param  int  $questionId
     * @return \Illuminate\Http\Response
     */
    public function getQuestionFeedback($questionId)
    {
        $validator = Validator::make(['question_id' => $questionId], [
            'question_id' => 'required|exists:questions,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $feedback = Feedback::where('question_id', $questionId)
            ->with(['user', 'exam'])
            ->orderBy('created_at', 'desc')
            ->get();

        return FeedbackResource::collection($feedback);
    }

    /**
     * Get feedback statistics.
     *
     * @return \Illuminate\Http\Response
     */
    public function getStatistics()
    {
        $totalFeedback = Feedback::count();
        $feedbackByType = Feedback::select('feedback_type')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('feedback_type')
            ->get();

        $feedbackByStatus = Feedback::select('status')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('status')
            ->get();

        $feedbackBySeverity = Feedback::select('severity')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('severity')
            ->get();

        $averageRating = Feedback::whereNotNull('rating')->avg('rating');
        $recentFeedback = Feedback::with(['user'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return response()->json([
            'total_feedback' => $totalFeedback,
            'feedback_by_type' => $feedbackByType,
            'feedback_by_status' => $feedbackByStatus,
            'feedback_by_severity' => $feedbackBySeverity,
            'average_rating' => round($averageRating ?? 0, 2),
            'recent_feedback' => FeedbackResource::collection($recentFeedback),
        ]);
    }

    /**
     * Search feedback by title or description.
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

        $feedback = Feedback::where('title', 'like', '%' . $request->query . '%')
            ->orWhere('description', 'like', '%' . $request->query . '%')
            ->with(['user', 'exam', 'question'])
            ->orderBy('created_at', 'desc')
            ->get();

        return FeedbackResource::collection($feedback);
    }

    /**
     * Update feedback status.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,in_progress,resolved,rejected',
            'admin_notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $feedback = Feedback::findOrFail($id);
        $feedback->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
        ]);

        return new FeedbackResource($feedback);
    }

    /**
     * Get dashboard overview for feedback.
     *
     * @return \Illuminate\Http\Response
     */
    public function getDashboardOverview()
    {
        $pendingFeedback = Feedback::where('status', 'pending')->count();
        $inProgressFeedback = Feedback::where('status', 'in_progress')->count();
        $resolvedFeedback = Feedback::where('status', 'resolved')->count();
        $criticalFeedback = Feedback::where('severity', 'critical')->count();
        
        $recentFeedback = Feedback::with(['user'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $feedbackTrend = Feedback::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return response()->json([
            'pending_feedback' => $pendingFeedback,
            'in_progress_feedback' => $inProgressFeedback,
            'resolved_feedback' => $resolvedFeedback,
            'critical_feedback' => $criticalFeedback,
            'recent_feedback' => FeedbackResource::collection($recentFeedback),
            'feedback_trend' => $feedbackTrend,
        ]);
    }
}
