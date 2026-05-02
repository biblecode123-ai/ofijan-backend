<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PdfsSeeder extends Seeder
{
            public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('study_materials')->truncate();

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
            ['id' => 14, 'title' => '1707889252_Sociology.pdf', 'original_filename' => '1707889252_Sociology.pdf', 'file_path' => 'pdfs/1707889252_Sociology.pdf', 'department_id' => 38, 'created_by' => 1, 'type' => 'other', 'created_at' => '2024-02-14 05:40:52', 'updated_at' => '2024-02-14 05:40:52'],
            ['id' => 13, 'title' => '1707884295_Journalism.pdf', 'original_filename' => '1707884295_Journalism.pdf', 'file_path' => 'pdfs/1707884295_Journalism.pdf', 'department_id' => 41, 'created_by' => 1, 'type' => 'other', 'created_at' => '2024-02-14 04:18:15', 'updated_at' => '2024-02-14 04:18:15'],
            ['id' => 15, 'title' => '1707889339_WaterResourceIE.pdf', 'original_filename' => '1707889339_WaterResourceIE.pdf', 'file_path' => 'pdfs/1707889339_WaterResourceIE.pdf', 'department_id' => 13, 'created_by' => 1, 'type' => 'other', 'created_at' => '2024-02-14 05:42:19', 'updated_at' => '2024-02-14 05:42:19'],
            ['id' => 16, 'title' => '1707889436_Mathematics2015.pdf', 'original_filename' => '1707889436_Mathematics2015.pdf', 'file_path' => 'pdfs/1707889436_Mathematics2015.pdf', 'department_id' => 3, 'created_by' => 1, 'type' => 'other', 'created_at' => '2024-02-14 05:43:56', 'updated_at' => '2024-02-14 05:43:56'],
        ];
        DB::table('study_materials')->insertOrIgnore($data);
    }

}
