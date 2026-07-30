<?php

namespace Database\Seeders\Activity;

use App\Models\TutorMessage;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

class TutorMessageSeeder extends Seeder
{
    public function run(): void
    {
        $tutorProfiles = TutorProfile::where('status', 'active')->get();
        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))
            ->whereNotIn('id', $tutorProfiles->pluck('student_id'))
            ->take(3)
            ->get();

        if ($tutorProfiles->isEmpty() || $students->isEmpty()) {
            $this->command->warn('No tutors or students found. Skipping TutorMessageSeeder.');
            return;
        }

        $messages = [
            'Hi! I saw your profile and I need help with math. Are you available for tutoring?',
            'Yes, I am available! I can help you with math. What grade level are you in?',
            'I am in grade 9. Can we schedule a session for this weekend?',
            'Hello! I noticed you tutor math for grades 6-10. I am in grade 8 and struggling with algebra.',
            'I can definitely help with algebra. When would you like to start?',
            'Can you help me with physics as well?',
            'I specialize in science subjects. Yes, I can help with physics too.',
        ];

        // Create messages between students and tutors
        foreach ($students as $studentIndex => $student) {
            $tutor = $tutorProfiles[$studentIndex % $tutorProfiles->count()];
            $tutorUser = $tutor->user;

            // Student sends first message
            TutorMessage::create([
                'sender_id' => $student->id,
                'receiver_id' => $tutorUser->id,
                'message' => $messages[$studentIndex * 2],
                'is_read' => true,
            ]);

            // Tutor replies
            TutorMessage::create([
                'sender_id' => $tutorUser->id,
                'receiver_id' => $student->id,
                'message' => $messages[$studentIndex * 2 + 1],
                'is_read' => $studentIndex === 0,
            ]);
        }

        $this->command->info('Tutor messages seeded successfully.');
    }
}
