<?php

namespace Database\Seeders\Content;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SocialHubSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::whereHas('role', fn ($q) => $q->where('slug', 'admin'))->first() ?? User::first();

        if (! $admin) {
            $this->command->error('No user found to assign as author. Run UserSeeder first.');

            return;
        }

        // Focused Category List based on user request
        $contentData = [
            'jobs' => [
                ['title' => 'Top 10 Remote Jobs for Ethiopian Graduates in 2026', 'excerpt' => 'Discover high-paying remote opportunities that you can do from Addis...'],
                ['title' => 'How to Ace Your Next Tech Interview', 'excerpt' => 'A step-by-step guide on what recruiters are looking for...'],
            ],
            'tech-tips' => [
                ['title' => '10 VS Code Extensions Every Developer Needs', 'excerpt' => 'Boost your productivity with these must-have extensions...'],
                ['title' => 'Understanding React Server Components in 5 Minutes', 'excerpt' => 'A simple breakdown of the latest tech trend...'],
            ],
            'healthy' => [
                ['title' => 'Managing Exam Stress: 5 Science-Backed Relaxing Tips', 'excerpt' => 'Don\'t let anxiety ruin your grades. Try these proven methods...'],
                ['title' => 'Best Ethiopian Superfoods for Brain Power', 'excerpt' => 'Traditional foods that can help boost your memory and focus...'],
            ],
            'finance' => [
                ['title' => 'Student Budgeting: How to Live on 2000 Birr a Month', 'excerpt' => 'Practical tips for managing your allowance in Addis Ababa...'],
                ['title' => 'Understanding CBE Student Loans: A Full Guide', 'excerpt' => 'How to apply and what you need to know about repayments...'],
            ],
            'scholarships' => [
                ['title' => 'Full Funding: Mastercard Foundation Scholarship 2026', 'excerpt' => 'Application dates and requirements for this prestige award...'],
                ['title' => 'Study in Turkey: The Turkiye Burslari Guide 2026', 'excerpt' => 'How to prepare your documents for a successful application...'],
            ],
        ];

        // Clear existing to avoid mix if needed, or just sync.
        // For a clean social hub focus, we sync carefully.

        foreach ($contentData as $categorySlug => $posts) {
            $category = Category::updateOrCreate(
                ['slug' => $categorySlug],
                ['name' => str_replace('-', ' ', ucwords($categorySlug, '-'))]
            );

            foreach ($posts as $postData) {
                $post = Post::updateOrCreate(
                    ['slug' => Str::slug($postData['title'])],
                    [
                        'title' => $postData['title'],
                        'content' => 'Full body content for: '.$postData['title'].'. '.str_repeat('This is high-quality student resource content that provides actionable value and insights. ', 8),
                        'excerpt' => $postData['excerpt'],
                        'featured_image' => 'https://images.unsplash.com/photo-'.(1500000000000 + rand(0, 999999999)).'?q=80&w=800&auto=format&fit=crop',
                        'author_id' => $admin->id,
                        'status' => 'published',
                        'is_featured' => rand(0, 1),
                        'published_at' => now()->subDays(rand(0, 30)),
                    ]
                );

                $post->categories()->syncWithoutDetaching([$category->id]);
            }
        }

        $this->command->info('Focused Social Hub data seeded successfully!');
    }
}
