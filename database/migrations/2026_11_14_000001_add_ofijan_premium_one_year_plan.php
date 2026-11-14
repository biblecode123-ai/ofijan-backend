<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Mobile-app launch plan: one payment of 400 ETB unlocks every question of
 * every exam (exams with >= EXAM_FREE_MAX_QUESTIONS questions) in the
 * student's department for one year. Idempotent: an existing plan with the
 * same name is left as the admin configured it.
 */
return new class extends Migration
{
    private const NAME = 'Ofijan Premium (1 Year)';

    public function up(): void
    {
        if (! Schema::hasTable('plans')) {
            return;
        }
        if (DB::table('plans')->where('name', self::NAME)->whereNull('deleted_at')->exists()) {
            return;
        }

        $row = [
            'name' => self::NAME,
            'price' => '400.00',
            'duration_days' => 365,
            'description' => 'Unlock every question in every exam for your department for one year.',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];
        if (Schema::hasColumn('plans', 'trial_type')) {
            $row['trial_type'] = 'time';
        }
        if (Schema::hasColumn('plans', 'has_unlimited_access')) {
            $row['has_unlimited_access'] = true;
        }

        DB::table('plans')->insert($row);
    }

    public function down(): void
    {
        if (Schema::hasTable('plans')) {
            DB::table('plans')->where('name', self::NAME)->delete();
        }
    }
};
