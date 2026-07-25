<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ExpireSubscriptions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscriptions:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expire subscriptions that have passed their end_date and remove premium status from expired users';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Checking for expired subscriptions...');

        try {
            // Find users whose premium has expired
            $expiredUsers = User::where('is_premium', true)
                ->where('premium_expires_at', '<', now())
                ->get();

            $userCount = $expiredUsers->count();

            foreach ($expiredUsers as $user) {
                $user->update(['is_premium' => false]);
            }

            // Update expired subscriptions
            $subscriptionCount = Subscription::where('status', 'active')
                ->where('end_date', '<', now())
                ->update(['status' => 'expired']);

            $this->info("Expired premium for {$userCount} user(s).");
            $this->info("Expired {$subscriptionCount} subscription(s).");

            Log::info('Subscription expiry check completed', [
                'users_expired' => $userCount,
                'subscriptions_expired' => $subscriptionCount,
            ]);

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Failed to expire subscriptions: ' . $e->getMessage());
            Log::error('Subscription expiry command failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return Command::FAILURE;
        }
    }
}
