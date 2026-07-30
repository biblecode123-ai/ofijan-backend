<?php

namespace App\Http\Controllers\Api\V1\Subscription;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends BaseController
{
    public function index(Request $request)
    {
        // Return BOTH free and paid active plans for comparison.
        $plans = Plan::where('is_active', true)
            ->orderByRaw('price DESC') // Show premium first, then free.
            ->get();

        return $this->successResponse($plans);
    }
}
