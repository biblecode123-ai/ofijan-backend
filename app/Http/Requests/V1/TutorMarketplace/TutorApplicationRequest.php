<?php

namespace App\Http\Requests\V1\TutorMarketplace;

use Illuminate\Foundation\Http\FormRequest;

class TutorApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'full_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'gender' => 'nullable|in:male,female,other',
            'date_of_birth' => 'nullable|date|before:today',
            'university' => 'nullable|string|max:255',
            'education_level' => 'nullable|in:high_school,diploma,bachelor,master,phd,other',
            'field_of_study' => 'nullable|string|max:255',
            'graduation_year' => 'nullable|integer|min:1950|max:' . (date('Y') + 5),
            'subjects' => 'nullable|array',
            'subjects.*' => 'required_with:subjects|string|max:255',
            'grade_levels' => 'nullable|array',
            'grade_levels.*' => 'required_with:grade_levels|string|max:50',
            'teaching_mode' => 'required|in:online,physical,both',
            'gps_latitude' => 'nullable|numeric|between:-90,90',
            'gps_longitude' => 'nullable|numeric|between:-180,180',
            'country' => 'nullable|string|max:100',
            'region' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'area' => 'nullable|string|max:255',
            'travel_radius_km' => 'nullable|integer|min:0|max:500',
            'availability' => 'nullable|array',
            'availability.*.day' => 'required_with:availability|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'availability.*.start_time' => 'required_with:availability|date_format:H:i',
            'availability.*.end_time' => 'required_with:availability|date_format:H:i|after:availability.*.start_time',
            'hourly_rate' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|size:3',
            'min_session_duration_minutes' => 'nullable|integer|min:30|max:480',
        ];
    }

    public function messages(): array
    {
        return [
            'teaching_mode.required' => 'Please select a teaching mode: online, physical, or both.',
            'gps_latitude.between' => 'Invalid GPS coordinates.',
            'gps_longitude.between' => 'Invalid GPS coordinates.',
            'availability.*.day.in' => 'Day must be a valid day of the week.',
            'availability.*.end_time.after' => 'End time must be after start time.',
            'hourly_rate.min' => 'Hourly rate must be a positive amount.',
        ];
    }
}
