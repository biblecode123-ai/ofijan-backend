<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeatureSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'feature_name',
        'description',
        'access_type',
        'price',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Check if the feature is premium.
     */
    public function isPremium(): bool
    {
        return $this->access_type === 'premium' && $this->is_active;
    }

    /**
     * Check if the feature is free.
     */
    public function isFree(): bool
    {
        return $this->access_type === 'free' || ! $this->is_active;
    }

    /**
     * Scope to get only active features.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get only premium features.
     */
    public function scopePremium($query)
    {
        return $query->where('access_type', 'premium');
    }

    /**
     * Scope to get only free features.
     */
    public function scopeFree($query)
    {
        return $query->where('access_type', 'free');
    }

    /**
     * Get feature by name.
     */
    public static function getFeature(string $featureName): ?self
    {
        return self::where('feature_name', $featureName)->first();
    }

    /**
     * Check if a feature is premium (static helper).
     */
    public static function isFeaturePremium(string $featureName): bool
    {
        $feature = self::getFeature($featureName);

        return $feature ? $feature->isPremium() : false;
    }

    /**
     * Check if a feature is accessible for a user.
     */
    public static function isFeatureAccessible(string $featureName, ?User $user = null): array
    {
        $feature = self::getFeature($featureName);

        // Feature doesn't exist - default to premium for safety
        if (! $feature) {
            return [
                'accessible' => false,
                'reason' => 'Feature not found',
                'requires_premium' => true,
            ];
        }

        // Feature is inactive - not accessible
        if (! $feature->is_active) {
            return [
                'accessible' => false,
                'reason' => 'Feature is currently unavailable',
                'requires_premium' => false,
            ];
        }

        // Feature is free - everyone can access
        if ($feature->isFree()) {
            return [
                'accessible' => true,
                'reason' => 'Feature is free',
                'requires_premium' => false,
                'price' => null,
            ];
        }

        // Feature is premium - check user status
        if ($user && $user->isPremium()) {
            return [
                'accessible' => true,
                'reason' => 'User has premium access',
                'requires_premium' => true,
                'price' => $feature->price,
            ];
        }

        return [
            'accessible' => false,
            'reason' => 'Premium subscription required',
            'requires_premium' => true,
            'price' => $feature->price,
        ];
    }

    /**
     * Default premium features.
     */
    public static function defaultFeatures(): array
    {
        return [
            [
                'feature_name' => 'gaming_mode',
                'description' => 'Gaming mode for exams with points and rewards',
                'access_type' => 'premium',
                'price' => null,
                'is_active' => true,
            ],
            [
                'feature_name' => 'daily_quiz',
                'description' => 'Daily quiz access',
                'access_type' => 'premium',
                'price' => null,
                'is_active' => true,
            ],
            [
                'feature_name' => 'unlimited_exams',
                'description' => 'Unlimited exam attempts per day',
                'access_type' => 'premium',
                'price' => null,
                'is_active' => true,
            ],
            [
                'feature_name' => 'unlimited_questions',
                'description' => 'Access to all questions in exams',
                'access_type' => 'premium',
                'price' => null,
                'is_active' => true,
            ],
            [
                'feature_name' => 'exam_statistics',
                'description' => 'Detailed exam performance analytics',
                'access_type' => 'free',
                'price' => null,
                'is_active' => true,
            ],
            [
                'feature_name' => 'leaderboard',
                'description' => 'Leaderboard rankings',
                'access_type' => 'free',
                'price' => null,
                'is_active' => true,
            ],
            [
                'feature_name' => 'scholarship_search',
                'description' => 'Search and apply for scholarships',
                'access_type' => 'free',
                'price' => null,
                'is_active' => true,
            ],
        ];
    }
}
