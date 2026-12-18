<?php

use Illuminate\\Support\\Facades\\Cache;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Database\\Migrations\\Migration;

return new class extends Migration
{
    /**
     * The seeded "demo" reviews that fill the homepage and hide real
     * approved student reviews. Soft-deleting them (rather than hard
     * deleting) keeps them recoverable from the admin panel.
     */
    private array $demoTexts = [
        'This platform helped me prepare for my exit exam efficiently. The practice questions were very close to the actual exam!',
        'Great variety of exams and the gaming mode makes studying fun. My confidence has grown a lot since I started practicing here.',
        'The real exam mode is a game changer. It simulates the actual test environment perfectly. Helped me manage my time better.',
        'Best free exam preparation tool in Ethiopia. The variety of question categories is impressive.',
    ];

    public function up(): void
    {
        // 1. Remove the demo reviews that crowd out real approved reviews.
        DB::table('student_testimonials')
            ->whereIn('testimonial', $this->demoTexts)
            ->whereNull('deleted_at')
            ->update(['deleted_at' => now(), 'updated_at' => now()]);

        // 2. Collapse the remaining duplicated rows (the seeded data is stored
        //    several times) to a single copy, keeping the highest id.
        $groups = DB::table('student_testimonials')
            ->select('student_name', 'testimonial', DB::raw('MAX(id) as keep_id'))
            ->whereNull('deleted_at')
            ->groupBy('student_name', 'testimonial')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($groups as $group) {
            DB::table('student_testimonials')
                ->whereNull('deleted_at')
                ->where('student_name', $group->student_name)
                ->where('testimonial', $group->testimonial)
                ->where('id', '!=', $group->keep_id)
                ->update(['deleted_at' => now(), 'updated_at' => now()]);
        }

        Cache::forget('api_homepage_bundle');
    }

    public function down(): void
    {
        // Data migration: nothing to reverse automatically.
    }
};