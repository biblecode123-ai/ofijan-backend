<?php

namespace Database\Seeders\Activity;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TutorMessageSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => '1', 'sender_id' => '64', 'receiver_id' => '3', 'message' => 'Hi! I saw your profile and I need help with math. Are you available for tutoring?', 'is_read' => '1', 'created_at' => '2026-04-20 03:49:39', 'updated_at' => '2026-04-25 03:49:39', 'deleted_at' => null],
            ['id' => '2', 'sender_id' => '3', 'receiver_id' => '64', 'message' => 'Yes, I am available! I can help you with math. What grade level are you in?', 'is_read' => '1', 'created_at' => '2026-04-21 03:49:39', 'updated_at' => '2026-04-25 03:49:39', 'deleted_at' => null],
            ['id' => '3', 'sender_id' => '64', 'receiver_id' => '3', 'message' => 'I am in grade 9. Can we schedule a session for this weekend?', 'is_read' => '0', 'created_at' => '2026-04-24 03:49:39', 'updated_at' => '2026-04-25 03:49:39', 'deleted_at' => null],
            ['id' => '4', 'sender_id' => '65', 'receiver_id' => '3', 'message' => 'Hello! I noticed you tutor math for grades 6-10. I am in grade 8 and struggling with algebra.', 'is_read' => '0', 'created_at' => '2026-04-24 15:49:39', 'updated_at' => '2026-04-25 03:49:39', 'deleted_at' => null],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
<<<<<<< HEAD
            DB::table('tutor_messages')->insert($chunk);
=======
            DB::table('tutor_messages')->insertOrIgnore($chunk);
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
        }
        $this->command->info("Seeded " . count($data) . " records into 'tutor_messages'.");
    }
}
