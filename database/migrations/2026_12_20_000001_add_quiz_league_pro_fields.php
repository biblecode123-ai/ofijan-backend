<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Quiz League "pro" fields. Add-only and guarded, so it is safe to run on a
 * database that already has some of these columns.
 *
 *  - streaks.freezes_available / freezes_used_total / last_freeze_used_on:
 *    Duolingo-style streak freezes. A freeze covers one missed day.
 *  - streak_milestones.reward_freezes: how many freezes a milestone grants.
 *  - league_leaderboards.previous_rank: rank before the last change, so the
 *    leaderboard (and the live stream view) can show who moved up or down.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('streaks')) {
            Schema::table('streaks', function (Blueprint $table) {
                if (! Schema::hasColumn('streaks', 'freezes_available')) {
                    $table->unsignedTinyInteger('freezes_available')->default(0)->after('longest_streak');
                }
                if (! Schema::hasColumn('streaks', 'freezes_used_total')) {
                    $table->unsignedInteger('freezes_used_total')->default(0)->after('longest_streak');
                }
                if (! Schema::hasColumn('streaks', 'last_freeze_used_on')) {
                    $table->date('last_freeze_used_on')->nullable()->after('last_active_date');
                }
            });
        }

        if (Schema::hasTable('streak_milestones') && ! Schema::hasColumn('streak_milestones', 'reward_freezes')) {
            Schema::table('streak_milestones', function (Blueprint $table) {
                $table->unsignedTinyInteger('reward_freezes')->default(0)->after('reward_xp');
            });
        }

        if (Schema::hasTable('league_leaderboards') && ! Schema::hasColumn('league_leaderboards', 'previous_rank')) {
            Schema::table('league_leaderboards', function (Blueprint $table) {
                $table->unsignedInteger('previous_rank')->nullable()->after('rank');
            });
        }
    }

    public function down(): void
    {
        foreach ([
            'streaks' => ['freezes_available', 'freezes_used_total', 'last_freeze_used_on'],
            'streak_milestones' => ['reward_freezes'],
            'league_leaderboards' => ['previous_rank'],
        ] as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            $existing = array_values(array_filter($columns, fn ($c) => Schema::hasColumn($table, $c)));
            if ($existing) {
                Schema::table($table, fn (Blueprint $t) => $t->dropColumn($existing));
            }
        }
    }
};
