<?php

namespace App\Jobs;

use App\Models\StudentWeeklyReport;
use App\Services\Performance\WeeklyRecommendationEngine;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class EvaluateWeeklyRecommendationsJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 180;
    public int $uniqueFor = 86400;

    public function __construct(public int $reportId) {}

    public function uniqueId(): string
    {
        return (string) $this->reportId;
    }

    public function handle(WeeklyRecommendationEngine $engine): void
    {
        $report = StudentWeeklyReport::query()->findOrFail($this->reportId);
        $engine->evaluate($report);
        GenerateWeeklyReportPdfJob::dispatch($report->id);
    }

    public function failed(\Throwable $exception): void
    {
        StudentWeeklyReport::query()->whereKey($this->reportId)->update([
            'generation_error' => mb_substr('Recommendation evaluation failed: '.$exception->getMessage(), 0, 4000),
        ]);
    }
}
