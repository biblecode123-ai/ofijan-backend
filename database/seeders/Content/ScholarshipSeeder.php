<?php

namespace Database\Seeders\Content;

use App\Models\Scholarship;
use App\Models\ScholarshipType;
use App\Models\User;
use Illuminate\Database\Seeder;

class ScholarshipSeeder extends Seeder
{
    public function run()
    {
        $types = ScholarshipType::all();
        $admin = User::whereHas('role', fn ($q) => $q->where('slug', 'admin'))->first()
                 ?? User::where('email', 'admin@ofijan.com')->first()
                 ?? User::whereHas('role', fn ($q) => $q->where('slug', 'super_admin'))->first()
                 ?? User::where('email', 'like', '%admin%')->first();

        if ($types->isEmpty()) {
            $this->command->warn('No scholarship types found. Please run ScholarshipTypeSeeder first.');

            return;
        }

        if (! $admin) {
            $this->command->warn('No admin user found. Please run UserSeeder first.');

            return;
        }

        $scholarships = [];
        $studyFields = ['Engineering', 'Medicine', 'Computer Science', 'Business', 'Arts', 'Social Sciences'];
        $educationLevels = ['high_school', 'undergraduate', 'graduate', 'postgraduate', 'phd'];
        $currencies = ['USD', 'ETB', 'EUR'];

        foreach ($types as $type) {
            for ($i = 1; $i <= 3; $i++) {
                $scholarships[] = [
                    'scholarship_type_id' => $type->id,
                    'title' => ucfirst($type->name).' Award '.(['A', 'B', 'C'][$i - 1]),
                    'description' => 'This prestigious '.strtolower($type->name).' scholarship provides assistance to talented students showing excellence in '.$studyFields[array_rand($studyFields)].'.',
                    'study_field' => $studyFields[array_rand($studyFields)],
                    'target_countries' => 'Ethiopia, Kenya, USA, Germany',
                    'country' => 'USA',
                    'deadline' => now()->addMonths(rand(1, 12)),
                    'application_link' => 'https://example.com/apply',
                    'requirements' => "1. GPA > 3.5\n2. Relevant test scores\n3. Letters of recommendation",
                    'benefits' => 'Full tuition coverage plus monthly stipend.',
                    'amount' => rand(5000, 50000),
                    'currency' => $currencies[array_rand($currencies)],
                    'status' => 'active',
                    'education_level' => $educationLevels[array_rand($educationLevels)],
                    'is_fully_funded' => (rand(0, 1) === 1),
                    'created_by' => $admin->id,
                    'is_active' => true,
                    'created_at' => now()->subDays(rand(1, 180)),
                    'updated_at' => now()->subDays(rand(1, 180)),
                ];
            }
        }

        foreach (array_chunk($scholarships, 50) as $chunk) {
            Scholarship::insert($chunk);
        }
    }
}
