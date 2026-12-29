<?php

namespace App\\Console\\Commands;

use App\\Services\\StudentWeeklyReportDeliveryService;
use Illuminate\\Console\\Command;

class DeliverStudentWeeklyReports extends Command
{
    protected $signature = 'insights:deliver-weekly-reports {--limit=200 : Max reports to process}';
    protected $description = 'Deliver pending weekly student insight reports via private Telegram messages';

    public function handle(StudentWeeklyReportDeliveryService $service): int
    {
        if (! $service->enabled()) {
            $this->info('Weekly report Telegram delivery is disabled by feature flag.');
            return Command::SUCCESS;
        }

        $limit = (int) $this->option('limit');
        $count = $service->deliverPending($limit);
        $this->info("Delivered {$count} weekly reports.");
        return Command::SUCCESS;
    }
}
