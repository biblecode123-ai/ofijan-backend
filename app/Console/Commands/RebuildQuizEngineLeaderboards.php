<?php

namespace App\Console\Commands;

use App\Models\QuizEngine\League;
use App\Models\QuizEngine\LeagueLeaderboard;
use App\Models\QuizEngine\XpAward;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

/**
 * Rebuilds league leaderboards from quiz_engine_xp_awards for every period
 * (daily/weekly/monthly/all_time) and league, then recalculates ranks.
 * Mirrors the proven quiz_leaderboards + recalculateRanks pattern.
 */
class RebuildQuizEngineLeaderboards extends Command
{
    protected $signature = 'quiz-engine:leaderboards';

    protected $description = 'Rebuild league leaderboards from quiz engine XP awards.';

    public function handle(): int
    {
        $periods = [
            LeagueLeaderboard::PERIOD_DAILY => [now()->startOfDay(), now()->endOfDay()],
            LeagueLeaderboard::PERIOD_WEEKLY => [now()->startOfWeek(), now()->endOfWeek()],
            LeagueLeaderboard::PERIOD_MONTHLY => [now()->startOfMonth(), now()->endOfMonth()],
            LeagueLeaderboard::PERIOD_ALL_TIME => [now()->subYears(10), now()],
        ];

        $leagues = League::where('is_active', true)->get();

        foreach ($periods as $periodType => [$start, $end]) {
            $this->rebuildPeriod($leagues, $periodType, $start, $end);
        }

        $this->info('League leaderboards rebuilt.');

        return self::SUCCESS;
    }

    /**
     * Rebuild one league × period window from XP awards.
     */
    private function rebuildPeriod($leagues, string $periodType, Carbon $start, Carbon $end): void
    {
        $aggregates = XpAward::select('league_id', 'user_id')
            ->selectRaw('SUM(total_xp) as total_xp')
            ->selectRaw('COUNT(*) as quizzes_completed')
            ->whereNotNull('league_id')
            ->whereBetween('awarded_at', [$start, $end])
            ->groupBy('league_id', 'user_id')
            ->get()
            ->groupBy('league_id');

        foreach ($leagues as $league) {
            // Reset the window for this league + period, then rebuild.
            LeagueLeaderboard::where('league_id', $league->id)
                ->where('period_type', $periodType)
                ->whereDate('period_start', $start->toDateString())
                ->delete();

            foreach (($aggregates[$league->id] ?? collect()) as $row) {
                LeagueLeaderboard::create([
                    'league_id' => $league->id,
                    'user_id' => $row->user_id,
                    'period_type' => $periodType,
                    'period_start' => $start->toDateString(),
                    'period_end' => $end->toDateString(),
                    'total_xp' => (int) $row->total_xp,
                    'quizzes_completed' => (int) $row->quizzes_completed,
                ]);
            }

            LeagueLeaderboard::recalculateRanks($league->id, $periodType, $start->toDateString());
        }
    }
}
