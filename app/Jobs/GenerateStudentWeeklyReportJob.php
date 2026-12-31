<?php

namespace App\Jobs;

use App\Models\StudentWeeklyReport;
use App\Jobs\EvaluateWeeklyRecommendationsJob;
use App\Services\StudentWeeklyReportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateStudentWeeklyReportJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 300;
    public int $uniqueFor = 86400;

    public function __construct(
        public int $studentId,
        public string $periodStart,
        public string $periodEnd
    ) {}

    public function uniqueId(): string
    {
        return $this->studentId.':'.$this->periodStart;
    }

    public function handle(StudentWeeklyReportService $service): void
    {
        $report = $service->generateForStudent(
            $this->studentId,
            \Carbon\Carbon::parse($this->periodStart, 'Africa/Addis_Ababa'),
            \Carbon\Carbon::parse($this->periodEnd, 'Africa/Addis_Ababa')
        );

        GenerateWeeklyReportPdfJob::dispatch($report->id);
        EvaluateWeeklyRecommendationsJob::dispatch($report->id);
    }

    public function failed(\Throwable $exception): void
    {
        StudentWeeklyReport::query()
            ->where('student_id', $this->studentId)
            ->where('period_start', $this->periodStart)
            ->update([
                'generation_status' => 'failed',
                'generation_error' => mb_substr($exception->getMessage(), 0, 4000),
            ]);
    }
}
