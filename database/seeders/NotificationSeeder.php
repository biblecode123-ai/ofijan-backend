<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin = User::where('role', 'admin')->first();
        
        if ($admin) {
            Notification::create([
                'user_id' => $admin->id,
                'title' => 'System Update',
                'message' => 'The notification system has been successfully implemented.',
                'type' => 'success',
                'is_read' => false,
            ]);

            Notification::create([
                'user_id' => $admin->id,
                'title' => 'New Registration',
                'message' => 'A new student "Abebe Balcha" has registered on the platform.',
                'type' => 'info',
                'is_read' => false,
            ]);

            Notification::create([
                'user_id' => $admin->id,
                'title' => 'Payment Pending',
                'message' => 'A new payment of $50 from "Sarah J." is awaiting approval.',
                'type' => 'warning',
                'is_read' => true,
            ]);
        }
    }
}
