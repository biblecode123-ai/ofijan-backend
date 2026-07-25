<?php

namespace App\Http\Controllers\Api\V1\TutorMarketplace;

use App\Http\Controllers\Api\V1\BaseController;
use App\Http\Requests\V1\TutorMarketplace\UpdateTutorApplicationStatusRequest;
use App\Services\TutorMarketplace\TutorApplicationService;
use App\Services\TutorMarketplace\TutorAssignmentService;
use App\Http\Resources\V1\TutorMarketplace\TutorApplicationResource;
use App\Http\Resources\V1\TutorMarketplace\TutorAssignmentResource;
use App\Models\TutorProfile;
use App\Models\TutorMarketplace\TutorApplication;
use App\Models\TutorMarketplace\TutorRequest;
use App\Models\TutorMarketplace\TutorAssignment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Admin Tutor Marketplace",
 *     description="Admin management for Tutor Marketplace (CMS workspace)"
 * )
 */
class AdminTutorController extends BaseController
{
    public function __construct(
        protected TutorApplicationService $applicationService,
        protected TutorAssignmentService $assignmentService
    ) {}

    // ==============================================================
    //  DASHBOARD
    // ==============================================================

    /**
     * Get dashboard overview statistics.
     */
    public function dashboard(): JsonResponse
    {
        $stats = [
            'total_applications' => TutorApplication::count(),
            'pending_applications' => TutorApplication::where('status', 'pending')->count(),
            'approved_tutors' => TutorProfile::where('status', 'active')->count(),
            'total_requests' => TutorRequest::count(),
            'pending_requests' => TutorRequest::where('status', 'pending')->count(),
            'active_assignments' => TutorAssignment::where('status', 'active')->count(),
            'completed_sessions' => \App\Models\TutorMarketplace\TutorSession::where('status', 'completed')->count(),
        ];

        return $this->successResponse($stats);
    }

    // ==============================================================
    //  TUTOR APPLICATIONS
    // ==============================================================

    /**
     * List all tutor applications with optional status filter.
     */
    public function listApplications(Request $request): JsonResponse
    {
        $status = $request->get('status'); // pending, approved, rejected
        $applications = $this->applicationService->getAllApplications($status);

        return $this->successResponse([
            'applications' => TutorApplicationResource::collection($applications),
            'meta' => [
                'current_page' => $applications->currentPage(),
                'last_page' => $applications->lastPage(),
                'total' => $applications->total(),
                'per_page' => $applications->perPage(),
            ],
        ]);
    }

    /**
     * Get a single application with details.
     */
    public function showApplication(int $id): JsonResponse
    {
        $application = TutorApplication::with([
            'user',
            'reviewer',
            'tutorProfile',
        ])->findOrFail($id);

        return $this->successResponse(new TutorApplicationResource($application));
    }

    /**
     * Approve a tutor application.
     */
    public function approveApplication(UpdateTutorApplicationStatusRequest $request, int $id): JsonResponse
    {
        $application = TutorApplication::findOrFail($id);

        if (!$application->isPending()) {
            return $this->errorResponse(
                "This application has already been {$application->status}.",
                422
            );
        }

        $profile = $this->applicationService->approveApplication(
            $application,
            $request->user(),
            $request->input('admin_notes')
        );

        return $this->successResponse([
            'application' => new TutorApplicationResource($application->fresh()),
            'tutor_profile' => $profile,
        ], 'Tutor application approved and profile created.');
    }

    /**
     * Reject a tutor application.
     */
    public function rejectApplication(UpdateTutorApplicationStatusRequest $request, int $id): JsonResponse
    {
        $application = TutorApplication::findOrFail($id);

        if (!$application->isPending()) {
            return $this->errorResponse(
                "This application has already been {$application->status}.",
                422
            );
        }

        $reason = $request->input('admin_notes', 'Application rejected.');
        $this->applicationService->rejectApplication($application, $request->user(), $reason);

        return $this->successResponse(
            new TutorApplicationResource($application->fresh()),
            'Tutor application rejected.'
        );
    }

    // ==============================================================
    //  APPROVED TUTORS
    // ==============================================================

    /**
     * List all approved/active tutors.
     */
    public function listApprovedTutors(Request $request): JsonResponse
    {
        $query = TutorProfile::with(['user', 'subjects', 'availability'])
            ->where('status', 'active');

        // Filters
        if ($request->filled('teaching_mode')) {
            $query->where('teaching_mode', $request->teaching_mode);
        }
        if ($request->filled('subject')) {
            $query->whereHas('subjects', function ($q) use ($request) {
                $q->where('subject_name', 'like', '%' . $request->subject . '%');
            });
        }
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        if ($request->filled('min_rating')) {
            $query->where('average_rating', '>=', $request->min_rating);
        }

        $tutors = $query->latest()->paginate(15);

        return $this->successResponse([
            'tutors' => $tutors,
            'meta' => [
                'current_page' => $tutors->currentPage(),
                'last_page' => $tutors->lastPage(),
                'total' => $tutors->total(),
            ],
        ]);
    }

    /**
     * Get a single approved tutor's full details.
     */
    public function showTutor(int $id): JsonResponse
    {
        $tutor = TutorProfile::with([
            'user',
            'subjects',
            'availability',
            'documents',
            'reviews',
        ])->findOrFail($id);

        return $this->successResponse($tutor);
    }

    /**
     * Deactivate a tutor's profile.
     */
    public function deactivateTutor(int $id): JsonResponse
    {
        $tutor = TutorProfile::findOrFail($id);
        $tutor->update(['status' => 'inactive']);

        return $this->successResponse(null, 'Tutor profile deactivated.');
    }

    /**
     * Reactivate a tutor's profile.
     */
    public function reactivateTutor(int $id): JsonResponse
    {
        $tutor = TutorProfile::findOrFail($id);
        $tutor->update(['status' => 'active']);

        return $this->successResponse(null, 'Tutor profile reactivated.');
    }

    // ==============================================================
    //  TUTOR REQUESTS (for admin management)
    // ==============================================================

    /**
     * List all tutor requests.
     */
    public function listRequests(Request $request): JsonResponse
    {
        $query = TutorRequest::with(['recommendations.tutorProfile.user', 'activeAssignment']);
        $status = $request->get('status');
        if ($status) {
            $query->where('status', $status);
        }
        $requests = $query->latest()->paginate(15);

        return $this->successResponse([
            'requests' => $requests,
            'meta' => [
                'current_page' => $requests->currentPage(),
                'last_page' => $requests->lastPage(),
                'total' => $requests->total(),
            ],
        ]);
    }

    /**
     * Get request details with all recommendations and location.
     */
    public function showRequest(int $id): JsonResponse
    {
        $request = TutorRequest::with([
            'recommendations.tutorProfile.user',
            'recommendations.tutorProfile.subjects',
            'recommendations.tutorProfile.availability',
            'assignments.tutorProfile.user',
            'assignments.sessions',
        ])->findOrFail($id);

        return $this->successResponse(new \App\Http\Resources\V1\TutorMarketplace\TutorRequestResource($request));
    }

    // ==============================================================
    //  ASSIGNMENT CENTER
    // ==============================================================

    /**
     * List all assignments.
     */
    public function listAssignments(Request $request): JsonResponse
    {
        $query = TutorAssignment::with(['request', 'tutorProfile.user', 'assigner']);
        $status = $request->get('status');
        if ($status) {
            $query->where('status', $status);
        }
        $assignments = $query->latest()->paginate(15);

        return $this->successResponse([
            'assignments' => TutorAssignmentResource::collection($assignments),
            'meta' => [
                'current_page' => $assignments->currentPage(),
                'last_page' => $assignments->lastPage(),
                'total' => $assignments->total(),
            ],
        ]);
    }

    /**
     * Show assignment details.
     */
    public function showAssignment(int $id): JsonResponse
    {
        $assignment = $this->assignmentService->getAssignmentDetails(
            TutorAssignment::findOrFail($id)
        );

        return $this->successResponse(new TutorAssignmentResource($assignment));
    }
}
