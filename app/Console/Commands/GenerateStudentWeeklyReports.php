<?php

namespace App\Console\Commands;

use App\Services\StudentWeeklyReportService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerateStudentWeeklyReports extends Command
{
    protected $signature = 'insights:generate-weekly-reports {--date= : Reference date (Y-m-d)}';
    protected $description = 'Generate immutable weekly student insight reports (Monday-Sunday)';

    public function handle(StudentWeeklyReportService $service): int
    {
        if (! app(\App\Services\Platform\FeatureSwitches::class)->enabled('report_generation')) {
            $this->info('Weekly reports are switched off.');

            return Command::SUCCESS;
        }

        $ref = $this->option('date') ? Carbon::parse($this->option('date')) : Carbon::now();
        [$start, $end] = $service->periodFor($ref->copy()->subWeek());
        $this->info("Generating weekly reports for {$start->toDateString()} to {$end->toDateString()}...");
        $count = $service->dispatchForAll($start, $end);
        $this->info("Queued {$count} unique student report jobs.");
        return Command::SUCCESS;
    }
}
