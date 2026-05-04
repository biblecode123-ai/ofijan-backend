<?php

namespace Database\Seeders\Finance;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubscriptionPaymentSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => '1', 'user_id' => '3', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_2.jpg', 'status' => 'rejected', 'admin_id' => '1', 'created_at' => '2026-04-17 03:49:57', 'updated_at' => '2026-04-09 03:49:57', 'deleted_at' => null],
            ['id' => '2', 'user_id' => '64', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_1.jpg', 'status' => 'rejected', 'admin_id' => '1', 'created_at' => '2026-03-01 04:49:57', 'updated_at' => '2026-04-05 03:49:57', 'deleted_at' => null],
            ['id' => '3', 'user_id' => '65', 'plan_id' => '2', 'amount' => '200.00', 'screenshot' => 'screenshots/payments/sample_payment_3.jpg', 'status' => 'pending', 'admin_id' => null, 'created_at' => '2026-03-23 03:49:57', 'updated_at' => '2026-04-06 03:49:57', 'deleted_at' => null],
            ['id' => '4', 'user_id' => '66', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_4.jpg', 'status' => 'approved', 'admin_id' => '1', 'created_at' => '2026-04-22 03:49:57', 'updated_at' => '2026-04-17 03:49:57', 'deleted_at' => null],
            ['id' => '5', 'user_id' => '67', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_2.jpg', 'status' => 'approved', 'admin_id' => '1', 'created_at' => '2026-03-14 03:49:57', 'updated_at' => '2026-04-24 03:49:57', 'deleted_at' => null],
            ['id' => '6', 'user_id' => '78', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_4.jpg', 'status' => 'pending', 'admin_id' => null, 'created_at' => '2026-04-18 03:49:57', 'updated_at' => '2026-04-06 03:49:57', 'deleted_at' => null],
            ['id' => '7', 'user_id' => '79', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_2.jpg', 'status' => 'approved', 'admin_id' => '1', 'created_at' => '2026-03-20 03:49:57', 'updated_at' => '2026-04-22 03:49:57', 'deleted_at' => null],
            ['id' => '8', 'user_id' => '80', 'plan_id' => '2', 'amount' => '200.00', 'screenshot' => 'screenshots/payments/sample_payment_1.jpg', 'status' => 'approved', 'admin_id' => '1', 'created_at' => '2026-03-27 03:49:57', 'updated_at' => '2026-03-26 03:49:57', 'deleted_at' => null],
            ['id' => '9', 'user_id' => '81', 'plan_id' => '2', 'amount' => '200.00', 'screenshot' => 'screenshots/payments/sample_payment_4.jpg', 'status' => 'pending', 'admin_id' => null, 'created_at' => '2026-03-08 04:49:58', 'updated_at' => '2026-03-27 03:49:58', 'deleted_at' => null],
            ['id' => '10', 'user_id' => '82', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_3.jpg', 'status' => 'approved', 'admin_id' => '1', 'created_at' => '2026-03-08 04:49:58', 'updated_at' => '2026-03-29 03:49:58', 'deleted_at' => null],
            ['id' => '11', 'user_id' => '83', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_1.jpg', 'status' => 'pending', 'admin_id' => null, 'created_at' => '2026-03-23 03:49:58', 'updated_at' => '2026-03-26 03:49:58', 'deleted_at' => null],
            ['id' => '12', 'user_id' => '84', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_1.jpg', 'status' => 'approved', 'admin_id' => '1', 'created_at' => '2026-03-13 03:49:58', 'updated_at' => '2026-04-19 03:49:58', 'deleted_at' => null],
            ['id' => '13', 'user_id' => '85', 'plan_id' => '2', 'amount' => '200.00', 'screenshot' => 'screenshots/payments/sample_payment_1.jpg', 'status' => 'approved', 'admin_id' => '1', 'created_at' => '2026-04-24 03:49:58', 'updated_at' => '2026-04-17 03:49:58', 'deleted_at' => null],
            ['id' => '14', 'user_id' => '86', 'plan_id' => '2', 'amount' => '200.00', 'screenshot' => 'screenshots/payments/sample_payment_2.jpg', 'status' => 'pending', 'admin_id' => null, 'created_at' => '2026-02-28 04:49:58', 'updated_at' => '2026-04-18 03:49:58', 'deleted_at' => null],
            ['id' => '15', 'user_id' => '87', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_3.jpg', 'status' => 'rejected', 'admin_id' => '1', 'created_at' => '2026-04-21 03:49:58', 'updated_at' => '2026-04-03 03:49:58', 'deleted_at' => null],
            ['id' => '16', 'user_id' => '88', 'plan_id' => '2', 'amount' => '200.00', 'screenshot' => 'screenshots/payments/sample_payment_3.jpg', 'status' => 'rejected', 'admin_id' => '1', 'created_at' => '2026-04-21 03:49:58', 'updated_at' => '2026-04-20 03:49:58', 'deleted_at' => null],
            ['id' => '17', 'user_id' => '89', 'plan_id' => '2', 'amount' => '200.00', 'screenshot' => 'screenshots/payments/sample_payment_4.jpg', 'status' => 'approved', 'admin_id' => '1', 'created_at' => '2026-04-13 03:49:58', 'updated_at' => '2026-04-03 03:49:58', 'deleted_at' => null],
            ['id' => '18', 'user_id' => '90', 'plan_id' => '2', 'amount' => '200.00', 'screenshot' => 'screenshots/payments/sample_payment_1.jpg', 'status' => 'rejected', 'admin_id' => '1', 'created_at' => '2026-04-04 03:49:58', 'updated_at' => '2026-03-30 03:49:58', 'deleted_at' => null],
            ['id' => '19', 'user_id' => '91', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_1.jpg', 'status' => 'approved', 'admin_id' => '1', 'created_at' => '2026-03-06 04:49:58', 'updated_at' => '2026-04-08 03:49:58', 'deleted_at' => null],
            ['id' => '20', 'user_id' => '92', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_2.jpg', 'status' => 'approved', 'admin_id' => '1', 'created_at' => '2026-03-21 03:49:58', 'updated_at' => '2026-04-22 03:49:58', 'deleted_at' => null],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
<<<<<<< HEAD
            DB::table('subscription_payments')->insert($chunk);
=======
            DB::table('subscription_payments')->insertOrIgnore($chunk);
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
        }
        $this->command->info("Seeded " . count($data) . " records into 'subscription_payments'.");
    }
}
