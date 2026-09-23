<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

/**
 * Seeds the Tutorial Package as a regular subscription plan — the Tutorial
 * Package is NOT a separate product; it rides the existing payment +
 * subscription architecture entirely.
 *
 * Idempotent: safe to run repeatedly and on production.
 *   php artisan db:seed --class=PlanTutorialPackageSeeder
 */
class PlanTutorialPackageSeeder extends Seeder
{
    public function run(): void
    {
        Plan::withTrashed()->firstOrCreate(
            ['name' => 'Tutorial Package'],
            [
                'price'          => 1000.00,
                'duration_days'  => 365,
                'description'    => 'Department-focused learning package: access the tutorials, learning resources and exams for your own department while the subscription is active.',
                'is_active'      => true,
            ]
        );

        // Restore if it was soft-deleted previously.
        Plan::withTrashed()
            ->where('name', 'Tutorial Package')
            ->whereNotNull('deleted_at')
            ->update(['deleted_at' => null]);
    }
}
