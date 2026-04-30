<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PdfsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pdfs')->truncate();
        $this->seedPart1();
    }

    private function seedPart1(): void
    {
        $data = [
            ['id' => 14, 'name' => '1707889252_Sociology.pdf', 'path' => 'pdfs/1707889252_Sociology.pdf', 'department' => 38, 'year' =>  2015, 'user_id' => ' NULL', 'created_at' => '2024-02-14 05:40:52', 'updated_at' => '2024-02-14 05:40:52'],
            ['id' => 13, 'name' => '1707884295_Journalism.pdf', 'path' => 'pdfs/1707884295_Journalism.pdf', 'department' => 41, 'year' =>  2015, 'user_id' => ' NULL', 'created_at' => '2024-02-14 04:18:15', 'updated_at' => '2024-02-14 04:18:15'],
            ['id' => 15, 'name' => '1707889339_WaterResourceIE.pdf', 'path' => 'pdfs/1707889339_WaterResourceIE.pdf', 'department' => 13, 'year' =>  2015, 'user_id' => ' NULL', 'created_at' => '2024-02-14 05:42:19', 'updated_at' => '2024-02-14 05:42:19'],
            ['id' => 16, 'name' => '1707889436_Mathematics2015.pdf', 'path' => 'pdfs/1707889436_Mathematics2015.pdf', 'department' => 3, 'year' =>  2015, 'user_id' => ' NULL', 'created_at' => '2024-02-14 05:43:56', 'updated_at' => '2024-02-14 05:43:56'],
        ];
        DB::table('pdfs')->insertOrIgnore($data);
    }

}
