<?php

namespace App\Http\Controllers\Api\V1\StandaloneQuiz;

use App\Http\Controllers\Controller;
use App\Models\StandaloneQuiz;
use App\Models\StandaloneQuizAttempt;
use App\Services\StandaloneQuiz\StandaloneQuizService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentStandaloneQuizController extends Controller
{
    public function __construct(private StandaloneQuizService $service) {}

    public function index()
    {
        $quizzes = StandaloneQuiz::query()->where('status', 'published')
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()))
            ->withCount('questions')->latest('published_at')->paginate(20);

        return response()->json(['success' => true, 'data' => $quizzes]);
    }

    public function show($id)
    {
        $quiz = StandaloneQuiz::where('status', 'published')->withCount('questions')->findOrFail($id);
        if (! $quiz->isAvailable()) abort(404);

        return response()->json(['success' => true, 'data' => [
            'id' => $quiz->id, 'title' => $quiz->title, 'slug' => $quiz->slug,
            'description' => $quiz->description, 'instructions' => $quiz->instructions,
            'quiz_type' => $quiz->quiz_type, 'duration_seconds' => $quiz->duration_seconds,
            'questions_count' => $quiz->questions_count,
        ]]);
    }

    public function start(Request $request, $id)
    {
        $quiz = StandaloneQuiz::findOrFail($id);
        $attempt = $this->service->start($quiz, (int) $request->user()->id);

        return response()->json([
            'success' => true,
            'attempt' => ['id' => $attempt->id, 'started_at' => $attempt->started_at, 'status' => $attempt->status],
            'quiz' => ['id' => $quiz->id, 'title' => $quiz->title, 'duration_seconds' => $quiz->duration_seconds],
            'questions' => $this->service->questionPayload($quiz),
            'saved_answers' => $attempt->answers()->get(['question_id', 'selected_option_ids']),
        ]);
    }

    public function attempt(Request $request, $attemptId)
    {
        $attempt = StandaloneQuizAttempt::with('quiz')->findOrFail($attemptId);
        abort_unless((int) $attempt->user_id === (int) $request->user()->id, 403);
        if ($attempt->status !== 'in_progress') {
            return response()->json(['success' => true, 'result' => $this->service->resultPayload($attempt, $attempt->quiz)]);
        }

        return response()->json([
            'success' => true,
            'attempt' => ['id' => $attempt->id, 'started_at' => $attempt->started_at, 'status' => $attempt->status],
            'quiz' => ['id' => $attempt->quiz->id, 'title' => $attempt->quiz->title, 'duration_seconds' => $attempt->quiz->duration_seconds],
            'questions' => $this->service->questionPayload($attempt->quiz),
            'saved_answers' => $attempt->answers()->get(['question_id', 'selected_option_ids']),
        ]);
    }


    public function saveAnswer(Request $request, $attemptId)
    {
        $data = $request->validate([
            'question_id' => 'required|integer',
            'selected_option_ids' => 'present|array',
            'selected_option_ids.*' => 'integer',
        ]);

        $attempt = StandaloneQuizAttempt::with('quiz')->findOrFail($attemptId);
        abort_unless((int) $attempt->user_id === (int) $request->user()->id, 403);
        $this->service->saveAnswer($attempt, (int) $data['question_id'], $data['selected_option_ids']);

        return response()->json(['success' => true, 'saved' => true]);
    }

    public function submit(Request $request, $attemptId)
    {
        $request->validate([
            'answers' => 'present|array',
            'answers.*.question_id' => 'required|integer',
            'answers.*.selected_option_ids' => 'nullable|array',
            'answers.*.selected_option_ids.*' => 'integer',
        ]);

        $attempt = StandaloneQuizAttempt::with('quiz')->findOrFail($attemptId);
        abort_unless((int) $attempt->user_id === (int) $request->user()->id, 403);

        return response()->json([
            'success' => true,
            'result' => $this->service->submit($attempt, $request->input('answers', [])),
        ]);
    }


    public function leaderboard()
    {
        $rows = DB::table('standalone_quiz_xp_ledger')
            ->join('users', 'users.id', '=', 'standalone_quiz_xp_ledger.user_id')
            ->select('standalone_quiz_xp_ledger.user_id', 'users.name', DB::raw('SUM(standalone_quiz_xp_ledger.points) as total_xp'))
            ->groupBy('standalone_quiz_xp_ledger.user_id', 'users.name')
            ->orderByDesc('total_xp')
            ->limit(50)
            ->get()
            ->values()
            ->map(fn ($row, $index) => [
                'rank' => $index + 1,
                'user_id' => $row->user_id,
                'name' => $row->name,
                'total_xp' => (int) $row->total_xp,
            ]);

        return response()->json(['success' => true, 'data' => $rows]);
    }

    public function myStreak(Request $request)
    {
        $streak = \\App\\Models\\StandaloneQuizStreak::firstOrCreate(['user_id' => $request->user()->id]);

        return response()->json(['success' => true, 'data' => [
            'daily_participation_current' => (int) $streak->daily_participation_current,
            'daily_participation_best' => (int) $streak->daily_participation_best,
            'last_participation_date' => $streak->last_participation_date?->format('Y-m-d'),
            'consecutive_correct_current' => (int) $streak->consecutive_correct_current,
            'consecutive_correct_best' => (int) $streak->consecutive_correct_best,
        ]]);
    }

    public function history(Request $request)
    {
        $items = StandaloneQuizAttempt::with('quiz:id,title,slug')
            ->where('user_id', $request->user()->id)
            ->latest('started_at')->paginate(20);

        return response()->json(['success' => true, 'data' => $items]);
    }
}
