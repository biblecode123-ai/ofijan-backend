<?php

namespace App\Http\Requests\V1\TutorMarketplace;

use Illuminate\Foundation\Http\FormRequest;

class AdminAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->hasAnyRole(['admin', 'super_admin']);
    }

    public function rules(): array
    {
        return [
            'tutor_request_id' => 'required|exists:tutor_requests,id',
            'tutor_profile_id' => 'required|exists:tutor_profiles,id',
            'agreed_hourly_rate' => 'required|numeric|min:0',
            'estimated_hours' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'tutor_request_id.required' => 'Please specify the tutor request.',
            'tutor_profile_id.required' => 'Please select a tutor to assign.',
            'agreed_hourly_rate.required' => 'Please enter the agreed hourly rate.',
            'agreed_hourly_rate.min' => 'Hourly rate must be a positive amount.',
        ];
    }
}
