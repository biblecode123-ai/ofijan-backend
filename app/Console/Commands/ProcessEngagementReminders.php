<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\StudentEngagementReminderService;

class ProcessEngagementReminders extends Command
{
    protected $signature = 'insights:process-engagement-reminders';
    protected $description = 'Process forgotten-topic and inactive-student engagement reminders';

    public function handle(StudentEngagementReminderService $service): int
    {
        $this->info('Processing engagement reminders...');
        $count = $service->processReminders();
        $this->info("Created {$count} reminder(s).");
        return Command::SUCCESS;
    }
}
