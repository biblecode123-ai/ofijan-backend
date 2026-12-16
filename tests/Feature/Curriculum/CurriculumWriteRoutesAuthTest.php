<?php

namespace Tests\Feature\Curriculum;

use App\Models\Role;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * The /api/curriculum write routes used to be public. They now need a signed
 * in admin, encoder or teacher. Reads stay public. No database is needed:
 * every request here is stopped by middleware or validation first.
 */
class CurriculumWriteRoutesAuthTest extends TestCase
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

    public static function writeRoutes(): array
    {
        return [
            ['post', '/api/curriculum/courses'],
            ['put', '/api/curriculum/courses/1'],
            ['delete', '/api/curriculum/courses/1'],
            ['post', '/api/curriculum/chapters'],
            ['put', '/api/curriculum/chapters/1'],
            ['delete', '/api/curriculum/chapters/1'],
            ['post', '/api/curriculum/topics'],
            ['put', '/api/curriculum/topics/1'],
            ['delete', '/api/curriculum/topics/1'],
            ['post', '/api/curriculum/subtopics'],
            ['put', '/api/curriculum/subtopics/1'],
            ['delete', '/api/curriculum/subtopics/1'],
            ['post', '/api/subtopics'],
            ['put', '/api/subtopics/1'],
            ['delete', '/api/subtopics/1'],
        ];
    }

    /** @dataProvider writeRoutes */
    public function test_write_routes_reject_guests(string $method, string $uri): void
    {
        $this->json($method, $uri, [])->assertStatus(401);
    }

    /** @dataProvider writeRoutes */
    public function test_write_routes_reject_students(string $method, string $uri): void
    {
        $this->actingAsRole('student');

        $this->json($method, $uri, [])->assertStatus(403);
    }

    public function test_an_encoder_gets_past_the_role_check(): void
    {
        $this->actingAsRole('encoder');

        // Validation (name is required) runs before any database work.
        $this->json('post', '/api/curriculum/courses', [])->assertStatus(422);
    }

    public function test_curriculum_versions_are_admin_only(): void
    {
        $this->json('get', '/api/curriculum/versions/department/1')->assertStatus(401);

        $this->actingAsRole('encoder');
        $this->json('get', '/api/curriculum/versions/department/1')->assertStatus(403);
        $this->json('post', '/api/curriculum/versions/department/1')->assertStatus(403);
        $this->json('get', '/api/curriculum/versions/compare?from=1&to=current')->assertStatus(403);
    }
}
