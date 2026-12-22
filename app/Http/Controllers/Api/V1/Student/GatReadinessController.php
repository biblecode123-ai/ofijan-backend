<?php

namespace App\\Http\\Controllers\\Api\\V1\\Student;

use App\\Http\\Controllers\\Api\\V1\\BaseController;
use App\\Services\\GatReadinessService;
use Illuminate\\Http\\JsonResponse;
use Illuminate\\Http\\Request;

class GatReadinessController extends BaseController
{
    public function show(Request $request, GatReadinessService $readinessService): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $readinessService->forStudent((int) $request->user()->id),
        ]);
    }
}
