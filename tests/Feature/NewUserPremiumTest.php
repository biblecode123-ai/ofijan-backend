<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewUserPremiumTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_user_is_not_premium()
    {
        $user = User::factory()->create();
        
        $this->assertFalse($user->isPremium(), 'New user should not be premium');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'is_premium' => false,
        ]);
    }
}
