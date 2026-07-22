<?php

namespace Database\Seeders;

use App\Models\Intelligence\Competitor;
use App\Models\Intelligence\CompetitorCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CompetitorSeeder extends Seeder
{
    public function run(): void
    {
        $category = CompetitorCategory::updateOrCreate(
            ['slug' => 'edtech'],
            ['name' => 'EdTech', 'description' => 'Educational Technology']
        );

        $competitors = [
            'Ethio Matric', 'ET EXAM', 'UniExit', 'Zegju', 'Fetena', 'EthioExit', 'NOViQ'
        ];

        foreach ($competitors as $name) {
            Competitor::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id' => $category->id,
                    'name' => $name,
                    'country' => 'Ethiopia',
                    'status' => 'ACTIVE'
                ]
            );
        }
    }
}
