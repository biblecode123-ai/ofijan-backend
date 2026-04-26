<?php

namespace Database\Seeders\Content;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $requiredCategories = [
            'news',
            'jobs', 
            'business',
            'finance',
            'tech-tips',
            'science',
            'research',
            'sport',
            'software and App',
            'exams-tips'
        ];

        $requiredSlugs = array_map(fn($name) => Str::slug($name), $requiredCategories);

        // 1. Ensure required categories exist
        foreach ($requiredCategories as $name) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => ucwords(str_replace('-', ' ', $name)),
                    'description' => $this->getCategoryDescription($name)
                ]
            );
        }

        // 2. We no longer soft-delete other categories here to avoid conflicts with other seeders
        // Category::whereNotIn('slug', $requiredSlugs)->delete();

        $this->command->info('Blog categories seeded successfully with: ' . implode(', ', $requiredCategories));
    }

    /**
     * Get description for each category.
     */
    private function getCategoryDescription(string $category): string
    {
        $descriptions = [
            'news' => 'Latest news and updates from around the world',
            'jobs' => 'Job opportunities, career advice, and employment trends',
            'business' => 'Business insights, entrepreneurship, and market analysis',
            'finance' => 'Financial advice, investment tips, and economic news',
            'tech-tips' => 'Technology tutorials, tips, and digital trends',
            'science' => 'Scientific discoveries, research, and innovations',
            'research' => 'Academic research findings and scholarly articles',
            'sport' => 'Sports news, updates, and athletic events coverage',
            'software and App' => 'Software reviews, app recommendations, and digital tools',
            'exams-tips' => 'Study tips, exam preparation strategies, and educational guidance'
        ];

        return $descriptions[$category] ?? 'Articles and posts about ' . $category;
    }
}
