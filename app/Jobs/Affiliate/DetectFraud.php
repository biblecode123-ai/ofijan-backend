<?php

namespace App\Jobs\Affiliate;

use App\Models\Affiliate\AffiliateClick;
use App\Services\Affiliate\FraudDetectionService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class DetectFraud implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 300;

    public function __construct(public ?string $clickId = null) {}

    public function handle(FraudDetectionService $fraudService): void
    {
        if ($this->clickId !== null) {
            $click = AffiliateClick::find($this->clickId);

            if (!$click) {
                Log::warning('Fraud evaluation skipped; click no longer exists', [
                    'click_id' => $this->clickId,
                ]);
                return;
            }

            $riskScore = $fraudService->evaluateAndLogClick($click);
            Log::info('Referral click fraud evaluation completed', [
                'click_id' => $click->id,
                'risk_score' => $riskScore,
            ]);
            return;
        }

        // A null click ID is reserved for the scheduled full-system scan.
        Log::info('Running scheduled fraud detection scan...');
        $results = $fraudService->scan();
        Log::info('Scheduled fraud detection scan completed', $results);
    }

    public function failed(\Throwable $e): void
    {
        Log::error('Fraud detection scan failed', ['error' => $e->getMessage()]);
    }
}
