<?php

namespace App\Http\Controllers\Api\V1\Tutor;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\ShowcasedStudent;
use App\Models\TutorGrade;
use App\Models\TutorMarketplace\TutorSubject;
use App\Models\TutorMessage;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Validator;

class TutorController extends BaseController
{
    public function createProfile(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:users,id',
            'bio' => 'nullable|string|max:1000',
            'is_tutor' => 'required|boolean',
            'grades' => 'required_if:is_tutor,true|array',
            'grades.*.grade_level' => 'required|integer|between:6,12',
            'grades.*.hourly_rate' => 'nullable|numeric|min:0',
            'grades.*.is_negotiable' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors());
        }

        $user = User::find($request->student_id);
        if (!$user || $user->role()?->first()?->slug !== 'student') {
            return $this->errorResponse('Only students can become tutors', 422);
        }

        $tutorProfile = TutorProfile::where('student_id', $request->student_id)->first();

        if (! $request->is_tutor) {
            if ($tutorProfile) {
                $tutorProfile->deactivate();
                $tutorProfile->grades()->delete();
            }

            return $this->successResponse(null, 'Tutor profile deactivated');
        }

        if (! $tutorProfile) {
            $tutorProfile = TutorProfile::create([
                'student_id' => $request->student_id,
                'bio' => $request->bio,
                'status' => 'active',
            ]);
        } else {
            $tutorProfile->update([
                'bio' => $request->bio,
                'status' => 'active',
            ]);
        }

        $tutorProfile->grades()->delete();

        foreach ($request->grades as $grade) {
            TutorGrade::create([
                'tutor_profile_id' => $tutorProfile->id,
                'grade_level' => $grade['grade_level'],
                'hourly_rate' => $grade['hourly_rate'],
                'is_negotiable' => $grade['is_negotiable'],
            ]);
        }

        return $this->createdResponse($tutorProfile->load('grades'), 'Tutor profile created successfully');
    }

    public function getProfile($studentId): JsonResponse
    {
        $tutorProfile = TutorProfile::where('student_id', $studentId)
            ->with('grades')
            ->first();

        if (! $tutorProfile) {
            return $this->notFoundResponse('Tutor profile not found');
        }

        return $this->successResponse($tutorProfile);
    }

    public function getTutors(Request $request): JsonResponse
    {
        $query = TutorProfile::where('status', 'active')
            ->with(['student:id,name,email', 'grades', 'subjects']);

        if ($request->has('grade_level')) {
            $query->whereHas('grades', function ($q) use ($request) {
                $q->where('grade_level', $request->grade_level);
            });
        }

        // Doc: GET /tutors accepts a `subject` query param to filter the directory.
        if ($request->has('subject')) {
            $query->whereHas('subjects', function ($q) use ($request) {
                $q->where('subject_name', 'like', '%' . $request->subject . '%');
            });
        }

        // Doc: GET /tutors accepts a `region` query param — "Nearby tutors".
        // The tutor's region comes from their apply-form LocationPicker and is
        // persisted on the profile; subject rows carry it too (tutor_subjects.region).
        if ($request->has('region') && trim((string) $request->region) !== '') {
            $region = trim((string) $request->region);
            $query->where(function ($q) use ($region) {
                // Match the profile's region OR any regional subject row, so
                // tutors who registered regional subjects are found too.
                $q->where('region', 'like', '%' . $region . '%')
                    ->orWhereHas('subjects', function ($sq) use ($region) {
                        $sq->where('region', 'like', '%' . $region . '%');
                    });
            });
        }

        $tutors = $query->paginate(10);

        return $this->paginatedResponse($tutors);
    }

    /**
     * Distinct subjects tutors have registered, optionally filtered by
     * `grade_level` (the request-a-tutor form fetches these after the
     * requester picks a grade). Public endpoint — no auth required.
     *
     * For grades 6–8 the Ethiopian primary curriculum is region-based: each
     * region teaches its own mother-tongue subject (e.g. Afaan Oromoo in
     * Oromia, Tigrigna in Tigray). Pass `region` to have that subject appended
     * to the list for those grades.
     */
    public function getSubjects(Request $request): JsonResponse
    {
        try {
            $grade = $request->query('grade_level');
            $region = $request->query('region');

            $query = TutorSubject::where('is_active', true)
                ->whereHas('tutorProfile', function ($q) {
                    $q->where('status', 'active');
                });

            if ($grade !== null && $grade !== '') {
                // grade_levels is a JSON array of strings, e.g. ["6","8","9"].
                // whereJsonContains is MySQL-only (Laravel's sqlite grammar
                // throws), so match the quote-wrapped token with LIKE — same
                // result on MySQL and SQLite, keeping this endpoint testable
                // on the sqlite smoke-test database.
                $query->where('grade_levels', 'like', '%"' . $grade . '"%');
            }

            $subjects = $query->select('subject_name')
                ->distinct()
                ->orderBy('subject_name')
                ->pluck('subject_name')
                ->toArray();

            // Regional mother-tongue subjects for the primary grades (6–8).
            // Several regions teach more than one language (e.g. Gambela:
            // Nuer, Anuak, Majang), so append every subject for the region.
            if ($grade !== null && $grade !== '' && in_array((string) $grade, ['6', '7', '8'], true)) {
                $regional = $this->regionalLanguageSubjects($region);
                foreach ($regional as $subject) {
                    if (!in_array($subject, $subjects, true)) {
                        $subjects[] = $subject;
                    }
                }
                sort($subjects);
            }

            return $this->successResponse($subjects, 'Subjects retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Error retrieving subjects', $e);
        }
    }

    /**
     * Regional language (mother-tongue) subjects taught in grades 6–8, keyed
     * by Ethiopian region. Region labels come from the map/geocoder (e.g.
     * "Oromia Region, Ethiopia"), so matching is a case-insensitive fragment
     * check that tolerates spellings like Oromia/Oromiya and Tigray/Tigrai.
     *
     * The canonical map lives in config/tutor.php (mirrored by the frontend's
     * regionalSubjects.ts) — several regions teach multiple languages.
     */
    /**
     * Great-circle distance (km) between two GPS points using the Haversine
     * formula. Computed in PHP (not SQL) so it works identically on MySQL and
     * the sqlite smoke-test database, and so tutors without coordinates can be
     * sorted to the end of a "nearby" list.
     */
    private function haversineKm(float $lat1, float $lng1, $lat2, $lng2): ?float
    {
        if ($lat2 === null || $lng2 === null || !is_numeric($lat2) || !is_numeric($lng2)) {
            return null;
        }

        $lat2 = (float) $lat2;
        $lng2 = (float) $lng2;
        $earthRadiusKm = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;
        $distance = $earthRadiusKm * 2 * atan2(sqrt($a), sqrt(1 - $a));

        // One decimal place is plenty for a "X km away" chip.
        return round($distance, 1);
    }

    private function regionalLanguageSubjects(?string $region): array
    {
        if ($region === null || trim($region) === '') {
            return [];
        }

        $r = mb_strtolower(trim($region));

        foreach (config('tutor.regional_subjects', []) as $needle => $subjects) {
            if (str_contains($r, $needle)) {
                return $subjects;
            }
        }

        return [];
    }

    public function getTutorStats(Request $request): JsonResponse
    {
        $totalTutors = TutorProfile::where('status', 'active')->count();

        $tutorsByGrade = TutorGrade::select('grade_level')
            ->selectRaw('COUNT(DISTINCT tutor_profile_id) as tutor_count')
            ->groupBy('grade_level')
            ->orderBy('grade_level')
            ->get();

        $tutorsByGradeProfiles = [];
        foreach (range(6, 12) as $grade) {
            $tutorIds = TutorGrade::where('grade_level', $grade)
                ->pluck('tutor_profile_id')
                ->unique();

            $tutors = TutorProfile::where('status', 'active')
                ->whereIn('id', $tutorIds)
                ->with(['student:id,name,email', 'grades'])
                ->get();

            $tutorsByGradeProfiles[$grade] = $tutors;
        }

        return $this->successResponse([
            'total_tutors' => $totalTutors,
            'tutors_by_grade' => $tutorsByGrade,
            'tutor_profiles_by_grade' => $tutorsByGradeProfiles,
        ]);
    }

    public function getShowcasedStudents(Request $request): JsonResponse
    {
        $query = ShowcasedStudent::with(['student:id,name,email', 'tutorProfile.grades']);

        if (! $request->has('include_inactive')) {
            $query->where('status', 'active');
        }

        $showcases = $query->paginate(10);

        return $this->paginatedResponse($showcases);
    }

    public function createShowcase(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:users,id',
            'profile_type' => 'required|in:competition,top-achiever',
            'tutor_profile_id' => 'nullable|exists:tutor_profiles,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors());
        }

        $showcase = ShowcasedStudent::create($request->all());

        return $this->createdResponse($showcase->load(['student', 'tutorProfile']), 'Showcase created successfully');
    }

    public function updateShowcase(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'profile_type' => 'sometimes|in:competition,top-achiever',
            'tutor_profile_id' => 'nullable|exists:tutor_profiles,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'status' => 'sometimes|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors());
        }

        $showcase = ShowcasedStudent::findOrFail($id);
        $showcase->update($request->all());

        return $this->successResponse($showcase->load(['student', 'tutorProfile']), 'Showcase updated successfully');
    }

    public function deleteShowcase($id): JsonResponse
    {
        $showcase = ShowcasedStudent::findOrFail($id);
        $showcase->delete();

        return $this->noContentResponse('Showcase deleted successfully');
    }

    public function sendMessage(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return $this->unauthorizedResponse('You must be logged in to send messages.');
        }

        $validator = Validator::make($request->all(), [
            'receiver_id' => 'required|exists:users,id|different:sender_id',
            'message' => 'required|string|max:2000',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors());
        }

        $message = TutorMessage::create([
            'sender_id' => $user->id,
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
        ]);

        return $this->createdResponse($message->load(['sender', 'receiver']), 'Message sent successfully');
    }

    public function getMessages($userId): JsonResponse
    {
        $messages = TutorMessage::where('receiver_id', $userId)
            ->orWhere('sender_id', $userId)
            ->with(['sender:id,name,email', 'receiver:id,name,email'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($messages);
    }

    public function getMyMessages(Request $request): JsonResponse
    {
        $user = $request->user();

        $messages = TutorMessage::where(function ($query) use ($user) {
            $query->where('receiver_id', $user->id)
                  ->orWhere('sender_id', $user->id);
        })
            ->with(['sender:id,name,email', 'receiver:id,name,email'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($messages, 'Your messages retrieved successfully');
    }

    /**
     * Conversations grouped by the other party, computed server-side so the
     * inbox doesn't have to fetch every message page and group client-side.
     *
     * Response data: list of { user, unread_count, message_count, last_message,
     * page, has_more, messages }, sorted by most recent activity (newest
     * conversation first). Each conversation carries up to 100 messages
     * (chronological) per page.
     *
     * Per-conversation pagination: pass ?with={otherUserId}&page={n} to load
     * page n of THAT conversation's thread (older history) while the rest of
     * the grouping stays page 1 — so the sidebar is always consistent and one
     * request is enough. `page` is 1-based; `has_more` tells the caller whether
     * older messages remain beyond the returned page.
     *
     * Delta mode: pass ?since={ISO8601} to fetch ONLY conversations that have
     * new messages created after that timestamp, each carrying just those new
     * messages plus current unread_count/message_count. The response's
     * `meta.server_time` should be used as the next `since` anchor, so polling
     * is lightweight (no full regroup every time).
     *
     * Search: pass ?search={name} to keep only conversations with the other
     * party whose name contains the term (case-insensitive), so the inbox can
     * filter by tutor server-side.
     */
    public function getConversations(Request $request): JsonResponse
    {
        $user = $request->user();

        $perPage = 100;
        $withUserId = $request->query('with') !== null ? (int) $request->query('with') : null;
        $page = max(1, (int) $request->query('page', 1));

        $search = $request->query('search');
        if (!is_string($search)) {
            $search = null;
        }
        $searchTerm = $search !== null ? mb_strtolower(trim($search)) : null;

        $since = null;
        $sinceRaw = $request->query('since');
        if (is_string($sinceRaw) && $sinceRaw !== '') {
            try {
                $since = \Illuminate\Support\Carbon::parse($sinceRaw);
            } catch (\Throwable $e) {
                $since = null; // invalid anchor → fall back to a full fetch
            }
        }

        // All distinct user ids the current user has exchanged messages with.
        $otherUserIds = TutorMessage::where(function ($query) use ($user) {
            $query->where('receiver_id', $user->id)
                  ->orWhere('sender_id', $user->id);
        })
            ->selectRaw('CASE WHEN sender_id = ? THEN receiver_id ELSE sender_id END as other_id', [$user->id])
            ->groupBy('other_id')
            ->pluck('other_id');

        $conversations = [];

        foreach ($otherUserIds as $otherId) {
            $otherId = (int) $otherId;
            $otherUser = User::find($otherId);
            if (!$otherUser) {
                continue;
            }

            // Server-side name filter (case-insensitive contains).
            if ($searchTerm !== null && $searchTerm !== '') {
                $haystack = mb_strtolower($otherUser->name ?? '');
                if (!str_contains($haystack, $searchTerm)) {
                    continue;
                }
            }

            $threadQuery = function ($query) use ($user, $otherId) {
                $query->where(function ($q) use ($user, $otherId) {
                    $q->where('sender_id', $user->id)->where('receiver_id', $otherId);
                })->orWhere(function ($q) use ($user, $otherId) {
                    $q->where('sender_id', $otherId)->where('receiver_id', $user->id);
                });
            };

            $unreadCount = TutorMessage::where($threadQuery)
                ->where('receiver_id', $user->id)
                ->where('is_read', false)
                ->count();

            $totalCount = TutorMessage::where($threadQuery)->count();

            // Delta mode: only conversations with messages created after the
            // anchor, carrying just those new messages (chronological).
            $isTarget = $withUserId !== null && $withUserId === $otherId;
            $threadPage = $since !== null ? 1 : ($isTarget ? $page : 1);

            $messagesQuery = TutorMessage::where($threadQuery)
                ->with(['sender:id,name,email', 'receiver:id,name,email'])
                ->orderBy('created_at', 'desc');

            if ($since !== null) {
                $messagesQuery->where('created_at', '>', $since);
            } else {
                // Page of the thread, chronological for direct render.
                $messagesQuery->skip(($threadPage - 1) * $perPage)->take($perPage);
            }

            $messages = $messagesQuery->get()->reverse()->values();

            if ($totalCount === 0) {
                continue;
            }
            if ($since !== null && $messages->isEmpty()) {
                continue; // unchanged conversation → omit from the delta
            }

            $conversations[] = [
                'user' => [
                    'id' => $otherUser->id,
                    'name' => $otherUser->name,
                    'email' => $otherUser->email,
                ],
                'unread_count' => $unreadCount,
                'message_count' => $totalCount,
                'last_message' => $messages->last(),
                'page' => $threadPage,
                'has_more' => $threadPage * $perPage < $totalCount,
                'messages' => $messages,
            ];
        }

        // Most recently active conversation first.
        usort($conversations, function ($a, $b) {
            $aTime = $a['last_message'] && $a['last_message']->created_at ? strtotime($a['last_message']->created_at) : 0;
            $bTime = $b['last_message'] && $b['last_message']->created_at ? strtotime($b['last_message']->created_at) : 0;
            return $bTime <=> $aTime;
        });

        return response()->json([
            'success' => true,
            'message' => 'Conversations retrieved successfully',
            'meta' => [
                'version' => 'v1',
                'server_time' => now()->toIso8601String(),
            ],
            'data' => $conversations,
        ]);
    }

    public function markMessageAsRead($id): JsonResponse
    {
        $message = TutorMessage::findOrFail($id);
        $message->markAsRead();

        return $this->successResponse(null, 'Message marked as read');
    }

    public function getMarketplace(Request $request): JsonResponse
    {
        try {
            $tutors = TutorProfile::where('status', 'active')
                ->with(['student:id,name', 'grades', 'subjects']);

            // "Nearby tutors" — filter by the tutor's region (from their
            // apply-form LocationPicker), matching the profile or regional
            // subject rows so regional subjects surface correctly.
            if ($request->has('region') && trim((string) $request->region) !== '') {
                $region = trim((string) $request->region);
                $tutors->where(function ($q) use ($region) {
                    $q->where('region', 'like', '%' . $region . '%')
                        ->orWhereHas('subjects', function ($sq) use ($region) {
                            $sq->where('region', 'like', '%' . $region . '%');
                        });
                });
            }

            // True "Nearby tutors": the student's GPS coordinates come from
            // the request form's LocationPicker (lat/lng query params). When
            // present, every matching tutor gets a `distance_km` (Haversine)
            // and the list is sorted closest-first — tutors without GPS
            // coordinates sort last so the directory never empties.
            $lat = $request->query('lat');
            $lng = $request->query('lng');
            $hasCoords = is_numeric($lat) && is_numeric($lng);

            if ($hasCoords) {
                $lat = (float) $lat;
                $lng = (float) $lng;

                $tutors = $tutors->get()->map(function (TutorProfile $tutor) use ($lat, $lng) {
                    $tutor->distance_km = $this->haversineKm(
                        $lat,
                        $lng,
                        $tutor->gps_latitude,
                        $tutor->gps_longitude
                    );

                    return $tutor;
                })->sortBy(function (TutorProfile $tutor) {
                    // Tutors without coordinates get null distance — sort last.
                    return $tutor->distance_km ?? PHP_FLOAT_MAX;
                })->values();

                $page = max(1, (int) $request->query('page', 1));
                $perPage = 10;
                $tutors = new LengthAwarePaginator(
                    $tutors->forPage($page, $perPage),
                    $tutors->count(),
                    $perPage,
                    $page,
                    ['path' => $request->url(), 'query' => $request->query()]
                );
            } else {
                $tutors = $tutors->paginate(10);
            }

            $showcases = ShowcasedStudent::where('status', 'active')
                ->where(function ($query) {
                    $now = now()->toDateString();
                    $query->whereNull('start_date')
                        ->orWhere('start_date', '<=', $now);
                })
                ->where(function ($query) {
                    $now = now()->toDateString();
                    $query->whereNull('end_date')
                        ->orWhere('end_date', '>=', $now);
                })
                ->with(['student:id,name', 'tutorProfile.grades'])
                // "Top Achievers" ranked by the tutor's rating, best first
                // (COALESCE keeps profiles without a rating at the bottom).
                ->orderByDesc(
                    TutorProfile::selectRaw('COALESCE(average_rating, 0)')
                        ->whereColumn('tutor_profiles.id', 'showcased_students.tutor_profile_id')
                        ->limit(1)
                )
                ->paginate(10);

            return $this->successResponse([
                'tutors' => $tutors,
                'showcases' => $showcases,
            ], 'Tutor marketplace retrieved successfully');
        } catch (\Exception $e) {
            \Log::error('Tutor marketplace error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            return $this->serverErrorResponse('Failed to load marketplace data. Please check if all migrations have been run.', $e);
        }
    }
}
