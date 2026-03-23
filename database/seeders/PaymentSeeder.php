<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentSeeder extends Seeder
{
    public function run()
    {
        $users = User::all();

        foreach ($users as $user) {
            if (rand(0, 1)) {
                DB::table('payments')->insert([
                    'user_id' => $user->id,
                    'service_name' => 'General Payment',
                    'amount' => rand(100, 1000),
                    'currency' => 'ETB',
                    'transaction_reference' => 'PAY' . strtoupper(bin2hex(random_bytes(5))),
                    'payment_status' => ['pending', 'completed', 'failed', 'cancelled'][rand(0, 3)],
                    'paid_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
