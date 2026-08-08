<?php

namespace App\Console\Commands;

use App\Models\QuizEngine\Attempt;
use App\Models\QuizEngine\Quiz;
use App\Services\QuizEngine\QuizEngineService;
use Illuminate\Console\Command;

class ExpireQuizEngine extends Command
{
    protected $signature = 'quiz-engine:expire';

    protected $description = 'Expire stale quiz-engine attempts and mark finished quizzes as expired.';

    public function handle(QuizEngineService $engine): int
    {
        // Attempts: real-time API checks are the primary protection; this is cleanup.
        Attempt::where('status', Attempt::STATUS_IN_PROGRESS)
            ->where('expires_at', '<=', now())
            ->chunkById(200, function ($attempts) use ($engine) {
                foreach ($attempts as $attempt) {
                    $engine->expireIfNecessary($attempt);
                }
            });

        // Quizzes past their 24h window.
        Quiz::where('status', Quiz::STATUS_PUBLISHED)
            ->where('expires_at', '<=', now())
            ->update(['status' => Quiz::STATUS_EXPIRED]);

        $this->info('Quiz engine expiration pass completed.');

        return self::SUCCESS;
    }
}