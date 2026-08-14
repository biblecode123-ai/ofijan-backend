<?php

namespace App\Http\Controllers\Api\V1\Quiz;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\League;
use App\Models\LeagueLeaderboard;
use App\Models\StreakMilestone;
use App\Services\Quiz\QuizService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Admin (CMS) configuration for the Quiz feature:
 *  - Leagues (create/edit/activate/deactivate/delete + leaderboard view)
 *  - Streak milestones (admin-configurable rewards — nothing is hardcoded)
 *
 * Leagues deliberately have NO active start/end interval: a League is an
 * ongoing grouping system and each Quiz owns its own availability window.
 */
class AdminQuizController extends BaseController
{
    /* ------------------------------------------------------------------
     | Leagues
     | ------------------------------------------------------------------ */

    public function leagues()
    {
        return response()->json([
            'success' => true,
            'data' => League::withCount('memberships')
                ->orderBy('tier_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function storeLeague(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'nullable|string|max:100|unique:leagues,slug',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $league = League::create([
            'name' => $request->name,
            'slug' => $request->slug ?: Str::slug($request->name),
            'description' => $request->description,
            'icon' => $request->icon,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return response()->json(['success' => true, 'data' => $league], 201);
    }

    public function updateLeague(Request $request, $id)
    {
        $league = League::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:100',
            'slug' => 'nullable|string|max:100|unique:leagues,slug,'.$league->id,
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $league->update($request->only(['name', 'slug', 'description', 'icon', 'is_active']));

        return response()->json(['success' => true, 'data' => $league]);
    }

    public function destroyLeague($id)
    {
        $league = League::findOrFail($id);

        // Memberships/leaderboard rows cascade via FK. Existing exams keep
        // their league_id nulled via nullOnDelete.
        $league->delete();

        return response()->json(['success' => true, 'message' => 'League deleted.']);
    }

    public function leagueLeaderboard(Request $request, $id)
    {
        $league = League::findOrFail($id);
        $period = $request->query('period', LeagueLeaderboard::PERIOD_ALL_TIME);

        if (! in_array($period, LeagueLeaderboard::PERIODS, true)) {
            return response()->json(['success' => false, 'message' => 'Invalid period.'], 422);
        }

        return response()->json([
            'success' => true,
            'data' => app(QuizService::class)->leagueLeaderboard($league, $period, (int) $request->get('limit', 100)),
        ]);
    }

    /* ------------------------------------------------------------------
     | Streak milestones
     | ------------------------------------------------------------------ */

    public function milestones()
    {
        return response()->json([
            'success' => true,
            'data' => StreakMilestone::orderBy('sort_order')->orderBy('required_days')->get(),
        ]);
    }

    public function storeMilestone(Request $request)
    {
        $request->validate([
            'required_days' => 'required|integer|min:1|unique:streak_milestones,required_days',
            'reward_xp' => 'required|integer|min:1',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $milestone = StreakMilestone::create([
            'required_days' => $request->required_days,
            'reward_xp' => $request->reward_xp,
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) $request->input('sort_order', 0),
        ]);

        return response()->json(['success' => true, 'data' => $milestone], 201);
    }

    public function updateMilestone(Request $request, $id)
    {
        $milestone = StreakMilestone::findOrFail($id);

        $request->validate([
            'required_days' => 'sometimes|integer|min:1|unique:streak_milestones,required_days,'.$milestone->id,
            'reward_xp' => 'sometimes|integer|min:1',
            'name' => 'sometimes|string|max:100',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $milestone->update($request->only(['required_days', 'reward_xp', 'name', 'description', 'is_active', 'sort_order']));

        return response()->json(['success' => true, 'data' => $milestone]);
    }

    public function destroyMilestone($id)
    {
        $milestone = StreakMilestone::findOrFail($id);
        $milestone->delete();

        return response()->json(['success' => true, 'message' => 'Streak milestone deleted.']);
    }
}
