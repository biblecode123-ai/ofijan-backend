<?php

namespace App\Http\Requests\V1\TutorMarketplace;

use Illuminate\Foundation\Http\FormRequest;

class TutorRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Public - no auth required
    }

    public function rules(): array
    {
        return [
            'requester_full_name' => 'required|string|max:255',
            'requester_phone' => 'required|string|max:20',
            'requester_email' => 'nullable|email|max:255',
            'subject' => 'required|string|max:255',
            'grade_level' => 'required|string|max:50',
            'learning_goal' => 'required|in:entrance_exam,exit_exam,coe,school_exam,university_course,other',
            'learning_goal_other' => 'nullable|string|max:500',
            'teaching_mode' => 'required|in:online,physical,both',
            'gps_latitude' => 'nullable|numeric|between:-90,90',
            'gps_longitude' => 'nullable|numeric|between:-180,180',
            'country' => 'nullable|string|max:100',
            'region' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'area' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'preferred_days' => 'nullable|array',
            'preferred_days.*' => 'required_with:preferred_days|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'preferred_start_time' => 'nullable|date_format:H:i',
            'preferred_end_time' => 'nullable|date_format:H:i',
            'hours_per_week' => 'nullable|integer|min:1|max:168',
            'min_budget_hour' => 'nullable|numeric|min:0',
            'max_budget_hour' => 'nullable|numeric|min:0|gte:min_budget_hour',
            'additional_notes' => 'nullable|string|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'requester_full_name.required' => 'Please enter your full name.',
            'requester_phone.required' => 'Please enter your phone number so tutors can contact you.',
            'subject.required' => 'Please enter the subject you need help with.',
            'grade_level.required' => 'Please select the grade level.',
            'learning_goal.required' => 'Please select your learning goal.',
            'teaching_mode.required' => 'Please select a teaching mode: online, physical, or both.',
            'max_budget_hour.gte' => 'Maximum budget must be greater than or equal to minimum budget.',
            'preferred_days.*.in' => 'Each day must be a valid day of the week.',
        ];
    }
}
