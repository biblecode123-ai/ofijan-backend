<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RolesSeeder extends Seeder
{
            public function run(): void
    {
        // Check if roles table exists
        if (!Schema::hasTable('roles')) {
            $this->command->warn('Table "roles" does not exist. Skipping RolesSeeder.');
            return;
        }

        DB::beginTransaction();
        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DB::table('roles')->delete();

            $this->seedPart1();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    private function seedPart1(): void
    {
        $data = [
            ['id' => 1, 'name' => 'Administrator', 'slug' => 'admin', 'description' => 'Administrator (can create other users)'],
            ['id' => 2, 'name' => 'Student', 'slug' => 'student', 'description' => 'Student'],
            ['id' => 3, 'name' => 'Teacher', 'slug' => 'teacher', 'description' => 'Teacher'],
            ['id' => 4, 'name' => 'Encoder', 'slug' => 'encoder', 'description' => 'Data Encoder'],
            ['id' => 5, 'name' => 'Promoter', 'slug' => 'promoter', 'description' => 'Affiliate marketing promoter who can earn commissions by referring users'],
        ];
        DB::table('roles')->insertOrIgnore($data);
    }
}
