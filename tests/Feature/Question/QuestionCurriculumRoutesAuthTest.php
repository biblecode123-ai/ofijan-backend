<?php

namespace Tests\Feature\Question;

use App\Models\Role;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * The question curriculum-place and revision routes are for staff only.
 * Students must never see revision snapshots or AI review data.
 */
class QuestionCurriculumRoutesAuthTest extends TestCase
{
    public static function routes(): array
    {
        return [
            ['get', '/api/v1/questions/1/curriculum-mappings'],
            ['post', '/api/v1/questions/1/curriculum-mappings'],
            ['patch', '/api/v1/questions/1/curriculum-mappings/2'],
            ['get', '/api/v1/questions/1/revisions'],
            ['get', '/api/v1/questions/1/revisions/compare'],
            ['get', '/api/v1/questions/1/revisions/2'],
        ];
    }

    /** @dataProvider routes */
    public function test_guests_are_refused(string $method, string $uri): void
    {
        $this->json($method, $uri)->assertStatus(401);
    }

    /** @dataProvider routes */
    public function test_students_are_refused(string $method, string $uri): void
    {
        $user = new User();
        $user->id = 999002;
        $role = new Role();
        $role->slug = 'student';
        $role->name = 'Student';
        $user->setRelation('role', $role);
        Sanctum::actingAs($user);

        $this->json($method, $uri)->assertStatus(403);
    }
}
