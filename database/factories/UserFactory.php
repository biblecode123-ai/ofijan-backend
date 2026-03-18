<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'role' => 'student',
            'telegram_username' => null,
            'telegram_chat_id' => null,
            'email_verified' => true,
        ];
    }

    /**
     * Indicate that the user is an admin.
     *
     * @return static
     */
    public function admin()
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
        ]);
    }

    /**
     * Indicate that the user is an encoder.
     *
     * @return static
     */
    public function encoder()
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'encoder',
        ]);
    }

    /**
     * Indicate that the user is a student.
     *
     * @return static
     */
    public function student()
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'student',
        ]);
    }
}
