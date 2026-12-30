<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\BaseController;
use App\Services\Platform\FeatureSwitches;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FeatureSwitchController extends BaseController
{
    public function __construct(private readonly FeatureSwitches $switches) {}

    public function index(): JsonResponse
    {
        return $this->successResponse([
            'environment' => app()->environment(),
            'switches' => $this->switches->all(),
        ], 'Feature switches');
    }

    public function update(Request $request, string $key): JsonResponse
    {
        abort_if(config("features.{$key}") === null, 404);
        $data = $request->validate(['enabled' => 'required|boolean']);
        $this->switches->set($key, (bool) $data['enabled'], $request->user(), $request->ip());

        return $this->index();
    }
}
