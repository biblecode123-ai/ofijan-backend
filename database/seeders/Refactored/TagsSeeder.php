<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TagsSeeder extends Seeder
{
        public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('tags')->truncate();

        DB::beginTransaction();
        try {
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
            ['id' => 1, 'title' => 'falacy', 'subtopic' => 'wechew gud', 'description' => 'le go', 'reference_id' =>  1, 'user_id' =>  16, 'department_id' => ' NULL', 'created_at' => '2024-02-01 15:12:27', 'updated_at' => '2024-02-01 15:12:27'],
            ['id' => 2, 'title' => 'falacy', 'subtopic' => 'fantacy', 'description' => 'fancy', 'reference_id' =>  1, 'user_id' => ' NULL', 'department_id' => ' NULL', 'created_at' => '2024-02-01 15:12:37', 'updated_at' => '2024-02-01 15:12:37'],
            ['id' => 3, 'title' => 'Artificial Intelligence', 'subtopic' => 'ss', 'description' => 'sas', 'reference_id' =>  8, 'user_id' => ' NULL', 'department_id' => ' NULL', 'created_at' => '2024-03-06 11:35:45', 'updated_at' => '2024-03-06 11:35:45'],
            ['id' => 4, 'title' => 'Three-Schema Architecture', 'subtopic' => 'Database Design', 'description' => '..', 'reference_id' =>  9, 'user_id' => ' NULL', 'department_id' => ' NULL', 'created_at' => '2024-03-10 07:57:42', 'updated_at' => '2024-03-10 07:57:42'],
            ['id' => 5, 'title' => 'Computer Programming', 'subtopic' => 'Programming Languages ', 'description' => 'Understanding, Applying, Understanding, Remembering', 'reference_id' =>  1, 'user_id' =>  16, 'department_id' => ' NULL', 'created_at' => '2025-01-06 07:19:12', 'updated_at' => '2025-01-06 07:19:12'],
            ['id' => 6, 'title' => 'Database Systems', 'subtopic' => 'Database Systems', 'description' => 'Understanding, Remembering', 'reference_id' =>  1, 'user_id' =>  16, 'department_id' => ' NULL', 'created_at' => '2025-01-06 07:33:18', 'updated_at' => '2025-01-06 07:33:18'],
            ['id' => 7, 'title' => 'Object Oriented Programming ', 'subtopic' => 'Object Oriented Programming ', 'description' => 'Understanding, Applying , Remembering', 'reference_id' =>  1, 'user_id' =>  16, 'department_id' => ' NULL', 'created_at' => '2025-01-06 07:35:17', 'updated_at' => '2025-01-06 07:35:17'],
            ['id' => 8, 'title' => 'Computer organization and Architecture', 'subtopic' => 'Computer organization and Architecture', 'description' => 'Computer organization and Architecture', 'reference_id' =>  1, 'user_id' =>  16, 'department_id' => ' NULL', 'created_at' => '2025-01-06 07:35:58', 'updated_at' => '2025-01-06 07:35:58'],
            ['id' => 9, 'title' => 'Data Communication and Computer Networking', 'subtopic' => 'Data Communication and Computer Networking', 'description' => 'Data Communication and Computer Networking', 'reference_id' =>  1, 'user_id' =>  16, 'department_id' => ' NULL', 'created_at' => '2025-01-06 07:36:11', 'updated_at' => '2025-01-06 07:36:11'],
            ['id' => 10, 'title' => 'Data Structures and Algorithms', 'subtopic' => 'Data Structures and Algorithms', 'description' => 'Data Structures and Algorithms', 'reference_id' =>  1, 'user_id' =>  16, 'department_id' => ' NULL', 'created_at' => '2025-01-06 07:36:22', 'updated_at' => '2025-01-06 07:36:22'],
            ['id' => 11, 'title' => 'Web programming', 'subtopic' => 'Web programming', 'description' => 'Web programming', 'reference_id' =>  1, 'user_id' =>  16, 'department_id' => ' NULL', 'created_at' => '2025-01-06 07:36:35', 'updated_at' => '2025-01-06 07:36:35'],
            ['id' => 12, 'title' => 'Operating System', 'subtopic' => 'Operating System', 'description' => 'Operating System', 'reference_id' =>  1, 'user_id' =>  16, 'department_id' => ' NULL', 'created_at' => '2025-01-06 07:36:46', 'updated_at' => '2025-01-06 07:36:46'],
            ['id' => 13, 'title' => 'Software Engineering', 'subtopic' => 'Software Engineering', 'description' => 'Software Engineering', 'reference_id' =>  1, 'user_id' =>  16, 'department_id' => ' NULL', 'created_at' => '2025-01-06 07:36:59', 'updated_at' => '2025-01-06 07:36:59'],
            ['id' => 14, 'title' => 'Design and Analysis of Algorithms', 'subtopic' => 'Design and Analysis of Algorithms', 'description' => 'Design and Analysis of Algorithms', 'reference_id' =>  1, 'user_id' =>  16, 'department_id' => ' NULL', 'created_at' => '2025-01-06 07:37:14', 'updated_at' => '2025-01-06 07:37:14'],
            ['id' => 15, 'title' => 'Introduction to Artificial Intelligence', 'subtopic' => 'Introduction to Artificial Intelligence', 'description' => 'Introduction to Artificial Intelligence', 'reference_id' =>  1, 'user_id' =>  16, 'department_id' => ' NULL', 'created_at' => '2025-01-06 07:37:48', 'updated_at' => '2025-01-06 07:37:48'],
            ['id' => 16, 'title' => 'Computer Security', 'subtopic' => 'Computer Security', 'description' => 'Computer Security', 'reference_id' =>  1, 'user_id' =>  16, 'department_id' => ' NULL', 'created_at' => '2025-01-06 07:38:04', 'updated_at' => '2025-01-06 07:38:04'],
            ['id' => 17, 'title' => 'Network and System Administration', 'subtopic' => 'Network and System Administration', 'description' => 'Network and System Administration', 'reference_id' =>  1, 'user_id' =>  16, 'department_id' => ' NULL', 'created_at' => '2025-01-06 07:38:18', 'updated_at' => '2025-01-06 07:38:18'],
            ['id' => 18, 'title' => 'Automata and Complexity Theory', 'subtopic' => 'Automata and Complexity Theory', 'description' => 'Automata and Complexity Theory', 'reference_id' =>  1, 'user_id' =>  16, 'department_id' => ' NULL', 'created_at' => '2025-01-06 07:38:33', 'updated_at' => '2025-01-06 07:38:33'],
            ['id' => 19, 'title' => 'Compiler Design', 'subtopic' => 'Compiler Design', 'description' => 'Compiler Design', 'reference_id' =>  1, 'user_id' =>  16, 'department_id' => ' NULL', 'created_at' => '2025-01-06 07:38:49', 'updated_at' => '2025-01-06 07:38:49'],
            ['id' => 20, 'title' => 'labor ', 'subtopic' => 'labor ', 'description' => 'labor ', 'reference_id' =>  11, 'user_id' => ' NULL', 'department_id' => ' NULL', 'created_at' => '2025-02-04 11:48:32', 'updated_at' => '2025-02-04 11:48:32'],
            ['id' => 21, 'title' => 'd', 'subtopic' => 'd', 'description' => 'd', 'reference_id' =>  11, 'user_id' => ' NULL', 'department_id' => ' NULL', 'created_at' => '2025-02-04 11:52:23', 'updated_at' => '2025-02-04 11:52:23'],
            ['id' => 22, 'title' => 'c', 'subtopic' => 'dd', 'description' => 'd', 'reference_id' =>  11, 'user_id' => ' NULL', 'department_id' => ' NULL', 'created_at' => '2025-02-04 11:53:19', 'updated_at' => '2025-02-04 11:53:19'],
            ['id' => 23, 'title' => 'new', 'subtopic' => 'new', 'description' => 'new', 'reference_id' =>  1, 'user_id' =>  16, 'department_id' => ' NULL', 'created_at' => '2025-02-04 12:08:52', 'updated_at' => '2025-02-04 12:08:52'],
        ];
        DB::table('tags')->insertOrIgnore($data);
    }

}
