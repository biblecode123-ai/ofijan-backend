<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EnrolledStudentsSeeder extends Seeder
{
            public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('enrolled_students')->truncate();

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
            ['id' => 1, 'name' => 'mil', 'institution_id' => 123456, 'exam_id' => 236, 'section' => 'B', 'exam_password' => 123, 'submitted' =>  0, 'mac_address' => null, 'enrollment_time' => '2025-02-14 02:01:28', 'created_at' => '2025-02-14 02:01:28', 'updated_at' => '2025-02-14 02:01:28'],
            ['id' => 2, 'name' => 'sdfs', 'institution_id' => 5253, 'exam_id' => 235, 'section' => 'E', 'exam_password' => 123456, 'submitted' =>  0, 'mac_address' => null, 'enrollment_time' => '2025-02-14 02:20:20', 'created_at' => '2025-02-14 02:20:20', 'updated_at' => '2025-02-14 02:20:20'],
            ['id' => 3, 'name' => 'jhj', 'institution_id' => 67, 'exam_id' => 235, 'section' => 'B', 'exam_password' => 123456, 'submitted' =>  1, 'mac_address' => null, 'enrollment_time' => '2025-02-14 02:50:02', 'created_at' => '2025-02-14 02:50:02', 'updated_at' => '2025-02-23 13:56:31'],
            ['id' => 4, 'name' => 'hi', 'institution_id' => 45, 'exam_id' => 235, 'section' => 'C', 'exam_password' => 123456, 'submitted' =>  0, 'mac_address' => null, 'enrollment_time' => '2025-02-14 03:18:43', 'created_at' => '2025-02-14 03:18:43', 'updated_at' => '2025-02-14 03:18:43'],
            ['id' => 5, 'name' => 'test', 'institution_id' => 12, 'exam_id' => 235, 'section' => 'B', 'exam_password' => 123456, 'submitted' =>  0, 'mac_address' => null, 'enrollment_time' => '2025-02-14 03:24:32', 'created_at' => '2025-02-14 03:24:32', 'updated_at' => '2025-02-14 03:24:32'],
            ['id' => 6, 'name' => 'Million Sime', 'institution_id' => 1212, 'exam_id' => 235, 'section' => 'A', 'exam_password' => 123456, 'submitted' =>  0, 'mac_address' => null, 'enrollment_time' => '2025-02-23 07:58:04', 'created_at' => '2025-02-23 07:58:04', 'updated_at' => '2025-02-23 07:58:04'],
            ['id' => 7, 'name' => 'dgfdfg', 'institution_id' => 'DGFDFGDFGD', 'exam_id' => 235, 'section' => 'B', 'exam_password' => 123456, 'submitted' =>  0, 'mac_address' => null, 'enrollment_time' => '2025-02-23 08:14:53', 'created_at' => '2025-02-23 08:14:53', 'updated_at' => '2025-02-23 08:14:53'],
            ['id' => 8, 'name' => 'KEBEDE', 'institution_id' => 'GUTA', 'exam_id' => 235, 'section' => 'B', 'exam_password' => 123456, 'submitted' =>  0, 'mac_address' => null, 'enrollment_time' => '2025-02-23 08:32:26', 'created_at' => '2025-02-23 08:32:26', 'updated_at' => '2025-02-23 08:32:26'],
            ['id' => 9, 'name' => 'fdsfsd', 'institution_id' => 'SFSDFS', 'exam_id' => 235, 'section' => 'B', 'exam_password' => 123456, 'submitted' =>  0, 'mac_address' => null, 'enrollment_time' => '2025-02-23 12:01:59', 'created_at' => '2025-02-23 12:01:59', 'updated_at' => '2025-02-23 12:01:59'],
            ['id' => 10, 'name' => 'mil', 'institution_id' => '123RR', 'exam_id' => 235, 'section' => 'C', 'exam_password' => 123456, 'submitted' =>  0, 'mac_address' => null, 'enrollment_time' => '2025-02-23 13:28:45', 'created_at' => '2025-02-23 13:28:45', 'updated_at' => '2025-02-23 13:28:45'],
            ['id' => 11, 'name' => 'werkalemahu abduljebar gobeze', 'institution_id' => 'UGR/12345/12', 'exam_id' => 235, 'section' => 1, 'exam_password' => 123456, 'submitted' =>  1, 'mac_address' => null, 'enrollment_time' => '2025-02-23 14:33:57', 'created_at' => '2025-02-23 14:33:57', 'updated_at' => '2025-02-23 15:17:02'],
        ];
        DB::table('enrolled_students')->insertOrIgnore($data);
    }

}
