<?php

namespace App\Http\Controllers\Api\V1\Settings;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class SettingsController extends BaseController
{
    public function getSettings()
    {
        // Check if the table exists before querying
        if (!\Schema::hasTable('system_settings')) {
            \Log::warning('system_settings table does not exist — returning defaults');
            return $this->successResponse((object) []);
        }

        try {
            $settings = SystemSetting::all()->pluck('setting_value', 'setting_key');
            return $this->successResponse($settings);
        } catch (\Exception $e) {
            \Log::error('SettingsController::getSettings error: ' . $e->getMessage());
            return $this->serverErrorResponse('Failed to load settings');
        }
    }

    public function updateSettings(Request $request)
    {
        try {
            $settings = $request->all();

            // Ensure the table exists before writing
            if (!\Schema::hasTable('system_settings')) {
                return $this->errorResponse('system_settings table does not exist. Please run migrations.', 500);
            }

            foreach ($settings as $key => $value) {
                SystemSetting::updateOrCreate(
                    ['setting_key' => $key],
                    ['setting_value' => $value]
                );
            }

            return $this->successResponse(null, 'Settings updated successfully');
        } catch (\Exception $e) {
            \Log::error('SettingsController::updateSettings error: ' . $e->getMessage());
            return $this->serverErrorResponse('Failed to save settings: ' . (config('app.debug') ? $e->getMessage() : 'Server error'));
        }
    }
    /**
     * Diagnostic controls consumed by BlueprintDiagnosticService.
     */
    public function getDiagnosticSettings()
    {
        $manualMap = json_decode((string) SystemSetting::get('diagnostic_manual_question_map', '{}'), true);

        return $this->successResponse([
            'enabled' => filter_var(SystemSetting::get('diagnostic_enabled', true), FILTER_VALIDATE_BOOLEAN),
            'selection_mode' => SystemSetting::get('diagnostic_selection_mode', 'random') === 'manual' ? 'manual' : 'random',
            'manual_question_map' => is_array($manualMap) ? $manualMap : [],
        ]);
    }

    public function updateDiagnosticSettings(Request $request)
    {
        $validated = $request->validate([
            'enabled' => ['required', 'boolean'],
            'selection_mode' => ['required', 'in:random,manual'],
            'manual_question_map' => ['required', 'array'],
            'manual_question_map.*' => ['integer', 'min:1'],
        ]);

        SystemSetting::set('diagnostic_enabled', $validated['enabled'] ? '1' : '0');
        SystemSetting::set('diagnostic_selection_mode', $validated['selection_mode']);
        SystemSetting::set(
            'diagnostic_manual_question_map',
            json_encode($validated['manual_question_map'], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)
        );

        return $this->successResponse([
            'enabled' => (bool) $validated['enabled'],
            'selection_mode' => $validated['selection_mode'],
            'manual_question_map' => $validated['manual_question_map'],
        ], 'Diagnostic settings updated successfully.');
    }

}
