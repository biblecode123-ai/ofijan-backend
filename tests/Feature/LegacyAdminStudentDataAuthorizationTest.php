<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Regression coverage for legacy endpoints that return cross-student records
 * or administrative dashboards. These routes live inside a broad
 * admin/student/teacher group, so each sensitive route must apply its own
 * staff authorization.
 */
class LegacyAdminStudentDataAuthorizationTest extends TestCase
{
    private function actingAsRole(string $slug): void
    {
        $user = new User();
        $user->id = 999001;
        $role = new Role();
        $role->slug = $slug;
        $role->name = ucfirst($slug);
        $user->setRelation('role', $role);

        Sanctum::actingAs($user);
    }

    public static function adminOnlyRoutes(): array
    {
        return [
            ['/api/reports/performance'],
            ['/api/performance/student/123'],
            ['/api/exam-attempts/123/events'],
            ['/api/study-mastery/student/123'],
            ['/api/study-profile/student/123'],
            ['/api/study-analytics/student/123'],
            ['/api/admin/study/plans'],
            ['/api/admin/subscription-payments'],
            ['/api/admin/subscription-payments/123'],
            ['/api/admin/study/students/123/insights'],
            ['/api/activities/recent'],
            ['/api/user-activity-logs/recent'],
            ['/api/user-activity-logs'],
            ['/api/activities'],
            ['/api/activities/student/123'],
            ['/api/activities/type/login'],
        ];
    }

    public static function staffOnlyRoutes(): array
    {
        return [
            ['/api/admin/exams/123'],
        ];
    }

    /**
     * @dataProvider staffOnlyRoutes
     */
    public function test_staff_only_legacy_routes_reject_guests(string $uri): void
    {
        $this->getJson($uri)->assertUnauthorized();
    }

    /**
     * @dataProvider staffOnlyRoutes
     */
    public function test_staff_only_legacy_routes_reject_students(string $uri): void
    {
        $this->actingAsRole('student');

        $this->getJson($uri)->assertForbidden();
    }

    /**
     * @dataProvider staffOnlyRoutes
     */
    public function test_staff_only_legacy_routes_reject_teachers(string $uri): void
    {
        $this->actingAsRole('teacher');

        $this->getJson($uri)->assertForbidden();
    }

    /**
     * @dataProvider adminOnlyRoutes
     */
    public function test_sensitive_legacy_routes_reject_guests(string $uri): void
    {
        $this->getJson($uri)->assertUnauthorized();
    }

    /**
     * @dataProvider adminOnlyRoutes
     */
    public function test_sensitive_legacy_routes_reject_students(string $uri): void
    {
        $this->actingAsRole('student');

        $this->getJson($uri)->assertForbidden();
    }

    /**
     * @dataProvider adminOnlyRoutes
     */
    public function test_sensitive_legacy_routes_reject_teachers_until_department_scoping_exists(string $uri): void
    {
        $this->actingAsRole('teacher');

        $this->getJson($uri)->assertForbidden();
    }
}
