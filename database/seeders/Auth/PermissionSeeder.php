<?php

namespace Database\Seeders\Auth;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => '1', 'name' => 'Manage Users', 'slug' => 'manage_users', 'description' => 'Create, edit, delete and manage user accounts', 'created_at' => '2026-04-24 22:45:04', 'updated_at' => '2026-04-24 22:45:04'],
            ['id' => '2', 'name' => 'Create Questions', 'slug' => 'create_questions', 'description' => 'Create and manage exam questions', 'created_at' => '2026-04-24 22:45:05', 'updated_at' => '2026-04-24 22:45:05'],
            ['id' => '3', 'name' => 'Create Exams', 'slug' => 'create_exams', 'description' => 'Create and manage exams', 'created_at' => '2026-04-24 22:45:05', 'updated_at' => '2026-04-24 22:45:05'],
            ['id' => '4', 'name' => 'View Analytics', 'slug' => 'view_analytics', 'description' => 'View student performance and analytics', 'created_at' => '2026-04-24 22:45:06', 'updated_at' => '2026-04-24 22:45:06'],
            ['id' => '5', 'name' => 'Publish Posts', 'slug' => 'publish_posts', 'description' => 'Publish blog posts and social content', 'created_at' => '2026-04-24 22:45:07', 'updated_at' => '2026-04-24 22:45:07'],
            ['id' => '6', 'name' => 'Manage Scholarships', 'slug' => 'manage_scholarships', 'description' => 'Create and manage scholarship listings', 'created_at' => '2026-04-24 22:45:08', 'updated_at' => '2026-04-24 22:45:08'],
            ['id' => '7', 'name' => 'Take Exams', 'slug' => 'take_exams', 'description' => 'Take exams and view results', 'created_at' => '2026-04-24 22:45:09', 'updated_at' => '2026-04-24 22:45:09'],
            ['id' => '8', 'name' => 'Manage Settings', 'slug' => 'manage_settings', 'description' => 'Manage system settings and configurations', 'created_at' => '2026-04-24 22:45:09', 'updated_at' => '2026-04-24 22:45:09'],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
<<<<<<< HEAD
            DB::table('permissions')->insert($chunk);
=======
            DB::table('permissions')->insertOrIgnore($chunk);
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
        }
        $this->command->info("Seeded " . count($data) . " records into 'permissions'.");
    }
}
