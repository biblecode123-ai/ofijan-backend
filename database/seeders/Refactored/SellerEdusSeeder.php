<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SellerEdusSeeder extends Seeder
{
        public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('seller_edus')->truncate();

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
            ['id' => 1, 'edulevel' => 'dfbgdgdfgdfgdf', 'degreelevel' => 'Msc', 'attended' =>  3, 'gpa' =>  3.00, 'start_date' => '2023-12-03 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'dgff', 'user_id' =>  3, 'created_at' => '2023-12-19 07:58:21', 'updated_at' => '2023-12-19 07:58:21'],
            ['id' => 2, 'edulevel' => 'dfbgdgdfgdfgdf', 'degreelevel' => 'Msc', 'attended' =>  3, 'gpa' =>  3.00, 'start_date' => '2023-12-03 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'dgff', 'user_id' =>  3, 'created_at' => '2023-12-19 07:58:24', 'updated_at' => '2023-12-19 07:58:24'],
            ['id' => 3, 'edulevel' => 'dfbgdgdfgdfgdf', 'degreelevel' => 'Msc', 'attended' =>  3, 'gpa' =>  3.00, 'start_date' => '2023-12-03 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'dgff', 'user_id' =>  3, 'created_at' => '2023-12-19 07:58:25', 'updated_at' => '2023-12-19 07:58:25'],
            ['id' => 4, 'edulevel' => 'dfbgdgdfgdfgdf', 'degreelevel' => 'Msc', 'attended' =>  3, 'gpa' =>  3.00, 'start_date' => '2023-12-03 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'dgff', 'user_id' =>  3, 'created_at' => '2023-12-19 08:03:50', 'updated_at' => '2023-12-19 08:03:50'],
            ['id' => 5, 'edulevel' => 'dfbgdgdfgdfgdf', 'degreelevel' => 'Msc', 'attended' =>  3, 'gpa' =>  3.00, 'start_date' => '2023-12-03 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'dgff', 'user_id' =>  3, 'created_at' => '2023-12-19 08:03:54', 'updated_at' => '2023-12-19 08:03:54'],
            ['id' => 6, 'edulevel' => 'dfbgdgdfgdfgdf', 'degreelevel' => 'Msc', 'attended' =>  3, 'gpa' =>  3.00, 'start_date' => '2023-12-03 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'dgff', 'user_id' =>  3, 'created_at' => '2023-12-19 08:03:55', 'updated_at' => '2023-12-19 08:03:55'],
            ['id' => 7, 'edulevel' => 'dfbgdgdfgdfgdf', 'degreelevel' => 'Msc', 'attended' =>  3, 'gpa' =>  3.00, 'start_date' => '2023-12-03 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'dgff', 'user_id' =>  3, 'created_at' => '2023-12-19 08:03:56', 'updated_at' => '2023-12-19 08:03:56'],
            ['id' => 8, 'edulevel' => 'dfbgdgdfgdfgdf', 'degreelevel' => 'Msc', 'attended' =>  3, 'gpa' =>  3.00, 'start_date' => '2023-12-03 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'dgff', 'user_id' =>  3, 'created_at' => '2023-12-19 08:03:57', 'updated_at' => '2023-12-19 08:03:57'],
            ['id' => 9, 'edulevel' => 'dfbgdgdfgdfgdf', 'degreelevel' => 'Msc', 'attended' =>  3, 'gpa' =>  3.00, 'start_date' => '2023-12-03 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'dgff', 'user_id' =>  3, 'created_at' => '2023-12-19 08:03:57', 'updated_at' => '2023-12-19 08:03:57'],
            ['id' => 10, 'edulevel' => 'dfbgdgdfgdfgdf', 'degreelevel' => 'Msc', 'attended' =>  3, 'gpa' =>  3.00, 'start_date' => '2023-12-03 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'dgff', 'user_id' =>  3, 'created_at' => '2023-12-19 08:03:57', 'updated_at' => '2023-12-19 08:03:57'],
            ['id' => 11, 'edulevel' => 'dfbgdgdfgdfgdf', 'degreelevel' => 'Msc', 'attended' =>  3, 'gpa' =>  3.00, 'start_date' => '2023-12-03 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'dgff', 'user_id' =>  3, 'created_at' => '2023-12-19 08:03:57', 'updated_at' => '2023-12-19 08:03:57'],
            ['id' => 12, 'edulevel' => 'dfbgdgdfgdfgdf', 'degreelevel' => 'Msc', 'attended' =>  3, 'gpa' =>  3.00, 'start_date' => '2023-12-03 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'dgff', 'user_id' =>  3, 'created_at' => '2023-12-19 08:03:57', 'updated_at' => '2023-12-19 08:03:57'],
            ['id' => 13, 'edulevel' => 'dfbgdgdfgdfgdf', 'degreelevel' => 'Msc', 'attended' =>  3, 'gpa' =>  3.00, 'start_date' => '2023-12-03 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'dgff', 'user_id' =>  3, 'created_at' => '2023-12-19 08:03:58', 'updated_at' => '2023-12-19 08:03:58'],
            ['id' => 14, 'edulevel' => 'dfbgdgdfgdfgdf', 'degreelevel' => 'Msc', 'attended' =>  3, 'gpa' =>  3.00, 'start_date' => '2023-12-03 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'dgff', 'user_id' =>  3, 'created_at' => '2023-12-19 08:03:58', 'updated_at' => '2023-12-19 08:03:58'],
            ['id' => 15, 'edulevel' => 'dfbgdgdfgdfgdf', 'degreelevel' => 'Msc', 'attended' =>  3, 'gpa' =>  3.00, 'start_date' => '2023-12-03 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'dgff', 'user_id' =>  3, 'created_at' => '2023-12-19 08:03:58', 'updated_at' => '2023-12-19 08:03:58'],
            ['id' => 16, 'edulevel' => 'dfbgdgdfgdfgdf', 'degreelevel' => 'Msc', 'attended' =>  3, 'gpa' =>  3.00, 'start_date' => '2023-12-03 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'dgff', 'user_id' =>  3, 'created_at' => '2023-12-19 08:03:58', 'updated_at' => '2023-12-19 08:03:58'],
            ['id' => 17, 'edulevel' => 'dfbgdgdfgdfgdf', 'degreelevel' => 'Msc', 'attended' =>  3, 'gpa' =>  3.00, 'start_date' => '2023-12-03 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'dgff', 'user_id' =>  3, 'created_at' => '2023-12-19 08:03:58', 'updated_at' => '2023-12-19 08:03:58'],
            ['id' => 18, 'edulevel' => 'dfbgdgdfgdfgdf', 'degreelevel' => 'Msc', 'attended' =>  3, 'gpa' =>  3.00, 'start_date' => '2023-12-03 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'dgff', 'user_id' =>  3, 'created_at' => '2023-12-19 08:03:59', 'updated_at' => '2023-12-19 08:03:59'],
            ['id' => 19, 'edulevel' => 'fgdfhg', 'degreelevel' => 'Msc', 'attended' =>  5, 'gpa' =>  3.00, 'start_date' => '2023-12-19 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'fhhgf', 'user_id' =>  3, 'created_at' => '2023-12-19 11:19:28', 'updated_at' => '2023-12-19 11:19:28'],
            ['id' => 20, 'edulevel' => 'fgdfhg', 'degreelevel' => 'Msc', 'attended' =>  5, 'gpa' =>  3.00, 'start_date' => '2023-12-19 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'fhhgf', 'user_id' =>  3, 'created_at' => '2023-12-19 11:21:32', 'updated_at' => '2023-12-19 11:21:32'],
            ['id' => 21, 'edulevel' => 'rsdbfsfb', 'degreelevel' => 'Msc', 'attended' =>  3, 'gpa' =>  3.00, 'start_date' => '2023-10-24 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'dfhfgdf', 'user_id' =>  3, 'created_at' => '2023-12-19 11:24:06', 'updated_at' => '2023-12-19 11:24:06'],
            ['id' => 22, 'edulevel' => 'fgdg', 'degreelevel' => 'Msc', 'attended' =>  3, 'gpa' =>  4.00, 'start_date' => '2023-10-25 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'rgfds', 'user_id' =>  3, 'created_at' => '2023-12-19 11:24:52', 'updated_at' => '2023-12-19 11:24:52'],
            ['id' => 23, 'edulevel' => 'dgfdf', 'degreelevel' => 'Msc', 'attended' =>  3, 'gpa' =>  2.00, 'start_date' => '2023-10-25 00:00:00', 'end_date' => '2023-12-19 00:00:00', 'university' => 'ggdgfgf', 'user_id' =>  3, 'created_at' => '2023-12-19 11:28:38', 'updated_at' => '2023-12-19 11:28:38'],
        ];
        DB::table('seller_edus')->insertOrIgnore($data);
    }

}
