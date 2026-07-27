<?php

namespace Database\Seeders\Activity;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TutorPaymentSeeder extends Seeder
{
    public function run(): void
    {
        $completedSessions = DB::table('tutor_sessions')
            ->where('status', 'completed')
            ->whereNull('deleted_at')
            ->get();

        if ($completedSessions->isEmpty()) {
            $this->command->warn('No completed sessions. Skipping TutorPaymentSeeder.');
            return;
        }

        $paymentMethods = ['cash', 'telebirr', 'cbe_birr', 'bank_transfer'];
        $statuses = ['completed', 'pending', 'failed'];
        $now = now();
        $rows = [];

        foreach ($completedSessions as $session) {
            $assignment = DB::table('tutor_assignments')
                ->where('id', $session->tutor_assignment_id)
                ->first();

            if (!$assignment) continue;

            $amount = $assignment->agreed_hourly_rate * ($session->duration_minutes / 60);
            $status = rand(1, 5) > 1 ? 'completed' : 'pending';

            $rows[] = [
                'tutor_assignment_id' => $session->tutor_assignment_id,
                'tutor_profile_id' => $session->tutor_profile_id,
                'session_id' => $session->id,
                'amount' => round($amount, 2),
                'currency' => 'ETB',
                'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                'transaction_reference' => $status === 'completed' ? 'TXN-' . strtoupper(bin2hex(random_bytes(4))) : null,
                'status' => $status,
                'paid_at' => $status === 'completed' ? $now->subDays(rand(0, 5)) : null,
                'notes' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('tutor_payments')->insertOrIgnore($chunk);
        }

        $this->command->info('Seeded ' . count($rows) . ' tutor payments.');
    }
}
