<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UniversityReviewSeeder extends Seeder
{
    public function run(): void
    {
        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))
            ->whereNull('deleted_at')
            ->take(20)
            ->get();

        if ($students->isEmpty()) {
            $this->command->warn('No students found. Skipping UniversityReviewSeeder.');
            return;
        }

        $universityCount = DB::table('universities')->count();
        if ($universityCount === 0) {
            $this->command->warn('No universities found. Skipping UniversityReviewSeeder.');
            return;
        }

        $universities = DB::table('universities')->pluck('id')->toArray();

        $reviews = [
            ['rating' => 5, 'review' => 'Great university with excellent faculty and modern facilities. The computer science program is outstanding.'],
            ['rating' => 4, 'review' => 'Good academic environment. The campus is well maintained and the library resources are comprehensive.'],
            ['rating' => 5, 'review' => 'Best engineering program in the region. Professors are knowledgeable and supportive.'],
            ['rating' => 3, 'review' => 'Decent university but the registration process could be streamlined. Academic quality is solid.'],
            ['rating' => 4, 'review' => 'Strong research culture and good industry connections. Graduates are well prepared for the workforce.'],
            ['rating' => 5, 'review' => 'Excellent medical school with hands-on clinical training. The hospital facilities are world class.'],
            ['rating' => 4, 'review' => 'The agriculture program has great field work opportunities. Faculty members are experienced researchers.'],
            ['rating' => 3, 'review' => 'Affordable education with decent quality. Could improve on student services and counseling.'],
            ['rating' => 5, 'review' => 'Proud to be an alumna. The alumni network is strong and the education quality is top notch.'],
            ['rating' => 4, 'review' => 'Good business school with practical curriculum. The internship partnerships are valuable.'],
            ['rating' => 5, 'review' => 'The campus life is vibrant and the academic standards are high. Highly recommend for anyone serious about their studies.'],
            ['rating' => 4, 'review' => 'Solid program with good job placement rates. The faculty genuinely cares about student success.'],
            ['rating' => 3, 'review' => 'The education quality is good but the infrastructure needs some upgrades. Still a solid choice.'],
            ['rating' => 4, 'review' => 'Amazing pharmacy program. The lab facilities are modern and the clinical rotations are well organized.'],
            ['rating' => 5, 'review' => 'One of the best universities in the country for natural sciences. The research output is impressive.'],
            ['rating' => 4, 'review' => 'Good social science programs. The campus is diverse and the student organizations are active.'],
            ['rating' => 3, 'review' => 'Average experience. The academics are fine but student support services need improvement.'],
            ['rating' => 5, 'review' => 'Outstanding nursing program. Hands-on training from first year and excellent clinical partnerships.'],
            ['rating' => 4, 'review' => 'The law school is rigorous but rewarding. Moot court competitions are well organized.'],
            ['rating' => 5, 'review' => 'Fantastic environment for learning. The faculty are world-class researchers and mentors.'],
        ];

        $now = now();
        $rows = [];
        $usedPairs = [];

        foreach ($students as $studentIndex => $student) {
            $universityId = $universities[array_rand($universities)];
            $pairKey = $student->id . '-' . $universityId;

            if (in_array($pairKey, $usedPairs)) {
                continue;
            }
            $usedPairs[] = $pairKey;

            $reviewData = $reviews[array_rand($reviews)];

            $rows[] = [
                'user_id' => $student->id,
                'university_id' => $universityId,
                'rating' => $reviewData['rating'],
                'review' => $reviewData['review'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($rows, 50) as $chunk) {
            DB::table('university_reviews')->insertOrIgnore($chunk);
        }

        $this->command->info('Seeded ' . count($rows) . ' university reviews from real users.');
    }
}
