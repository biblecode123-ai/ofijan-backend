<?php

namespace App\Http\Controllers\Api\V1\TutorMarketplace;

use App\Http\Controllers\Api\V1\BaseController;
use App\Http\Requests\V1\TutorMarketplace\TutorRequestRequest;
use App\Services\TutorMarketplace\TutorMatchingService;
use App\Services\TutorMarketplace\TutorAssignmentService;
use App\Http\Resources\V1\TutorMarketplace\TutorRequestResource;
use App\Models\User;
use App\Notifications\NewTutorRequestNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Tutor Requests",
 *     description="Public tutor request workflow (Workflow B - Request a Tutor, no login required)"
 * )
 */
class TutorRequestController extends BaseController
{
    public function __construct(
        protected TutorMatchingService $matchingService,
        protected TutorAssignmentService $assignmentService
    ) {}

    /**
     * Submit a tutor request (no authentication required).
     *
     * @OA\Post(
     *     path="/tutor-requests",
     *     summary="Request a tutor",
     *     description="Anyone can request a tutor without logging in. System automatically recommends tutors.",
     *     tags={"Tutor Requests"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="requester_full_name", type="string"),
     *             @OA\Property(property="requester_phone", type="string"),
     *             @OA\Property(property="subject", type="string"),
     *             @OA\Property(property="grade_level", type="string"),
     *             @OA\Property(property="learning_goal", type="string"),
     *             @OA\Property(property="teaching_mode", type="string", enum={"online","physical","both"}),
     *         )
     *     ),
     *     @OA\Response(response=201, description="Request submitted with tutor recommendations"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(TutorRequestRequest $request): JsonResponse
    {
        $data = $request->validated();

        $tutorRequest = \App\Models\TutorMarketplace\TutorRequest::create($data);

        // Automatically find and save tutor recommendations
        $bestMatches = $this->matchingService->findBestMatches($tutorRequest);
        $this->matchingService->saveRecommendations($tutorRequest, $bestMatches);

        // Load recommendations for response
        $tutorRequest->load(['recommendations.tutorProfile.user']);

        // Notify all admin users about the new request
        try {
            $admins = User::whereHas('role', function ($q) { $q->whereIn('slug', ['admin', 'super_admin']); })->get();
            foreach ($admins as $admin) {
                $admin->notify(new NewTutorRequestNotification($tutorRequest));
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('Failed to notify admins about new tutor request: ' . $e->getMessage());
        }

        return $this->createdResponse(
            new TutorRequestResource($tutorRequest),
            'Your tutor request has been submitted. Here are the recommended tutors.'
        );
    }

    /**
     * Get tutor request status (public - by ID).
     *
     * @OA\Get(
     *     path="/tutor-requests/{id}",
     *     summary="Get request status",
     *     tags={"Tutor Requests"},
     *     @OA\Parameter(name="id", in="path", required=true),
     *     @OA\Response(response=200, description="Request details with recommendations")
     * )
     */
    public function show(int $id): JsonResponse
    {
        $tutorRequest = \App\Models\TutorMarketplace\TutorRequest::with([
            'recommendations.tutorProfile.user',
            'recommendations.tutorProfile.subjects',
            'activeAssignment.tutorProfile.user',
        ])->findOrFail($id);

        return $this->successResponse(
            new TutorRequestResource($tutorRequest)
        );
    }

    /**
     * Select preferred tutors (requester preference - not assignment).
     *
     * @OA\Post(
     *     path="/tutor-requests/{id}/preferred-tutors",
     *     summary="Select preferred tutors",
     *     tags={"Tutor Requests"},
     *     @OA\Parameter(name="id", in="path", required=true),
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="tutor_profile_ids", type="array", @OA\Items(type="integer"))
     *         )
     *     ),
     *     @OA\Response(response=200, description="Preferred tutors updated")
     * )
     */
    public function selectPreferredTutors(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'tutor_profile_ids' => 'required|array',
            'tutor_profile_ids.*' => 'exists:tutor_profiles,id',
        ]);

        $tutorRequest = \App\Models\TutorMarketplace\TutorRequest::findOrFail($id);

        $this->matchingService->setPreferredTutors(
            $tutorRequest,
            $request->tutor_profile_ids
        );

        return $this->successResponse(
            null,
            'Your preferred tutors have been recorded.'
        );
    }

    /**
     * Get recommendations for a request (public).
     *
     * @OA\Get(
     *     path="/tutor-requests/{id}/recommendations",
     *     summary="Get tutor recommendations",
     *     tags={"Tutor Requests"},
     *     @OA\Parameter(name="id", in="path", required=true),
     *     @OA\Response(response=200, description="List of recommended tutors")
     * )
     */
    public function recommendations(int $id): JsonResponse
    {
        $tutorRequest = \App\Models\TutorMarketplace\TutorRequest::findOrFail($id);
        $recommendations = $this->matchingService->getRecommendations($tutorRequest);

        return $this->successResponse([
            'request_id' => $tutorRequest->id,
            'recommendations' => \App\Http\Resources\V1\TutorMarketplace\TutorRequestResource::collection($recommendations),
        ]);
    }
}
