<?php

namespace App\Http\Controllers\Api\V1\LiveQuiz;

use App\Http\Controllers\Controller;
use App\Models\LiveQuizPlayer;
use App\Models\LiveQuizSession;
use App\Services\LiveQuiz\LiveQuizService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Player and stage side of a live quiz show. The state is public and
 * cached for a second, so a stream with thousands of phones polling costs
 * about one database read per second per show.
 */
class LiveQuizController extends Controller
{
    public function __construct(private LiveQuizService $live) {}

    public static function cacheKey(string $code): string
    {
        return 'live-quiz:state:'.strtoupper($code);
    }

    public function state(string $code)
    {
        $data = Cache::remember(static::cacheKey($code), 1, function () use ($code) {
            $session = $this->find($code);

            return $this->live->publicState($this->live->tick($session));
        });

        return response()->json(['success' => true, 'data' => $data]);
    }

    public function me(Request $request, string $code)
    {
        $session = $this->live->tick($this->find($code));
        $player = LiveQuizPlayer::where('session_id', $session->id)->where('user_id', $request->user()->id)->first();

        return response()->json(['success' => true, 'data' => $this->live->playerView($session, $player)]);
    }

    public function join(Request $request, string $code)
    {
        $session = $this->find($code);
        if (! $session->isOpen()) {
            return response()->json(['success' => false, 'message' => 'This live quiz has ended.'], 409);
        }
        $player = $this->live->joinWeb($session, $request->user());

        return response()->json(['success' => true, 'data' => $this->live->playerView($session, $player)]);
    }

    public function answer(Request $request, string $code)
    {
        $data = $request->validate([
            'question_id' => 'required|integer',
            'option_id' => 'required|integer',
        ]);

        $session = $this->find($code);
        $result = $this->live->answerWeb($session, $request->user(), (int) $data['question_id'], (int) $data['option_id']);
        $player = LiveQuizPlayer::where('session_id', $session->id)->where('user_id', $request->user()->id)->first();

        return response()->json([
            'success' => $result['accepted'],
            'reason' => $result['reason'],
            'data' => $this->live->playerView($session->fresh(), $player),
        ], $result['accepted'] || $result['reason'] === 'already_answered' ? 200 : 409);
    }

    /** Comments from the TikTok bridge running on the streamer's computer. */
    public function tiktok(Request $request, string $code)
    {
        $session = $this->find($code);
        if (! $this->live->bridgeTokenMatches($session, $request->header('X-Live-Bridge-Token'))) {
            return response()->json(['success' => false, 'message' => 'Bridge token not accepted.'], 401);
        }

        $data = $request->validate([
            'answers' => 'required|array|max:500',
            'answers.*.user_id' => 'nullable|string|max:64',
            'answers.*.unique_id' => 'nullable|string|max:64',
            'answers.*.nickname' => 'nullable|string|max:120',
            'answers.*.comment' => 'nullable|string|max:300',
            'answers.*.at' => 'nullable|integer',
        ]);

        $result = $this->live->answerTiktok($session, $data['answers']);

        return response()->json(['success' => true, 'data' => $result]);
    }

    private function find(string $code): LiveQuizSession
    {
        return LiveQuizSession::where('code', strtoupper(trim($code)))->firstOrFail();
    }
}
