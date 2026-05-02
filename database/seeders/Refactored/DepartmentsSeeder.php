<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentsSeeder extends Seeder
{
            public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('departments')->truncate();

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
            ['id' => 1, 'name' => 'Computer Science', 'college_id' => 1, 'created_at' => '2023-04-09 01:16:43', 'updated_at' => '2023-04-09 01:16:43', 'deleted_at' => null],
            ['id' => 2, 'name' => 'Civil Engineering', 'college_id' => 2, 'created_at' => '2023-04-09 01:16:57', 'updated_at' => '2023-04-09 01:16:57', 'deleted_at' => null],
            ['id' => 3, 'name' => 'Mathematics', 'college_id' => 1, 'created_at' => '2023-04-10 02:53:33', 'updated_at' => '2023-05-24 05:29:42', 'deleted_at' => null],
            ['id' => 4, 'name' => 'Information Science', 'college_id' => 1, 'created_at' => '2023-04-11 08:08:04', 'updated_at' => '2023-04-11 08:08:04', 'deleted_at' => null],
            ['id' => 5, 'name' => 'Sport Science ', 'college_id' => 3, 'created_at' => '2023-04-25 06:56:51', 'updated_at' => '2023-04-28 15:22:58', 'deleted_at' => null],
            ['id' => 6, 'name' => 'Management || Business Administration || Business Management ', 'college_id' => 1, 'created_at' => '2023-04-28 16:57:30', 'updated_at' => '2023-05-10 12:08:19', 'deleted_at' => null],
            ['id' => 7, 'name' => 'Information Systems', 'college_id' => 1, 'created_at' => '2023-05-01 06:38:26', 'updated_at' => '2023-05-01 06:38:26', 'deleted_at' => null],
            ['id' => 8, 'name' => 'History', 'college_id' => 5, 'created_at' => '2023-05-02 04:53:44', 'updated_at' => '2023-05-02 04:53:44', 'deleted_at' => null],
            ['id' => 9, 'name' => 'Marketing Managment', 'college_id' => 9, 'created_at' => '2023-05-02 05:05:32', 'updated_at' => '2023-05-02 05:05:32', 'deleted_at' => null],
            ['id' => 10, 'name' => 'Economics', 'college_id' => 9, 'created_at' => '2023-05-03 05:19:47', 'updated_at' => '2023-05-03 05:20:00', 'deleted_at' => null],
            ['id' => 11, 'name' => 'Civil Engineering', 'college_id' => 1, 'created_at' => '2023-05-09 17:32:42', 'updated_at' => '2023-05-09 17:32:42', 'deleted_at' => '2023-05-09 17:55:14'],
            ['id' => 12, 'name' => 'Mechanical Egineering', 'college_id' => 1, 'created_at' => '2023-05-09 17:33:15', 'updated_at' => '2023-05-09 17:33:15', 'deleted_at' => null],
            ['id' => 13, 'name' => 'Water Resource ad Irrigation Engineering', 'college_id' => 1, 'created_at' => '2023-05-09 17:33:48', 'updated_at' => '2023-05-09 17:33:48', 'deleted_at' => null],
            ['id' => 14, 'name' => 'Surveying Engineering', 'college_id' => 1, 'created_at' => '2023-05-09 17:34:17', 'updated_at' => '2023-05-09 17:34:17', 'deleted_at' => null],
            ['id' => 15, 'name' => 'Construction Technology and Management', 'college_id' => 1, 'created_at' => '2023-05-09 17:35:11', 'updated_at' => '2023-05-09 17:35:11', 'deleted_at' => null],
            ['id' => 16, 'name' => 'Engineering Drawing and Design', 'college_id' => 1, 'created_at' => '2023-05-09 17:35:50', 'updated_at' => '2023-05-09 17:35:50', 'deleted_at' => null],
            ['id' => 17, 'name' => 'Statistics', 'college_id' => 1, 'created_at' => '2023-05-09 17:36:23', 'updated_at' => '2023-05-09 17:36:23', 'deleted_at' => null],
            ['id' => 18, 'name' => 'Physics', 'college_id' => 1, 'created_at' => '2023-05-09 17:36:54', 'updated_at' => '2023-05-09 17:36:54', 'deleted_at' => null],
            ['id' => 19, 'name' => 'Chemistry', 'college_id' => 1, 'created_at' => '2023-05-09 17:37:19', 'updated_at' => '2023-05-09 17:37:19', 'deleted_at' => null],
            ['id' => 20, 'name' => 'Biology', 'college_id' => 1, 'created_at' => '2023-05-09 17:37:36', 'updated_at' => '2023-05-09 17:37:36', 'deleted_at' => null],
            ['id' => 21, 'name' => 'Environmental Science', 'college_id' => 1, 'created_at' => '2023-05-09 17:38:26', 'updated_at' => '2023-05-09 17:38:26', 'deleted_at' => null],
            ['id' => 22, 'name' => 'Agricultural Economics', 'college_id' => 1, 'created_at' => '2023-05-09 17:39:34', 'updated_at' => '2023-05-09 17:39:34', 'deleted_at' => null],
            ['id' => 23, 'name' => 'Forestry', 'college_id' => 1, 'created_at' => '2023-05-09 17:39:48', 'updated_at' => '2023-05-09 17:39:48', 'deleted_at' => null],
            ['id' => 24, 'name' => 'Plant Science', 'college_id' => 1, 'created_at' => '2023-05-09 17:40:05', 'updated_at' => '2023-05-09 17:40:05', 'deleted_at' => null],
            ['id' => 25, 'name' => 'Biodiversity Conservation and Ecotourism', 'college_id' => 1, 'created_at' => '2023-05-09 17:40:49', 'updated_at' => '2023-05-09 17:40:49', 'deleted_at' => null],
            ['id' => 26, 'name' => 'Natural Resource Management', 'college_id' => 1, 'created_at' => '2023-05-09 17:41:20', 'updated_at' => '2023-05-09 17:41:20', 'deleted_at' => null],
            ['id' => 27, 'name' => 'Rural Development and Agricultural Extension', 'college_id' => 1, 'created_at' => '2023-05-09 17:42:16', 'updated_at' => '2023-05-09 17:42:16', 'deleted_at' => null],
            ['id' => 28, 'name' => 'Animal and Range Science', 'college_id' => 1, 'created_at' => '2023-05-09 17:42:41', 'updated_at' => '2023-05-09 17:42:41', 'deleted_at' => null],
            ['id' => 29, 'name' => 'Medicine', 'college_id' => 1, 'created_at' => '2023-05-09 17:46:16', 'updated_at' => '2023-05-09 17:46:16', 'deleted_at' => null],
            ['id' => 30, 'name' => 'Pharmacy', 'college_id' => 1, 'created_at' => '2023-05-09 17:46:30', 'updated_at' => '2023-05-09 17:46:30', 'deleted_at' => null],
            ['id' => 31, 'name' => 'Nursing', 'college_id' => 1, 'created_at' => '2023-05-09 17:52:41', 'updated_at' => '2023-05-09 17:52:41', 'deleted_at' => null],
            ['id' => 32, 'name' => 'Midwifery', 'college_id' => 1, 'created_at' => '2023-05-09 17:52:59', 'updated_at' => '2023-05-09 17:52:59', 'deleted_at' => null],
            ['id' => 33, 'name' => 'Public Health officer', 'college_id' => 1, 'created_at' => '2023-05-09 17:53:15', 'updated_at' => '2023-05-09 17:53:15', 'deleted_at' => null],
            ['id' => 34, 'name' => 'Afaan Oromo and Literature', 'college_id' => 1, 'created_at' => '2023-05-09 17:54:08', 'updated_at' => '2023-05-09 17:54:08', 'deleted_at' => null],
            ['id' => 35, 'name' => 'Amharic Language and Literature', 'college_id' => 1, 'created_at' => '2023-05-09 17:54:35', 'updated_at' => '2023-05-09 17:54:35', 'deleted_at' => null],
            ['id' => 36, 'name' => 'Civics and Ethical Education', 'college_id' => 1, 'created_at' => '2023-05-09 17:55:14', 'updated_at' => '2023-05-09 17:55:14', 'deleted_at' => '2023-05-09 17:55:14'],
            ['id' => 37, 'name' => 'English Language and Literature ', 'college_id' => 1, 'created_at' => '2023-05-09 17:55:52', 'updated_at' => '2023-05-09 17:55:52', 'deleted_at' => null],
            ['id' => 38, 'name' => 'Sociology', 'college_id' => 1, 'created_at' => '2023-05-09 17:56:07', 'updated_at' => '2023-05-09 17:56:07', 'deleted_at' => null],
            ['id' => 39, 'name' => 'Geography and Environmental Study', 'college_id' => 1, 'created_at' => '2023-05-09 17:57:13', 'updated_at' => '2023-05-09 17:57:13', 'deleted_at' => null],
            ['id' => 40, 'name' => 'History and Heritage Management', 'college_id' => 1, 'created_at' => '2023-05-09 17:57:48', 'updated_at' => '2023-05-09 17:57:48', 'deleted_at' => null],
            ['id' => 41, 'name' => 'Journalism and Communication', 'college_id' => 1, 'created_at' => '2023-05-09 17:58:32', 'updated_at' => '2023-05-09 17:58:32', 'deleted_at' => null],
            ['id' => 42, 'name' => 'Law', 'college_id' => 1, 'created_at' => '2023-05-09 17:59:02', 'updated_at' => '2023-05-09 17:59:02', 'deleted_at' => null],
            ['id' => 43, 'name' => 'Adult Education and Community Development', 'college_id' => 1, 'created_at' => '2023-05-09 18:01:05', 'updated_at' => '2023-05-09 18:01:05', 'deleted_at' => null],
            ['id' => 44, 'name' => 'Educational Planning and Manegment ', 'college_id' => 1, 'created_at' => '2023-05-09 18:02:20', 'updated_at' => '2023-05-09 18:02:20', 'deleted_at' => null],
            ['id' => 45, 'name' => 'Psychology', 'college_id' => 1, 'created_at' => '2023-05-09 18:03:28', 'updated_at' => '2023-05-09 18:03:28', 'deleted_at' => null],
            ['id' => 46, 'name' => 'Medical Laboratory', 'college_id' => 11, 'created_at' => '2023-05-09 18:08:46', 'updated_at' => '2023-05-09 18:08:46', 'deleted_at' => null],
            ['id' => 47, 'name' => 'Gynecology ', 'college_id' => 11, 'created_at' => '2023-05-10 06:14:33', 'updated_at' => '2023-05-10 06:14:33', 'deleted_at' => null],
            ['id' => 48, 'name' => 'English', 'college_id' => 13, 'created_at' => '2023-05-10 11:15:14', 'updated_at' => '2023-05-10 11:15:14', 'deleted_at' => null],
            ['id' => 49, 'name' => 'Tourism Managment', 'college_id' => 9, 'created_at' => '2023-05-10 11:19:30', 'updated_at' => '2023-05-10 11:19:30', 'deleted_at' => null],
            ['id' => 50, 'name' => 'Accounting', 'college_id' => 9, 'created_at' => '2023-05-10 11:19:45', 'updated_at' => '2023-05-10 11:19:45', 'deleted_at' => null],
            ['id' => 51, 'name' => 'Electrical and Computer Engineering', 'college_id' => 2, 'created_at' => '2023-05-10 11:21:25', 'updated_at' => '2023-05-10 11:21:25', 'deleted_at' => null],
            ['id' => 52, 'name' => 'Civics and Ethical Studies', 'college_id' => 5, 'created_at' => '2023-05-10 11:30:00', 'updated_at' => '2023-05-10 11:30:00', 'deleted_at' => null],
            ['id' => 57, 'name' => '_GAT Graduate Admission Test ', 'college_id' => 1, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 54, 'name' => 'DBMS COC', 'college_id' => 1, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 55, 'name' => 'Horticulture', 'college_id' => 4, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 56, 'name' => 'Life Long Learning And Community Development', 'college_id' => 2, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 58, 'name' => 'Developmental Economics', 'college_id' => 1, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 59, 'name' => 'Chemical Engineering', 'college_id' => null, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 60, 'name' => 'G12_Mathematics', 'college_id' => 111, 'created_at' => '2025-03-02 19:04:24', 'updated_at' => '2025-03-01 19:04:24', 'deleted_at' => null],
            ['id' => 61, 'name' => 'G12_Biology', 'college_id' => 111, 'created_at' => '2025-03-09 18:23:57', 'updated_at' => '2025-03-09 18:23:57', 'deleted_at' => null],
            ['id' => 62, 'name' => 'G12_English', 'college_id' => 111, 'created_at' => '2025-03-02 19:04:24', 'updated_at' => null, 'deleted_at' => null],
            ['id' => 63, 'name' => 'G12_Chemistry', 'college_id' => 111, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 64, 'name' => 'G12_Physics', 'college_id' => 111, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 65, 'name' => 'G12_History', 'college_id' => 111, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 66, 'name' => 'G12_Economics', 'college_id' => 111, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 67, 'name' => 'G12_Geography', 'college_id' => 111, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 68, 'name' => 'EUEE', 'college_id' => 111, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 69, 'name' => 'G12_Apptitude', 'college_id' => 111, 'created_at' => '2025-03-02 19:04:24', 'updated_at' => '2025-03-01 19:04:24', 'deleted_at' => null],
            ['id' => 70, 'name' => '.', 'college_id' => null, 'created_at' => null, 'updated_at' => null, 'deleted_at' => '2025-12-17 16:27:20'],
        ];
        DB::table('departments')->insertOrIgnore($data);
    }

}
