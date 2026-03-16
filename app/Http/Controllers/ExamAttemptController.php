<?php

namespace App\Http\Controllers;

use App\Http\Resources\ExamAttemptResource;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamQuestion;
use App\Models\OptionStatistic;
use App\Models\QuestionStatistic;
use App\Models\StudentActivityLog;
use App\Services\ExamSubmissionService;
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

        $exam = Exam::findOrFail($request->exam_id);

        // Get the actual number of questions in this exam
        $questionCount = ExamQuestion::where('exam_id', $exam->id)->count();

        $attempt = ExamAttempt::create([
            'student_id' => $request->student_id,
            'exam_id' => $request->exam_id,
            'start_time' => now(),
            'status' => 'started',
            'total_questions' => $questionCount,
        ]);

        // Log exam started activity
        StudentActivityLog::create([
            'student_id' => $request->student_id,
            'activity_type' => 'exam_started',
            'description' => 'Started exam: '.$exam->exam_title,
            'reference_id' => $attempt->id,
        ]);

        return new ExamAttemptResource($attempt);
    }

    /**
     * Submit/complete an exam attempt with all answers.
     * This endpoint processes answers on the server, calculates scores,
     * and updates analytics.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function submitExam(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'answers' => 'required|array',
            'answers.*.question_id' => 'required|integer|exists:questions,id',
            'answers.*.selected_option_id' => 'nullable|integer|exists:question_options,id',
            'answers.*.answer_text' => 'nullable|string',
            'time_taken' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $attempt = ExamAttempt::findOrFail($id);

        // Check if attempt is already completed
        if ($attempt->status === 'completed') {
            return response()->json(['message' => 'This exam attempt is already completed'], 422);
        }

        // Validate that the attempt belongs to the student making the request
        $studentId = $request->user()->id ?? $request->student_id;
        if ($attempt->student_id != $studentId) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Check if exam time has expired (for test/gaming mode)
        $exam = Exam::findOrFail($attempt->exam_id);
        if (in_array($attempt->mode, ['test', 'gaming']) && $exam->total_time) {
            $elapsedTime = $attempt->start_time ? now()->diffInMinutes($attempt->start_time) : 0;
            if ($elapsedTime > $exam->total_time) {
                $attempt->update(['status' => 'expired', 'end_time' => now()]);

                return response()->json(['message' => 'Exam time has expired'], 422);
            }
        }

        // Get valid question IDs for this exam
        $examQuestionIds = ExamQuestion::where('exam_id', $attempt->exam_id)
            ->pluck('question_id')
            ->toArray();
        $validQuestionIds = array_flip($examQuestionIds);

        // Validate that all questions belong to this exam
        foreach ($request->answers as $answer) {
            if (! isset($validQuestionIds[$answer['question_id']])) {
                return response()->json([
                    'message' => 'Question '.$answer['question_id'].' does not belong to this exam',
                ], 422);
            }
        }

        // Process the submission using the service
        $submissionService = new ExamSubmissionService();
        $result = $submissionService->processSubmission($attempt, $request->answers);

        // Log exam completed activity
        StudentActivityLog::create([
            'student_id' => $attempt->student_id,
            'activity_type' => 'exam_completed',
            'description' => 'Completed exam with score: '.$result['score'].'%',
            'reference_id' => $attempt->id,
            'metadata' => [
                'correct_answers' => $result['correct_answers'],
                'wrong_answers' => $result['wrong_answers'],
                'skipped_answers' => $result['skipped_answers'],
                'time_taken' => $request->time_taken ?? 0,
            ],
        ]);

        // Reload the attempt with updated values
        $attempt->refresh();

        return response()->json([
            'message' => 'Exam submitted successfully',
            'result' => [
                'score' => $attempt->score,
                'correct_answers' => $result['correct_answers'],
                'wrong_answers' => $result['wrong_answers'],
                'skipped_answers' => $result['skipped_answers'],
                'total_questions' => $result['total_questions'],
            ],
            'attempt' => new ExamAttemptResource($attempt),
        ]);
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

        // Log exam abandoned activity
        StudentActivityLog::create([
            'student_id' => $attempt->student_id,
            'activity_type' => 'exam_abandoned',
            'description' => 'Abandoned exam attempt',
            'reference_id' => $attempt->id,
        ]);

        return new ExamAttemptResource($attempt);
    }

    /**
     * Get the result of an exam attempt.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getResult($id)
    {
        $attempt = ExamAttempt::with(['exam'])->findOrFail($id);

        if ($attempt->status !== 'completed') {
            return response()->json([
                'message' => 'This exam attempt is not yet completed',
            ], 422);
        }

        return response()->json([
            'score' => $attempt->score,
            'correct_answers' => $attempt->correct_answers ?? 0,
            'wrong_answers' => $attempt->wrong_answers ?? 0,
            'skipped' => $attempt->skipped_answers ?? 0,
            'total_questions' => $attempt->total_questions ?? 0,
            'exam_title' => $attempt->exam->exam_title ?? null,
            'completed_at' => $attempt->end_time,
        ]);
    }

    /**
     * Get question analytics for an exam.
     *
     * @param  int  $examId
     * @return \Illuminate\Http\Response
     */
    public function getQuestionAnalytics($examId)
    {
        $validator = Validator::make(['exam_id' => $examId], [
            'exam_id' => 'required|exists:exams,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Get all question statistics for this exam
        $statistics = QuestionStatistic::where('exam_id', $examId)
            ->with(['question:id,question_text,question_type'])
            ->get();

        $analytics = $statistics->map(function ($stat) {
            return [
                'question_id' => $stat->question_id,
                'question_text' => $stat->question->question_text ?? null,
                'question_type' => $stat->question->question_type ?? null,
                'total_attempts' => $stat->total_attempts,
                'correct_answers' => $stat->correct_answers,
                'wrong_answers' => $stat->wrong_answers,
                'skipped_answers' => $stat->skipped_answers,
                'difficulty_index' => round($stat->difficulty_index, 4),
                'difficulty_classification' => ExamSubmissionService::getDifficultyClassification($stat->difficulty_index),
            ];
        });

        return response()->json([
            'exam_id' => $examId,
            'questions' => $analytics,
        ]);
    }

    /**
     * Get option statistics for a specific question.
     *
     * @param  int  $questionId
     * @return \Illuminate\Http\Response
     */
    public function getOptionAnalytics($questionId)
    {
        $validator = Validator::make(['question_id' => $questionId], [
            'question_id' => 'required|exists:questions,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $optionStats = OptionStatistic::where('question_id', $questionId)
            ->with(['option:id,option_text,is_correct'])
            ->get();

        $analytics = $optionStats->map(function ($stat) {
            return [
                'option_id' => $stat->option_id,
                'option_text' => $stat->option->option_text ?? null,
                'is_correct' => $stat->option->is_correct ?? false,
                'selected_count' => $stat->selected_count,
            ];
        });

        return response()->json([
            'question_id' => $questionId,
            'options' => $analytics,
        ]);
    }
}
