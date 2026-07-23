<?php

namespace Database\Seeders;

use App\Models\Intelligence\Competitor;
use App\Models\Intelligence\CompetitorCategory;
use Illuminate\Database\Seeder;

class SeedIntelligenceData extends Seeder
{
    public function run(): void
    {
        $category = CompetitorCategory::create([
            'name' => 'EdTech',
            'slug' => 'edtech'
        ]);

        $competitors = [
            'ET EXAM', 'Ethio Matric', 'UniExit', 'Zegju', 'Fetena', 'EthioExit', 'NOViQ'
        ];

        foreach ($competitors as $name) {
            Competitor::create([
                'category_id' => $category->id,
                'name' => $name,
                'slug' => \Illuminate\Support\Str::slug($name),
                'country' => 'Ethiopia'
            ]);
        }
    }
}
