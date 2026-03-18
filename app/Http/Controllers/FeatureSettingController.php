<?php

namespace App\Http\Controllers;

use App\Models\FeatureSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FeatureSettingController extends Controller
{
    /**
     * Get all feature settings.
     * GET /api/admin/feature-settings
     */
    public function index()
    {
        $features = FeatureSetting::orderBy('feature_name')->get();

        return response()->json([
            'success' => true,
            'data' => $features,
        ], 200);
    }

    /**
     * Get all active features.
     * GET /api/features/active
     */
    public function active()
    {
        try {
            $features = FeatureSetting::active()->orderBy('feature_name')->get();

            return response()->json([
                'success' => true,
                'data' => $features,
                'message' => 'Active features retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            \Log::error('FeatureSettingController active error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving active features'
            ], 500);
        }
    }

    /**
     * Get feature by name.
     * GET /api/features/{feature_name}
     */
    public function show(string $featureName)
    {
        $feature = FeatureSetting::where('feature_name', $featureName)->first();

        if (! $feature) {
            return response()->json([
                'success' => false,
                'message' => 'Feature not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $feature,
        ], 200);
    }

    /**
     * Create a new feature setting.
     * POST /api/admin/feature-settings
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'feature_name' => 'required|string|max:255|unique:feature_settings,feature_name',
            'description' => 'nullable|string',
            'access_type' => 'required|in:free,premium',
            'price' => 'nullable|numeric|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $feature = FeatureSetting::create([
            'feature_name' => $request->feature_name,
            'description' => $request->description,
            'access_type' => $request->access_type,
            'price' => $request->price,
            'is_active' => $request->is_active ?? true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Feature setting created successfully',
            'data' => $feature,
        ], 201);
    }

    /**
     * Update a feature setting.
     * PUT /api/admin/feature-settings/{id}
     */
    public function update(Request $request, int $id)
    {
        $feature = FeatureSetting::find($id);

        if (! $feature) {
            return response()->json([
                'success' => false,
                'message' => 'Feature not found',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'feature_name' => 'sometimes|string|max:255|unique:feature_settings,feature_name,'.$id,
            'description' => 'nullable|string',
            'access_type' => 'sometimes|in:free,premium',
            'price' => 'nullable|numeric|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $feature->update($request->only([
            'feature_name',
            'description',
            'access_type',
            'price',
            'is_active',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Feature setting updated successfully',
            'data' => $feature,
        ], 200);
    }

    /**
     * Toggle feature between free and premium.
     * POST /api/admin/feature-settings/{id}/toggle
     */
    public function toggle(Request $request, int $id)
    {
        $feature = FeatureSetting::find($id);

        if (! $feature) {
            return response()->json([
                'success' => false,
                'message' => 'Feature not found',
            ], 404);
        }

        $newAccessType = $feature->access_type === 'premium' ? 'free' : 'premium';

        $feature->update([
            'access_type' => $newAccessType,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Feature toggled to {$newAccessType}",
            'data' => $feature,
        ], 200);
    }

    /**
     * Set feature as premium.
     * POST /api/admin/feature-settings/{id}/set-premium
     */
    public function setPremium(Request $request, int $id)
    {
        $feature = FeatureSetting::find($id);

        if (! $feature) {
            return response()->json([
                'success' => false,
                'message' => 'Feature not found',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'price' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $feature->update([
            'access_type' => 'premium',
            'price' => $request->price ?? $feature->price,
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Feature set to premium',
            'data' => $feature,
        ], 200);
    }

    /**
     * Set feature as free.
     * POST /api/admin/feature-settings/{id}/set-free
     */
    public function setFree(int $id)
    {
        $feature = FeatureSetting::find($id);

        if (! $feature) {
            return response()->json([
                'success' => false,
                'message' => 'Feature not found',
            ], 404);
        }

        $feature->update([
            'access_type' => 'free',
            'price' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Feature set to free',
            'data' => $feature,
        ], 200);
    }

    /**
     * Delete a feature setting.
     * DELETE /api/admin/feature-settings/{id}
     */
    public function destroy(int $id)
    {
        $feature = FeatureSetting::find($id);

        if (! $feature) {
            return response()->json([
                'success' => false,
                'message' => 'Feature not found',
            ], 404);
        }

        $feature->delete();

        return response()->json([
            'success' => true,
            'message' => 'Feature setting deleted successfully',
        ], 200);
    }

    /**
     * Seed default features.
     * POST /api/admin/feature-settings/seed-defaults
     */
    public function seedDefaults()
    {
        $defaults = FeatureSetting::defaultFeatures();

        $created = 0;
        $updated = 0;

        foreach ($defaults as $default) {
            $feature = FeatureSetting::where('feature_name', $default['feature_name'])->first();

            if ($feature) {
                $feature->update($default);
                $updated++;
            } else {
                FeatureSetting::create($default);
                $created++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Default features seeded. Created: {$created}, Updated: {$updated}",
        ], 200);
    }
}
