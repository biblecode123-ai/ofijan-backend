<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUniversityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $universityId = $this->route('id');

        return [
            'name_en' => 'sometimes|string|max:255|unique:universities,name_en,' . $universityId,
            'name_am' => 'nullable|string|max:255|unique:universities,name_am,' . $universityId,
            'institution_type' => 'nullable|in:Public,Private',
            'generation' => 'nullable|integer|min:1',
            'distance_from_aa_km' => 'nullable|numeric|min:0',
            'weather_description' => 'nullable|string|max:5000',
            'cafe_quality_info' => 'nullable|string|max:5000',
            'restroom_condition' => 'nullable|string|max:5000',
            'utilities_status' => 'nullable|string|max:5000',
            'cost_of_living_index' => 'nullable|in:Low,Medium,High',
            'official_website' => 'nullable|url|max:255',
            'general_notes' => 'nullable|string|max:5000',
        ];
    }
}
