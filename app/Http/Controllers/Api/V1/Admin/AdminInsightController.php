<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\StudentAnswer;
use App\Models\StandaloneQuizAnswer;
use App\Models\StudentWeeklyReport;
use App\Models\StudentExamResult;
use Illuminate\Http\Request;

class AdminInsightController extends BaseController
{
    public function attemptQuality(Request $request)
    {
        $examTotal = StudentAnswer::count();
        $examMissingBloom = StudentAnswer::whereNull('bloom_level')->count();
        $examMissingTime = StudentAnswer::whereNull('time_taken_seconds')->count();
        $examMissingClientReq = StudentAnswer::whereNull('client_request_id')->count();
        $examMissingCourse = StudentAnswer::whereHas('question', fn ($q) => $q->whereNull('course_id'))->count();

        $saTotal = StandaloneQuizAnswer::count();
        $saMissingTime = StandaloneQuizAnswer::whereNull('time_taken_seconds')->count();
        $saMissingClientReq = StandaloneQuizAnswer::whereNull('client_request_id')->count();

        return $this->successResponse([
            'exam_answers' => [
                'total' => $examTotal,
                'missing_bloom' => $examMissingBloom,
                'missing_time' => $examMissingTime,
                'missing_client_request_id' => $examMissingClientReq,
                'missing_course' => $examMissingCourse,
            ],
            'standalone_answers' => [
                'total' => $saTotal,
                'missing_time' => $saMissingTime,
                'missing_client_request_id' => $saMissingClientReq,
            ],
        ], 'Attempt data quality');
    }

    /**
     * CMS/admin monitoring for weekly reports and their delivery status.
     */
    public function weeklyReports(Request $request)
    {
        if (! config('insights.features.weekly_reports_cms_monitoring', false)
            && ! config('insights.features.weekly_reports', false)) {
            return $this->successResponse([
                'available' => false,
                'reason' => 'Disabled',
            ], 'Weekly reports monitoring');
        }

        $status = $request->query('delivery_status');
        $query = StudentWeeklyReport::query()->orderByDesc('period_start')->orderByDesc('id');
        if ($status) {
            $query->where('delivery_status', $status);
        }
        $reports = $query->paginate(50);

        $summary = [
            'total' => StudentWeeklyReport::count(),
            'sent' => StudentWeeklyReport::where('delivery_status', 'sent')->count(),
            'failed' => StudentWeeklyReport::where('delivery_status', 'failed')->count(),
            'skipped' => StudentWeeklyReport::where('delivery_status', 'skipped')->count(),
            'pending' => StudentWeeklyReport::whereNull('telegram_delivered_at')
                ->where(function ($q) {
                    $q->whereNull('delivery_status')->orWhere('delivery_status', 'pending');
                })->count(),
        ];

        return $this->successResponse([
            'summary' => $summary,
            'reports' => $reports,
        ], 'Weekly reports monitoring');
    }

    /**
     * Trigger delivery of pending weekly reports (admin).
     */
    public function deliverWeeklyReports(Request $request)
    {
        $service = app(\App\Services\StudentWeeklyReportDeliveryService::class);
        $count = $service->deliverPending((int) $request->input('limit', 200));
        return $this->successResponse(['delivered' => $count], 'Weekly reports delivered');
    }
    public function recommendationRules(Request $request)
    {
        $rules = \\App\\Models\\RecommendationRule::query()
            ->orderBy('priority')
            ->orderBy('id')
            ->paginate(50);

        return $this->successResponse($rules, 'Recommendation rules');
    }

    public function storeRecommendationRule(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'metric' => ['required', 'string', 'max:80'],
            'operator' => ['required', 'in:<,<=,=,>=,>'],
            'threshold' => ['required', 'numeric'],
            'minimum_questions' => ['required', 'integer', 'min:1', 'max:10000'],
            'message_templates' => ['required', 'array', 'min:1'],
            'message_templates.en' => ['nullable', 'string', 'max:1000'],
            'message_templates.am' => ['nullable', 'string', 'max:1000'],
            'message_templates.om' => ['nullable', 'string', 'max:1000'],
            'action_type' => ['required', 'in:short_note,practice_set'],
            'priority' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'active' => ['sometimes', 'boolean'],
        ]);

        $rule = \\App\\Models\\RecommendationRule::create($data);

        return $this->successResponse($rule, 'Recommendation rule created');
    }

    public function updateRecommendationRule(Request $request, int $id)
    {
        $rule = \\App\\Models\\RecommendationRule::query()->findOrFail($id);
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:120'],
            'metric' => ['sometimes', 'required', 'string', 'max:80'],
            'operator' => ['sometimes', 'required', 'in:<,<=,=,>=,>'],
            'threshold' => ['sometimes', 'required', 'numeric'],
            'minimum_questions' => ['sometimes', 'required', 'integer', 'min:1', 'max:10000'],
            'message_templates' => ['sometimes', 'required', 'array', 'min:1'],
            'message_templates.en' => ['nullable', 'string', 'max:1000'],
            'message_templates.am' => ['nullable', 'string', 'max:1000'],
            'message_templates.om' => ['nullable', 'string', 'max:1000'],
            'action_type' => ['sometimes', 'required', 'in:short_note,practice_set'],
            'priority' => ['sometimes', 'integer', 'min:1', 'max:100000'],
            'active' => ['sometimes', 'boolean'],
        ]);

        $rule->update($data);

        return $this->successResponse($rule->fresh(), 'Recommendation rule updated');
    }

    public function disableRecommendationRule(int $id)
    {
        $rule = \\App\\Models\\RecommendationRule::query()->findOrFail($id);
        $rule->update(['active' => false]);

        return $this->successResponse($rule->fresh(), 'Recommendation rule disabled');
    }

    public function previewRecommendationRule(int $id)
    {
        $rule = \\App\\Models\\RecommendationRule::query()->findOrFail($id);

        return $this->successResponse([
            'rule' => $rule,
            'message_previews' => $rule->message_templates ?? [],
            'note' => 'This is a template preview. Live student eligibility is evaluated by the weekly recommendation job.',
        ], 'Recommendation rule preview');
    }

    public function examResults(\Illuminate\Http\Request $request)
    {
        $service = app(\App\Services\StudentExamResultService::class);
        return $this->successResponse([
            'aggregates' => $service->aggregate(),
            'total_consented' => \App\Models\StudentExamResult::where('consent', true)->count(),
        ], 'Consented exam results aggregate');
    }
    public function dashboard(\Illuminate\Http\Request $request)
    {
        return $this->successResponse([
            'students' => \App\Models\User::whereHas('role', fn ($role) => $role->where('slug', 'student'))->count(),
            'exam_answers' => \App\Models\StudentAnswer::count(),
            'standalone_answers' => \App\Models\StandaloneQuizAnswer::count(),
            'weekly_reports' => \App\Models\StudentWeeklyReport::count(),
            'question_feedback' => \App\Models\QuestionFeedback::count(),
            'consented_exam_results' => \App\Models\StudentExamResult::count(),
            'feature_flags' => config('insights.features', []),
        ], 'Insights admin dashboard');
    }

    public function switches(\Illuminate\Http\Request $request)
    {
        return $this->successResponse([
            'features' => config('insights.features', []),
            'thresholds' => config('insights.thresholds', []),
            'timezone' => config('insights.timezone'),
        ], 'Insights switches');
    }
}
