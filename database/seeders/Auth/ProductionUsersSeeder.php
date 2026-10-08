<?php

namespace Database\Seeders\Auth;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProductionUsersSeeder extends Seeder
{
    public const DEFAULT_PASSWORD = 'Password@123';

    public function run(): void
    {
        $this->command->info('Seeding production admin and student accounts...');
        
        $this->ensure([
            [
                'name' => 'System Admin',
                'email' => 'admin@ofijan.com',
                'role_slug' => 'admin',
            ],
            [
                'name' => 'Default Student',
                'email' => 'student@ofijan.com',
                'role_slug' => 'student',
            ],
        ]);
    }

    private function ensure(array $accounts): void
    {
        foreach ($accounts as $account) {
            $role = Role::where('slug', $account['role_slug'])->first();

            if (!$role) {
                $this->command->error("Role {$account['role_slug']} not found.");
                continue;
            }

            $user = User::where('email', $account['email'])->withTrashed()->first();

            if (!$user) {
                User::create([
                    'name' => $account['name'],
                    'email' => $account['email'],
                    'password' => Hash::make(self::DEFAULT_PASSWORD),
                    'role_id' => $role->id,
                    'is_active' => 1,
                    'email_verified' => 1,
                ]);
                $this->command->info("Created {$account['email']} ({$account['role_slug']}).");
            } else {
                $this->command->info("{$account['email']} already exists.");
            }
        }
    }
}
