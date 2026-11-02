<?php

namespace App\Http\Controllers\Api\V1\Subscription;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Exam;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Services\Exam\ExamAccessService;
use App\Services\PremiumEligibilityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * GET /api/v1/premium/opportunity
 *
 * Personalized Premium value summary for the authenticated student's
 * dashboard: how many complete Premium examinations — and how many extra
 * questions beyond the free preview — a subscription would unlock.
 *
 * Everything is computed from the student's OWN department record (never a
 * client-supplied id), and only published/active Premium examinations with
 * real questions are counted. No question content (text, options, answers,
 * explanations) is read or returned here.
 */
class PremiumOpportunityController extends BaseController
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();

        $departmentId = $user->department_id !== null ? (int) $user->department_id : null;

        $isPremium = $user->isPremium();
        $isTutorial = $user->isTutorial();

        $lastPayment = SubscriptionPayment::query()
            ->where('user_id', $user->id)
            ->latest('id')
            ->first();

        $paymentStatus = $lastPayment?->status;
        $pending = in_array($paymentStatus, ['pending', 're_upload_requested'], true);
        $rejected = $paymentStatus === 'rejected' && ! $pending;

        $expired = ! $isPremium && $this->entitlementExpired($user);

        // Department Premium availability (dynamic threshold rule). Premium may
        // only be sold where it exists; below the threshold nothing is upsold.
        $premiumAvailable = $departmentId !== null
            ? PremiumEligibilityService::isEligible($departmentId)
            : false;

        $previewPerExam = ExamAccessService::premiumPreviewLimit();

        $examsCount = 0;
        $totalQuestions = 0;
        $previewQuestions = 0;

        if ($departmentId !== null) {
            $exams = $this->premiumExamsQuery($departmentId)
                ->withCount(['questions as total_questions_count'])
                ->get(['id', 'exam_title', 'department_id'])
                ->filter(fn (Exam $exam) => (int) $exam->total_questions_count > 0);

            $examsCount = $exams->count();

            foreach ($exams as $exam) {
                $count = (int) $exam->total_questions_count;
                $totalQuestions += $count;
                $previewQuestions += min($previewPerExam, $count);
            }
        }

        $additionalQuestions = max(0, $totalQuestions - $previewQuestions);

        $price = $isPremium ? null : $this->premiumPlan();

        $plans = Plan::where('is_active', true)
            ->where('price', '>', 0)
            ->orderBy('price', 'asc')
            ->get()
            ->map(function ($plan) use ($departmentId) {
                return [
                    'id' => $plan->id,
                    'name' => $plan->name,
                    'price' => (string) $plan->price,
                    'amount' => (float) $plan->price,
                    'currency' => 'ETB',
                    'duration_days' => (int) $plan->duration_days,
                    'description' => $plan->description,
                    'is_active' => (bool) $plan->is_active,
                    'has_unlimited_access' => (bool) $plan->has_unlimited_access,
                    'department_id' => $departmentId,
                ];
            });

        $department = $departmentId !== null
            ? \App\Models\Department::query()->select('id', 'name')->find($departmentId)
            : null;

        return $this->successResponse([
            'department' => $department ? [
                'id' => $department->id,
                'name' => $department->name,
            ] : null,
            'has_department' => $departmentId !== null,

            'premium_active' => $isPremium,
            'is_tutorial' => $isTutorial,
            'premium_available' => $premiumAvailable,
            'eligibility_message' => $premiumAvailable
                ? null
                : PremiumEligibilityService::unavailableMessage(),

            'exams_count' => $examsCount,
            'total_questions' => $totalQuestions,
            'preview_per_exam' => $previewPerExam,
            'preview_questions' => $previewQuestions,
            'additional_questions' => $additionalQuestions,

            'price' => $price,
            'plans' => $plans,
            'payment' => [
                'status' => $paymentStatus,
                'pending' => $pending,
                'rejected' => $rejected,
                'expired' => $expired,
                'last_payment_at' => $lastPayment?->created_at?->toIso8601String(),
            ],
        ], 'Premium opportunity retrieved successfully');
    }

    /**
     * Published, active Premium exams of one department that hold real
     * content. Draft/cancelled/archived lifecycle rows, inactive exams and
     * empty exams are excluded.
     */
    private function premiumExamsQuery(int $departmentId)
    {
        return Exam::query()
            ->where('department_id', $departmentId)
            ->where('is_active', true)
            ->where(function ($query) {
                $query->where('is_premium', true)
                    ->orWhere('audience', 'premium');
            })
            ->where(function ($query) {
                $query->whereNull('lifecycle_status')
                    ->orWhereIn('lifecycle_status', [
                        Exam::LIFECYCLE_READY,
                        Exam::LIFECYCLE_STARTED,
                    ]);
            })
            ->whereHas('questions');
    }

    /**
     * The configured Premium price: the cheapest active paid plan whose name
     * marks it as Premium, falling back to the cheapest active paid plan so a
     * renamed plan still yields the real configured price.
     */
    private function premiumPlan(): ?array
    {
        $plans = Plan::query()
            ->where('is_active', true)
            ->where('price', '>', 0)
            ->orderBy('price')
            ->get();

        if ($plans->isEmpty()) {
            return null;
        }

        $plan = $plans->first(fn (Plan $p) => str_contains(strtolower((string) $p->name), 'premium'))
            ?? $plans->first();

        return [
            'plan_id' => $plan->id,
            'name' => $plan->name,
            'amount' => (float) $plan->price,
            'currency' => 'ETB',
            'duration_days' => $plan->duration_days,
        ];
    }

    /**
     * Whether an entitlement the student previously held has lapsed, so the UI
     * can say "renew" instead of "upgrade".
     */
    private function entitlementExpired($user): bool
    {
        if ($user->premium_expires_at && $user->premium_expires_at->isPast()) {
            return true;
        }

        return Subscription::query()
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->where('end_date', '<=', now())
            ->exists();
    }
}
