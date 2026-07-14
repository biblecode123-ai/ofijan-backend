<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // Run hourly to check and expire subscriptions
        $schedule->call(function () {
            // Find users whose premium has expired
            $expiredUsers = \App\Models\User::where('is_premium', true)
                ->where('premium_expires_at', '<', now())
                ->get();

            foreach ($expiredUsers as $user) {
                $user->update(['is_premium' => false]);
            }

            // Update expired subscriptions
            \App\Models\Subscription::where('status', 'active')
                ->where('end_date', '<', now())
                ->update(['status' => 'expired']);
        })->hourly();

        // Study Plan Notifications
        $schedule->command('studyplan:reminders')->everyFifteenMinutes();
        $schedule->command('studyplan:missed-tasks')->hourly();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
