<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            // role is a direct attribute, not a relation
            'role' => $this->role,
            'is_active' => (bool) $this->is_active,
            'is_premium' => (bool) $this->is_premium,
            'premium_expires_at' => $this->premium_expires_at,
            'telegram_username' => $this->telegram_username,
            'telegram_chat_id' => $this->telegram_chat_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            
            // Include relationships when loaded
            'questions' => $this->whenLoaded('questions', function () {
                return $this->questions->map(function ($question) {
                    return [
                        'id' => $question->id,
                        'question_text' => $question->question_text,
                        'question_type' => $question->question_type,
                        'approved' => $question->approved,
                        'created_at' => $question->created_at,
                    ];
                });
            }),
            
            'exams' => $this->whenLoaded('exams', function () {
                return $this->exams->map(function ($exam) {
                    return [
                        'id' => $exam->id,
                        'exam_title' => $exam->exam_title,
                        'exam_type' => $exam->exam_type,
                        'total_time' => $exam->total_time,
                        'created_at' => $exam->created_at,
                    ];
                });
            }),
            
            'exam_attempts' => $this->whenLoaded('examAttempts', function () {
                return $this->examAttempts->map(function ($attempt) {
                    return [
                        'id' => $attempt->id,
                        'exam_id' => $attempt->exam_id,
                        'mode' => $attempt->mode,
                        'score' => $attempt->score,
                        'start_time' => $attempt->start_time,
                        'end_time' => $attempt->end_time,
                    ];
                });
            }),
            
            'student_scholarship_preferences' => $this->whenLoaded('studentScholarshipPreferences', function () {
                return $this->studentScholarshipPreferences->map(function ($preference) {
                    return [
                        'id' => $preference->id,
                        'scholarship_type_id' => $preference->scholarship_type_id,
                        // Use relationLoaded() check to prevent lazy-loading queries
                        'scholarship_type' => $preference->relationLoaded('scholarshipType')
                            ? $preference->scholarshipType?->name
                            : null,
                    ];
                });
            }),
            
            'student_exam_preferences' => $this->whenLoaded('studentExamPreferences', function () {
                return $this->studentExamPreferences->map(function ($preference) {
                    return [
                        'id' => $preference->id,
                        'preferred_difficulty' => $preference->preferred_difficulty,
                        'preferred_topics' => $preference->preferred_topics,
                        'preferred_time_limit' => $preference->preferred_time_limit,
                        'notification_settings' => $preference->notification_settings,
                    ];
                });
            }),
            
            'student_activity_logs' => $this->whenLoaded('studentActivityLogs', function () {
                return $this->studentActivityLogs->map(function ($log) {
                    return [
                        'id' => $log->id,
                        'activity_type' => $log->activity_type,
                        'reference_id' => $log->reference_id,
                        'description' => $log->description,
                        'created_at' => $log->created_at,
                    ];
                });
            }),
        ];
    }
}
