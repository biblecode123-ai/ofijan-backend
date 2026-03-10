<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentScholarshipPreferenceResource extends JsonResource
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
            'scholarship_type_id' => $this->scholarship_type_id,
            'preferred_amount_min' => $this->preferred_amount_min,
            'preferred_amount_max' => $this->preferred_amount_max,
            'preferred_currency' => $this->preferred_currency,
            'preferred_deadline_range' => $this->preferred_deadline_range,
            'preferred_location' => $this->preferred_location,
            'preferred_study_field' => $this->preferred_study_field,
            'preferred_education_level' => $this->preferred_education_level,
            'notification_preferences' => $this->notification_preferences,
            'application_reminder_enabled' => $this->application_reminder_enabled,
            'deadline_alert_enabled' => $this->deadline_alert_enabled,
            'new_scholarship_alert_enabled' => $this->new_scholarship_alert_enabled,
            'auto_apply_enabled' => $this->auto_apply_enabled,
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
            
            'scholarship_type' => $this->whenLoaded('scholarshipType', function () {
                return [
                    'id' => $this->scholarshipType->id,
                    'type_name' => $this->scholarshipType->type_name,
                    'description' => $this->scholarshipType->description,
                    'icon' => $this->scholarshipType->icon,
                    'color' => $this->scholarshipType->color,
                ];
            }),
            
            // Computed properties
            'has_scholarship_type' => !empty($this->scholarship_type_id),
            'has_amount_range' => !empty($this->preferred_amount_min) || !empty($this->preferred_amount_max),
            'has_currency_preference' => !empty($this->preferred_currency),
            'has_deadline_preference' => !empty($this->preferred_deadline_range),
            'has_location_preference' => !empty($this->preferred_location),
            'has_study_field_preference' => !empty($this->preferred_study_field),
            'has_education_level_preference' => !empty($this->preferred_education_level),
            'has_notification_preferences' => !empty($this->notification_preferences),
            'is_application_reminder_enabled' => $this->application_reminder_enabled,
            'is_deadline_alert_enabled' => $this->deadline_alert_enabled,
            'is_new_scholarship_alert_enabled' => $this->new_scholarship_alert_enabled,
            'is_auto_apply_enabled' => $this->auto_apply_enabled,
            'amount_range_formatted' => $this->getAmountRangeFormatted(),
            'deadline_range_label' => $this->getDeadlineRangeLabel(),
            'education_level_label' => $this->getEducationLevelLabel(),
            'preference_completeness' => $this->getPreferenceCompleteness(),
            'feature_usage_count' => $this->getFeatureUsageCount(),
            'preference_summary' => $this->getPreferenceSummary(),
            'currency_symbol' => $this->getCurrencySymbol(),
            
            // Additional metadata for different contexts
            'summary' => $this->when($request->routeIs('student-scholarship-preferences.index'), function () {
                return [
                    'id' => $this->id,
                    'student_name' => $this->whenLoaded('student', function () {
                        return $this->student->name;
                    }),
                    'scholarship_type_name' => $this->whenLoaded('scholarshipType', function () {
                        return $this->scholarshipType->type_name;
                    }),
                    'amount_range_formatted' => $this->getAmountRangeFormatted(),
                    'deadline_range_label' => $this->getDeadlineRangeLabel(),
                    'education_level_label' => $this->getEducationLevelLabel(),
                    'feature_usage_count' => $this->getFeatureUsageCount(),
                    'preference_completeness' => $this->getPreferenceCompleteness(),
                    'created_at' => $this->created_at,
                ];
            }),
            
            'detailed' => $this->when($request->routeIs('student-scholarship-preferences.show'), function () {
                return [
                    'preference_details' => [
                        'amount' => [
                            'preferred_amount_min' => $this->preferred_amount_min,
                            'preferred_amount_max' => $this->preferred_amount_max,
                            'amount_range_formatted' => $this->getAmountRangeFormatted(),
                            'has_preference' => $this->has_amount_range,
                        ],
                        'currency' => [
                            'preferred_currency' => $this->preferred_currency,
                            'currency_symbol' => $this->getCurrencySymbol(),
                            'has_preference' => !empty($this->preferred_currency),
                        ],
                        'deadline' => [
                            'preferred_deadline_range' => $this->preferred_deadline_range,
                            'deadline_range_label' => $this->getDeadlineRangeLabel(),
                            'has_preference' => !empty($this->preferred_deadline_range),
                        ],
                        'education' => [
                            'preferred_education_level' => $this->preferred_education_level,
                            'education_level_label' => $this->getEducationLevelLabel(),
                            'has_preference' => !empty($this->preferred_education_level),
                        ],
                    ],
                    'location_preferences' => [
                        'preferred_location' => $this->preferred_location,
                        'preferred_study_field' => $this->preferred_study_field,
                        'has_location_preference' => !empty($this->preferred_location),
                        'has_study_field_preference' => !empty($this->preferred_study_field),
                    ],
                    'feature_settings' => [
                        'application_reminder_enabled' => $this->application_reminder_enabled,
                        'deadline_alert_enabled' => $this->deadline_alert_enabled,
                        'new_scholarship_alert_enabled' => $this->new_scholarship_alert_enabled,
                        'auto_apply_enabled' => $this->auto_apply_enabled,
                        'feature_usage_count' => $this->getFeatureUsageCount(),
                    ],
                    'notification_settings' => [
                        'notification_preferences' => $this->notification_preferences,
                        'has_notification_preferences' => !empty($this->notification_preferences),
                    ],
                    'context_info' => [
                        'student_details' => $this->whenLoaded('student'),
                        'scholarship_type_details' => $this->whenLoaded('scholarshipType'),
                    ],
                    'metadata_info' => [
                        'metadata' => $this->metadata,
                        'has_metadata' => !empty($this->metadata),
                        'metadata_count' => is_array($this->metadata) ? count($this->metadata) : 0,
                    ],
                ];
            }),
            
            'analytics' => $this->when($request->routeIs('student-scholarship-preferences.statistics') || $request->routeIs('student-scholarship-preferences.dashboard'), function () {
                return [
                    'id' => $this->id,
                    'student_name' => $this->whenLoaded('student', function () {
                        return $this->student->name;
                    }),
                    'scholarship_type_name' => $this->whenLoaded('scholarshipType', function () {
                        return $this->scholarshipType->type_name;
                    }),
                    'preferred_amount_min' => $this->preferred_amount_min,
                    'preferred_amount_max' => $this->preferred_amount_max,
                    'preferred_currency' => $this->preferred_currency,
                    'preferred_deadline_range' => $this->preferred_deadline_range,
                    'preferred_education_level' => $this->preferred_education_level,
                    'analytics_data' => [
                        'preference_completeness' => $this->getPreferenceCompleteness(),
                        'feature_usage_count' => $this->getFeatureUsageCount(),
                        'preference_weight' => $this->getPreferenceWeight(),
                        'is_advanced_user' => $this->isAdvancedUser(),
                        'amount_range_width' => $this->getAmountRangeWidth(),
                    ],
                    'feature_flags' => [
                        'application_reminder_enabled' => $this->application_reminder_enabled,
                        'deadline_alert_enabled' => $this->deadline_alert_enabled,
                        'new_scholarship_alert_enabled' => $this->new_scholarship_alert_enabled,
                        'auto_apply_enabled' => $this->auto_apply_enabled,
                    ],
                ];
            }),
            
            'student_view' => $this->when($request->routeIs('student-scholarship-preferences.student'), function () {
                return [
                    'id' => $this->id,
                    'preferred_amount_min' => $this->preferred_amount_min,
                    'preferred_amount_max' => $this->preferred_amount_max,
                    'amount_range_formatted' => $this->getAmountRangeFormatted(),
                    'preferred_currency' => $this->preferred_currency,
                    'currency_symbol' => $this->getCurrencySymbol(),
                    'preferred_deadline_range' => $this->preferred_deadline_range,
                    'deadline_range_label' => $this->getDeadlineRangeLabel(),
                    'preferred_location' => $this->preferred_location,
                    'preferred_study_field' => $this->preferred_study_field,
                    'preferred_education_level' => $this->preferred_education_level,
                    'education_level_label' => $this->getEducationLevelLabel(),
                    'scholarship_type_info' => $this->whenLoaded('scholarshipType', function () {
                        return [
                            'id' => $this->scholarshipType->id,
                            'type_name' => $this->scholarshipType->type_name,
                            'icon' => $this->scholarshipType->icon,
                            'color' => $this->scholarshipType->color,
                        ];
                    }),
                    'feature_settings' => [
                        'application_reminder_enabled' => $this->application_reminder_enabled,
                        'deadline_alert_enabled' => $this->deadline_alert_enabled,
                        'new_scholarship_alert_enabled' => $this->new_scholarship_alert_enabled,
                        'auto_apply_enabled' => $this->auto_apply_enabled,
                    ],
                    'preference_summary' => $this->getPreferenceSummary(),
                ];
            }),
        ];
    }
    
    /**
     * Get formatted amount range.
     *
     * @return string
     */
    private function getAmountRangeFormatted()
    {
        $min = $this->preferred_amount_min;
        $max = $this->preferred_amount_max;
        $currency = $this->getCurrencySymbol();
        
        if ($min && $max) {
            return $currency . number_format($min, 0) . ' - ' . $currency . number_format($max, 0);
        } elseif ($min) {
            return $currency . number_format($min, 0) . '+';
        } elseif ($max) {
            return 'Up to ' . $currency . number_format($max, 0);
        } else {
            return 'Any amount';
        }
    }
    
    /**
     * Get deadline range label.
     *
     * @return string
     */
    private function getDeadlineRangeLabel()
    {
        $labels = [
            'immediate' => 'Immediate',
            '1_month' => 'Within 1 Month',
            '3_months' => 'Within 3 Months',
            '6_months' => 'Within 6 Months',
            '1_year' => 'Within 1 Year',
            'flexible' => 'Flexible',
        ];
        
        return $labels[$this->preferred_deadline_range] ?? 'Not Specified';
    }
    
    /**
     * Get education level label.
     *
     * @return string
     */
    private function getEducationLevelLabel()
    {
        $labels = [
            'high_school' => 'High School',
            'undergraduate' => 'Undergraduate',
            'graduate' => 'Graduate',
            'postgraduate' => 'Postgraduate',
            'phd' => 'PhD',
        ];
        
        return $labels[$this->preferred_education_level] ?? 'Not Specified';
    }
    
    /**
     * Get currency symbol.
     *
     * @return string
     */
    private function getCurrencySymbol()
    {
        $symbols = [
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'JPY' => '¥',
            'CAD' => 'C$',
            'AUD' => 'A$',
            'CHF' => 'CHF',
            'CNY' => '¥',
            'INR' => '₹',
            'BRL' => 'R$',
        ];
        
        return $symbols[$this->preferred_currency] ?? $this->preferred_currency ?? '';
    }
    
    /**
     * Calculate preference completeness percentage.
     *
     * @return float
     */
    private function getPreferenceCompleteness()
    {
        $totalFields = 10; // Total configurable fields
        $filledFields = 0;
        
        if (!empty($this->scholarship_type_id)) $filledFields++;
        if (!empty($this->preferred_amount_min) || !empty($this->preferred_amount_max)) $filledFields++;
        if (!empty($this->preferred_currency)) $filledFields++;
        if (!empty($this->preferred_deadline_range)) $filledFields++;
        if (!empty($this->preferred_location)) $filledFields++;
        if (!empty($this->preferred_study_field)) $filledFields++;
        if (!empty($this->preferred_education_level)) $filledFields++;
        if (!empty($this->notification_preferences)) $filledFields++;
        if ($this->application_reminder_enabled) $filledFields++;
        if ($this->deadline_alert_enabled) $filledFields++;
        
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
        
        if ($this->application_reminder_enabled) $count++;
        if ($this->deadline_alert_enabled) $count++;
        if ($this->new_scholarship_alert_enabled) $count++;
        if ($this->auto_apply_enabled) $count++;
        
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
            'scholarship_type' => $this->whenLoaded('scholarshipType', function () {
                return $this->scholarshipType->type_name;
            }) ?? 'Any',
            'amount_range' => $this->getAmountRangeFormatted(),
            'deadline_range' => $this->getDeadlineRangeLabel(),
            'education_level' => $this->getEducationLevelLabel(),
            'location' => $this->preferred_location ?? 'Any',
            'study_field' => $this->preferred_study_field ?? 'Any',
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
        if (!empty($this->scholarship_type_id)) $weight += 0.1;
        if (!empty($this->preferred_currency)) $weight += 0.05;
        if (!empty($this->preferred_deadline_range)) $weight += 0.1;
        if (!empty($this->preferred_education_level)) $weight += 0.1;
        
        // Advanced preferences have higher weight
        if (!empty($this->preferred_amount_min) || !empty($this->preferred_amount_max)) $weight += 0.2;
        if (!empty($this->preferred_location)) $weight += 0.15;
        if (!empty($this->preferred_study_field)) $weight += 0.15;
        if (!empty($this->notification_preferences)) $weight += 0.1;
        
        // Feature usage adds to weight
        $weight += ($this->getFeatureUsageCount() / 4) * 0.05;
        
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
        
        if (!empty($this->preferred_amount_min) || !empty($this->preferred_amount_max)) $advancedFeatures++;
        if (!empty($this->preferred_location)) $advancedFeatures++;
        if (!empty($this->preferred_study_field)) $advancedFeatures++;
        if (!empty($this->notification_preferences)) $advancedFeatures++;
        if ($this->getFeatureUsageCount() >= 2) $advancedFeatures++;
        
        return $advancedFeatures >= 3;
    }
    
    /**
     * Get amount range width for analytics.
     *
     * @return float|null
     */
    private function getAmountRangeWidth()
    {
        if (!$this->preferred_amount_min || !$this->preferred_amount_max) {
            return null;
        }
        
        return $this->preferred_amount_max - $this->preferred_amount_min;
    }
}
