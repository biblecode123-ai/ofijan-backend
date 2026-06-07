<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExamPremiumStatusSeeder extends Seeder
{
    /**
     * Run the database seeds to set exam premium status.
     * This allows for volatile control of which exams are premium vs free.
     *
     * @return void
     */
    public function run(): void
    {
        $this->command->info('Setting exam premium status...');

        // Strategy: Make 30% of exams premium, 70% free
        // You can adjust this percentage as needed for volatility
        $premiumPercentage = 30;
        
        $totalExams = DB::table('exams')->count();
        $premiumCount = (int) ceil($totalExams * ($premiumPercentage / 100));
        
        $this->command->info("Total exams: {$totalExams}");
        $this->command->info("Setting {$premiumCount} exams as premium ({$premiumPercentage}%)");
        $this->command->info("Setting " . ($totalExams - $premiumCount) . " exams as free");

        // Get random exam IDs to make premium
        $premiumExamIds = DB::table('exams')
            ->inRandomOrder()
            ->limit($premiumCount)
            ->pluck('id')
            ->toArray();

        // Set premium exams
        DB::table('exams')
            ->whereIn('id', $premiumExamIds)
            ->update(['is_premium' => 1]);

        // Set remaining exams as free
        DB::table('exams')
            ->whereNotIn('id', $premiumExamIds)
            ->update(['is_premium' => 0]);

        // Verify the changes
        $actualPremium = DB::table('exams')->where('is_premium', 1)->count();
        $actualFree = DB::table('exams')->where('is_premium', 0)->count();

        $this->command->info("✅ Premium exams: {$actualPremium}");
        $this->command->info("✅ Free exams: {$actualFree}");
        $this->command->info("✅ Exam premium status updated successfully!");
    }
}
