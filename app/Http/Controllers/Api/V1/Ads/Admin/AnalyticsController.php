<?php

namespace App\Http\Controllers\Api\V1\Ads\Admin;

use App\Models\AdCampaign;
use App\Services\Ads\AdAnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnalyticsController extends AdsAdminController
{
    private AdAnalyticsService $analytics;

    public function __construct(AdAnalyticsService $analytics)
    {
        $this->analytics = $analytics;
    }

    public function dashboard(Request $request): JsonResponse
    {
        $request->validate(['from' => 'nullable|date', 'to' => 'nullable|date']);

        return $this->successResponse($this->analytics->dashboard($request->query('from'), $request->query('to')));
    }

    public function campaign(Request $request, int $id): JsonResponse
    {
        $request->validate(['from' => 'nullable|date', 'to' => 'nullable|date']);
        $campaign = AdCampaign::withTrashed()->findOrFail($id);

        return $this->successResponse($this->analytics->campaign($campaign, $request->query('from'), $request->query('to')));
    }

    public function export(Request $request)
    {
        $data = $request->validate([
            'scope' => ['nullable', Rule::in(['campaigns', 'campaign'])],
            'campaign_id' => 'required_if:scope,campaign|nullable|integer',
            'from' => 'nullable|date',
            'to' => 'nullable|date',
        ]);
        $scope = $data['scope'] ?? 'campaigns';
        $campaignId = isset($data['campaign_id']) ? (int) $data['campaign_id'] : null;
        if ($scope === 'campaign') {
            AdCampaign::withTrashed()->findOrFail($campaignId);
        }
        $rows = $this->analytics->exportRows($scope, $campaignId, $data['from'] ?? null, $data['to'] ?? null);
        $name = $scope === 'campaign' ? "campaign-{$campaignId}-report.csv" : 'ad-campaigns-report.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            foreach ($rows as $row) {
                fputcsv($out, array_map([self::class, 'csvCell'], $row));
            }
            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Neutralise spreadsheet formulas in text cells. */
    public static function csvCell($value)
    {
        if (is_string($value) && $value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }
}
