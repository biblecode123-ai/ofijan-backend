<?php

namespace Database\Seeders\Auth;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeds the only accounts the platform needs:
 *
 *   admin@ofijan.com   -> admin role
 *   encoder@ofijan.com -> encoder role
 *   promoter@ofijan.com -> Academic\PromoterUserSeeder (affiliate promoter)
 *
 * The bulk user dump (Refactored\UsersSeeder) was removed on purpose: it
 * wiped the whole users table and re-created hundreds of demo students.
 * Nothing else in the app depends on those rows any more — the demo
 * seeders that used to hard-code their ids now resolve real user ids at
 * runtime (see Database\Seeders\Support\ExistingUsers).
 *
 * Re-running is safe: existing accounts are only re-verified (role,
 * active flag), their passwords are never touched.
 */
class CoreUsersSeeder extends Seeder
{
    public const DEFAULT_PASSWORD = 'Password@123';

    public function run(): void
    {
        $this->command->info('Seeding core accounts (admin, encoder)...');

        $this->ensure([
            [
                'name' => 'System Admin',
                'email' => 'admin@ofijan.com',
                'role' => ['name' => 'Administrator', 'slug' => 'admin', 'description' => 'Administrator (can create other users)'],
            ],
            [
                'name' => 'Data Encoder',
                'email' => 'encoder@ofijan.com',
                'role' => ['name' => 'Encoder', 'slug' => 'encoder', 'description' => 'Data Encoder'],
            ],
        ]);

        $this->command->info('   Email: admin@ofijan.com / encoder@ofijan.com');
        $this->command->info('   Password (new accounts only): ' . self::DEFAULT_PASSWORD);
    }

    /**
     * @param array<int, array{name: string, email: string, role: array{name: string, slug: string, description: string}}> $accounts
     */
    private function ensure(array $accounts): void
    {
        foreach ($accounts as $account) {
            $role = Role::where('slug', $account['role']['slug'])->first()
                ?? Role::create($account['role']);

            $user = User::where('email', $account['email'])->withTrashed()->first();

            if (! $user && app()->environment('production')) {
                $this->command->info("{$account['email']} does not exist — skipped creation on production.");
                continue;
            }

            if (! $user) {
                User::create([
                    'name' => $account['name'],
                    'email' => $account['email'],
                    'password' => Hash::make(self::DEFAULT_PASSWORD),
                    'role_id' => $role->id,
                    'is_active' => 1,
                    'email_verified' => 1,
                ]);

                $this->command->info("Created {$account['email']} ({$account['role']['slug']}).");
                continue;
            }

            if ($user->trashed()) {
                $user->restore();
            }

            $user->update([
                'role_id' => $role->id,
                'is_active' => 1,
                'email_verified' => 1,
            ]);

            $this->command->info("{$account['email']} already exists, role verified.");
        }
    }
}
