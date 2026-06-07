<?php

namespace App\Http\Controllers;

use App\Services\HomepageService;
use Illuminate\Http\JsonResponse;

class HomepageController extends Controller
{
    private readonly HomepageService $homepageService;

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

        return response()
            ->json([
                'success' => true,
                'data' => $bundle,
                ...$bundle,
            ])
            ->header('Cache-Control', 'public, max-age=60, s-maxage=60, stale-while-revalidate=300');
    }
}
