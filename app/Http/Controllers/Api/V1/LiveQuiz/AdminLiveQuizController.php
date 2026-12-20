<?php

namespace App\Http\Controllers\Api\V1\LiveQuiz;

use App\Http\Controllers\Controller;
use App\Models\LiveQuizSession;
use App\Models\StandaloneQuiz;
use App\Services\LiveQuiz\LiveQuizService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/** CMS host controls for live quiz shows (TikTok Live). */
class AdminLiveQuizController extends Controller
{
    public function __construct(private LiveQuizService $live) {}

    public function index()
    {
        $sessions = LiveQuizSession::with('quiz:id,title', 'league:id,name')
            ->withCount('players')
            ->latest('id')
            ->limit(30)
            ->get()
            ->map(fn (LiveQuizSession $s) => [
                'id' => $s->id,
                'code' => $s->code,
                'status' => $s->status,
                'quiz' => ['id' => $s->quiz?->id, 'title' => $s->quiz?->title],
                'league' => $s->league ? ['id' => $s->league->id, 'name' => $s->league->name] : null,
                'players' => (int) $s->players_count,
                'question_count' => $s->questionCount(),
                'allow_tiktok' => $s->allow_tiktok,
                'created_at' => $s->created_at?->toIso8601String(),
                'ended_at' => $s->ended_at?->toIso8601String(),
            ]);

        return response()->json(['success' => true, 'data' => $sessions]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'quiz_id' => 'required|integer|exists:standalone_quizzes,id',
            'league_id' => 'nullable|integer|exists:leagues,id',
            'default_seconds' => 'sometimes|integer|min:5|max:120',
            'auto_advance' => 'sometimes|boolean',
            'allow_tiktok' => 'sometimes|boolean',
            'tiktok_delay_seconds' => 'sometimes|integer|min:0|max:30',
        ]);

        $quiz = StandaloneQuiz::findOrFail($data['quiz_id']);
        $options = $data;
        if (! $request->has('league_id')) {
            unset($options['league_id']);
        }

        [$session, $token, $skipped] = $this->live->create($quiz, $request->user(), $options);

        return response()->json([
            'success' => true,
            'data' => $this->live->hostState($session),
            'bridge_token' => $token,
            'skipped_questions' => $skipped,
        ], 201);
    }

    public function show($id)
    {
        $session = $this->live->tick(LiveQuizSession::findOrFail($id));

        return response()->json(['success' => true, 'data' => $this->live->hostState($session)]);
    }

    public function next($id)
    {
        $session = $this->live->next(LiveQuizSession::findOrFail($id));
        Cache::forget($this->cacheKey($session));

        return response()->json(['success' => true, 'data' => $this->live->hostState($session)]);
    }

    public function end($id)
    {
        $session = $this->live->end(LiveQuizSession::findOrFail($id));
        Cache::forget($this->cacheKey($session));

        return response()->json(['success' => true, 'data' => $this->live->hostState($session)]);
    }

    public function bridgeToken($id)
    {
        $session = LiveQuizSession::findOrFail($id);
        $token = $this->live->rotateBridgeToken($session);
        Cache::forget($this->cacheKey($session));

        return response()->json(['success' => true, 'bridge_token' => $token]);
    }

    private function cacheKey(LiveQuizSession $session): string
    {
        return LiveQuizController::cacheKey($session->code);
    }
}
