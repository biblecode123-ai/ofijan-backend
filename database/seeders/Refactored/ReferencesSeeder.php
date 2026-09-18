<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReferencesSeeder extends Seeder
{
            public function run(): void
    {
        DB::beginTransaction();
        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DB::table('references')->delete();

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
            ['id' => 1, 'title' => 'Java cook book', 'description' => 'A complete java tutorial', 'url' => 'www.java.com/documentation', 'type' => 'Journal', 'author' => 'Dietel', 'publication_date' => '2020-01-28', 'user_id' =>  16, 'department_id' =>  1, 'created_at' => '2023-12-28 13:45:34', 'updated_at' => '2023-12-28 13:45:34'],
            ['id' => 2, 'title' => 'java ye', 'description' => null, 'url' => null, 'type' => 'book', 'author' => null, 'publication_date' => null, 'user_id' => null, 'department_id' => null, 'created_at' => '2024-02-01 14:13:55', 'updated_at' => '2024-02-01 14:13:55'],
            ['id' => 3, 'title' => 'hi', 'description' => 'male', 'url' => 'lo.com.com', 'type' => 'Book', 'author' => 'million sime', 'publication_date' => '2024-02-22', 'user_id' => null, 'department_id' => null, 'created_at' => '2024-02-01 14:22:32', 'updated_at' => '2024-02-01 14:22:32'],
            ['id' => 4, 'title' => 'java', 'description' => 'jaba', 'url' => 'www.java.com', 'type' => 'Book', 'author' => 'million sime', 'publication_date' => '2024-02-01', 'user_id' => null, 'department_id' => null, 'created_at' => '2024-02-01 15:05:15', 'updated_at' => '2024-02-01 15:05:15'],
            ['id' => 5, 'title' => 'hi male', 'description' => 'hi male lo', 'url' => 'www.java.com', 'type' => 'Website', 'author' => 'million sime', 'publication_date' => '2024-02-03', 'user_id' => null, 'department_id' => null, 'created_at' => '2024-02-03 14:31:22', 'updated_at' => '2024-02-03 14:31:22'],
            ['id' => 6, 'title' => 'khuulee', 'description' => 'oromop', 'url' => 'lo.com.com', 'type' => 'Journal', 'author' => 'million sime', 'publication_date' => '2024-02-03', 'user_id' =>  16, 'department_id' =>  1, 'created_at' => '2024-02-03 14:34:34', 'updated_at' => '2024-02-03 14:34:34'],
            ['id' => 7, 'title' => 'hi', 'description' => 'hi', 'url' => 'lo.com.com', 'type' => 'Journal', 'author' => null, 'publication_date' => '2024-02-10', 'user_id' => null, 'department_id' => null, 'created_at' => '2024-02-29 12:01:42', 'updated_at' => '2024-02-29 12:01:42'],
            ['id' => 8, 'title' => 'AI', 'description' => null, 'url' => null, 'type' => 'Book', 'author' => null, 'publication_date' => null, 'user_id' =>  3, 'department_id' =>  53, 'created_at' => '2024-03-06 11:35:18', 'updated_at' => '2024-03-06 11:35:18'],
            ['id' => 9, 'title' => 'Three-Schema Architecture', 'description' => '...', 'url' => 'https://ofijan.com/blog/General/What%20is%20Three-Schema%20Architecture%20in%20Database%20Design/full', 'type' => 'Website', 'author' => 'Million Sime', 'publication_date' => '2024-03-10', 'user_id' =>  3, 'department_id' =>  53, 'created_at' => '2024-03-10 07:57:11', 'updated_at' => '2024-03-10 07:57:11'],
            ['id' => 10, 'title' => 'Process Synchronization', 'description' => '..', 'url' => 'https://ofijan.com/blog/Education/Process%20Synchronization/full', 'type' => 'Website', 'author' => 'Million Sime', 'publication_date' => '2024-03-10', 'user_id' =>  3, 'department_id' =>  53, 'created_at' => '2024-03-10 08:41:48', 'updated_at' => '2024-03-10 08:41:48'],
            ['id' => 11, 'title' => 'c', 'description' => 'c', 'url' => 'c', 'type' => 'Book', 'author' => 'Adugna Ketema', 'publication_date' => '2025-02-04', 'user_id' =>  20314, 'department_id' =>  32, 'created_at' => '2025-02-04 11:48:15', 'updated_at' => '2025-02-04 11:48:15'],
            ['id' => 12, 'title' => 'Duta', 'description' => null, 'url' => null, 'type' => 'Book', 'author' => 'Adugna Ketema', 'publication_date' => '1994-02-08', 'user_id' =>  20314, 'department_id' =>  32, 'created_at' => '2025-02-04 12:11:12', 'updated_at' => '2025-02-04 12:11:12'],
        ];
        DB::table('references')->insertOrIgnore($data);
    }

}
