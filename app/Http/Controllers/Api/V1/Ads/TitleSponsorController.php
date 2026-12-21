<?php

namespace App\Http\Controllers\Api\V1\Ads;

use App\Http\Controllers\Api\V1\BaseController;
use App\Services\Ads\TitleSponsorEventRecorder;
use App\Services\Ads\TitleSponsorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Public title sponsor for the website. Returns only public fields (never
 * notes, contract or admin data). The same answer for every visitor, so it
 * may be cached briefly by the CDN and the website.
 */
class TitleSponsorController extends BaseController
{
    /** GET /title-sponsor */
    public function show(): JsonResponse
    {
        // Cached on the server (TitleSponsorService, cleared on every admin
        // change). The response itself keeps the API's default no-store
        // header; the website caches it for a few minutes on its side.
        $data = TitleSponsorService::publicPayload();

        return response()->json([
            'success' => true,
            'message' => $data ? 'Success' : 'No title sponsor',
            'data' => $data,
            'meta' => ['version' => 'v1', 'timezone' => TitleSponsorService::timezone()],
        ]);
    }

    private function input(Request $request): array
    {
        $request->validate([
            'tracking_token' => 'required|string|max:1024',
            'page_key' => 'required|string|max:40',
            'idempotency_key' => 'nullable|string|max:100',
        ]);

        return $request->only(['tracking_token', 'page_key', 'idempotency_key']);
    }

    /** POST /title-sponsor/impression {tracking_token, page_key, idempotency_key?} */
    public function impression(Request $request, TitleSponsorEventRecorder $recorder): JsonResponse
    {
        $r = $recorder->record('impression', $this->input($request), $request);

        return $this->successResponse([
            'impression_recorded' => $r['recorded'],
            'is_unique' => $r['is_unique'],
            'duplicate' => $r['duplicate'],
        ], $r['recorded'] ? 'Impression recorded' : 'Not recorded');
    }

    /** POST /title-sponsor/click {tracking_token, page_key, idempotency_key?} */
    public function click(Request $request, TitleSponsorEventRecorder $recorder): JsonResponse
    {
        $r = $recorder->record('click', $this->input($request), $request);

        return $this->successResponse([
            'click_recorded' => $r['recorded'],
            'duplicate' => $r['duplicate'],
        ], $r['recorded'] ? 'Click recorded' : 'Not recorded');
    }
}
