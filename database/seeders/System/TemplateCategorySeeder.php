<?php

namespace Database\Seeders\System;

use App\Models\TemplateCategory;
use Illuminate\Database\Seeder;

class TemplateCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Business',
                'slug' => 'business',
                'description' => 'Professional business presentation templates',
            ],
            [
                'name' => 'Education',
                'slug' => 'education',
                'description' => 'Educational and academic presentation templates',
            ],
            [
                'name' => 'Marketing',
                'slug' => 'marketing',
                'description' => 'Marketing and sales presentation templates',
            ],
            [
                'name' => 'Technology',
                'slug' => 'technology',
                'description' => 'Tech and startup presentation templates',
            ],
            [
                'name' => 'Creative',
                'slug' => 'creative',
                'description' => 'Creative and artistic presentation templates',
            ],
            [
                'name' => 'Finance',
                'slug' => 'finance',
                'description' => 'Financial and investment presentation templates',
            ],
        ];

        foreach ($categories as $category) {
            TemplateCategory::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }

        $this->command->info('Template categories seeded successfully!');
    }
}
