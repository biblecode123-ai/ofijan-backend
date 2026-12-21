<?php

namespace App\Http\Controllers\Api\V1\Ads\Admin;

use App\Http\Resources\Ads\AuditLogResource;
use App\Models\AdAuditLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuditLogController extends AdsAdminController
{
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'entity_type' => 'nullable|string|max:32',
            'entity_id' => 'nullable|integer',
            'action' => 'nullable|string|max:64',
        ]);
        $query = AdAuditLog::query()->with('user:id,name');
        foreach (['entity_type', 'entity_id', 'action'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, $request->query($filter));
            }
        }
        $query->orderByDesc('id');

        return $this->paginatedResource($query->paginate($this->perPage($request, 50)), AuditLogResource::class);
    }
}
