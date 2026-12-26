<?php

namespace App\Http\Controllers\Api\V1\Common;

use App\Http\Controllers\Api\V1\BaseController;
use App\Services\PlatformStatsService;
use Illuminate\Http\JsonResponse;

class PlatformStatsController extends BaseController
{
    public function __construct(private PlatformStatsService $platformStats)
    {
    }

    public function index(): JsonResponse
    {
        // Match the homepage bundle exactly. Never substitute made-up success
        // rates or ratings when the platform has no verified source for them.
        return response()->json($this->platformStats->getStats());
    }
}
