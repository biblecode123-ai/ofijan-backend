<?php

namespace App\Http\Controllers\Api\V1\Admin\Telegram;

use App\Http\Controllers\Controller;
use App\Models\TelegramDailyPost;
use App\Jobs\SendTelegramDailyQuestionsJob;
use Illuminate\Http\Request;

class TelegramPostController extends Controller
{
    public function index(Request $request)
    {
        return TelegramDailyPost::with('department')
            ->orderBy('scheduled_for', 'desc')
            ->paginate();
    }

    public function show(TelegramDailyPost $post)
    {
        return $post->load('department', 'questions.question');
    }

    public function retry(TelegramDailyPost $post)
    {
        if ($post->status === 'sent') {
            return response()->json(['error' => 'Post already sent'], 422);
        }

        $post->update(['status' => 'pending', 'attempts' => $post->attempts + 1]);
        SendTelegramDailyQuestionsJob::dispatch($post);

        return response()->json(['message' => 'Retry dispatched']);
    }
}
