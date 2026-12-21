<?php

namespace App\Services;

use App\Models\User;

/**
 * Centralized content-access / entitlement service.
 *
 * Audience model:
 *   public   → everyone (Free + Premium + Tutorial)
 *   premium  → Premium + Tutorial (Tutorial is a SUPERSET of Premium)
 *   tutorial → Tutorial only
 *   specific → explicitly assigned student(s) via audience_assignments
 *
 * All content access decisions funnel through here so the rules live in one
 * place and can be reused for any future content type (quizzes, videos, …).
 */
class EntitlementService
{
    /** Staff roles that manage content and bypass audience restrictions. */
    public const STAFF_ROLES = ['admin', 'encoder', 'teacher'];

    /**
     * Check whether a user may access content with the given audience.
     *
     * @param  User|null  $user  the acting user (null = unauthenticated guest)
     * @param  string  $audience  the content's audience value
     * @param  mixed|null  $model  the content model (required for 'specific')
     */
    public static function canAccess(?User $user, string $audience, $model = null): bool
    {
        // Public is accessible by everyone, including guests — UNLESS the
        // content is flagged premium. Premium exams/notes keep audience=public
        // so they stay discoverable in every list, but opening one (exam
        // questions, note stream) still requires an active plan. Staff bypass.
        if ($audience === 'public') {
            $flaggedPremium = $model !== null && (bool) ($model->is_premium ?? false);

            if (! $flaggedPremium) {
                return true;
            }

            if ($user && static::isStaff($user)) {
                return true;
            }

            // Premium EXAMS are previewable, not sealed: a signed-in student
            // keeps access (the question list is capped by ExamAccessService)
            // and guests get the free 10-question budget. Locked questions are
            // simply never returned, so no solution data leaks.
            if ($model instanceof \App\Models\Exam) {
                return static::canOpenPremiumExam($user, $model);
            }

            if (! $user) {
                return false;
            }

            // Tutorial remains a separate global entitlement for non-exam content.
            if ($user->isTutorial()) {
                return true;
            }

            if (! static::contentBelongsToUserDepartment($user, $model)) {
                return false;
            }

            // Department Premium eligibility: premium entitlements are also
            // refused while the student's department has not reached the
            // available-question threshold (Premium cannot be sold there).
            // Tutorial students and staff are unaffected.
            if ($user->isTutorial()) {
                return true;
            }

            if (! static::premiumAvailable($user)) {
                return false;
            }

            $departmentId = static::contentDepartmentId($user, $model);
            return $departmentId !== null && DepartmentPremiumService::hasAccess($user, $departmentId);
        }

        // Staff (admin/encoder/teacher) manage content — always allowed.
        if ($user && static::isStaff($user)) {
            return true;
        }

        // Premium-tagged EXAMS are previewable by guests too (capped by the
        // guest budget in ExamAccessService) — same rule as the public+flag case.
        if (! $user && $audience === 'premium' && $model instanceof \App\Models\Exam) {
            return static::canOpenPremiumExam(null, $model);
        }

        if (! $user) {
            return false;
        }

        switch ($audience) {
            case 'premium':
                // Premium exams: opening the exam (detail, attempt, question
                // preview) is allowed — the question CAP for non-Premium
                // students lives in ExamAccessService, and a department below
                // the Premium threshold has no Premium wall at all. Other
                // premium content (notes, materials) keeps the strict rule.
                if ($model instanceof \App\Models\Exam) {
                    return static::canOpenPremiumExam($user, $model);
                }

                // Tutorial remains a separate global entitlement for non-exam content.
                if ($user->isTutorial()) {
                    return true;
                }

                // A department subscription cannot unlock content owned by another department.
                if (! static::contentBelongsToUserDepartment($user, $model)) {
                    return false;
                }

                if (! static::premiumAvailable($user)) {
                    return false;
                }

                $departmentId = static::contentDepartmentId($user, $model);
            return $departmentId !== null && DepartmentPremiumService::hasAccess($user, $departmentId);

            case 'tutorial':
                return $user->isTutorial();

            case 'specific':
                return $model && method_exists($model, 'isAssignedToUser') && $model->isAssignedToUser($user);

            default:
                return false;
        }
    }

    /**
     * The audience values a user may SEE in list endpoints.
     * 'specific' content is handled separately (assigned students only) via
     * applyAudienceFilter.
     */
    public static function visibleAudiences(?User $user): array
    {
        $audiences = ['public'];

        if ($user) {
            if ($user->isTutorial()) {
                $audiences[] = 'premium';
                $audiences[] = 'tutorial';
            } elseif (DepartmentPremiumService::hasAccess($user, $user->department_id)) {
                $audiences[] = 'premium';
            }
        }

        return $audiences;
    }

    /**
     * GAT/NGAT is a national exam category, not department-owned content.
     * Older exam records may still carry a department_id, so resolve this
     * from the category identity rather than trusting that legacy column.
     */
    public static function isNationalGatExam($model): bool
    {
        if (! ($model instanceof \App\Models\Exam)) {
            return false;
        }

        $category = $model->relationLoaded('category')
            ? $model->getRelation('category')
            : $model->category()->first(['id', 'name', 'slug']);

        if (! $category) {
            return false;
        }

        $slug = strtolower(trim((string) ($category->slug ?? '')));
        $name = strtolower(trim((string) ($category->name ?? '')));

        return in_array($slug, ['gat', 'ngat', 'ngat-gat', 'gat-ngat', 'ngatgat', 'ngat/gat'], true)
            || in_array($name, ['gat', 'ngat', 'ngat/gat'], true)
            || str_contains($slug, 'graduate-admission-test')
            || str_contains($name, 'graduate admission test');
    }

    /**
     * Apply audience filtering to a content query (list endpoints).
     * Excludes content the user cannot see; includes audience=specific rows
     * the user is explicitly assigned to.
     */
    /**
     * @param  int|null  $guestDepartmentId  department a GUEST is browsing
     *         (mobile "look around before signing up"); ignored for signed-in
     *         users, whose own department always applies.
     */
    public static function applyAudienceFilter($query, ?User $user, ?int $guestDepartmentId = null)
    {
        // Staff see everything.
        if ($user && static::isStaff($user)) {
            return $query;
        }

        // When the content model has a department column, keep other
        // departments out of the student's discovery list as well as its detail API.
        $model = $query->getModel();
        $departmentColumn = $model->qualifyColumn('department_id');
        $scopeDepartmentId = $user ? $user->department_id : $guestDepartmentId;

        if (\Illuminate\Support\Facades\Schema::hasColumn($model->getTable(), 'department_id')) {
            $query->where(function ($departmentQuery) use ($scopeDepartmentId, $departmentColumn, $model) {
                $departmentQuery->whereNull($departmentColumn);
                if ($scopeDepartmentId) {
                    $departmentQuery->orWhere($departmentColumn, $scopeDepartmentId);
                }

                // National GAT/NGAT exams remain discoverable across departments,
                // including legacy rows that were accidentally assigned one.
                if ($model instanceof \App\Models\Exam) {
                    $departmentQuery->orWhereHas('category', function ($categoryQuery) {
                        $categoryQuery
                            ->whereIn('slug', ['gat', 'ngat', 'ngat-gat', 'gat-ngat', 'ngatgat', 'ngat/gat'])
                            ->orWhereRaw('LOWER(name) IN (?, ?, ?)', ['gat', 'ngat', 'ngat/gat'])
                            ->orWhereRaw('LOWER(name) LIKE ?', ['%graduate admission test%'])
                            ->orWhereRaw('LOWER(slug) LIKE ?', ['%graduate-admission-test%']);
                    });
                }
            });
        }

        if ($model instanceof \App\Models\StudyMaterial) {
            $courseColumn = $model->qualifyColumn('course_id');
            $query->where(function ($scope) use ($user, $departmentColumn, $courseColumn) {
                $scope->where(function ($global) use ($departmentColumn, $courseColumn) {
                    $global->whereNull($departmentColumn)->whereNull($courseColumn);
                });

                if ($user?->department_id) {
                    $scope->orWhere($departmentColumn, $user->department_id)
                        ->orWhereHas('course.departments', fn ($department) => $department->where('departments.id', $user->department_id));
                }
            });
        }

        $visible = static::visibleAudiences($user);
        // Question-count pricing: exam access is decided by size (first N free),
        // not by the premium tag, so premium-tagged exams must stay listed —
        // otherwise free students and guests could never preview or buy them.
        if ($model instanceof \App\Models\Exam
            && \App\Services\Exam\ExamAccessService::questionCountPricing()
            && ! in_array('premium', $visible, true)) {
            $visible[] = 'premium';
        }

        return $query->where(function ($q) use ($visible, $user) {
            $q->whereIn('audience', $visible);

            if ($user) {
                $q->orWhere(function ($specific) use ($user) {
                    $specific->where('audience', 'specific')
                        ->whereHas('audienceAssignments', fn ($a) => $a->where('user_id', $user->id));
                });
            }
        });
    }

    /**
     * Whether the user is CMS staff (admin/encoder/teacher).
     */
    public static function isStaff(?User $user): bool
    {
        return $user && $user->hasAnyRole(static::STAFF_ROLES);
    }

    /**
     * Whether the requester may OPEN a Premium exam (its questions are then
     * capped by ExamAccessService::decideFor):
     *   - guests: yes — they stop at the free 10-question budget;
     *   - students without a department: no — DEPARTMENT_REQUIRED owns that
     *     case, the premium question keeps its old entitlement answer;
     *   - Premium/Tutorial subscribers: always yes;
     *   - every other student: yes — non-subscribers see the first N
     *     questions (and nothing at all when their department has not
     *     reached the Premium threshold, because Premium does not exist
     *     there yet).
     */
    protected static function canOpenPremiumExam(?User $user, $model = null): bool
    {
        if ($user === null) {
            return true;
        }

        if (static::isStaff($user)) {
            return true;
        }

        // Department ownership applies to department-specific exams. GAT/NGAT
        // is national and must remain accessible regardless of legacy department_id.
        if ($model instanceof \App\Models\Exam
            && ! static::isNationalGatExam($model)
            && $model->department_id
            && (! $user->department_id || (int) $model->department_id !== (int) $user->department_id)) {
            return false;
        }

        // Tutorial remains its separate legacy entitlement.
        if ($user->isTutorial()) {
            return true;
        }

        if (! $user->department_id
            && $model instanceof \App\Models\Exam
            && ! static::isNationalGatExam($model)
            && $model->department_id) {
            return false;
        }

        // Non-subscribers with a department may open the exam for the preview
        // cap enforced by ExamAccessService. A matching subscription is not
        // required at this discovery stage.
        return true;
    }

    /**
     * Whether a non-exam content item belongs to the student's department.
     * Items with no department/course assignment are treated as global.
     */
    protected static function contentBelongsToUserDepartment(User $user, $model): bool
    {
        $contentDepartmentId = $model->department_id ?? null;

        if ($contentDepartmentId !== null) {
            return $user->department_id
                && (int) $contentDepartmentId === (int) $user->department_id;
        }

        if ($model instanceof \App\Models\StudyMaterial && $model->course_id) {
            $courseDepartmentIds = $model->course?->departments?->pluck('id')->map(fn ($id) => (int) $id);
            if ($courseDepartmentIds && $courseDepartmentIds->isNotEmpty()) {
                return $user->department_id
                    && $courseDepartmentIds->contains((int) $user->department_id);
            }
        }

        return true;
    }

    /**
     * Resolve and validate the department that owns a premium content item.
     * Content assigned to another department is never unlocked by a student's
     * subscription, even if the student previously subscribed there.
     */
    protected static function contentDepartmentId(User $user, $model): ?int
    {
        $contentDepartmentId = $model->department_id ?? null;

        if ($contentDepartmentId === null && $model instanceof \App\Models\StudyMaterial && $model->course_id) {
            $courseDepartmentIds = $model->course?->departments?->pluck('id')->map(fn ($id) => (int) $id);
            if ($courseDepartmentIds && $courseDepartmentIds->isNotEmpty()) {
                return $user->department_id && $courseDepartmentIds->contains((int) $user->department_id)
                    ? (int) $user->department_id
                    : null;
            }
        }

        if ($contentDepartmentId !== null) {
            if (! $user->department_id || (int) $contentDepartmentId !== (int) $user->department_id) {
                return null;
            }

            return (int) $contentDepartmentId;
        }

        return $user->department_id ? (int) $user->department_id : null;
    }

    /**
     * Department Premium availability (see PremiumEligibilityService):
     * premium entitlements may only be used when the student's department
     * has reached the available-question threshold. Users without a
     * department keep the pre-existing behaviour — the DEPARTMENT_REQUIRED
     * rule covers them separately.
     */
    protected static function premiumAvailable(User $user): bool
    {
        return \App\Services\PremiumEligibilityService::premiumEntitlementAvailable($user);
    }
}
