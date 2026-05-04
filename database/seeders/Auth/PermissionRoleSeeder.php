<?php

namespace Database\Seeders\Auth;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionRoleSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['permission_id' => '1', 'role_id' => '1'],
            ['permission_id' => '2', 'role_id' => '1'],
            ['permission_id' => '2', 'role_id' => '2'],
            ['permission_id' => '3', 'role_id' => '1'],
            ['permission_id' => '3', 'role_id' => '2'],
            ['permission_id' => '3', 'role_id' => '3'],
            ['permission_id' => '4', 'role_id' => '1'],
            ['permission_id' => '4', 'role_id' => '3'],
            ['permission_id' => '5', 'role_id' => '1'],
            ['permission_id' => '5', 'role_id' => '2'],
            ['permission_id' => '5', 'role_id' => '3'],
            ['permission_id' => '6', 'role_id' => '1'],
            ['permission_id' => '6', 'role_id' => '2'],
            ['permission_id' => '7', 'role_id' => '1'],
            ['permission_id' => '7', 'role_id' => '4'],
            ['permission_id' => '8', 'role_id' => '1'],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
<<<<<<< HEAD
            DB::table('permission_role')->insert($chunk);
=======
            DB::table('permission_role')->insertOrIgnore($chunk);
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
        }
        $this->command->info("Seeded " . count($data) . " records into 'permission_role'.");
    }
}
