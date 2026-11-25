<?php

namespace Database\Seeders\Auth;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PromoterRolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Create Promoter Role
        $promoterRole = Role::firstOrCreate(
            ['slug' => 'promoter'],
            [
                'name' => 'Promoter',
                'description' => 'Promoter user who can manage referral performance and commissions',
            ]
        );

        // Create Promoter Permissions
        $permissions = [
            ['name' => 'View Dashboard', 'slug' => 'promoter.dashboard.view', 'description' => 'View promoter dashboard overview'],
            ['name' => 'View Referrals', 'slug' => 'promoter.referrals.view', 'description' => 'View referred users and analytics'],
            ['name' => 'View Links', 'slug' => 'promoter.links.view', 'description' => 'View referral links'],
            ['name' => 'Create Links', 'slug' => 'promoter.links.create', 'description' => 'Create new referral links'],
            ['name' => 'View Revenue', 'slug' => 'promoter.revenue.view', 'description' => 'View revenue and earnings'],
            ['name' => 'View Commissions', 'slug' => 'promoter.commissions.view', 'description' => 'View commission history'],
        ];

        $createdPermissions = [];
        foreach ($permissions as $perm) {
            $createdPermissions[] = Permission::firstOrCreate(
                ['slug' => $perm['slug']],
                $perm
            );
        }

        // Assign permissions to promoter role
        $promoterRole->permissions()->sync(
            collect($createdPermissions)->pluck('id')->toArray()
        );

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('✅ Promoter role and permissions seeded successfully!');
    }
}
