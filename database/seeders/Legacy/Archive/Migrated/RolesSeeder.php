<?php

namespace Database\Seeders\Migrated;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
{
    public function run()
    {
        DB::table('roles')->insertOrIgnore([
            [
                'id' => 1,
                'role_name' => 'Administrator (can create other users)',
                'created_at' => null,
                'updated_at' => null,
            ],
            [
                'id' => 2,
                'role_name' => 'Student',
                'created_at' => null,
                'updated_at' => null,
            ],
            [
                'id' => 3,
                'role_name' => 'Teacher',
                'created_at' => null,
                'updated_at' => null,
            ],
        ]);

    }
}
