<?php

namespace App\Jobs;

use App\Models\StudentWeeklyReport;
use App\Services\WeeklyReportPdfService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateWeeklyReportPdfJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 300;
    public int $uniqueFor = 86400;
\n    public function uniqueId(): string\n    {\n        return (string) $this->reportId;\n    }

    public function __construct(public int $reportId) {}

    public function handle(WeeklyReportPdfService $pdf): void
    {
        $report = StudentWeeklyReport::query()->findOrFail($this->reportId);
        $pdf->generate($report);
    }

    public function failed(\Throwable $exception): void
    {
        StudentWeeklyReport::query()->whereKey($this->reportId)->update([
            'pdf_status' => 'failed',
            'generation_error' => mb_substr($exception->getMessage(), 0, 4000),
        ]);
    }
}
