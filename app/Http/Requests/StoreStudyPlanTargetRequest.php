<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudyPlanTargetRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'targets' => ['required', 'array', 'min:1'],
            'targets.*.target_type' => ['required', 'string', 'in:course,chapter,topic,sub_topic'],
            'targets.*.course_id' => ['required_if:targets.*.target_type,course', 'nullable', 'integer', 'exists:courses,id'],
            'targets.*.chapter_id' => ['required_if:targets.*.target_type,chapter', 'nullable', 'integer', 'exists:chapters,id'],
            'targets.*.topic_id' => ['required_if:targets.*.target_type,topic', 'nullable', 'integer', 'exists:topics,id'],
            'targets.*.sub_topic_id' => ['required_if:targets.*.target_type,sub_topic', 'nullable', 'integer', 'exists:sub_topics,id'],
        ];
    }
}
