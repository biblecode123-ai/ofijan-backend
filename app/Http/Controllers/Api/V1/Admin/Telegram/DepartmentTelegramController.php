<?php

namespace App\Http\Controllers\Api\V1\Admin\Telegram;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\DepartmentTelegramSetting;
use App\Services\Telegram\TelegramService;
use Illuminate\Http\Request;

class DepartmentTelegramController extends Controller
{
    public function index()
    {
        return DepartmentTelegramSetting::with('department')->get();
    }

    public function updateSettings(Request $request, Department $department)
    {
        $validated = $request->validate([
            'chat_id' => 'required|string',
            'enabled' => 'boolean',
            'questions_per_day' => 'integer|min:3|max:5',
            'send_time' => 'nullable|date_format:H:i',
            'timezone' => 'string',
        ]);

        $setting = DepartmentTelegramSetting::updateOrCreate(
            ['department_id' => $department->id],
            $validated
        );

        return response()->json($setting);
    }

    public function testConnection(Department $department, TelegramService $telegramService)
    {
        $setting = $department->telegramSetting;
        if (!$setting || !$setting->chat_id) {
            return response()->json(['error' => 'Telegram not configured for this department'], 422);
        }

        $result = $telegramService->sendMessage($setting->chat_id, "✅ Ofijan Telegram connection test successful.\n\nDepartment: {$department->name}");
        
        return response()->json($result);
    }
}
