<?php

namespace Database\Seeders;

use App\Models\University;
use App\Models\UniversityGallery;
use App\Models\UniversityReview;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Enriches university profiles with the full content model (about, contact,
 * logo, gallery, statistics) and guarantees one COMPLETE and one INCOMPLETE
 * profile exist so the frontend's empty/partial states are testable.
 *
 * Idempotent — safe to run repeatedly.
 */
class UniversityProfileSeeder extends Seeder
{
    public function run(): void
    {
        // ------------------------------------------------------------------
        // COMPLETE profile — Adama Science and Technology University
        // ------------------------------------------------------------------
        $complete = University::where('slug', 'adama-science-and-technology-university')
            ->orWhere('name_en', 'Adama Science and Technology University')
            ->first();

        if ($complete) {
            $complete->update([
                'short_name' => 'ASTU',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/9/98/Adama_Science_and_Technology_University_Logo.png/320px-Adama_Science_and_Technology_University_Logo.png',
                'cover_image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=1200&q=80',
                'description' => "Adama Science and Technology University (ASTU) is a public higher education institution in Adama, Ethiopia. It focuses on engineering, technology, applied natural sciences and entrepreneurship, preparing graduates for Ethiopia's industrial transformation.",
                'history' => 'Established in 1993 as Nazareth Technical College, the institution was upgraded to Adama University in 2005 and became Adama Science and Technology University in 2011 with a renewed mandate for science, technology, engineering and mathematics (STEM) education.',
                'mission' => 'To provide quality science and technology education, conduct demand-driven research, and transfer technology to support Ethiopia\'s economic development.',
                'vision' => 'To be a leading science and technology university in Africa, recognized for excellence in teaching, research and innovation.',
                'email' => 'info@astu.edu.et',
                'phone' => '+251 22 110 0584',
                'city' => 'Adama',
                'region' => 'Oromia',
                'address' => 'Adama, Oromia Region, Ethiopia',
                'latitude' => 8.5525,
                'longitude' => 39.2621,
                'established_year' => 1993,
                'official_website' => 'https://www.astu.edu.et',
                'is_published' => true,
            ]);

            // Gallery — 4 images.
            UniversityGallery::where('university_id', $complete->id)->delete();
            $gallery = [
                ['https://images.unsplash.com/photo-1541339907198-e08756dedf3f?w=900&q=80', 'Main campus academic building', 'Main campus academic building'],
                ['https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=900&q=80', 'Students collaborating on campus', 'Students collaborating'],
                ['https://images.unsplash.com/photo-1562774053-701939374585?w=900&q=80', 'University library and study spaces', 'University library'],
                ['https://images.unsplash.com/photo-1592280771190-3e2e4d571952?w=900&q=80', 'Engineering laboratory facilities', 'Engineering laboratories'],
            ];
            foreach ($gallery as $i => [$url, $caption, $alt]) {
                UniversityGallery::create([
                    'university_id' => $complete->id,
                    'image_url' => $url,
                    'caption' => $caption,
                    'alt_text' => $alt,
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]);
            }

            // Campus contact enrichment for the first campus row.
            DB::table('campuses')
                ->where('university_id', $complete->id)
                ->orderBy('id')
                ->limit(1)
                ->update([
                    'address' => 'Main Campus, Adama, Oromia',
                    'map_url' => 'https://maps.google.com/?q=Adama+Science+and+Technology+University',
                    'description' => 'The main campus hosts the Schools of Engineering & Technology and Applied Natural Sciences.',
                ]);

            // A few reviews so the rating is real, not fabricated.
            if ($complete->reviews()->count() === 0) {
                $users = DB::table('users')->whereNotNull('id')->limit(3)->pluck('id')->all();
                foreach ($users as $idx => $userId) {
                    UniversityReview::create([
                        'user_id' => $userId,
                        'university_id' => $complete->id,
                        'rating' => 4 + ($idx % 2),
                        'title' => $idx === 0 ? 'Great engineering programs' : 'Solid STEM focus',
                        'review' => $idx === 0
                            ? 'The engineering facilities are modern and the teaching staff are very supportive.'
                            : 'A good place to study technology subjects. WiFi on campus is reliable.',
                    ]);
                }
            }

            $this->command->info('UniversityProfileSeeder: completed profile for ASTU.');
        } else {
            $this->command->warn('UniversityProfileSeeder: ASTU not found — skipping complete profile.');
        }

        // ------------------------------------------------------------------
        // INCOMPLETE profile — a basic-only university to exercise empty states
        // ------------------------------------------------------------------
        $incomplete = University::firstOrCreate(
            ['slug' => 'sample-incomplete-university'],
            [
                'name_am' => 'ምሳሌ ያልተሟላ ዩኒቨርሲቲ',
                'name_en' => 'Sample Incomplete University',
                'institution_type' => 'Private',
                'generation' => null,
                'distance_from_aa_km' => 0,
                'weather_description' => '',
                'cafe_quality_info' => '',
                'utilities_status' => '',
                'is_published' => true,
            ]
        );
        // Explicitly strip content fields so the profile stays intentionally
        // bare: no description, no logo, no campuses, no gallery, no reviews.
        $incomplete->update([
            'logo' => null,
            'cover_image' => null,
            'description' => null,
            'history' => null,
            'mission' => null,
            'vision' => null,
            'email' => null,
            'phone' => null,
            'city' => null,
            'region' => null,
            'established_year' => null,
        ]);
        DB::table('campuses')->where('university_id', $incomplete->id)->delete();
        UniversityGallery::where('university_id', $incomplete->id)->delete();

        $this->command->info('UniversityProfileSeeder: incomplete profile ready (Sample Incomplete University).');
    }
}
