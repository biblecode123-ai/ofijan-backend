<?php

namespace App\Http\Controllers;

use App\Http\Resources\ExamAttemptResource;
use App\Models\ExamAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ExamAttemptController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $attempts = ExamAttempt::with(['student', 'exam', 'exam.category'])->get();
        return ExamAttemptResource::collection($attempts);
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
            'exam_id' => 'required|exists:exams,id',
            'start_time' => 'required|date',
            'end_time' => 'nullable|date|after:start_time',
            'score' => 'nullable|integer|min:0',
            'total_questions' => 'required|integer|min:1',
            'correct_answers' => 'nullable|integer|min:0',
            'status' => 'required|in:started,in_progress,completed,expired,abandoned',
            'time_taken' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $attempt = ExamAttempt::create($request->all());
        return new ExamAttemptResource($attempt);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $attempt = ExamAttempt::with(['student', 'exam', 'exam.category', 'studentAnswers'])->findOrFail($id);
        return new ExamAttemptResource($attempt);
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
            'exam_id' => 'sometimes|required|exists:exams,id',
            'start_time' => 'sometimes|required|date',
            'end_time' => 'nullable|date|after:start_time',
            'score' => 'nullable|integer|min:0',
            'total_questions' => 'sometimes|required|integer|min:1',
            'correct_answers' => 'nullable|integer|min:0',
            'status' => 'sometimes|required|in:started,in_progress,completed,expired,abandoned',
            'time_taken' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $attempt = ExamAttempt::findOrFail($id);
        $attempt->update($request->all());
        
        return new ExamAttemptResource($attempt);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $attempt = ExamAttempt::findOrFail($id);
        $attempt->delete();

        return response()->json(['message' => 'Exam attempt deleted successfully']);
    }

    /**
     * Get exam attempts for a specific student.
     *
     * @param  int  $studentId
     * @return \Illuminate\Http\Response
     */
    public function studentAttempts($studentId)
    {
        $validator = Validator::make(['student_id' => $studentId], [
            'student_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $attempts = ExamAttempt::where('student_id', $studentId)
            ->with(['exam', 'exam.category'])
            ->orderBy('created_at', 'desc')
            ->get();

        return ExamAttemptResource::collection($attempts);
    }

    /**
     * Get exam attempts for a specific exam.
     *
     * @param  int  $examId
     * @return \Illuminate\Http\Response
     */
    public function examAttempts($examId)
    {
        $validator = Validator::make(['exam_id' => $examId], [
            'exam_id' => 'required|exists:exams,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $attempts = ExamAttempt::where('exam_id', $examId)
            ->with(['student', 'exam.category'])
            ->orderBy('created_at', 'desc')
            ->get();

        return ExamAttemptResource::collection($attempts);
    }

    /**
     * Start a new exam attempt.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function startExam(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:users,id',
            'exam_id' => 'required|exists:exams,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Check if student has an ongoing attempt for this exam
        $ongoingAttempt = ExamAttempt::where('student_id', $request->student_id)
            ->where('exam_id', $request->exam_id)
            ->whereIn('status', ['started', 'in_progress'])
            ->first();

        if ($ongoingAttempt) {
            return response()->json([
                'message' => 'You already have an ongoing attempt for this exam',
                'attempt' => new ExamAttemptResource($ongoingAttempt),
            ], 422);
        }

        $exam = \App\Models\Exam::findOrFail($request->exam_id);

        $attempt = ExamAttempt::create([
            'student_id' => $request->student_id,
            'exam_id' => $request->exam_id,
            'start_time' => now(),
            'status' => 'started',
            'total_questions' => $exam->total_time, // Assuming total_time represents question count
        ]);

        return new ExamAttemptResource($attempt);
    }

    /**
     * Submit/complete an exam attempt.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function submitExam(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'score' => 'required|integer|min:0',
            'correct_answers' => 'required|integer|min:0',
            'time_taken' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $attempt = ExamAttempt::findOrFail($id);
        
        if ($attempt->status === 'completed') {
            return response()->json(['message' => 'This exam attempt is already completed'], 422);
        }

        $attempt->update([
            'end_time' => now(),
            'score' => $request->score,
            'correct_answers' => $request->correct_answers,
            'time_taken' => $request->time_taken,
            'status' => 'completed',
        ]);

        return new ExamAttemptResource($attempt);
    }

    /**
     * Get exam performance statistics.
     *
     * @param  int  $examId
     * @return \Illuminate\Http\Response
     */
    public function getExamStatistics($examId)
    {
        $validator = Validator::make(['exam_id' => $examId], [
            'exam_id' => 'required|exists:exams,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $totalAttempts = ExamAttempt::where('exam_id', $examId)->count();
        $completedAttempts = ExamAttempt::where('exam_id', $examId)->where('status', 'completed')->count();
        $averageScore = ExamAttempt::where('exam_id', $examId)->where('status', 'completed')->avg('score');
        $averageTime = ExamAttempt::where('exam_id', $examId)->where('status', 'completed')->avg('time_taken');
        
        $attemptsByStatus = ExamAttempt::where('exam_id', $examId)
            ->select('status')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('status')
            ->get();

        $topPerformers = ExamAttempt::where('exam_id', $examId)
            ->where('status', 'completed')
            ->with(['student:id,name,email'])
            ->orderBy('score', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'total_attempts' => $totalAttempts,
            'completed_attempts' => $completedAttempts,
            'completion_rate' => $totalAttempts > 0 ? round(($completedAttempts / $totalAttempts) * 100, 2) : 0,
            'average_score' => round($averageScore ?? 0, 2),
            'average_time' => round($averageTime ?? 0, 2),
            'attempts_by_status' => $attemptsByStatus,
            'top_performers' => ExamAttemptResource::collection($topPerformers),
        ]);
    }

    /**
     * Get student's exam performance overview.
     *
     * @param  int  $studentId
     * @return \Illuminate\Http\Response
     */
    public function getStudentPerformance($studentId)
    {
        $validator = Validator::make(['student_id' => $studentId], [
            'student_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $totalAttempts = ExamAttempt::where('student_id', $studentId)->count();
        $completedAttempts = ExamAttempt::where('student_id', $studentId)->where('status', 'completed')->count();
        $averageScore = ExamAttempt::where('student_id', $studentId)->where('status', 'completed')->avg('score');
        $averageTime = ExamAttempt::where('student_id', $studentId)->where('status', 'completed')->avg('time_taken');
        
        $recentAttempts = ExamAttempt::where('student_id', $studentId)
            ->with(['exam', 'exam.category'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $performanceByExam = ExamAttempt::where('student_id', $studentId)
            ->where('status', 'completed')
            ->join('exams', 'exam_attempts.exam_id', '=', 'exams.id')
            ->select('exams.exam_title', 'exams.exam_type')
            ->selectRaw('AVG(exam_attempts.score) as avg_score')
            ->selectRaw('COUNT(*) as attempts')
            ->groupBy('exams.id', 'exams.exam_title', 'exams.exam_type')
            ->get();

        return response()->json([
            'total_attempts' => $totalAttempts,
            'completed_attempts' => $completedAttempts,
            'completion_rate' => $totalAttempts > 0 ? round(($completedAttempts / $totalAttempts) * 100, 2) : 0,
            'average_score' => round($averageScore ?? 0, 2),
            'average_time' => round($averageTime ?? 0, 2),
            'recent_attempts' => ExamAttemptResource::collection($recentAttempts),
            'performance_by_exam' => $performanceByExam,
        ]);
    }

    /**
     * Get ongoing exam attempts.
     *
     * @return \Illuminate\Http\Response
     */
    public function getOngoingAttempts()
    {
        $ongoingAttempts = ExamAttempt::whereIn('status', ['started', 'in_progress'])
            ->with(['student', 'exam', 'exam.category'])
            ->orderBy('start_time', 'asc')
            ->get();

        return ExamAttemptResource::collection($ongoingAttempts);
    }

    /**
     * Abandon an exam attempt.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function abandonAttempt($id)
    {
        $attempt = ExamAttempt::findOrFail($id);
        
        if ($attempt->status === 'completed') {
            return response()->json(['message' => 'Cannot abandon a completed exam attempt'], 422);
        }

        $attempt->update([
            'end_time' => now(),
            'status' => 'abandoned',
        ]);

        return new ExamAttemptResource($attempt);
    }
}
