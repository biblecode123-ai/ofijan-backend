<?php

namespace App\Http\Controllers;

use App\Models\FeatureSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FeatureSettingController extends Controller
{
    /**
     * Get all feature settings.
     */
    public function index(): JsonResponse
    {
        $features = FeatureSetting::orderBy('feature_name')->get()->map(function ($feature) {
            return [
                'id'           => $feature->id,
                'feature_name' => $feature->feature_name,
                'display_name' => $this->formatDisplayName($feature->feature_name),
                'description'  => $feature->description,
                'is_premium'   => $feature->access_type === 'premium',
                'is_active'    => $feature->is_active,
                'access_type'  => $feature->access_type,
            ];
        });

        return response()->json($features);
    }

    /**
     * Toggle a feature's active status.
     */
    public function toggle(int $id): JsonResponse
    {
        $feature = FeatureSetting::findOrFail($id);
        $feature->update(['is_active' => !$feature->is_active]);

        return response()->json([
            'message'   => 'Feature status updated.',
            'is_active' => $feature->fresh()->is_active,
        ]);
    }

    /**
     * Set a feature to premium (only premium users can access).
     */
    public function setPremium(int $id): JsonResponse
    {
        $feature = FeatureSetting::findOrFail($id);
        $feature->update(['access_type' => 'premium']);

        return response()->json(['message' => 'Feature set to premium.', 'is_premium' => true]);
    }

    /**
     * Set a feature to free (all users can access).
     */
    public function setFree(int $id): JsonResponse
    {
        $feature = FeatureSetting::findOrFail($id);
        $feature->update(['access_type' => 'free']);

        return response()->json(['message' => 'Feature set to free.', 'is_premium' => false]);
    }

    /**
     * Seed default features if none exist.
     */
    public function seedDefaults(): JsonResponse
    {
        $defaults = FeatureSetting::defaultFeatures();
        $seeded = 0;

        foreach ($defaults as $default) {
            FeatureSetting::firstOrCreate(
                ['feature_name' => $default['feature_name']],
                $default
            );
            $seeded++;
        }

        return response()->json([
            'message' => "Seeded {$seeded} default features.",
            'count'   => $seeded,
        ]);
    }

    /**
     * Check if a specific feature is accessible for the current user.
     * Used by the student-facing app to gate features.
     */
    public function checkAccess(Request $request, string $featureName): JsonResponse
    {
        $user = $request->user();
        $result = FeatureSetting::isFeatureAccessible($featureName, $user);

        return response()->json($result);
    }

    /**
     * Format feature_name into a human-readable display name.
     */
    private function formatDisplayName(string $featureName): string
    {
        return ucwords(str_replace('_', ' ', $featureName));
    }
}
