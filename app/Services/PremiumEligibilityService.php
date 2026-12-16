<?php

namespace App\Services;

use App\Models\Question;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Department Premium eligibility rule.
 *
 * Premium may only be sold (and premium-gated content only used) in a
 * department whose pool of AVAILABLE questions has reached the configured
 * threshold (config: services.premium.min_questions, default 400).
 *
 * An "available" question is one students can actually use:
 *   - not deleted          → questions.deleted_at IS NULL (soft deletes)
 *   - assigned to the dept → reachable through the curriculum chain
 *                            (question → topic → chapter → course →
 *                            course_department pivot) OR through one of the
 *                            department's non-deleted exams
 *                            (exam_questions → exams; the Exam model's
 *                            soft-delete scope applies automatically).
 *   - published            → for curriculum-chain questions only:
 *                            questions.approved = true (an unreviewed draft
 *                            in the bank does not count).
 *
 * Questions attached to a non-deleted exam are ALREADY live content: the exam
 * question endpoints serve them to students regardless of `approved` (see
 * PublicExamController::getQuestions), so excluding them made the count
 * advertise "0 questions" for departments whose exams students practise
 * every day. The moderation flag only gates the question bank/curriculum
 * surfaces, so it is applied to that channel alone.
 *
 * Nothing here ever moves free questions behind the Premium wall — the rule
 * only gates subscriptions and premium entitlements. Department names and
 * question counts are NEVER hardcoded: the count is computed from the
 * database and the threshold comes from configuration.
 */
class PremiumEligibilityService
{
    /** Fallback threshold — used only when config is missing. */
    public const DEFAULT_MIN_QUESTIONS = 400;

    /** Backend error_code for every rejection caused by this rule. */
    public const ERROR_CODE = 'PREMIUM_NOT_AVAILABLE';

    /** Configured threshold (never hardcoded anywhere else). */
    public static function minQuestions(): int
    {
        $configured = max(0, (int) config('services.premium.min_questions', self::DEFAULT_MIN_QUESTIONS));

        // Question-count pricing paywalls any exam with >= N questions, so any
        // department that HAS such an exam (its pool is then >= N) must be
        // able to buy Premium — otherwise a student hits the paywall and is
        // refused at checkout.
        $freeMax = \App\Services\Exam\ExamAccessService::freeExamMaxQuestions();

        return $freeMax > 0 ? min($configured, $freeMax) : $configured;
    }

    /**
     * Student-facing eligibility message with the real department count.
     * The threshold and remaining count are calculated dynamically.
     */
    public static function unavailableMessage(?int $minQuestions = null, ?int $availableQuestions = null): string
    {
        $min = $minQuestions ?? self::minQuestions();

        if ($availableQuestions === null) {
            return "Premium is not available for this department yet. It will become available when the department reaches the minimum of {$min} available questions.";
        }

        $remaining = max(0, $min - $availableQuestions);
        $questionLabel = $availableQuestions === 1 ? 'question' : 'questions';
        $remainingLabel = $remaining === 1 ? 'more question' : 'more questions';

        return "Premium is not available for your department yet. Your department currently has {$availableQuestions} available {$questionLabel}; {$remaining} {$remainingLabel} needed to reach the {$min}-question minimum. You can continue using the free features and check again after more questions are added.";
    }

    /**
     * Distinct available questions for one department — always DB-computed.
     */
    public static function availableQuestionCount(int $departmentId): int
    {
        return Question::query()
            ->whereNull('questions.deleted_at')
            ->where(function ($query) use ($departmentId) {
                $query
                    ->where(function ($curriculum) use ($departmentId) {
                        // Curriculum-chain questions only count once reviewed.
                        $curriculum
                            ->where('questions.approved', true)
                            ->whereHas(
                                'topic.chapter.course.departments',
                                fn ($dept) => $dept->where('departments.id', $departmentId)
                            );
                    })
                    ->orWhereHas(
                        'exams',
                        fn ($exam) => $exam->where('exams.department_id', $departmentId)
                    );
            })
            ->count();
    }

    /**
     * Available question counts for MANY departments in one query — the
     * per-department loop above (N queries) stays the single-department
     * authority, while list surfaces (dept dropdowns, selectors) use this to
     * decorate every row without a count query per department.
     *
     * Returns [department_id => available_count] for departments that HAVE
     * available questions (absent key = 0).
     */
    public static function availableCountsByDepartment(): array
    {
        // Same two assignment channels as the per-department count (its OR),
        // expressed as a UNION of (department_id, question_id) pairs so the
        // grouped total is the real union — never a per-channel MAX, which
        // undercounts whenever a department has questions in both channels.
        $curriculum = DB::table('questions')
            ->join('topics', 'topics.id', '=', 'questions.topic_id')
            ->join('chapters', 'chapters.id', '=', 'topics.chapter_id')
            ->join('courses', 'courses.id', '=', 'chapters.course_id')
            ->join('course_department', 'course_department.course_id', '=', 'courses.id')
            ->where('questions.approved', true)
            ->whereNull('questions.deleted_at')
            ->whereNull('courses.deleted_at')
            ->select('questions.id as question_id', 'course_department.department_id as department_id');

        $examBased = DB::table('questions')
            ->join('exam_questions', 'exam_questions.question_id', '=', 'questions.id')
            ->join('exams', 'exams.id', '=', 'exam_questions.exam_id')
            ->whereNull('questions.deleted_at')
            ->whereNull('exams.deleted_at')
            ->whereNotNull('exams.department_id')
            ->select('questions.id as question_id', 'exams.department_id as department_id');

        $rows = DB::query()
            ->fromSub($curriculum->union($examBased), 'available_questions')
            ->selectRaw('department_id, count(distinct question_id) as available_questions')
            ->groupBy('department_id')
            ->get();

        $counts = [];
        foreach ($rows as $row) {
            $counts[(int) $row->department_id] = (int) $row->available_questions;
        }

        return $counts;
    }

    /** Whether the department has reached the configured threshold. */
    public static function isEligible(?int $departmentId): bool
    {
        if (! $departmentId) {
            return false;
        }

        return self::availableQuestionCount($departmentId) >= self::minQuestions();
    }

    /** Full eligibility payload for API responses. */
    public static function payload(?int $departmentId): array
    {
        $minQuestions = self::minQuestions();
        $available = $departmentId ? self::availableQuestionCount($departmentId) : 0;
        $eligible = (bool) $departmentId && $available >= $minQuestions;

        return [
            'department_id' => $departmentId,
            'available_questions' => $available,
            'min_questions' => $minQuestions,
            'eligible' => $eligible,
            'message' => $eligible ? null : self::unavailableMessage($minQuestions, $available),
        ];
    }

    /**
     * Rejection body when a purchase / access request must be refused, or
     * null when the user may proceed. Users without a department return null
     * — the DEPARTMENT_REQUIRED rule owns that case and shows its own
     * message.
     */
    public static function denial(?User $user): ?array
    {
        if (! $user || ! $user->department_id) {
            return null;
        }

        // Minimal legacy/test schemas may not have the question bank yet.
        // Production migrations always provide it; do not turn a missing table
        // into a failed payment request during schema bootstrap.
        if (! \Illuminate\Support\Facades\Schema::hasTable('questions')) {
            return null;
        }

        $payload = self::payload((int) $user->department_id);

        if ($payload['eligible']) {
            return null;
        }

        return [
            'success' => false,
            'message' => $payload['message'],
            'error_code' => self::ERROR_CODE,
            'available_questions' => $payload['available_questions'],
            'min_questions' => $payload['min_questions'],
        ];
    }

    /**
     * Whether premium entitlements (premium-audience content, premium exam
     * features) may be used by this user right now:
     *   - staff and Tutorial students are unaffected (Tutorial is a separate
     *     package with its own purchase flow),
     *   - users without a department keep their current behaviour (the
     *     department rule handles them separately),
     *   - otherwise the user's own department must be eligible.
     */
    public static function premiumEntitlementAvailable(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if (EntitlementService::isStaff($user) || $user->isTutorial()) {
            return true;
        }

        if (! $user->department_id) {
            return true;
        }

        return self::isEligible((int) $user->department_id);
    }
}
