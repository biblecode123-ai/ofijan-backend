<?php

namespace App\Http\Requests\V1\TutorMarketplace;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTutorApplicationStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->hasAnyRole(['admin', 'super_admin']);
    }

    public function rules(): array
    {
        return [
            'admin_notes' => 'nullable|string|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'admin_notes.max' => 'Admin notes must not exceed 2000 characters.',
        ];
    }
}
