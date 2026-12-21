<?php

namespace App\Http\Controllers\Api\V1\Ads\Admin;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AudienceController extends AdsAdminController
{
    public function index(): JsonResponse
    {
        return $this->successResponse([
            'audiences' => array_values((array) config('ads.audiences')),
            'departments' => DB::table('departments')->whereNull('deleted_at')->orderBy('name')
                ->get(['id', 'name'])->map(fn ($d) => ['id' => (int) $d->id, 'name' => $d->name])->values(),
            'categories' => DB::table('exam_categories')->whereNull('deleted_at')->orderBy('name')
                ->get(['id', 'name', 'slug'])->map(fn ($c) => ['id' => (int) $c->id, 'name' => $c->name, 'slug' => $c->slug])->values(),
        ]);
    }
}
