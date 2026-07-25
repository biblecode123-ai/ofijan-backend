<?php

namespace App\Http\Controllers\Api\V1\Intelligence;

use App\Http\Controllers\Controller;
use App\Services\Intelligence\IntelligenceService;
use App\Services\IntelligenceEngineService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IntelligenceController extends Controller
{
    public function __construct(
        protected IntelligenceService $service,
        protected IntelligenceEngineService $engineService
    ) {}

    /**
     * GET /intelligence/dashboard
     * GET /market-intelligence/dashboard
     */
    public function dashboard(): JsonResponse
    {
        return response()->json($this->service->getDashboardData());
    }

    /**
     * GET /market-intelligence/social
     */
    public function social(): JsonResponse
    {
        return response()->json(['data' => 'Social monitoring']);
    }

    /**
     * GET /market-intelligence/websites
     */
    public function websites(): JsonResponse
    {
        return response()->json(['data' => 'Website monitoring']);
    }

    /**
     * GET /market-intelligence/crawlers
     */
    public function crawlers(): JsonResponse
    {
        return response()->json(['data' => 'Crawlers status']);
    }

    /**
     * POST /market-intelligence/crawlers/trigger
     */
    public function triggerCrawler(Request $request): JsonResponse
    {
        $competitorId = $request->input('competitor_id');
        $this->engineService->triggerCrawler($competitorId);
        return response()->json(['message' => 'Crawler triggered']);
    }

    /**
     * GET /market-intelligence/insights
     */
    public function insights(): JsonResponse
    {
        return response()->json(['data' => 'AI insights']);
    }

    /**
     * GET /market-intelligence/reports
     */
    public function reports(): JsonResponse
    {
        return response()->json(['data' => 'Reports']);
    }

    /**
     * GET /market-intelligence/alerts
     */
    public function alerts(): JsonResponse
    {
        return response()->json(['data' => 'Alerts']);
    }

    /**
     * GET /market-intelligence/settings
     */
    public function settings(): JsonResponse
    {
        return response()->json(['data' => 'Settings']);
    }

    /**
     * POST /market-intelligence/settings
     */
    public function updateSettings(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Settings updated']);
    }
}
