<?php

namespace App\Observers;

use App\Models\Scholarship;
use App\Models\StudentScholarshipPreference;
use App\Models\TelegramScholarshipNotification;
use App\Services\TelegramService;
use Illuminate\Support\Facades\Log;

class ScholarshipObserver
{
    protected TelegramService $telegramService;

    public function __construct(TelegramService $telegramService)
    {
        $this->telegramService = $telegramService;
    }

    /**
     * Handle the Scholarship "created" event.
     */
    public function created(Scholarship $scholarship): void
    {
        Log::info("Scholarship created: {$scholarship->title}. Processing Telegram notifications...");

        // 1. Individual Student Notifications (based on preferences)
        $preferences = StudentScholarshipPreference::where('scholarship_type_id', $scholarship->scholarship_type_id)
            ->with('student')
            ->get();

        foreach ($preferences as $preference) {
            $student = $preference->student;

            if ($student && $student->telegram_chat_id) {
                // Send Telegram alert
                $sent = $this->telegramService->sendScholarshipAlert($student->telegram_chat_id, $scholarship);

                if ($sent) {
                    // Log the notification
                    TelegramScholarshipNotification::create([
                        'scholarship_id' => $scholarship->id,
                        'scholarship_type_id' => $scholarship->scholarship_type_id,
                        'notification_type' => 'new_scholarship',
                        'target_audience' => 'preference_match',
                        'target_user_ids' => [$student->id],
                        'sent_at' => now(),
                        'status' => 'sent',
                        'include_scholarship_details' => true,
                        'include_deadline_info' => true,
                        'include_application_link' => true,
                    ]);
                    
                    Log::info("Telegram scholarship alert sent to student ID: {$student->id}");
                }
            }
        }

        // 2. Broadcast to Type-Specific Telegram Channel
        try {
            if ($this->telegramService->sendScholarshipToChannel($scholarship)) {
                $scholarship->telegram_sent_at = now();
                $scholarship->saveQuietly();
                Log::info("Telegram channel broadcast successful for Scholarship ID: {$scholarship->id}");
            }
        } catch (\Exception $e) {
            Log::error("Telegram channel broadcast failed for Scholarship ID: {$scholarship->id}. Error: " . $e->getMessage());
        }
    }
}
