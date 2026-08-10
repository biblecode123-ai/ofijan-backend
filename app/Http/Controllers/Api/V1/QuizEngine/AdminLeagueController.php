<?php

namespace App\Http\Controllers\Api\V1\QuizEngine;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\QuizEngine\League;
use App\Models\QuizEngine\LeagueLeaderboard;
use App\Models\QuizEngine\LeagueMembership;
use App\Models\QuizEngine\Quiz;
use App\Models\QuizEngine\XpAward;
use App\Models\User;
use App\Services\QuizEngine\Exceptions\QuizEngineException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Admin CRUD for league tiers and participant management.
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
            $leagues = League::withCount(['quizzes', 'memberships'])
                ->orderBy('tier_order')
                ->orderBy('id')
                ->get();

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

    /**
     * List all participants (enrolled students) in a given league.
     */
    public function participants(Request $request, League $league): JsonResponse
    {
        try {
            $search = $request->query('search');
            $perPage = min(100, max(1, (int) ($request->query('per_page', 20))));

            $query = LeagueMembership::with('student')
                ->where('league_id', $league->id);

            if ($search) {
                $query->whereHas('student', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            $memberships = $query->orderByDesc('joined_at')->paginate($perPage);

            $data = [
                'current_page' => $memberships->currentPage(),
                'per_page' => $memberships->perPage(),
                'total' => $memberships->total(),
                'total_pages' => $memberships->lastPage(),
                'data' => collect($memberships->items())->map(function ($m) {
                    return [
                        'membership_id' => $m->id,
                        'student_id' => $m->student_id,
                        'name' => $m->student?->name ?? 'Unknown Student',
                        'email' => $m->student?->email,
                        'avatar' => $m->student?->avatar,
                        'joined_at' => $m->joined_at?->toIso8601String(),
                    ];
                })->values(),
            ];

            return $this->successResponse($data, 'League participants');
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    /**
     * Add a participant (student) to a league manually.
     */
    public function addParticipant(Request $request, League $league): JsonResponse
    {
        try {
            $validated = $request->validate([
                'student_id' => 'required|exists:users,id',
            ]);

            $studentId = $validated['student_id'];
            $student = User::findOrFail($studentId);

            $membership = LeagueMembership::firstOrCreate(
                ['student_id' => $student->id, 'league_id' => $league->id],
                ['joined_at' => now()]
            );

            return $this->createdResponse([
                'membership_id' => $membership->id,
                'league_id' => $league->id,
                'student_id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'joined_at' => $membership->joined_at?->toIso8601String(),
            ], 'Participant added to league');
        } catch (ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    /**
     * Remove a participant (student) from a league.
     */
    public function removeParticipant(Request $request, League $league, int $studentId): JsonResponse
    {
        try {
            $deleted = LeagueMembership::where('league_id', $league->id)
                ->where('student_id', $studentId)
                ->delete();

            if (!$deleted) {
                return $this->errorResponse('Participant not found in this league', 404);
            }

            return $this->successResponse(null, 'Participant removed from league');
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }
}
