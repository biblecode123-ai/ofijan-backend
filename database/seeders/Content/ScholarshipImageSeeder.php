<?php

namespace Database\Seeders\Content;

use App\Models\Scholarship;
use App\Models\ScholarshipImage;
use Illuminate\Database\Seeder;

class ScholarshipImageSeeder extends Seeder
{
    public function run()
    {
        $scholarships = Scholarship::all();

        foreach ($scholarships as $scholarship) {
            ScholarshipImage::create([
                'scholarship_id' => $scholarship->id,
                'image_url' => 'https://example.com/scholarships/images/sample' . rand(1, 10) . '.jpg',
                'caption' => 'Sample Image for ' . $scholarship->title,
                'sort_order' => rand(0, 5),
            ]);
        }
    }
}
