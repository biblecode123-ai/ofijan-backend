<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\AutosaveSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AutosaveSettingsController extends BaseController
{
    /**
     * GET /admin/autosave-settings
     * List all autosave settings (admin only).
     */
    public function index(Request $request): JsonResponse
    {
        $query = AutosaveSettings::query();

        // Filter by scope
        if ($request->has('scope')) {
            $query->where('scope', $request->scope);
        }

        // Filter by active status
        if ($request->has('active')) {
            $query->where('active', $request->boolean('active'));
        }

        $settings = $query->orderBy('id')->get();

        return $this->successResponse([
            'settings' => $settings->map(fn($s) => $s->toPublicArray()),
        ], 'Autosave settings retrieved successfully.');
    }

    /**
     * GET /admin/autosave-settings/{id}
     * Get a specific autosave setting.
     */
    public function show($id): JsonResponse
    {
        $setting = AutosaveSettings::findOrFail($id);

        return $this->successResponse([
            'setting' => $setting->toPublicArray(),
        ], 'Autosave setting retrieved successfully.');
    }

    /**
     * POST /admin/autosave-settings
     * Create new autosave settings.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'scope' => 'required|in:global,exam',
            'scope_id' => 'nullable|integer|required_if:scope,exam|exists:exams,id',
            'time_based_enabled' => 'boolean',
            'time_interval_seconds' => 'nullable|integer|min:5|max:3600',
            'local_essay_debounce_seconds' => 'nullable|integer|min:1|max:30',
            'offline_recovery_enabled' => 'boolean',
            'answer_count_enabled' => 'boolean',
            'answer_count_threshold' => 'nullable|integer|min:1|max:100',
            'max_batch_size' => 'nullable|integer|min:1|max:200',
            'max_concurrent_requests' => 'nullable|integer|min:1|max:5',
            'min_sync_interval_seconds' => 'nullable|integer|min:10|max:300',
            'retry_max_attempts' => 'nullable|integer|min:1|max:10',
            'retry_initial_delay_ms' => 'nullable|integer|min:100|max:10000',
            'retry_max_delay_ms' => 'nullable|integer|min:1000|max:120000',
            'active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation failed.', 422, $validator->errors());
        }

        // Custom validation
        $errors = AutosaveSettings::validate($request->all());
        if (!empty($errors)) {
            return $this->errorResponse('Validation failed.', 422, $errors);
        }

        // Check for uniqueness
        $existing = AutosaveSettings::where('scope', $request->scope)
            ->where('scope_id', $request->scope_id)
            ->first();

        if ($existing) {
            return $this->errorResponse(
                'Settings for this scope already exist. Use PUT to update.',
                409
            );
        }

        $setting = AutosaveSettings::create($request->all());

        return $this->successResponse([
            'setting' => $setting->toPublicArray(),
        ], 'Autosave settings created successfully.', 201);
    }

    /**
     * PUT /admin/autosave-settings/{id}
     * Update autosave settings.
     */
    public function update(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'scope' => 'sometimes|in:global,exam',
            'scope_id' => 'nullable|integer|required_if:scope,exam|exists:exams,id',
            'time_based_enabled' => 'sometimes|boolean',
            'time_interval_seconds' => 'sometimes|nullable|integer|min:5|max:3600',
            'local_essay_debounce_seconds' => 'sometimes|nullable|integer|min:1|max:30',
            'offline_recovery_enabled' => 'sometimes|boolean',
            'answer_count_enabled' => 'sometimes|boolean',
            'answer_count_threshold' => 'sometimes|nullable|integer|min:1|max:100',
            'max_batch_size' => 'sometimes|nullable|integer|min:1|max:200',
            'max_concurrent_requests' => 'sometimes|nullable|integer|min:1|max:5',
            'min_sync_interval_seconds' => 'sometimes|nullable|integer|min:10|max:300',
            'retry_max_attempts' => 'sometimes|nullable|integer|min:1|max:10',
            'retry_initial_delay_ms' => 'sometimes|nullable|integer|min:100|max:10000',
            'retry_max_delay_ms' => 'sometimes|nullable|integer|min:1000|max:120000',
            'active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation failed.', 422, $validator->errors());
        }

        // Custom validation
        $errors = AutosaveSettings::validate($request->all());
        if (!empty($errors)) {
            return $this->errorResponse('Validation failed.', 422, $errors);
        }

        $setting = AutosaveSettings::findOrFail($id);

        // If changing scope, check uniqueness
        if ($request->has('scope') || $request->has('scope_id')) {
            $newScope = $request->scope ?? $setting->scope;
            $newScopeId = $request->scope_id ?? $setting->scope_id;

            $existing = AutosaveSettings::where('scope', $newScope)
                ->where('scope_id', $newScopeId)
                ->where('id', '!=', $id)
                ->first();

            if ($existing) {
                return $this->errorResponse(
                    'Settings for this scope already exist.',
                    409
                );
            }
        }

        $setting->update($request->all());

        return $this->successResponse([
            'setting' => $setting->toPublicArray(),
        ], 'Autosave settings updated successfully.');
    }

    /**
     * DELETE /admin/autosave-settings/{id}
     * Delete autosave settings.
     */
    public function destroy($id): JsonResponse
    {
        $setting = AutosaveSettings::findOrFail($id);

        // Prevent deleting the only global setting
        if ($setting->scope === 'global' && $setting->scope_id === null) {
            $globalCount = AutosaveSettings::where('scope', 'global')
                ->where('scope_id', null)
                ->count();

            if ($globalCount <= 1) {
                return $this->errorResponse(
                    'Cannot delete the only global autosave setting.',
                    422
                );
            }
        }

        $setting->delete();

        return $this->successResponse(null, 'Autosave settings deleted successfully.');
    }

    /**
     * GET /admin/autosave-settings/active
     * Get the active settings for a scope (public endpoint for student use).
     */
    public function getActive(Request $request): JsonResponse
    {
        $scope = $request->query('scope', 'global');
        $scopeId = $request->query('scope_id');

        $setting = AutosaveSettings::getActiveSettings($scope, $scopeId ? (int) $scopeId : null);

        if (!$setting) {
            // Return default settings if no active settings found
            return $this->successResponse([
                'setting' => AutosaveSettings::getDefaultSettings(),
                'is_default' => true,
            ], 'Default autosave settings returned.');
        }

        return $this->successResponse([
            'setting' => $setting->toPublicArray(),
            'is_default' => false,
        ], 'Active autosave settings retrieved successfully.');
    }
}
