<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentActivityLogOwnershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_activity_log_ownership_comes_from_authenticated_user_not_client_student_id(): void
    {
        $studentRole = Role::firstOrCreate(
            ['slug' => 'student'],
            ['name' => 'Student', 'description' => 'Student'],
        );

        $owner = User::factory()->create(['role_id' => $studentRole->id]);
        $otherStudent = User::factory()->create(['role_id' => $studentRole->id]);

        $response = $this->actingAs($owner, 'sanctum')
            ->postJson('/api/activities/log', [
                // Legacy clients may still send this field. It must never
                // determine the account to which the event is attributed.
                'student_id' => $otherStudent->id,
                'activity_type' => 'login',
                'description' => 'Security ownership test',
            ]);

        $response->assertSuccessful();

        $this->assertDatabaseHas('user_activity_logs', [
            'user_id' => $owner->id,
            'activity_type' => 'login',
            'description' => 'Security ownership test',
        ]);

        $this->assertDatabaseMissing('user_activity_logs', [
            'user_id' => $otherStudent->id,
            'description' => 'Security ownership test',
        ]);
    }
}
