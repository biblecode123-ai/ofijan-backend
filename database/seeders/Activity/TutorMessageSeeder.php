<?php

namespace Database\Seeders\Activity;

use App\Models\TutorMessage;
use App\Models\User;
use Illuminate\Database\Seeder;

class TutorMessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))->get();

        if ($students->count() < 2) {
            $this->command->warn('Not enough students found. Please run UserSeeder first.');

            return;
        }

        $messageData = [
            [
                'sender_index' => 1,
                'receiver_index' => 0,
                'message' => 'Hi! I saw your profile and I need help with math. Are you available for tutoring?',
                'is_read' => true,
                'created_at' => now()->subDays(5),
            ],
            [
                'sender_index' => 0,
                'receiver_index' => 1,
                'message' => 'Yes, I am available! I can help you with math. What grade level are you in?',
                'is_read' => true,
                'created_at' => now()->subDays(4),
            ],
            [
                'sender_index' => 1,
                'receiver_index' => 0,
                'message' => 'I am in grade 9. Can we schedule a session for this weekend?',
                'is_read' => false,
                'created_at' => now()->subDays(1),
            ],
            [
                'sender_index' => 2,
                'receiver_index' => 0,
                'message' => 'Hello! I noticed you tutor math for grades 6-10. I am in grade 8 and struggling with algebra.',
                'is_read' => false,
                'created_at' => now()->subHours(12),
            ],
        ];

        foreach ($messageData as $data) {
            $sender = $students[$data['sender_index']];
            $receiver = $students[$data['receiver_index']];

            TutorMessage::create([
                'sender_id' => $sender->id,
                'receiver_id' => $receiver->id,
                'message' => $data['message'],
                'is_read' => $data['is_read'],
                'created_at' => $data['created_at'],
            ]);
        }

        $this->command->info('Tutor messages seeded successfully!');
    }
}
