<?php

namespace App\Http\Controllers\Api\V1\Common;

use App\Http\Controllers\Api\V1\BaseController;
use App\Services\HomepageService;
use Illuminate\Http\JsonResponse;

class HomepageController extends BaseController
{
    protected HomepageService $homepageService;

    public function __construct(HomepageService $homepageService)
    {
        $this->homepageService = $homepageService;
    }

    /**
     * Aggregated homepage data (categories, exams, posts, scholarships, testimonials, departments).
     */
    public function index(): JsonResponse
    {
        $bundle = $this->homepageService->getBundle();

        return $this->successResponse($bundle)
            ->header('Cache-Control', 'public, max-age=60, s-maxage=60, stale-while-revalidate=300');
    }

    /** Compact public department directory for the homepage. */
    public function departments(): JsonResponse
    {
        return $this->successResponse(
            $this->homepageService->getPublicDepartments()
        )->header('Cache-Control', 'public, max-age=60, s-maxage=60, stale-while-revalidate=300');
    }

    /** Small public payload used only to rank the homepage featured exams. */
    public function mostAttempted(): JsonResponse
    {
        return $this->successResponse([
            'most_attempted_exams' => $this->homepageService->getMostAttemptedExams(),
        ])->header('Cache-Control', 'public, max-age=60, s-maxage=60, stale-while-revalidate=300');
    }
}
