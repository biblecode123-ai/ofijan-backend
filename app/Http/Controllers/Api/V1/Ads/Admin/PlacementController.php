<?php

namespace App\Http\Controllers\Api\V1\Ads\Admin;

use App\Http\Resources\Ads\PlacementResource;
use App\Models\AdPlacement;
use App\Services\Ads\AdAuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Placements are fixed by the apps: list and edit only (no create/delete).
 */
class PlacementController extends AdsAdminController
{
    private function withActiveCount()
    {
        return AdPlacement::query()->withCount(['campaignPlacements as active_campaigns_count' => function ($q) {
            $q->where('status', 'active')->whereHas('campaign', fn ($c) => $c->whereIn('campaign_status', ['scheduled', 'running'])
                ->where('end_at', '>=', now()));
        }]);
    }

    public function index(): JsonResponse
    {
        $placements = $this->withActiveCount()->orderByDesc('is_active')->orderBy('id')->get();

        return $this->successResponse($placements->map(fn ($p) => (new PlacementResource($p))->resolve())->values());
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $placement = AdPlacement::findOrFail($id);
        $this->normaliseBooleans($request, ['is_active']);
        $data = $request->validate([
            'placement_name' => 'sometimes|required|string|max:191',
            'description' => 'nullable|string|max:2000',
            'is_active' => 'sometimes|boolean',
            'priority' => 'sometimes|integer|min:0|max:100',
            'maximum_creatives' => 'nullable|integer|min:1|max:10',
            'frequency_cap_daily' => 'nullable|integer|min:1|max:1000',
            'cooldown_seconds' => 'nullable|integer|min:0|max:31536000',
        ]);
        $original = $placement->getAttributes();
        $placement->fill($data)->save();
        AdAuditLogger::log('updated', 'placement', $placement->id, AdAuditLogger::diff($placement, $original));

        return $this->successResponse((new PlacementResource($this->withActiveCount()->findOrFail($id)))->resolve(), 'Placement updated');
    }
}
