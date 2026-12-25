<?php

namespace Tests\Unit\Services;

use App\Models\PointsLedger;
use App\Models\User;
use App\Services\FraudDetectionService;
use App\Services\PointService;
use App\Services\ReferralService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReferralRewardIdempotencyTest extends TestCase
{
    use RefreshDatabase;

    public function test_reprocessing_the_same_registration_does_not_award_referral_points_twice(): void
    {
        $referrer = User::factory()->create(['referral_code' => 'IDEMPOTENT-REF']);
        $referred = User::factory()->create(['referred_by' => null]);

        $points = \Mockery::mock(PointService::class);
        $points->shouldReceive('awardPoints')
            ->once()
            ->andReturnUsing(function (User $user, string $sourceType, ?int $sourceId, array $meta): int {
                PointsLedger::create([
                    'user_id' => $user->id,
                    'points' => 10,
                    'source_type' => $sourceType,
                    'source_id' => $sourceId,
                    'meta' => $meta,
                ]);

                return 10;
            });

        $service = new ReferralService($points, app(FraudDetectionService::class));

        $this->assertTrue($service->processReferral($referred, 'IDEMPOTENT-REF'));
        $this->assertFalse($service->processReferral($referred, 'IDEMPOTENT-REF'));

        $this->assertSame($referrer->id, $referred->fresh()->referred_by);
        $this->assertSame(
            1,
            PointsLedger::where('user_id', $referrer->id)
                ->where('source_type', 'referral_register')
                ->where('source_id', $referred->id)
                ->count()
        );
    }
    public function test_reprocessing_active_referral_does_not_award_points_twice(): void
    {
        $referrer = User::factory()->create();
        $referred = User::factory()->create(['referred_by' => $referrer->id]);

        $points = \\Mockery::mock(PointService::class);
        $points->shouldReceive('awardPoints')
            ->once()
            ->andReturnUsing(function (User $user, string $sourceType, ?int $sourceId, array $meta): int {
                PointsLedger::create([
                    'user_id' => $user->id,
                    'points' => 20,
                    'source_type' => $sourceType,
                    'source_id' => $sourceId,
                    'meta' => $meta,
                ]);

                return 20;
            });

        $service = new ReferralService($points, app(FraudDetectionService::class));

        $service->awardActiveReferralPoints($referred);
        $service->awardActiveReferralPoints($referred);

        $this->assertSame(
            1,
            PointsLedger::where('user_id', $referrer->id)
                ->where('source_type', 'referral_active')
                ->where('source_id', $referred->id)
                ->count()
        );
    }

}
