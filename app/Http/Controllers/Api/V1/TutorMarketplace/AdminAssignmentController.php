<?php

namespace App\Http\Controllers\Api\V1\TutorMarketplace;

use App\Http\Controllers\Api\V1\BaseController;
use App\Http\Requests\V1\TutorMarketplace\AdminAssignmentRequest;
use App\Services\TutorMarketplace\TutorAssignmentService;
use App\Http\Resources\V1\TutorMarketplace\TutorAssignmentResource;
use App\Models\TutorProfile;
use App\Models\TutorMarketplace\TutorRequest;
use App\Models\TutorMarketplace\TutorAssignment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Admin Tutor Assignments",
 *     description="Admin assignment control: assign, reassign, cancel tutors"
 * )
 */
class AdminAssignmentController extends BaseController
{
    public function __construct(
        protected TutorAssignmentService $assignmentService
    ) {}

    /**
     * Assign a tutor to a request.
     *
     * @OA\Post(
     *     path="/admin/tutor-assignments",
     *     summary="Assign tutor to request",
     *     tags={"Admin Tutor Assignments"},
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="tutor_request_id", type="integer"),
     *             @OA\Property(property="tutor_profile_id", type="integer"),
     *             @OA\Property(property="agreed_hourly_rate", type="number"),
     *             @OA\Property(property="start_date", type="string", format="date"),
     *         )
     *     ),
     *     @OA\Response(response=201, description="Tutor assigned successfully")
     * )
     */
    public function assign(AdminAssignmentRequest $request): JsonResponse
    {
        $tutorRequest = TutorRequest::findOrFail($request->tutor_request_id);
        $tutor = TutorProfile::findOrFail($request->tutor_profile_id);

        if ($tutorRequest->status === 'assigned') {
            return $this->errorResponse('This request already has an active assignment.', 422);
        }

        if ($tutor->status !== 'active') {
            return $this->errorResponse('This tutor profile is not active.', 422);
        }

        $assignment = $this->assignmentService->assignTutor(
            $tutorRequest,
            $tutor,
            $request->user(),
            $request->validated()
        );

        return $this->createdResponse(
            new TutorAssignmentResource($assignment->load(['request', 'tutorProfile.user', 'assigner'])),
            'Tutor assigned successfully.'
        );
    }

    /**
     * Reassign a tutor (cancel existing, assign new).
     *
     * @OA\Post(
     *     path="/admin/tutor-assignments/{id}/reassign",
     *     summary="Reassign tutor",
     *     tags={"Admin Tutor Assignments"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="new_tutor_profile_id", type="integer"),
     *             @OA\Property(property="agreed_hourly_rate", type="number"),
     *             @OA\Property(property="cancellation_reason", type="string"),
     *         )
     *     ),
     *     @OA\Response(response=200, description="Tutor reassigned successfully")
     * )
     */
    public function reassign(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'new_tutor_profile_id' => 'required|exists:tutor_profiles,id',
            'agreed_hourly_rate' => 'nullable|numeric|min:0',
            'estimated_hours' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'cancellation_reason' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:1000',
        ]);

        $oldAssignment = TutorAssignment::findOrFail($id);

        if (!$oldAssignment->isActive()) {
            return $this->errorResponse('Can only reassign active assignments.', 422);
        }

        $newTutor = TutorProfile::findOrFail($request->new_tutor_profile_id);

        $newAssignment = $this->assignmentService->reassignTutor(
            $oldAssignment,
            $newTutor,
            $request->user(),
            $request->all()
        );

        return $this->successResponse(
            new TutorAssignmentResource($newAssignment->load(['request', 'tutorProfile.user', 'assigner'])),
            'Tutor reassigned successfully.'
        );
    }

    /**
     * Cancel an assignment.
     *
     * @OA\Post(
     *     path="/admin/tutor-assignments/{id}/cancel",
     *     summary="Cancel assignment",
     *     tags={"Admin Tutor Assignments"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="reason", type="string")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Assignment cancelled")
     * )
     */
    public function cancel(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $assignment = TutorAssignment::findOrFail($id);

        if (!$assignment->isActive()) {
            return $this->errorResponse('Only active assignments can be cancelled.', 422);
        }

        $this->assignmentService->cancelAssignment(
            $assignment,
            $request->user(),
            $request->reason
        );

        return $this->successResponse(null, 'Assignment cancelled successfully.');
    }

    /**
     * Complete an assignment.
     */
    public function complete(int $id): JsonResponse
    {
        $assignment = TutorAssignment::findOrFail($id);

        if (!$assignment->isActive()) {
            return $this->errorResponse('Only active assignments can be completed.', 422);
        }

        $this->assignmentService->completeAssignment($assignment);

        return $this->successResponse(null, 'Assignment completed successfully.');
    }

    /**
     * Get smart matching results for a request (admin view).
     */
    public function matchingResults(int $requestId): JsonResponse
    {
        $tutorRequest = TutorRequest::with([
            'recommendations.tutorProfile.user',
            'recommendations.tutorProfile.subjects',
            'recommendations.tutorProfile.availability',
        ])->findOrFail($requestId);

        $recommendations = $tutorRequest->recommendations()
            ->with(['tutorProfile.user', 'tutorProfile.subjects'])
            ->bestMatch()
            ->get();

        return $this->successResponse([
            'request' => new \App\Http\Resources\V1\TutorMarketplace\TutorRequestResource($tutorRequest),
            'recommendations' => $recommendations,
            'location' => [
                'lat' => $tutorRequest->gps_latitude,
                'lng' => $tutorRequest->gps_longitude,
                'address' => $tutorRequest->address,
                'city' => $tutorRequest->city,
                'area' => $tutorRequest->area,
            ],
        ]);
    }
}
