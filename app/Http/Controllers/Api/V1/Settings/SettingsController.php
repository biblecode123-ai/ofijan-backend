<?php

namespace App\Http\Controllers\Api\V1\Settings;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class SettingsController extends BaseController
{
    public function getSettings()
    {
        $settings = SystemSetting::all()->pluck('setting_value', 'setting_key');

        return $this->successResponse($settings);
    }

    public function updateSettings(Request $request)
    {
        $settings = $request->all();

        foreach ($settings as $key => $value) {
            SystemSetting::updateOrCreate(
                ['setting_key' => $key],
                ['setting_value' => $value]
            );
        }

        return $this->successResponse(null, 'Settings updated successfully');
    }
}
