<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('departments')->truncate();
        $this->seedPart1();
    }

    private function seedPart1(): void
    {
        $data = [
            ['id' => 1, 'title' => 'Computer Science', 'college_id' => 1, 'created_at' => '2023-04-09 01:16:43', 'updated_at' => '2023-04-09 01:16:43', 'deleted_at' => ' NULL'],
            ['id' => 2, 'title' => 'Civil Engineering', 'college_id' => 2, 'created_at' => '2023-04-09 01:16:57', 'updated_at' => '2023-04-09 01:16:57', 'deleted_at' => ' NULL'],
            ['id' => 3, 'title' => 'Mathematics', 'college_id' => 1, 'created_at' => '2023-04-10 02:53:33', 'updated_at' => '2023-05-24 05:29:42', 'deleted_at' => ' NULL'],
            ['id' => 4, 'title' => 'Information Science', 'college_id' => 1, 'created_at' => '2023-04-11 08:08:04', 'updated_at' => '2023-04-11 08:08:04', 'deleted_at' => ' NULL'],
            ['id' => 5, 'title' => 'Sport Science ', 'college_id' => 3, 'created_at' => '2023-04-25 06:56:51', 'updated_at' => '2023-04-28 15:22:58', 'deleted_at' => ' NULL'],
            ['id' => 6, 'title' => 'Management || Business Administration || Business Management ', 'college_id' => 1, 'created_at' => '2023-04-28 16:57:30', 'updated_at' => '2023-05-10 12:08:19', 'deleted_at' => ' NULL'],
            ['id' => 7, 'title' => 'Information Systems', 'college_id' => 1, 'created_at' => '2023-05-01 06:38:26', 'updated_at' => '2023-05-01 06:38:26', 'deleted_at' => ' NULL'],
            ['id' => 8, 'title' => 'History', 'college_id' => 5, 'created_at' => '2023-05-02 04:53:44', 'updated_at' => '2023-05-02 04:53:44', 'deleted_at' => ' NULL'],
            ['id' => 9, 'title' => 'Marketing Managment', 'college_id' => 9, 'created_at' => '2023-05-02 05:05:32', 'updated_at' => '2023-05-02 05:05:32', 'deleted_at' => ' NULL'],
            ['id' => 10, 'title' => 'Economics', 'college_id' => 9, 'created_at' => '2023-05-03 05:19:47', 'updated_at' => '2023-05-03 05:20:00', 'deleted_at' => ' NULL'],
            ['id' => 11, 'title' => 'Civil Engineering', 'college_id' => 1, 'created_at' => '2023-05-09 17:32:42', 'updated_at' => '2023-05-09 17:32:42', 'deleted_at' => '2023-05-09 17:55:14'],
            ['id' => 12, 'title' => 'Mechanical Egineering', 'college_id' => 1, 'created_at' => '2023-05-09 17:33:15', 'updated_at' => '2023-05-09 17:33:15', 'deleted_at' => ' NULL'],
            ['id' => 13, 'title' => 'Water Resource ad Irrigation Engineering', 'college_id' => 1, 'created_at' => '2023-05-09 17:33:48', 'updated_at' => '2023-05-09 17:33:48', 'deleted_at' => ' NULL'],
            ['id' => 14, 'title' => 'Surveying Engineering', 'college_id' => 1, 'created_at' => '2023-05-09 17:34:17', 'updated_at' => '2023-05-09 17:34:17', 'deleted_at' => ' NULL'],
            ['id' => 15, 'title' => 'Construction Technology and Management', 'college_id' => 1, 'created_at' => '2023-05-09 17:35:11', 'updated_at' => '2023-05-09 17:35:11', 'deleted_at' => ' NULL'],
            ['id' => 16, 'title' => 'Engineering Drawing and Design', 'college_id' => 1, 'created_at' => '2023-05-09 17:35:50', 'updated_at' => '2023-05-09 17:35:50', 'deleted_at' => ' NULL'],
            ['id' => 17, 'title' => 'Statistics', 'college_id' => 1, 'created_at' => '2023-05-09 17:36:23', 'updated_at' => '2023-05-09 17:36:23', 'deleted_at' => ' NULL'],
            ['id' => 18, 'title' => 'Physics', 'college_id' => 1, 'created_at' => '2023-05-09 17:36:54', 'updated_at' => '2023-05-09 17:36:54', 'deleted_at' => ' NULL'],
            ['id' => 19, 'title' => 'Chemistry', 'college_id' => 1, 'created_at' => '2023-05-09 17:37:19', 'updated_at' => '2023-05-09 17:37:19', 'deleted_at' => ' NULL'],
            ['id' => 20, 'title' => 'Biology', 'college_id' => 1, 'created_at' => '2023-05-09 17:37:36', 'updated_at' => '2023-05-09 17:37:36', 'deleted_at' => ' NULL'],
            ['id' => 21, 'title' => 'Environmental Science', 'college_id' => 1, 'created_at' => '2023-05-09 17:38:26', 'updated_at' => '2023-05-09 17:38:26', 'deleted_at' => ' NULL'],
            ['id' => 22, 'title' => 'Agricultural Economics', 'college_id' => 1, 'created_at' => '2023-05-09 17:39:34', 'updated_at' => '2023-05-09 17:39:34', 'deleted_at' => ' NULL'],
            ['id' => 23, 'title' => 'Forestry', 'college_id' => 1, 'created_at' => '2023-05-09 17:39:48', 'updated_at' => '2023-05-09 17:39:48', 'deleted_at' => ' NULL'],
            ['id' => 24, 'title' => 'Plant Science', 'college_id' => 1, 'created_at' => '2023-05-09 17:40:05', 'updated_at' => '2023-05-09 17:40:05', 'deleted_at' => ' NULL'],
            ['id' => 25, 'title' => 'Biodiversity Conservation and Ecotourism', 'college_id' => 1, 'created_at' => '2023-05-09 17:40:49', 'updated_at' => '2023-05-09 17:40:49', 'deleted_at' => ' NULL'],
            ['id' => 26, 'title' => 'Natural Resource Management', 'college_id' => 1, 'created_at' => '2023-05-09 17:41:20', 'updated_at' => '2023-05-09 17:41:20', 'deleted_at' => ' NULL'],
            ['id' => 27, 'title' => 'Rural Development and Agricultural Extension', 'college_id' => 1, 'created_at' => '2023-05-09 17:42:16', 'updated_at' => '2023-05-09 17:42:16', 'deleted_at' => ' NULL'],
            ['id' => 28, 'title' => 'Animal and Range Science', 'college_id' => 1, 'created_at' => '2023-05-09 17:42:41', 'updated_at' => '2023-05-09 17:42:41', 'deleted_at' => ' NULL'],
            ['id' => 29, 'title' => 'Medicine', 'college_id' => 1, 'created_at' => '2023-05-09 17:46:16', 'updated_at' => '2023-05-09 17:46:16', 'deleted_at' => ' NULL'],
            ['id' => 30, 'title' => 'Pharmacy', 'college_id' => 1, 'created_at' => '2023-05-09 17:46:30', 'updated_at' => '2023-05-09 17:46:30', 'deleted_at' => ' NULL'],
            ['id' => 31, 'title' => 'Nursing', 'college_id' => 1, 'created_at' => '2023-05-09 17:52:41', 'updated_at' => '2023-05-09 17:52:41', 'deleted_at' => ' NULL'],
            ['id' => 32, 'title' => 'Midwifery', 'college_id' => 1, 'created_at' => '2023-05-09 17:52:59', 'updated_at' => '2023-05-09 17:52:59', 'deleted_at' => ' NULL'],
            ['id' => 33, 'title' => 'Public Health officer', 'college_id' => 1, 'created_at' => '2023-05-09 17:53:15', 'updated_at' => '2023-05-09 17:53:15', 'deleted_at' => ' NULL'],
            ['id' => 34, 'title' => 'Afaan Oromo and Literature', 'college_id' => 1, 'created_at' => '2023-05-09 17:54:08', 'updated_at' => '2023-05-09 17:54:08', 'deleted_at' => ' NULL'],
            ['id' => 35, 'title' => 'Amharic Language and Literature', 'college_id' => 1, 'created_at' => '2023-05-09 17:54:35', 'updated_at' => '2023-05-09 17:54:35', 'deleted_at' => ' NULL'],
            ['id' => 36, 'title' => 'Civics and Ethical Education', 'college_id' => 1, 'created_at' => '2023-05-09 17:55:14', 'updated_at' => '2023-05-09 17:55:14', 'deleted_at' => '2023-05-09 17:55:14'],
            ['id' => 37, 'title' => 'English Language and Literature ', 'college_id' => 1, 'created_at' => '2023-05-09 17:55:52', 'updated_at' => '2023-05-09 17:55:52', 'deleted_at' => ' NULL'],
            ['id' => 38, 'title' => 'Sociology', 'college_id' => 1, 'created_at' => '2023-05-09 17:56:07', 'updated_at' => '2023-05-09 17:56:07', 'deleted_at' => ' NULL'],
            ['id' => 39, 'title' => 'Geography and Environmental Study', 'college_id' => 1, 'created_at' => '2023-05-09 17:57:13', 'updated_at' => '2023-05-09 17:57:13', 'deleted_at' => ' NULL'],
            ['id' => 40, 'title' => 'History and Heritage Management', 'college_id' => 1, 'created_at' => '2023-05-09 17:57:48', 'updated_at' => '2023-05-09 17:57:48', 'deleted_at' => ' NULL'],
            ['id' => 41, 'title' => 'Journalism and Communication', 'college_id' => 1, 'created_at' => '2023-05-09 17:58:32', 'updated_at' => '2023-05-09 17:58:32', 'deleted_at' => ' NULL'],
            ['id' => 42, 'title' => 'Law', 'college_id' => 1, 'created_at' => '2023-05-09 17:59:02', 'updated_at' => '2023-05-09 17:59:02', 'deleted_at' => ' NULL'],
            ['id' => 43, 'title' => 'Adult Education and Community Development', 'college_id' => 1, 'created_at' => '2023-05-09 18:01:05', 'updated_at' => '2023-05-09 18:01:05', 'deleted_at' => ' NULL'],
            ['id' => 44, 'title' => 'Educational Planning and Manegment ', 'college_id' => 1, 'created_at' => '2023-05-09 18:02:20', 'updated_at' => '2023-05-09 18:02:20', 'deleted_at' => ' NULL'],
            ['id' => 45, 'title' => 'Psychology', 'college_id' => 1, 'created_at' => '2023-05-09 18:03:28', 'updated_at' => '2023-05-09 18:03:28', 'deleted_at' => ' NULL'],
            ['id' => 46, 'title' => 'Medical Laboratory', 'college_id' => 11, 'created_at' => '2023-05-09 18:08:46', 'updated_at' => '2023-05-09 18:08:46', 'deleted_at' => ' NULL'],
            ['id' => 47, 'title' => 'Gynecology ', 'college_id' => 11, 'created_at' => '2023-05-10 06:14:33', 'updated_at' => '2023-05-10 06:14:33', 'deleted_at' => ' NULL'],
            ['id' => 48, 'title' => 'English', 'college_id' => 13, 'created_at' => '2023-05-10 11:15:14', 'updated_at' => '2023-05-10 11:15:14', 'deleted_at' => ' NULL'],
            ['id' => 49, 'title' => 'Tourism Managment', 'college_id' => 9, 'created_at' => '2023-05-10 11:19:30', 'updated_at' => '2023-05-10 11:19:30', 'deleted_at' => ' NULL'],
            ['id' => 50, 'title' => 'Accounting', 'college_id' => 9, 'created_at' => '2023-05-10 11:19:45', 'updated_at' => '2023-05-10 11:19:45', 'deleted_at' => ' NULL'],
            ['id' => 51, 'title' => 'Electrical and Computer Engineering', 'college_id' => 2, 'created_at' => '2023-05-10 11:21:25', 'updated_at' => '2023-05-10 11:21:25', 'deleted_at' => ' NULL'],
            ['id' => 52, 'title' => 'Civics and Ethical Studies', 'college_id' => 5, 'created_at' => '2023-05-10 11:30:00', 'updated_at' => '2023-05-10 11:30:00', 'deleted_at' => ' NULL'],
            ['id' => 57, 'title' => '_GAT Graduate Admission Test ', 'college_id' => 1, 'created_at' => ' NULL', 'updated_at' => ' NULL', 'deleted_at' => ' NULL'],
            ['id' => 54, 'title' => 'DBMS COC', 'college_id' => 1, 'created_at' => ' NULL', 'updated_at' => ' NULL', 'deleted_at' => ' NULL'],
            ['id' => 55, 'title' => 'Horticulture', 'college_id' => 4, 'created_at' => ' NULL', 'updated_at' => ' NULL', 'deleted_at' => ' NULL'],
            ['id' => 56, 'title' => 'Life Long Learning And Community Development', 'college_id' => 2, 'created_at' => ' NULL', 'updated_at' => ' NULL', 'deleted_at' => ' NULL'],
            ['id' => 58, 'title' => 'Developmental Economics', 'college_id' => 1, 'created_at' => ' NULL', 'updated_at' => ' NULL', 'deleted_at' => ' NULL'],
            ['id' => 59, 'title' => 'Chemical Engineering', 'college_id' => '', 'created_at' => ' NULL', 'updated_at' => ' NULL', 'deleted_at' => ' NULL'],
            ['id' => 60, 'title' => 'G12_Mathematics', 'college_id' => 111, 'created_at' => '2025-03-02 19:04:24', 'updated_at' => '2025-03-01 19:04:24', 'deleted_at' => ' NULL'],
            ['id' => 61, 'title' => 'G12_Biology', 'college_id' => 111, 'created_at' => '2025-03-09 18:23:57', 'updated_at' => '2025-03-09 18:23:57', 'deleted_at' => ' NULL'],
            ['id' => 62, 'title' => 'G12_English', 'college_id' => 111, 'created_at' => '2025-03-02 19:04:24', 'updated_at' => ' NULL', 'deleted_at' => ' NULL'],
            ['id' => 63, 'title' => 'G12_Chemistry', 'college_id' => 111, 'created_at' => ' NULL', 'updated_at' => ' NULL', 'deleted_at' => ' NULL'],
            ['id' => 64, 'title' => 'G12_Physics', 'college_id' => 111, 'created_at' => ' NULL', 'updated_at' => ' NULL', 'deleted_at' => ' NULL'],
            ['id' => 65, 'title' => 'G12_History', 'college_id' => 111, 'created_at' => ' NULL', 'updated_at' => ' NULL', 'deleted_at' => ' NULL'],
            ['id' => 66, 'title' => 'G12_Economics', 'college_id' => 111, 'created_at' => ' NULL', 'updated_at' => ' NULL', 'deleted_at' => ' NULL'],
            ['id' => 67, 'title' => 'G12_Geography', 'college_id' => 111, 'created_at' => ' NULL', 'updated_at' => ' NULL', 'deleted_at' => ' NULL'],
            ['id' => 68, 'title' => 'EUEE', 'college_id' => 111, 'created_at' => ' NULL', 'updated_at' => ' NULL', 'deleted_at' => ' NULL'],
            ['id' => 69, 'title' => 'G12_Apptitude', 'college_id' => 111, 'created_at' => '2025-03-02 19:04:24', 'updated_at' => '2025-03-01 19:04:24', 'deleted_at' => ' NULL'],
            ['id' => 70, 'title' => '.', 'college_id' => '', 'created_at' => ' NULL', 'updated_at' => ' NULL', 'deleted_at' => '2025-12-17 16:27:20'],
        ];
        DB::table('departments')->insertOrIgnore($data);
    }

}
