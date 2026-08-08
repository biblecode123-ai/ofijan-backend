<?php

namespace App\Http\Controllers\Api\V1\QuizEngine;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\QuizEngine\League;
use App\Models\QuizEngine\LeagueLeaderboard;
use App\Models\QuizEngine\Quiz;
use App\Models\QuizEngine\XpAward;
use App\Services\QuizEngine\Exceptions\QuizEngineException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Admin CRUD for league tiers.
 *
 * The league table is intentionally open-ended: any number of active leagues
 * can exist (Science, Social Science, Haramaya University, Football Fan,
 * Medical, Engineering, ...). Nothing is hard-coded. Only admins manage them;
 * students read tiers via /quiz-engine/leagues.
 */
class AdminLeagueController extends BaseController
{
    use HandlesQuizErrors;

    public function index(): JsonResponse
    {
        try {
            $leagues = League::orderBy('tier_order')->orderBy('id')->get();

            return $this->successResponse($leagues, 'League list');
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            // Normalize the slug BEFORE validation so the `unique` rule sees
            // the value that will actually be stored — otherwise 'Football
            // Fan' passes the raw uniqueness check and then collides with an
            // existing 'football-fan' (500 or silent duplicate).
            if ($request->filled('slug')) {
                $request->merge(['slug' => Str::slug($request->input('slug'))]);
            }

            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'slug' => 'required|string|max:100|unique:leagues,slug',
                'tier_order' => 'nullable|integer|min:0',
                'min_xp' => 'nullable|integer|min:0',
                'icon' => 'nullable|string|max:255',
                'is_active' => 'nullable|boolean',
            ]);

            $league = League::create([
                'name' => $validated['name'],
                'slug' => $validated['slug'],
                'tier_order' => $validated['tier_order'] ?? 0,
                'min_xp' => $validated['min_xp'] ?? 0,
                'icon' => $validated['icon'] ?? null,
                'is_active' => $validated['is_active'] ?? true,
            ]);

            return $this->createdResponse($league, 'League created');
        } catch (ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    public function update(Request $request, League $league): JsonResponse
    {
        try {
            // Same normalize-before-validate ordering as store(): the unique
            // rule must compare against the slug value that will be stored.
            if ($request->filled('slug')) {
                $request->merge(['slug' => Str::slug($request->input('slug'))]);
            }

            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:100',
                'slug' => 'sometimes|required|string|max:100|unique:leagues,slug,' . $league->id,
                'tier_order' => 'nullable|integer|min:0',
                'min_xp' => 'nullable|integer|min:0',
                'icon' => 'nullable|string|max:255',
                'is_active' => 'nullable|boolean',
            ]);

            $league->update($validated);

            return $this->successResponse($league, 'League updated');
        } catch (ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    /**
     * Deleting a league is blocked while any quiz, XP award, or leaderboard
     * row references it: quiz → league is authoritative, and destroying a
     * league would silently null award leagues and cascade-erase leaderboard
     * history — exactly the kind of silent league change the business rules
     * forbid. Deactivate (is_active = false) instead; reassign quizzes first
     * for fully unused leagues.
     */
    public function destroy(Request $request, League $league): JsonResponse
    {
        try {
            $referenced = Quiz::where('league_id', $league->id)->exists()
                || XpAward::where('league_id', $league->id)->exists()
                || LeagueLeaderboard::where('league_id', $league->id)->exists();

            if ($referenced) {
                throw new QuizEngineException('LEAGUE_HAS_QUIZZES', 422);
            }

            $league->delete();

            return $this->noContentResponse('League deleted');
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }
}
