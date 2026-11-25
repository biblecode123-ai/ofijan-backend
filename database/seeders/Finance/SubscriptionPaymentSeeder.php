<?php

namespace Database\Seeders\Finance;

use Database\Seeders\Support\ExistingUsers;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubscriptionPaymentSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => '1', 'user_id' => '3', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_2.jpg', 'status' => 'rejected', 'admin_id' => '1', 'transaction_id' => 'MANUAL-3-1001', 'payment_method' => 'Telebirr', 'created_at' => '2026-04-17 03:49:57', 'updated_at' => '2026-04-09 03:49:57', 'deleted_at' => null, 'approved_at' => null, 'admin_note' => null],
            ['id' => '2', 'user_id' => '64', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_1.jpg', 'status' => 'rejected', 'admin_id' => '1', 'transaction_id' => 'MANUAL-64-1002', 'payment_method' => 'CBE Birr', 'created_at' => '2026-03-01 04:49:57', 'updated_at' => '2026-04-05 03:49:57', 'deleted_at' => null, 'approved_at' => null, 'admin_note' => null],
            ['id' => '3', 'user_id' => '65', 'plan_id' => '2', 'amount' => '200.00', 'screenshot' => 'screenshots/payments/sample_payment_3.jpg', 'status' => 'pending', 'admin_id' => null, 'transaction_id' => 'MANUAL-65-1003', 'payment_method' => 'Telebirr', 'created_at' => '2026-03-23 03:49:57', 'updated_at' => '2026-04-06 03:49:57', 'deleted_at' => null, 'approved_at' => null, 'admin_note' => null],
            ['id' => '4', 'user_id' => '66', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_4.jpg', 'status' => 'approved', 'admin_id' => '1', 'approved_at' => '2026-04-22 10:00:00', 'transaction_id' => 'MANUAL-66-1004', 'payment_method' => 'Telebirr', 'created_at' => '2026-04-22 03:49:57', 'updated_at' => '2026-04-17 03:49:57', 'deleted_at' => null, 'admin_note' => null],
            ['id' => '5', 'user_id' => '67', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_2.jpg', 'status' => 'approved', 'admin_id' => '1', 'approved_at' => '2026-03-14 10:00:00', 'transaction_id' => 'MANUAL-67-1005', 'payment_method' => 'CBE Birr', 'created_at' => '2026-03-14 03:49:57', 'updated_at' => '2026-04-24 03:49:57', 'deleted_at' => null, 'admin_note' => null],
            ['id' => '6', 'user_id' => '78', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_4.jpg', 'status' => 'pending', 'admin_id' => null, 'transaction_id' => 'MANUAL-78-1006', 'payment_method' => 'Telebirr', 'created_at' => '2026-04-18 03:49:57', 'updated_at' => '2026-04-06 03:49:57', 'deleted_at' => null, 'approved_at' => null, 'admin_note' => null],
            ['id' => '7', 'user_id' => '79', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_2.jpg', 'status' => 'approved', 'admin_id' => '1', 'approved_at' => '2026-03-20 10:00:00', 'transaction_id' => 'MANUAL-79-1007', 'payment_method' => 'Telebirr', 'created_at' => '2026-03-20 03:49:57', 'updated_at' => '2026-04-22 03:49:57', 'deleted_at' => null, 'admin_note' => null],
            ['id' => '8', 'user_id' => '80', 'plan_id' => '2', 'amount' => '200.00', 'screenshot' => 'screenshots/payments/sample_payment_1.jpg', 'status' => 'approved', 'admin_id' => '1', 'approved_at' => '2026-03-27 10:00:00', 'transaction_id' => 'MANUAL-80-1008', 'payment_method' => 'CBE Birr', 'created_at' => '2026-03-27 03:49:57', 'updated_at' => '2026-03-26 03:49:57', 'deleted_at' => null, 'admin_note' => null],
            ['id' => '9', 'user_id' => '81', 'plan_id' => '2', 'amount' => '200.00', 'screenshot' => 'screenshots/payments/sample_payment_4.jpg', 'status' => 'pending', 'admin_id' => null, 'transaction_id' => 'MANUAL-81-1009', 'payment_method' => 'Telebirr', 'created_at' => '2026-03-08 04:49:58', 'updated_at' => '2026-03-27 03:49:58', 'deleted_at' => null, 'approved_at' => null, 'admin_note' => null],
            ['id' => '10', 'user_id' => '82', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_3.jpg', 'status' => 'approved', 'admin_id' => '1', 'approved_at' => '2026-03-08 10:00:00', 'transaction_id' => 'MANUAL-82-1010', 'payment_method' => 'Telebirr', 'created_at' => '2026-03-08 04:49:58', 'updated_at' => '2026-03-29 03:49:58', 'deleted_at' => null, 'admin_note' => null],
            ['id' => '11', 'user_id' => '83', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_1.jpg', 'status' => 'pending', 'admin_id' => null, 'transaction_id' => 'MANUAL-83-1011', 'payment_method' => 'CBE Birr', 'created_at' => '2026-03-23 03:49:58', 'updated_at' => '2026-03-26 03:49:58', 'deleted_at' => null, 'approved_at' => null, 'admin_note' => null],
            ['id' => '12', 'user_id' => '84', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_1.jpg', 'status' => 'approved', 'admin_id' => '1', 'approved_at' => '2026-03-13 10:00:00', 'transaction_id' => 'MANUAL-84-1012', 'payment_method' => 'Telebirr', 'created_at' => '2026-03-13 03:49:58', 'updated_at' => '2026-04-19 03:49:58', 'deleted_at' => null, 'admin_note' => null],
            ['id' => '13', 'user_id' => '85', 'plan_id' => '2', 'amount' => '200.00', 'screenshot' => 'screenshots/payments/sample_payment_1.jpg', 'status' => 'approved', 'admin_id' => '1', 'approved_at' => '2026-04-24 10:00:00', 'transaction_id' => 'MANUAL-85-1013', 'payment_method' => 'Telebirr', 'created_at' => '2026-04-24 03:49:58', 'updated_at' => '2026-04-17 03:49:58', 'deleted_at' => null, 'admin_note' => null],
            ['id' => '14', 'user_id' => '86', 'plan_id' => '2', 'amount' => '200.00', 'screenshot' => 'screenshots/payments/sample_payment_2.jpg', 'status' => 'pending', 'admin_id' => null, 'transaction_id' => 'MANUAL-86-1014', 'payment_method' => 'CBE Birr', 'created_at' => '2026-02-28 04:49:58', 'updated_at' => '2026-04-18 03:49:58', 'deleted_at' => null, 'approved_at' => null, 'admin_note' => null],
            ['id' => '15', 'user_id' => '87', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_3.jpg', 'status' => 'rejected', 'admin_id' => '1', 'transaction_id' => 'MANUAL-87-1015', 'payment_method' => 'Telebirr', 'created_at' => '2026-04-21 03:49:58', 'updated_at' => '2026-04-03 03:49:58', 'deleted_at' => null, 'approved_at' => null, 'admin_note' => null],
            ['id' => '16', 'user_id' => '88', 'plan_id' => '2', 'amount' => '200.00', 'screenshot' => 'screenshots/payments/sample_payment_3.jpg', 'status' => 'rejected', 'admin_id' => '1', 'transaction_id' => 'MANUAL-88-1016', 'payment_method' => 'Telebirr', 'created_at' => '2026-04-21 03:49:58', 'updated_at' => '2026-04-20 03:49:58', 'deleted_at' => null, 'approved_at' => null, 'admin_note' => null],
            ['id' => '17', 'user_id' => '89', 'plan_id' => '2', 'amount' => '200.00', 'screenshot' => 'screenshots/payments/sample_payment_4.jpg', 'status' => 'approved', 'admin_id' => '1', 'approved_at' => '2026-04-13 10:00:00', 'transaction_id' => 'MANUAL-89-1017', 'payment_method' => 'CBE Birr', 'created_at' => '2026-04-13 03:49:58', 'updated_at' => '2026-04-03 03:49:58', 'deleted_at' => null, 'admin_note' => null],
            ['id' => '18', 'user_id' => '90', 'plan_id' => '2', 'amount' => '200.00', 'screenshot' => 'screenshots/payments/sample_payment_1.jpg', 'status' => 'rejected', 'admin_id' => '1', 'transaction_id' => 'MANUAL-90-1018', 'payment_method' => 'Telebirr', 'created_at' => '2026-04-04 03:49:58', 'updated_at' => '2026-03-30 03:49:58', 'deleted_at' => null, 'approved_at' => null, 'admin_note' => null],
            ['id' => '19', 'user_id' => '91', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_1.jpg', 'status' => 'approved', 'admin_id' => '1', 'approved_at' => '2026-03-06 10:00:00', 'transaction_id' => 'MANUAL-91-1019', 'payment_method' => 'CBE Birr', 'created_at' => '2026-03-06 04:49:58', 'updated_at' => '2026-04-08 03:49:58', 'deleted_at' => null, 'admin_note' => null],
            ['id' => '20', 'user_id' => '92', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_2.jpg', 'status' => 'approved', 'admin_id' => '1', 'approved_at' => '2026-03-21 10:00:00', 'transaction_id' => 'MANUAL-92-1020', 'payment_method' => 'Telebirr', 'created_at' => '2026-03-21 03:49:58', 'updated_at' => '2026-04-22 03:49:58', 'deleted_at' => null, 'admin_note' => null],
            ['id' => '21', 'user_id' => '64', 'plan_id' => '2', 'amount' => '200.00', 'screenshot' => 'screenshots/payments/sample_payment_3.jpg', 'status' => 're_upload_requested', 'admin_id' => '1', 'admin_note' => 'Receipt is blurry, please upload a clearer image', 'transaction_id' => 'MANUAL-64-1021', 'payment_method' => 'Telebirr', 'created_at' => '2026-05-01 08:30:00', 'updated_at' => '2026-05-02 14:00:00', 'deleted_at' => null, 'approved_at' => null],
            ['id' => '22', 'user_id' => '78', 'plan_id' => '2', 'amount' => '200.00', 'screenshot' => 'screenshots/payments/sample_payment_4.jpg', 'status' => 're_upload_requested', 'admin_id' => '1', 'admin_note' => 'Please upload the full receipt, only partial screenshot received', 'transaction_id' => 'MANUAL-78-1022', 'payment_method' => 'CBE Birr', 'created_at' => '2026-05-03 10:15:00', 'updated_at' => '2026-05-04 09:00:00', 'deleted_at' => null, 'approved_at' => null],
            ['id' => '23', 'user_id' => '83', 'plan_id' => '1', 'amount' => '0.00', 'screenshot' => 'screenshots/payments/sample_payment_1.jpg', 'status' => 're_upload_requested', 'admin_id' => '1', 'admin_note' => 'Wrong amount shown in receipt', 'transaction_id' => 'MANUAL-83-1023', 'payment_method' => 'Telebirr', 'created_at' => '2026-05-05 11:00:00', 'updated_at' => '2026-05-06 16:30:00', 'deleted_at' => null, 'approved_at' => null],
        ];

        // The bulk user dump was removed — re-point the demo payments at the
        // accounts that actually exist (admin approves as the first user).
        $data = ExistingUsers::remap($data, 'user_id');
        $data = ExistingUsers::remap($data, 'admin_id', null, [], ['admin_id']);

        if ($data === []) {
            $this->command->warn('No users found. Skipping SubscriptionPaymentSeeder.');
            return;
        }

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('subscription_payments')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'subscription_payments'.");
    }
}
