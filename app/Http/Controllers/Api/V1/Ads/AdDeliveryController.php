<?php

namespace App\Http\Controllers\Api\V1\Ads;

use App\Http\Controllers\Api\V1\BaseController;
use App\Services\Ads\AdDeliveryService;
use App\Services\Ads\AdEventRecorder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Public ad delivery and tracking (contract v1). Failures are 4xx, never
 * 200 with success:false.
 */
class AdDeliveryController extends BaseController
{
    private AdDeliveryService $delivery;
    private AdEventRecorder $recorder;

    public function __construct(AdDeliveryService $delivery, AdEventRecorder $recorder)
    {
        $this->delivery = $delivery;
        $this->recorder = $recorder;
    }

    /** GET /ads/active/{placement} */
    public function active(Request $request, string $placement): JsonResponse
    {
        $request->validate([
            'channel' => 'nullable|in:website,android',
            'category' => 'nullable|string|max:191',
            'department_id' => 'nullable|integer|min:1',
            'path' => 'nullable|string|max:2048',
            'limit' => 'nullable|integer',
        ]);
        $result = $this->delivery->deliver($request, $placement);

        $meta = [
            'version' => 'v1',
            'placement' => $result['placement'],
            'ad_free' => $result['ad_free'],
            'count' => count($result['items']),
        ];
        if ($result['excluded']) {
            $meta['excluded_path'] = true;
        }

        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => $result['items'],
            'meta' => $meta,
        ])->header('Cache-Control', 'private, no-store');
    }

    private function eventInput(Request $request): array
    {
        $request->validate([
            'tracking_token' => 'nullable|string|max:1024',
            'placement' => 'nullable|string|max:64',
            'channel' => 'nullable|in:website,android',
            'idempotency_key' => 'nullable|string|max:100',
        ]);

        return $request->only(['tracking_token', 'placement', 'channel', 'idempotency_key']);
    }

    /** POST /ads/{id}/impression */
    public function impression(Request $request, string $id): JsonResponse
    {
        $r = $this->recorder->record('impression', $id, $this->eventInput($request), $request);

        return $this->successResponse([
            'impression_recorded' => $r['recorded'],
            'is_unique' => $r['is_unique'],
            'duplicate' => $r['duplicate'],
        ], $r['duplicate'] ? 'Already recorded' : 'Impression recorded');
    }

    /** POST /ads/{id}/click: destination comes only from the stored creative. */
    public function click(Request $request, string $id): JsonResponse
    {
        $r = $this->recorder->record('click', $id, $this->eventInput($request), $request);

        return $this->successResponse([
            'click_recorded' => $r['recorded'],
            'duplicate' => $r['duplicate'],
            'destination' => $r['destination'],
        ], $r['duplicate'] ? 'Already recorded' : 'Click recorded');
    }

    /** POST /ads/{id}/dismiss */
    public function dismiss(Request $request, string $id): JsonResponse
    {
        $r = $this->recorder->record('dismiss', $id, $this->eventInput($request), $request);

        return $this->successResponse([
            'dismiss_recorded' => $r['recorded'],
            'duplicate' => $r['duplicate'],
        ], $r['duplicate'] ? 'Already recorded' : 'Dismissal recorded');
    }

    /** POST /ads/events (batch, max 50; Android offline queue). */
    public function batch(Request $request): JsonResponse
    {
        $request->validate([
            'events' => 'required|array|min:1|max:50',
            'events.*' => 'array',
        ]);

        $results = [];
        foreach ($request->input('events') as $i => $event) {
            $key = is_array($event) && isset($event['idempotency_key']) && is_scalar($event['idempotency_key'])
                ? (string) $event['idempotency_key'] : null;
            $row = ['idempotency_key' => $key, 'recorded' => false, 'duplicate' => false];
            try {
                $type = is_array($event) ? ($event['type'] ?? null) : null;
                $id = is_array($event) && isset($event['id']) && is_scalar($event['id']) ? (string) $event['id'] : '';
                if (! in_array($type, ['impression', 'click', 'dismiss'], true)) {
                    throw ValidationException::withMessages(['type' => ['type must be impression, click or dismiss.']]);
                }
                if ($id === '') {
                    throw ValidationException::withMessages(['id' => ['id is required.']]);
                }
                if (! $key || ! preg_match('/^[A-Za-z0-9_.:-]{8,100}$/', $key)) {
                    throw ValidationException::withMessages(['idempotency_key' => ['idempotency_key is required (8-100 characters).']]);
                }
                $input = array_intersect_key($event, array_flip(['tracking_token', 'placement', 'channel', 'idempotency_key', 'occurred_at']));
                $r = $this->recorder->record($type, $id, $input, $request, true);
                $row['recorded'] = $r['recorded'];
                $row['duplicate'] = $r['duplicate'];
                if ($type === 'click') {
                    $row['destination'] = $r['destination'];
                }
            } catch (ValidationException $e) {
                $row['error'] = collect($e->errors())->flatten()->first() ?: 'invalid';
            } catch (ModelNotFoundException $e) {
                $row['error'] = 'Ad not found.';
            }
            $results[] = $row;
        }

        return $this->successResponse(['results' => $results], 'Events processed');
    }
}
