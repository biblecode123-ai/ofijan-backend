<?php

namespace Database\Seeders\Finance;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('payments')) {
            return;
        }
        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))->limit(30)->get();
        if ($students->isEmpty()) {
            return;
        }

        $services = ['Telebirr', 'CBE Birr', 'Manual'];
        $statuses = ['pending', 'completed', 'failed', 'cancelled'];

        $payments = [];
        foreach ($students as $student) {
            $status = $statuses[array_rand($statuses)];
            $payments[] = [
                'user_id' => $student->id,
                'service_name' => $services[array_rand($services)],
                'amount' => rand(100, 2000),
                'currency' => 'ETB',
                'transaction_reference' => 'TXN_'.Str::upper(Str::random(10)),
                'chapa_tx_id' => null,
                'payment_status' => $status,
                'paid_at' => ($status === 'completed' ? now()->subDays(rand(1, 30)) : null),
                'created_at' => now()->subDays(rand(1, 35)),
                'updated_at' => now()->subDays(rand(1, 30)),
            ];
        }

        foreach (array_chunk($payments, 50) as $chunk) {
            DB::table('payments')->insertOrIgnore($chunk);
        }
    }
}
