<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PurchasesSeeder extends Seeder
{
            public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('purchases')->truncate();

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
            ['id' => 1, 'user_id' =>  34, 'item_id' =>  34, 'created_at' => '2023-11-09 10:50:35', 'updated_at' => '2023-11-09 10:50:35'],
            ['id' => 2, 'user_id' =>  1, 'item_id' =>  16, 'created_at' => '2023-11-09 10:53:09', 'updated_at' => '2023-11-09 10:53:09'],
            ['id' => 3, 'user_id' =>  1, 'item_id' =>  11, 'created_at' => '2023-11-09 10:58:26', 'updated_at' => '2023-11-09 10:58:26'],
            ['id' => 4, 'user_id' =>  1, 'item_id' =>  82, 'created_at' => '2023-11-09 11:15:53', 'updated_at' => '2023-11-09 11:15:53'],
            ['id' => 5, 'user_id' =>  1, 'item_id' =>  4, 'created_at' => '2023-11-10 08:29:01', 'updated_at' => '2023-11-10 08:29:01'],
            ['id' => 6, 'user_id' =>  1, 'item_id' =>  88, 'created_at' => '2023-11-10 10:21:56', 'updated_at' => '2023-11-10 10:21:56'],
            ['id' => 7, 'user_id' =>  1, 'item_id' =>  21, 'created_at' => '2023-11-11 05:27:29', 'updated_at' => '2023-11-11 05:27:29'],
        ];
        DB::table('purchases')->insertOrIgnore($data);
    }

}
