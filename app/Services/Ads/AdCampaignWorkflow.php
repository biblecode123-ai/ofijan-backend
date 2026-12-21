<?php

namespace App\Services\Ads;

use App\Models\AdCampaign;
use Illuminate\Validation\ValidationException;

/**
 * Campaign status rules: which action is allowed from which status, and
 * the approval/activation checks.
 */
class AdCampaignWorkflow
{
    /** action => statuses it may start from */
    public const TRANSITIONS = [
        'submit' => ['draft', 'rejected'],
        'approve' => ['pending_approval'],
        'reject' => ['pending_approval'],
        'activate' => ['approved', 'scheduled'],
        'pause' => ['approved', 'scheduled', 'running'],
        'resume' => ['paused'],
        'complete' => ['approved', 'scheduled', 'running', 'paused'],
        'cancel' => ['draft', 'pending_approval', 'approved', 'scheduled', 'running', 'paused', 'rejected'],
    ];

    public static function assertCan(AdCampaign $campaign, string $action): void
    {
        $from = self::TRANSITIONS[$action] ?? [];
        if (! in_array($campaign->campaign_status, $from, true)) {
            throw ValidationException::withMessages([
                'campaign_status' => ["A campaign that is {$campaign->campaign_status} can't be {$action}d."],
            ]);
        }
    }

    /**
     * @return array{eligible: bool, checks: array<int, array{key: string, label: string, passed: bool, detail: ?string}>}
     */
    public static function eligibility(AdCampaign $campaign, ?string $paymentOverrideReason = null): array
    {
        $campaign->loadMissing(['advertiser', 'agreement', 'campaignPlacements.placement']);
        $checks = [];

        $advertiser = $campaign->advertiser;
        $checks[] = [
            'key' => 'advertiser',
            'label' => 'Advertiser is active',
            'passed' => $advertiser && ! $advertiser->trashed() && $advertiser->status === 'active',
            'detail' => $advertiser ? ($advertiser->status === 'active' ? null : "Advertiser is {$advertiser->status}.") : 'No advertiser.',
        ];

        $agreement = $campaign->agreement;
        $exception = trim((string) $campaign->agreement_exception_reason) !== '';
        if ($agreement) {
            $agreementOk = $agreement->isUsable() || $exception;
            $detail = $agreement->isUsable() ? null
                : ($exception ? "Agreement is {$agreement->agreement_status}; exception: {$campaign->agreement_exception_reason}"
                    : "Agreement {$agreement->agreement_number} is {$agreement->agreement_status}; it must be approved or active.");
        } else {
            $agreementOk = $exception;
            $detail = $exception ? 'No agreement; exception: '.$campaign->agreement_exception_reason : 'No agreement and no exception reason.';
        }
        $checks[] = ['key' => 'agreement', 'label' => 'Agreement approved or exception given', 'passed' => $agreementOk, 'detail' => $detail];

        $override = trim((string) ($paymentOverrideReason ?? $campaign->payment_override_reason)) !== '';
        if (! $agreement) {
            $checks[] = ['key' => 'payment', 'label' => 'Payment received or override given', 'passed' => true, 'detail' => 'No agreement, so no payment is required.'];
        } else {
            $paid = $agreement->payment_status === 'paid';
            $checks[] = [
                'key' => 'payment',
                'label' => 'Payment received or override given',
                'passed' => $paid || $override,
                'detail' => $paid ? null : ($override ? 'Payment override: '.($paymentOverrideReason ?? $campaign->payment_override_reason)
                    : "Agreement payment is {$agreement->payment_status}; approval needs a payment override reason."),
            ];
        }

        $placements = $campaign->campaignPlacements;
        $checks[] = [
            'key' => 'placements',
            'label' => 'At least one placement',
            'passed' => $placements->count() > 0,
            'detail' => $placements->count() > 0 ? $placements->count().' placement(s).' : 'Add a placement.',
        ];

        $inactive = $placements->filter(fn ($cp) => $cp->placement && ! $cp->placement->is_active)->map(fn ($cp) => $cp->placement->placement_key)->values()->all();
        $checks[] = [
            'key' => 'placements_active',
            'label' => 'Placements are active',
            'passed' => empty($inactive) || count($inactive) < $placements->count(),
            'detail' => $inactive ? 'Inactive: '.implode(', ', $inactive).'.' : null,
        ];

        $scheduleOk = $campaign->end_at && $campaign->start_at && $campaign->end_at->gt($campaign->start_at) && $campaign->end_at->isFuture();
        $checks[] = [
            'key' => 'schedule',
            'label' => 'End date is in the future',
            'passed' => (bool) $scheduleOk,
            'detail' => $scheduleOk ? null : 'The campaign has already ended or its dates are invalid.',
        ];

        $approvedCreatives = $campaign->creatives()->where('creative_status', 'approved')->count();
        $checks[] = [
            'key' => 'creatives',
            'label' => 'At least one approved creative',
            'passed' => $approvedCreatives > 0,
            'detail' => $approvedCreatives > 0 ? $approvedCreatives.' approved.' : 'Upload a creative and approve it before activation.',
        ];

        return [
            'eligible' => collect($checks)->every(fn ($c) => $c['passed']),
            'checks' => $checks,
        ];
    }

    /** Errors that block approval ({field: [message]}), empty when it may be approved. */
    public static function approvalErrors(AdCampaign $campaign, ?string $paymentOverrideReason): array
    {
        $result = self::eligibility($campaign, $paymentOverrideReason);
        $errors = [];
        foreach ($result['checks'] as $check) {
            if ($check['passed']) {
                continue;
            }
            switch ($check['key']) {
                case 'advertiser':
                    $errors['advertiser_id'][] = $check['detail'];
                    break;
                case 'agreement':
                    $errors['agreement_id'][] = $check['detail'];
                    break;
                case 'payment':
                    $errors['payment_override_reason'][] = $check['detail'];
                    break;
                case 'placements':
                    $errors['placements'][] = $check['detail'];
                    break;
                case 'schedule':
                    $errors['end_at'][] = $check['detail'];
                    break;
            }
        }

        return $errors;
    }

    /** Status after activate/resume: running inside the window, scheduled before it. */
    public static function liveStatus(AdCampaign $campaign): string
    {
        return $campaign->start_at && $campaign->start_at->isFuture() ? 'scheduled' : 'running';
    }
}
