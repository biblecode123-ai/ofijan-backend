<?php

namespace App\Jobs;

use App\Models\Question;
use App\Services\AIImport\VisualizationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateVisualizationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;
    public int $timeout = 120;
    public int $backoff = 30;

    public function __construct(
        public int $questionId
    ) {}

    public function handle(): void
    {
        $question = Question::find($this->questionId);

        if (!$question) {
            Log::warning("GenerateVisualizationJob: Question {$this->questionId} not found");
            return;
        }

        if ($question->visualization_generated) {
            return;
        }

        $service = new VisualizationService();
        $service->generateForQuestion($question);
    }

    public function failed(\Throwable $exception): void
    {
        Log::error("GenerateVisualizationJob failed for question {$this->questionId}: " . $exception->getMessage());
    }
}
