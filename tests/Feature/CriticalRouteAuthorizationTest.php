<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Regression tests for sensitive compatibility and v1 routes that previously
 * relied on a broad authenticated-role group or had no authorization at all.
 */
class CriticalRouteAuthorizationTest extends TestCase
{
    private function actingAsRole(string $slug): void
    {
        $user = new User();
        $user->id = 999701;

        $role = new Role();
        $role->slug = $slug;
        $role->name = ucfirst($slug);
        $user->setRelation('role', $role);

        Sanctum::actingAs($user);
    }

    public static function sensitiveRoutes(): array
    {
        return [
            ['get', '/api/content/questions'],
            ['get', '/api/passages'],
            ['get', '/api/passages/list-all'],
            ['get', '/api/passages/1'],
            ['post', '/api/content/questions'],
            ['put', '/api/content/questions/1'],
            ['delete', '/api/content/questions/1'],
            ['post', '/api/study-materials/upload'],
            ['post', '/api/study-telegram/trigger-reminders'],
            ['get', '/api/v1/market-intelligence/dashboard'],
            ['post', '/api/v1/market-intelligence/competitors'],
            ['post', '/api/v1/competitors'],
            ['post', '/api/v1/market-intelligence/settings'],
            ['post', '/api/v1/market-intelligence/crawlers/trigger'],
            ['post', '/api/v1/visualization/question/1/generate'],
            ['post', '/api/v1/visualization/batch-generate'],
            ['delete', '/api/v1/visualization/question/1'],
            ['post', '/api/v1/visualization/question/1/regenerate'],
            ['get', '/api/v1/user-activity-logs'],
            ['post', '/api/v1/user-activity-logs'],
            ['get', '/api/v1/activities/student/1'],
            ['get', '/api/v1/activities/type/login'],
        ];
    }

    /** @dataProvider sensitiveRoutes */
    public function test_guests_cannot_call_sensitive_routes(string $method, string $uri): void
    {
        $this->json($method, $uri)->assertUnauthorized();
    }

    /** @dataProvider sensitiveRoutes */
    public function test_students_cannot_call_staff_or_admin_routes(string $method, string $uri): void
    {
        $this->actingAsRole('student');

        $this->json($method, $uri)->assertForbidden();
    }

    public static function adminOnlyRoutes(): array
    {
        return [
            ['post', '/api/study-telegram/trigger-reminders'],
            ['post', '/api/v1/market-intelligence/settings'],
            ['post', '/api/v1/market-intelligence/crawlers/trigger'],
            ['delete', '/api/v1/market-intelligence/competitors/1'],
            ['delete', '/api/v1/competitors/1'],
        ];
    }

    /** @dataProvider adminOnlyRoutes */
    public function test_teachers_cannot_call_admin_only_operations(string $method, string $uri): void
    {
        $this->actingAsRole('teacher');

        $this->json($method, $uri)->assertForbidden();
    }
}
