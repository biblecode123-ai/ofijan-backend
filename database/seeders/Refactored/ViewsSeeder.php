<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ViewsSeeder extends Seeder
{
        public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('views')->truncate();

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
            ['id' => 8, 'item_id' =>  4, 'count' =>  2, 'created_at' => '2023-11-04 08:55:03', 'updated_at' => '2023-11-04 08:55:03'],
            ['id' => 7, 'item_id' =>  7, 'count' =>  26, 'created_at' => '2023-11-04 08:47:08', 'updated_at' => '2023-11-04 11:26:58'],
            ['id' => 6, 'item_id' =>  1, 'count' =>  5, 'created_at' => '2023-11-04 08:42:56', 'updated_at' => '2023-11-04 09:32:05'],
            ['id' => 5, 'item_id' =>  8, 'count' =>  23, 'created_at' => '2023-11-04 08:39:07', 'updated_at' => '2023-11-06 04:59:23'],
            ['id' => 9, 'item_id' =>  3, 'count' =>  2, 'created_at' => '2023-11-04 08:55:12', 'updated_at' => '2023-11-04 08:55:13'],
            ['id' => 10, 'item_id' =>  5, 'count' =>  1, 'created_at' => '2023-11-04 09:02:10', 'updated_at' => '2023-11-04 09:02:10'],
            ['id' => 11, 'item_id' =>  11, 'count' =>  1111111, 'created_at' => '2023-11-06 09:30:43', 'updated_at' => '2024-01-30 12:13:56'],
            ['id' => 12, 'item_id' =>  12, 'count' =>  811111111, 'created_at' => '2023-11-06 09:42:25', 'updated_at' => '2024-02-04 03:26:06'],
            ['id' => 13, 'item_id' =>  13, 'count' =>  1111111, 'created_at' => '2023-11-06 10:14:30', 'updated_at' => '2024-03-01 19:29:10'],
        ];
        DB::table('views')->insertOrIgnore($data);
    }

}
