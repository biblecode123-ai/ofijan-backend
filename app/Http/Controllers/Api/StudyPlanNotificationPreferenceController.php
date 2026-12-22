<?php

namespace App\\Http\\Controllers\\Api;

use App\\Http\\Controllers\\Controller;
use App\\Models\\StudyPlanNotificationPreference;
use Illuminate\\Http\\JsonResponse;
use Illuminate\\Http\\Request;

class StudyPlanNotificationPreferenceController extends Controller
{
    public function show(): JsonResponse
    {
        $preference = StudyPlanNotificationPreference::firstOrCreate(
            ['user_id' => auth()->id()]
        );

        return response()->json(['success' => true, 'data' => $preference]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'in_app_enabled' => ['sometimes', 'boolean'],
            'reminders_enabled' => ['sometimes', 'boolean'],
            'missed_task_enabled' => ['sometimes', 'boolean'],
            'reminder_lead_minutes' => ['sometimes', 'integer', 'min:5', 'max:120'],
            'quiet_hours_start' => ['sometimes', 'nullable', 'date_format:H:i'],
            'quiet_hours_end' => ['sometimes', 'nullable', 'date_format:H:i'],
            'daily_summary_enabled' => ['sometimes', 'boolean'],
            'weekly_summary_enabled' => ['sometimes', 'boolean'],
        ]);

        if (array_key_exists('quiet_hours_start', $validated) xor array_key_exists('quiet_hours_end', $validated)) {
            return response()->json([
                'success' => false,
                'message' => 'Set both quiet-hours start and end times, or clear both.',
            ], 422);
        }

        $preference = StudyPlanNotificationPreference::firstOrCreate(
            ['user_id' => auth()->id()]
        );
        $preference->fill($validated)->save();

        return response()->json([
            'success' => true,
            'message' => 'Notification preferences updated.',
            'data' => $preference->fresh(),
        ]);
    }
}
