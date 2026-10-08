<?php

namespace Database\Seeders\Finance;

use Database\Seeders\Support\ExistingUsers;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubscriptionSeeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();
        try {
            DB::table('subscriptions')->delete();
            $this->seedPart1();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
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
            // Premium test users
            ['id' => 16, 'user_id' => 17, 'plan_id' => 2, 'start_date' => '2026-01-01 00:00:00', 'end_date' => '2026-12-31 23:59:59', 'status' => 'active', 'source' => 'admin', 'created_by' => 1, 'created_at' => '2026-01-01 00:00:00', 'updated_at' => '2026-01-01 00:00:00', 'deleted_at' => null],
            ['id' => 17, 'user_id' => 71, 'plan_id' => 2, 'start_date' => '2026-01-01 00:00:00', 'end_date' => '2026-12-31 23:59:59', 'status' => 'active', 'source' => 'admin', 'created_by' => 1, 'created_at' => '2026-01-01 00:00:00', 'updated_at' => '2026-01-01 00:00:00', 'deleted_at' => null],
            ['id' => 18, 'user_id' => 97, 'plan_id' => 2, 'start_date' => '2026-01-01 00:00:00', 'end_date' => '2026-12-31 23:59:59', 'status' => 'active', 'source' => 'admin', 'created_by' => 1, 'created_at' => '2026-01-01 00:00:00', 'updated_at' => '2026-01-01 00:00:00', 'deleted_at' => null],
            ['id' => 19, 'user_id' => 126, 'plan_id' => 2, 'start_date' => '2026-01-01 00:00:00', 'end_date' => '2026-12-31 23:59:59', 'status' => 'active', 'source' => 'admin', 'created_by' => 1, 'created_at' => '2026-01-01 00:00:00', 'updated_at' => '2026-01-01 00:00:00', 'deleted_at' => null],
            ['id' => 20, 'user_id' => 143, 'plan_id' => 2, 'start_date' => '2026-01-01 00:00:00', 'end_date' => '2026-12-31 23:59:59', 'status' => 'active', 'source' => 'admin', 'created_by' => 1, 'created_at' => '2026-01-01 00:00:00', 'updated_at' => '2026-01-01 00:00:00', 'deleted_at' => null],
        ];

        // The bulk user dump was removed — re-point the demo subscriptions at
        // the accounts that actually exist (admin, encoder, promoter).
        $data = ExistingUsers::remap($data, 'user_id', null, [], ['created_by']);
        $data = ExistingUsers::remap($data, 'created_by', null, [], ['created_by']);

        if ($data === []) {
            $this->command->warn('No users found. Skipping SubscriptionSeeder.');
            return;
        }

        DB::table('subscriptions')->insertOrIgnore($data);
    }

}
