<?php

namespace Database\Seeders;

use App\Models\Subtopic;
use App\Models\Topic;
use Illuminate\Database\Seeder;

class BloodCirculationSeeder extends Seeder
{
    public function run(): void
    {
        $topic = Topic::firstOrCreate(
            ['topic_name' => 'Human Circulatory System'],
            ['is_active' => true]
        );

        Subtopic::updateOrCreate(
            [
                'topic_id' => $topic->id,
                'title' => 'The Human Blood Circulation Loop',
            ],
            [
                'content' => '<h2>Blood Circulation</h2><p>The human circulatory system is a double-loop system. Blood flows through two main circuits: the <strong>pulmonary circuit</strong> (lungs) and the <strong>systemic circuit</strong> (body).</p><p><strong>Pulmonary Circuit:</strong> Deoxygenated blood is pumped from the right ventricle through the pulmonary arteries to the lungs, where CO₂ is exchanged for O₂. Oxygenated blood returns via pulmonary veins to the left atrium.</p><p><strong>Systemic Circuit:</strong> Oxygenated blood is pumped from the left ventricle through the aorta to the entire body. Deoxygenated blood returns via the vena cavae to the right atrium.</p>',
                'sort_order' => 1,
                'is_active' => true,
                'has_visualization' => true,
                'visualization_type' => 'blood-circulation',
                'visualization_config' => [
                    'pulmonary' => [
                        ['x' => 0.0, 'y' => 0.0, 'z' => 0.0],
                        ['x' => -1.5, 'y' => 1.5, 'z' => 0.5],
                        ['x' => -2.0, 'y' => 3.0, 'z' => 0.0],
                        ['x' => -0.5, 'y' => 3.5, 'z' => -0.5],
                        ['x' => 1.0, 'y' => 2.0, 'z' => 0.0],
                    ],
                    'systemic' => [
                        ['x' => 0.0, 'y' => 0.0, 'z' => 0.0],
                        ['x' => 1.5, 'y' => -1.5, 'z' => 0.5],
                        ['x' => 2.0, 'y' => -3.0, 'z' => 0.0],
                        ['x' => 0.5, 'y' => -3.5, 'z' => -0.5],
                        ['x' => -1.0, 'y' => -2.0, 'z' => 0.0],
                    ],
                ],
            ]
        );
    }
}
