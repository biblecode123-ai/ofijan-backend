<?php

namespace App\Services\Affiliate;

use App\Models\Affiliate\AffiliateClick;
use App\Models\Affiliate\AffiliateFraudLog;
use App\Models\Affiliate\AffiliatePromoter;
use App\Models\Affiliate\AffiliateUserAttribution;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class FraudDetectionService
{
    public function __construct(
        protected SettingsService $settings
    ) {}

    /**
     * Scan for potential fraud and log findings.
     */
    public function scan(): array
    {
        $results = [
            'duplicate_ip' => 0,
            'self_referral' => 0,
            'rapid_registration' => 0,
            'total' => 0,
        ];

        // Check 1: Duplicate IP across different attributions
        $results['duplicate_ip'] = $this->checkDuplicateIPs();

        // Check 2: Self-referral (promoter referring themselves)
        $results['self_referral'] = $this->checkSelfReferral();

        // Check 3: Rapid registration from same IP
        $results['rapid_registration'] = $this->checkRapidRegistration();

        $results['total'] = array_sum($results);

        Log::info('Fraud scan completed', $results);
        return $results;
    }

    /**
     * Check for duplicate IP addresses across different user attributions.
     */
    protected function checkDuplicateIPs(): int
    {
        $count = 0;
        $threshold = 3; // More than 3 users from same IP is suspicious

        $attributions = AffiliateUserAttribution::where('attributed_at', '>=', now()->subDays(7))
            ->get()
            ->groupBy(fn ($a) => $a->attribution_data['ip'] ?? '');

        foreach ($attributions as $ip => $group) {
            if (count($group) >= $threshold && $ip && $ip !== '127.0.0.1') {
                foreach ($group as $attribution) {
                    $this->logFraud(
                        $attribution->promoter_id,
                        $attribution->user_id,
                        'duplicate_ip',
                        "IP {$ip} used by {$group->count()} users",
                        ['ip' => $ip, 'user_ids' => $group->pluck('user_id')],
                        min($group->count() * 10, 80),
                        'medium'
                    );
                }
                $count++;
            }
        }

        return $count;
    }

    /**
     * Check for self-referral (user who registered as their own promoter).
     */
    protected function checkSelfReferral(): int
    {
        $count = 0;

        $attributions = AffiliateUserAttribution::with('promoter')->get();

        foreach ($attributions as $attribution) {
            if ($attribution->promoter && $attribution->user_id === $attribution->promoter->user_id) {
                $this->logFraud(
                    $attribution->promoter_id,
                    $attribution->user_id,
                    'self_referral',
                    'User is referring themselves',
                    ['promoter_user_id' => $attribution->promoter->user_id],
                    100,
                    'critical'
                );
                $count++;
            }
        }

        return $count;
    }

    /**
     * Check for rapid registration (many registrations in short time).
     */
    protected function checkRapidRegistration(): int
    {
        $count = 0;
        $timeWindow = 10; // minutes
        $maxPerWindow = 5;

        $recentAttributions = AffiliateUserAttribution::where('attributed_at', '>=', now()->subMinutes($timeWindow))
            ->get()
            ->groupBy('promoter_id');

        foreach ($recentAttributions as $promoterId => $group) {
            if ($group->count() > $maxPerWindow) {
                $this->logFraud(
                    $promoterId,
                    null,
                    'rapid_registration',
                    "{$group->count()} registrations in {$timeWindow} minutes",
                    ['registrations' => $group->count(), 'time_window_minutes' => $timeWindow],
                    min($group->count() * 10, 90),
                    'high'
                );
                $count++;
            }
        }

        return $count;
    }

    /**
     * Evaluate a specific click for fraud indicators.
     */
    public function evaluateClick(AffiliateClick $click): float
    {
        $riskScore = 0;

        // Same IP clicking multiple links
        $sameIpClicks = AffiliateClick::where('ip_address', $click->ip_address)
            ->where('created_at', '>=', now()->subHour())
            ->count();

        if ($sameIpClicks > 10) {
            $riskScore += 30;
        }

        // No referrer (could be bot)
        if (empty($click->referrer_url)) {
            $riskScore += 10;
        }

        return min($riskScore, 100);
    }

    /**
     * Log a fraud detection event.
     */
    protected function logFraud(
        ?string $promoterId,
        ?int $userId,
        string $type,
        string $description,
        array $evidence = [],
        float $riskScore = 0,
        string $severity = 'medium'
    ): AffiliateFraudLog {
        return AffiliateFraudLog::create([
            'promoter_id' => $promoterId,
            'user_id' => $userId,
            'type' => $type,
            'severity' => $severity,
            'description' => $description,
            'evidence' => $evidence,
            'risk_score' => $riskScore,
            'status' => 'open',
        ]);
    }
}
