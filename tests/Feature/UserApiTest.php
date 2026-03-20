<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Create an admin user
        $this->admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'role' => 'admin',
        ]);

        // Create additional users
        User::factory()->count(4)->create();
    }

    public function test_can_list_users_with_pagination()
    {
        $response = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/users?per_page=2');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'email', 'role'],
                ],
                'current_page',
                'last_page',
                'per_page',
                'total',
            ]);
    }

    public function test_can_get_single_user()
    {
        $response = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/users/'.$this->admin->id);

        $response->assertStatus(200)
            ->assertJson([
                'id' => $this->admin->id,
                'name' => $this->admin->name,
                'email' => $this->admin->email,
            ]);
    }

    public function test_can_filter_users_with_relationships()
    {
        $response = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/users?with=questions,exams');

        $response->assertStatus(200);
    }

    public function test_unauthenticated_user_cannot_access_users()
    {
        $response = $this->getJson('/api/users');

        $response->assertStatus(401);
    }

    public function test_non_admin_cannot_access_users()
    {
        $student = User::factory()->create(['role' => 'student']);

        $response = $this->actingAs($student, 'sanctum')
            ->getJson('/api/users');

        $response->assertStatus(403);
    }
}
