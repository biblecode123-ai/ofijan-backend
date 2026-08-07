<?php

namespace App\Http\Controllers\Api\V1\TutorMarketplace;

use App\Http\Controllers\Api\V1\BaseController;
use App\Http\Requests\V1\TutorMarketplace\TutorApplicationRequest;
use App\Services\TutorMarketplace\TutorApplicationService;
use App\Http\Resources\V1\TutorMarketplace\TutorApplicationResource;
use App\Models\TutorMarketplace\TutorDocument;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\TutorMarketplace\TutorApplication;

/**
 * @OA\Tag(
 *     name="Tutor Applications",
 *     description="Submit and manage tutor applications (Workflow A - Become a Tutor)"
 * )
 */
class TutorApplicationController extends BaseController
{
    public function __construct(
        protected TutorApplicationService $applicationService
    ) {}

    /**
     * Submit a tutor application.
     *
     * @OA\Post(
     *     path="/tutor-applications",
     *     summary="Submit tutor application",
     *     description="Existing authenticated user applies to become a tutor. Collects personal info, education, subjects, availability, GPS, pricing.",
     *     tags={"Tutor Applications"},
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="full_name", type="string"),
     *             @OA\Property(property="phone", type="string"),
     *             @OA\Property(property="email", type="string"),
     *             @OA\Property(property="subjects", type="array", @OA\Items(type="string")),
     *             @OA\Property(property="teaching_mode", type="string", enum={"online","physical","both"}),
     *             @OA\Property(property="hourly_rate", type="number"),
     *         )
     *     ),
     *     @OA\Response(response=201, description="Application submitted"),
     *     @OA\Response(response=422, description="Already applied or validation error")
     * )
     */
    public function apply(TutorApplicationRequest $request): JsonResponse
    {
        $user = $request->user();

        // Check existing application or active profile
        $existingApp = $this->applicationService->findExistingApplication($user);
        if ($existingApp) {
            $message = match ($existingApp->status) {
                'pending' => 'You already have a pending application. Please wait for review.',
                'approved' => 'Your application has already been approved. You are now a tutor.',
                default => 'You have already submitted an application.',
            };
            return $this->errorResponse($message, 422);
        }

        if ($this->applicationService->hasActiveProfile($user)) {
            return $this->errorResponse('You are already an active tutor.', 422);
        }

        $application = $this->applicationService->submitApplication($user, $request->validated());

        return $this->createdResponse(
            new TutorApplicationResource($application),
            'Your tutor application has been submitted successfully and is pending review.'
        );
    }

    /**
     * Check the status of the authenticated user's tutor application.
     *
     * @OA\Get(
     *     path="/tutor-applications/status",
     *     summary="Check application status",
     *     tags={"Tutor Applications"},
     *     security={{"sanctum":{}}},
     *     @OA\Response(response=200, description="Application status"),
     *     @OA\Response(response=404, description="No application found")
     * )
     */
    public function status(): JsonResponse
    {
        $user = request()->user();
        $application = TutorApplication::where('user_id', $user->id)
            ->latest()
            ->first();

        if (!$application) {
            return $this->notFoundResponse('No tutor application found. Submit one to get started.');
        }

        return $this->successResponse(
            new TutorApplicationResource($application)
        );
    }

    /**
     * Get the authenticated user's own application details.
     *
     * @OA\Get(
     *     path="/tutor-applications/mine",
     *     summary="Get my application",
     *     tags={"Tutor Applications"},
     *     security={{"sanctum":{}}},
     *     @OA\Response(response=200, description="Application details")
     * )
     */
    public function myApplication(): JsonResponse
    {
        $user = request()->user();
        $application = \App\Models\TutorMarketplace\TutorApplication::where('user_id', $user->id)
            ->with(['reviewer', 'tutorProfile'])
            ->latest()
            ->first();

        if (!$application) {
            return $this->notFoundResponse('No application found.');
        }

        return $this->successResponse(new TutorApplicationResource($application));
    }

    /**
     * Upload a verification document for a tutor application.
     *
     * @OA\Post(
     *     path="/tutor-applications/{id}/documents",
     *     summary="Upload a verification document",
     *     description="Attach a supporting document (national ID, certificate, etc.) to the authenticated user's own pending application.",
     *     tags={"Tutor Applications"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 @OA\Property(property="document_type", type="string", enum={"national_id","certificate","profile_photo","other"}),
     *                 @OA\Property(property="document", type="string", format="binary")
     *             )
     *         )
     *     ),
     *     @OA\Response(response=201, description="Document uploaded"),
     *     @OA\Response(response=403, description="Not your application"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function uploadDocument(Request $request, $id): JsonResponse
    {
        $user = $request->user();

        $application = TutorApplication::where('id', $id)->first();

        if (!$application) {
            return $this->notFoundResponse('Application not found.');
        }

        if ((int) $application->user_id !== (int) $user->id) {
            return $this->errorResponse('You can only upload documents to your own application.', 403);
        }

        if ($application->status === 'approved') {
            return $this->errorResponse('This application has already been approved.', 422);
        }

        $validated = $request->validate([
            'document_type' => ['required', 'string', 'in:national_id,certificate,profile_photo,other'],
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:5120'],
        ]);

        $file = $validated['document'];
        $path = $file->store('tutor-documents', 'public');

        $document = TutorDocument::create([
            'tutor_profile_id' => null,
            'tutor_application_id' => $application->id,
            'document_type' => $validated['document_type'],
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'verification_status' => 'pending',
        ]);

        $document->load('application');

        return $this->createdResponse($document, 'Document uploaded successfully and is pending review.');
    }
}
