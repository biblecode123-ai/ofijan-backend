<?php

namespace Database\Seeders;

use App\Models\Intelligence\Competitor;
use App\Models\Intelligence\CompetitorCategory;
use Illuminate\Database\Seeder;

class SeedIntelligenceData extends Seeder
{
    public function run(): void
    {
        $category = CompetitorCategory::firstOrCreate(
            ['slug' => 'edtech'],
            ['name' => 'EdTech']
        );

        $competitors = [
            'ET EXAM', 'Ethio Matric', 'UniExit', 'Zegju', 'Fetena', 'EthioExit', 'NOViQ'
        ];

        foreach ($competitors as $name) {
            Competitor::firstOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($name)],
                [
                    'category_id' => $category->id,
                    'name' => $name,
                    'country' => 'Ethiopia'
                ]
            );
        }
    }
}
