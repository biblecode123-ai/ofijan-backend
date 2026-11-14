<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ReconcilePremiumSubscriptions extends Command
{
    protected $signature = 'premium:reconcile {--dry-run : Preview changes without applying them}';
    protected $description = 'Reconcile subscription department associations';

    public function handle()
    {
        $dryRun = $this->option('dry-run');

        $this->info($dryRun ? 'Running in dry-run mode...' : 'Applying changes...');

        $subscriptions = Subscription::whereNull('department_id')
            ->whereHas('user', function ($query) {
                $query->whereNotNull('department_id');
            })
            ->get();

        foreach ($subscriptions as $subscription) {
            $user = $subscription->user;
            
            $this->info("Subscription ID: {$subscription->id} for User ID: {$user->id}. Setting department_id to: {$user->department_id}");

            if (!$dryRun) {
                $subscription->update(['department_id' => $user->department_id]);
            }
        }

        $this->info('Reconciliation complete.');
    }
}
