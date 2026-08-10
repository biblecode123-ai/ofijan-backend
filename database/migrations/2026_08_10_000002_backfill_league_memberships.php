<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Backfill: enroll every XP-earning student into their CURRENT bracket league
 * (the same league League::forStudent would resolve — highest active tier whose
 * min_xp <= lifetime XP). This keeps the existing XP/speed leaderboards exactly
 * as they were before memberships existed; from here on, joining extra leagues
 * is an explicit student choice.
 */
return new class extends Migration
{
    public function up(): void
    {
        $leagues = DB::table('leagues')
            ->where('is_active', true)
            ->orderBy('tier_order') // ascending — the last qualifying tier wins
            ->get();

        if ($leagues->isEmpty()) {
            return;
        }

        $lifetimeByUser = DB::table('quiz_engine_xp_awards')
            ->selectRaw('user_id, SUM(total_xp) as lifetime')
            ->groupBy('user_id')
            ->get();

        $now = now();
        $rows = [];

        foreach ($lifetimeByUser as $row) {
            $bracket = null;
            foreach ($leagues as $league) {
                if ($league->min_xp <= $row->lifetime) {
                    $bracket = $league;
                }
            }
            if (!$bracket) {
                continue;
            }
            $rows[] = [
                'student_id' => (int) $row->user_id,
                'league_id' => (int) $bracket->id,
                'joined_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('quiz_engine_league_memberships')->insertOrIgnore($chunk);
        }
    }

    public function down(): void
    {
        // Backfill is intentionally NOT reversed on rollback — the memberships
        // table itself is dropped by the schema migration's down().
    }
};
