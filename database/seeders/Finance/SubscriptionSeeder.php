<?php

namespace Database\Seeders\Finance;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubscriptionSeeder extends Seeder
{
    public function run(): void
    {
<<<<<<< HEAD
        $data = [
            ['id' => '1', 'user_id' => '3', 'plan_id' => '2', 'start_date' => '2026-03-23 20:49:55', 'end_date' => '2027-03-23 20:49:55', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:55', 'updated_at' => '2026-04-25 03:49:55', 'deleted_at' => null],
            ['id' => '2', 'user_id' => '64', 'plan_id' => '2', 'start_date' => '2026-04-12 20:49:55', 'end_date' => '2027-04-12 20:49:55', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:55', 'updated_at' => '2026-04-25 03:49:55', 'deleted_at' => null],
            ['id' => '3', 'user_id' => '65', 'plan_id' => '2', 'start_date' => '2026-04-11 20:49:56', 'end_date' => '2027-04-11 20:49:56', 'status' => 'expired', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => '4', 'user_id' => '66', 'plan_id' => '2', 'start_date' => '2026-01-30 20:49:56', 'end_date' => '2027-01-30 20:49:56', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => '5', 'user_id' => '67', 'plan_id' => '2', 'start_date' => '2026-02-12 20:49:56', 'end_date' => '2027-02-12 20:49:56', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => '6', 'user_id' => '78', 'plan_id' => '2', 'start_date' => '2026-04-21 20:49:56', 'end_date' => '2027-04-21 20:49:56', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => '7', 'user_id' => '79', 'plan_id' => '2', 'start_date' => '2026-03-20 20:49:56', 'end_date' => '2027-03-20 20:49:56', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => '8', 'user_id' => '80', 'plan_id' => '2', 'start_date' => '2026-01-26 20:49:56', 'end_date' => '2027-01-26 20:49:56', 'status' => 'cancelled', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => '9', 'user_id' => '81', 'plan_id' => '2', 'start_date' => '2026-02-10 20:49:56', 'end_date' => '2027-02-10 20:49:56', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => '10', 'user_id' => '82', 'plan_id' => '2', 'start_date' => '2026-04-10 20:49:56', 'end_date' => '2027-04-10 20:49:56', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => '11', 'user_id' => '83', 'plan_id' => '2', 'start_date' => '2026-03-25 20:49:56', 'end_date' => '2027-03-25 20:49:56', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => '12', 'user_id' => '84', 'plan_id' => '2', 'start_date' => '2026-03-09 20:49:56', 'end_date' => '2027-03-09 20:49:56', 'status' => 'cancelled', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => '13', 'user_id' => '85', 'plan_id' => '2', 'start_date' => '2026-03-01 20:49:56', 'end_date' => '2027-03-01 20:49:56', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => '14', 'user_id' => '86', 'plan_id' => '2', 'start_date' => '2026-01-27 20:49:56', 'end_date' => '2027-01-27 20:49:56', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => '15', 'user_id' => '87', 'plan_id' => '2', 'start_date' => '2026-04-04 20:49:57', 'end_date' => '2027-04-04 20:49:57', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:57', 'updated_at' => '2026-04-25 03:49:57', 'deleted_at' => null],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('subscriptions')->insert($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'subscriptions'.");
    }
=======
        DB::table('subscriptions')->truncate();
        $this->seedPart1();
    }

    private function seedPart1(): void
    {
        $data = [
            ['id' => 1, 'user_id' => 3, 'plan_id' => 2, 'start_date' => '2026-03-23 20:49:55', 'end_date' => '2027-03-23 20:49:55', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:55', 'updated_at' => '2026-04-25 03:49:55', 'deleted_at' => null],
            ['id' => 2, 'user_id' => 64, 'plan_id' => 2, 'start_date' => '2026-04-12 20:49:55', 'end_date' => '2027-04-12 20:49:55', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:55', 'updated_at' => '2026-04-25 03:49:55', 'deleted_at' => null],
            ['id' => 3, 'user_id' => 65, 'plan_id' => 2, 'start_date' => '2026-04-11 20:49:56', 'end_date' => '2027-04-11 20:49:56', 'status' => 'expired', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => 4, 'user_id' => 66, 'plan_id' => 2, 'start_date' => '2026-01-30 20:49:56', 'end_date' => '2027-01-30 20:49:56', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => 5, 'user_id' => 67, 'plan_id' => 2, 'start_date' => '2026-02-12 20:49:56', 'end_date' => '2027-02-12 20:49:56', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => 6, 'user_id' => 78, 'plan_id' => 2, 'start_date' => '2026-04-21 20:49:56', 'end_date' => '2027-04-21 20:49:56', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => 7, 'user_id' => 79, 'plan_id' => 2, 'start_date' => '2026-03-20 20:49:56', 'end_date' => '2027-03-20 20:49:56', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => 8, 'user_id' => 80, 'plan_id' => 2, 'start_date' => '2026-01-26 20:49:56', 'end_date' => '2027-01-26 20:49:56', 'status' => 'cancelled', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => 9, 'user_id' => 81, 'plan_id' => 2, 'start_date' => '2026-02-10 20:49:56', 'end_date' => '2027-02-10 20:49:56', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => 10, 'user_id' => 82, 'plan_id' => 2, 'start_date' => '2026-04-10 20:49:56', 'end_date' => '2027-04-10 20:49:56', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => 11, 'user_id' => 83, 'plan_id' => 2, 'start_date' => '2026-03-25 20:49:56', 'end_date' => '2027-03-25 20:49:56', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => 12, 'user_id' => 84, 'plan_id' => 2, 'start_date' => '2026-03-09 20:49:56', 'end_date' => '2027-03-09 20:49:56', 'status' => 'cancelled', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => 13, 'user_id' => 85, 'plan_id' => 2, 'start_date' => '2026-03-01 20:49:56', 'end_date' => '2027-03-01 20:49:56', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => 14, 'user_id' => 86, 'plan_id' => 2, 'start_date' => '2026-01-27 20:49:56', 'end_date' => '2027-01-27 20:49:56', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:56', 'updated_at' => '2026-04-25 03:49:56', 'deleted_at' => null],
            ['id' => 15, 'user_id' => 87, 'plan_id' => 2, 'start_date' => '2026-04-04 20:49:57', 'end_date' => '2027-04-04 20:49:57', 'status' => 'active', 'source' => 'payment', 'created_by' => null, 'created_at' => '2026-04-25 03:49:57', 'updated_at' => '2026-04-25 03:49:57', 'deleted_at' => null],
        ];

        DB::table('subscriptions')->insertOrIgnore($data);
    }

>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
}
