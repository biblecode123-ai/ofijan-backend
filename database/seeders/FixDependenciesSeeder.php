<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FixDependenciesSeeder extends Seeder
{
    /**
     * Fix seeding dependencies by running seeders in correct order.
     * This addresses the specific issues seen in the seeding log.
     *
     * @return void
     */
    public function run()
    {
        $this->command->info('Fixing seeding dependencies...');

        // First ensure UserSeeder runs completely and creates admin users
        $this->command->info('Step 1: Ensuring users are properly seeded...');
        $this->call(UserSeeder::class);

        // Now run the seeders that were failing due to missing admin users
        $this->command->info('Step 2: Running seeders that need admin users...');
        $this->call([
            ScholarshipSeeder::class,
            QuestionSeeder::class,
            ExamSeeder::class,
            DailyQuizSeeder::class,
            TelegramCampaignSeeder::class,
            AdSeeder::class,
        ]);

        // Now run seeders that depend on the above
        $this->command->info('Step 3: Running dependent seeders...');
        $this->call([
            QuestionOptionSeeder::class,
            QuestionImageSeeder::class,
            EssayAnswerSeeder::class,
            BlankAnswerSeeder::class,
            MatchingPairSeeder::class,
            ExamQuestionSeeder::class,
            DailyQuizQuestionSeeder::class,
            TelegramScholarshipNotificationSeeder::class,
        ]);

        // Finally run seeders that depend on exams and quizzes
        $this->command->info('Step 4: Running final dependent seeders...');
        $this->call([
            ExamAttemptSeeder::class,
            DailyQuizAnswerSeeder::class,
            StudentAnswerSeeder::class,
            LeaderboardSeeder::class,
            FeedbackSeeder::class,
        ]);

        $this->command->info('Dependency fixes completed successfully!');
    }
}
