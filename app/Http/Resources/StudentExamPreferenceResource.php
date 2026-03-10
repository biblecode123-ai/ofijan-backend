<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentExamPreferenceResource extends JsonResource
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
            'student_id' => $this->student_id,
            'exam_category_id' => $this->exam_category_id,
            'topic_id' => $this->topic_id,
            'preferred_difficulty' => $this->preferred_difficulty,
            'preferred_time_limit' => $this->preferred_time_limit,
            'preferred_question_count' => $this->preferred_question_count,
            'preferred_exam_type' => $this->preferred_exam_type,
            'notification_preferences' => $this->notification_preferences,
            'study_reminder_time' => $this->study_reminder_time,
            'auto_submit_enabled' => $this->auto_submit_enabled,
            'show_hints_enabled' => $this->show_hints_enabled,
            'allow_review_enabled' => $this->allow_review_enabled,
            'randomize_questions_enabled' => $this->randomize_questions_enabled,
            'metadata' => $this->metadata,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            
            // Include relationships when loaded
            'student' => $this->whenLoaded('student', function () {
                return [
                    'id' => $this->student->id,
                    'name' => $this->student->name,
                    'email' => $this->student->email,
                    'role' => $this->student->role,
                    'telegram_username' => $this->student->telegram_username,
                ];
            }),
            
            'category' => $this->whenLoaded('category', function () {
                return [
                    'id' => $this->category->id,
                    'category_name' => $this->category->category_name,
                    'description' => $this->category->description,
                ];
            }),
            
            'topic' => $this->whenLoaded('topic', function () {
                return [
                    'id' => $this->topic->id,
                    'topic_name' => $this->topic->topic_name,
                    'description' => $this->topic->description,
                ];
            }),
            
            // Computed properties
            'has_category' => !empty($this->exam_category_id),
            'has_topic' => !empty($this->topic_id),
            'has_difficulty_preference' => !empty($this->preferred_difficulty),
            'has_time_limit_preference' => !empty($this->preferred_time_limit),
            'has_question_count_preference' => !empty($this->preferred_question_count),
            'has_exam_type_preference' => !empty($this->preferred_exam_type),
            'has_notification_preferences' => !empty($this->notification_preferences),
            'has_study_reminder' => !empty($this->study_reminder_time),
            'is_auto_submit_enabled' => $this->auto_submit_enabled,
            'is_show_hints_enabled' => $this->show_hints_enabled,
            'is_allow_review_enabled' => $this->allow_review_enabled,
            'is_randomize_questions_enabled' => $this->randomize_questions_enabled,
            'difficulty_label' => $this->getDifficultyLabel(),
            'exam_type_label' => $this->getExamTypeLabel(),
            'time_limit_formatted' => $this->when($this->preferred_time_limit, $this->formatTime($this->preferred_time_limit)),
            'study_reminder_formatted' => $this->when($this->study_reminder_time, $this->formatReminderTime($this->study_reminder_time)),
            'preference_completeness' => $this->getPreferenceCompleteness(),
            'feature_usage_count' => $this->getFeatureUsageCount(),
            'preference_summary' => $this->getPreferenceSummary(),
            
            // Additional metadata for different contexts
            'summary' => $this->when($request->routeIs('student-exam-preferences.index'), function () {
                return [
                    'id' => $this->id,
                    'student_name' => $this->whenLoaded('student', function () {
                        return $this->student->name;
                    }),
                    'category_name' => $this->whenLoaded('category', function () {
                        return $this->category->category_name;
                    }),
                    'topic_name' => $this->whenLoaded('topic', function () {
                        return $this->topic->topic_name;
                    }),
                    'preferred_difficulty' => $this->preferred_difficulty,
                    'difficulty_label' => $this->getDifficultyLabel(),
                    'preferred_exam_type' => $this->preferred_exam_type,
                    'exam_type_label' => $this->getExamTypeLabel(),
                    'feature_usage_count' => $this->getFeatureUsageCount(),
                    'preference_completeness' => $this->getPreferenceCompleteness(),
                    'created_at' => $this->created_at,
                ];
            }),
            
            'detailed' => $this->when($request->routeIs('student-exam-preferences.show'), function () {
                return [
                    'preference_details' => [
                        'difficulty' => [
                            'preferred_difficulty' => $this->preferred_difficulty,
                            'difficulty_label' => $this->getDifficultyLabel(),
                            'has_preference' => !empty($this->preferred_difficulty),
                        ],
                        'timing' => [
                            'preferred_time_limit' => $this->preferred_time_limit,
                            'time_limit_formatted' => $this->when($this->preferred_time_limit, $this->formatTime($this->preferred_time_limit)),
                            'has_preference' => !empty($this->preferred_time_limit),
                        ],
                        'question_count' => [
                            'preferred_question_count' => $this->preferred_question_count,
                            'has_preference' => !empty($this->preferred_question_count),
                        ],
                        'exam_type' => [
                            'preferred_exam_type' => $this->preferred_exam_type,
                            'exam_type_label' => $this->getExamTypeLabel(),
                            'has_preference' => !empty($this->preferred_exam_type),
                        ],
                    ],
                    'feature_settings' => [
                        'auto_submit_enabled' => $this->auto_submit_enabled,
                        'show_hints_enabled' => $this->show_hints_enabled,
                        'allow_review_enabled' => $this->allow_review_enabled,
                        'randomize_questions_enabled' => $this->randomize_questions_enabled,
                        'feature_usage_count' => $this->getFeatureUsageCount(),
                    ],
                    'notification_settings' => [
                        'notification_preferences' => $this->notification_preferences,
                        'has_notification_preferences' => !empty($this->notification_preferences),
                        'study_reminder_time' => $this->study_reminder_time,
                        'study_reminder_formatted' => $this->when($this->study_reminder_time, $this->formatReminderTime($this->study_reminder_time)),
                        'has_study_reminder' => !empty($this->study_reminder_time),
                    ],
                    'context_info' => [
                        'student_details' => $this->whenLoaded('student'),
                        'category_details' => $this->whenLoaded('category'),
                        'topic_details' => $this->whenLoaded('topic'),
                    ],
                    'metadata_info' => [
                        'metadata' => $this->metadata,
                        'has_metadata' => !empty($this->metadata),
                        'metadata_count' => is_array($this->metadata) ? count($this->metadata) : 0,
                    ],
                ];
            }),
            
            'analytics' => $this->when($request->routeIs('student-exam-preferences.statistics') || $request->routeIs('student-exam-preferences.dashboard'), function () {
                return [
                    'id' => $this->id,
                    'student_name' => $this->whenLoaded('student', function () {
                        return $this->student->name;
                    }),
                    'preferred_difficulty' => $this->preferred_difficulty,
                    'difficulty_label' => $this->getDifficultyLabel(),
                    'preferred_exam_type' => $this->preferred_exam_type,
                    'exam_type_label' => $this->getExamTypeLabel(),
                    'preferred_time_limit' => $this->preferred_time_limit,
                    'preferred_question_count' => $this->preferred_question_count,
                    'category_name' => $this->whenLoaded('category', function () {
                        return $this->category->category_name;
                    }),
                    'topic_name' => $this->whenLoaded('topic', function () {
                        return $this->topic->topic_name;
                    }),
                    'analytics_data' => [
                        'preference_completeness' => $this->getPreferenceCompleteness(),
                        'feature_usage_count' => $this->getFeatureUsageCount(),
                        'preference_weight' => $this->getPreferenceWeight(),
                        'is_advanced_user' => $this->isAdvancedUser(),
                    ],
                    'feature_flags' => [
                        'auto_submit_enabled' => $this->auto_submit_enabled,
                        'show_hints_enabled' => $this->show_hints_enabled,
                        'allow_review_enabled' => $this->allow_review_enabled,
                        'randomize_questions_enabled' => $this->randomize_questions_enabled,
                    ],
                ];
            }),
            
            'student_view' => $this->when($request->routeIs('student-exam-preferences.student'), function () {
                return [
                    'id' => $this->id,
                    'preferred_difficulty' => $this->preferred_difficulty,
                    'difficulty_label' => $this->getDifficultyLabel(),
                    'preferred_time_limit' => $this->preferred_time_limit,
                    'time_limit_formatted' => $this->when($this->preferred_time_limit, $this->formatTime($this->preferred_time_limit)),
                    'preferred_question_count' => $this->preferred_question_count,
                    'preferred_exam_type' => $this->preferred_exam_type,
                    'exam_type_label' => $this->getExamTypeLabel(),
                    'study_reminder_time' => $this->study_reminder_time,
                    'study_reminder_formatted' => $this->when($this->study_reminder_time, $this->formatReminderTime($this->study_reminder_time)),
                    'category_info' => $this->whenLoaded('category', function () {
                        return [
                            'id' => $this->category->id,
                            'category_name' => $this->category->category_name,
                        ];
                    }),
                    'topic_info' => $this->whenLoaded('topic', function () {
                        return [
                            'id' => $this->topic->id,
                            'topic_name' => $this->topic->topic_name,
                        ];
                    }),
                    'feature_settings' => [
                        'auto_submit_enabled' => $this->auto_submit_enabled,
                        'show_hints_enabled' => $this->show_hints_enabled,
                        'allow_review_enabled' => $this->allow_review_enabled,
                        'randomize_questions_enabled' => $this->randomize_questions_enabled,
                    ],
                    'preference_summary' => $this->getPreferenceSummary(),
                ];
            }),
        ];
    }
    
    /**
     * Get human-readable difficulty label.
     *
     * @return string
     */
    private function getDifficultyLabel()
    {
        $labels = [
            'easy' => 'Easy',
            'medium' => 'Medium',
            'hard' => 'Hard',
        ];
        
        return $labels[$this->preferred_difficulty] ?? 'Not Specified';
    }
    
    /**
     * Get human-readable exam type label.
     *
     * @return string
     */
    private function getExamTypeLabel()
    {
        $labels = [
            'practice' => 'Practice',
            'competitive' => 'Competitive',
            'assessment' => 'Assessment',
        ];
        
        return $labels[$this->preferred_exam_type] ?? 'Not Specified';
    }
    
    /**
     * Format time in human readable format.
     *
     * @param  int  $minutes
     * @return string
     */
    private function formatTime($minutes)
    {
        if (!$minutes) {
            return 'Not specified';
        }

        if ($minutes < 60) {
            return $minutes . ' minutes';
        } else {
            $hours = floor($minutes / 60);
            $remainingMinutes = $minutes % 60;
            
            if ($remainingMinutes == 0) {
                return $hours . ' hour' . ($hours > 1 ? 's' : '');
            } else {
                return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ' . $remainingMinutes . ' minutes';
            }
        }
    }
    
    /**
     * Format reminder time.
     *
     * @param  string  $reminderTime
     * @return string
     */
    private function formatReminderTime($reminderTime)
    {
        if (!$reminderTime) {
            return 'Not set';
        }
        
        // Format time like "09:00 AM" or "2:30 PM"
        return date('h:i A', strtotime($reminderTime));
    }
    
    /**
     * Calculate preference completeness percentage.
     *
     * @return float
     */
    private function getPreferenceCompleteness()
    {
        $totalFields = 8; // Total configurable fields
        $filledFields = 0;
        
        if (!empty($this->preferred_difficulty)) $filledFields++;
        if (!empty($this->preferred_time_limit)) $filledFields++;
        if (!empty($this->preferred_question_count)) $filledFields++;
        if (!empty($this->preferred_exam_type)) $filledFields++;
        if (!empty($this->notification_preferences)) $filledFields++;
        if (!empty($this->study_reminder_time)) $filledFields++;
        if (!empty($this->exam_category_id)) $filledFields++;
        if (!empty($this->topic_id)) $filledFields++;
        
        return round(($filledFields / $totalFields) * 100, 2);
    }
    
    /**
     * Count enabled features.
     *
     * @return int
     */
    private function getFeatureUsageCount()
    {
        $count = 0;
        
        if ($this->auto_submit_enabled) $count++;
        if ($this->show_hints_enabled) $count++;
        if ($this->allow_review_enabled) $count++;
        if ($this->randomize_questions_enabled) $count++;
        
        return $count;
    }
    
    /**
     * Get preference summary.
     *
     * @return array
     */
    private function getPreferenceSummary()
    {
        return [
            'difficulty' => $this->getDifficultyLabel(),
            'time_limit' => $this->preferred_time_limit ? $this->formatTime($this->preferred_time_limit) : 'Not specified',
            'question_count' => $this->preferred_question_count ?? 'Not specified',
            'exam_type' => $this->getExamTypeLabel(),
            'features_enabled' => $this->getFeatureUsageCount(),
            'completeness' => $this->getPreferenceCompleteness() . '%',
        ];
    }
    
    /**
     * Calculate preference weight for analytics.
     *
     * @return float
     */
    private function getPreferenceWeight()
    {
        $weight = 0;
        
        // Basic preferences have lower weight
        if (!empty($this->preferred_difficulty)) $weight += 0.1;
        if (!empty($this->preferred_time_limit)) $weight += 0.1;
        if (!empty($this->preferred_question_count)) $weight += 0.1;
        if (!empty($this->preferred_exam_type)) $weight += 0.1;
        
        // Advanced preferences have higher weight
        if (!empty($this->notification_preferences)) $weight += 0.2;
        if (!empty($this->study_reminder_time)) $weight += 0.15;
        
        // Feature usage adds to weight
        $weight += ($this->getFeatureUsageCount() / 4) * 0.25;
        
        return round($weight, 2);
    }
    
    /**
     * Check if user has advanced preferences.
     *
     * @return bool
     */
    private function isAdvancedUser()
    {
        $advancedFeatures = 0;
        
        if (!empty($this->notification_preferences)) $advancedFeatures++;
        if (!empty($this->study_reminder_time)) $advancedFeatures++;
        if ($this->getFeatureUsageCount() >= 2) $advancedFeatures++;
        
        return $advancedFeatures >= 2;
    }
}
