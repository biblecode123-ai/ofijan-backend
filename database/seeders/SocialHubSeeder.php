<?php

namespace Database\Seeders;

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
        $admin = User::where('role', 'admin')->first() ?? User::first();
        
        if (!$admin) {
            $this->command->error('No user found to assign as author. Run UserSeeder first.');
            return;
        }

        $contentData = [
            'jobs' => [
                ['title' => 'Top 10 Remote Jobs for Ethiopian Graduates in 2026', 'excerpt' => 'Discover high-paying remote opportunities that you can do from Addis...'],
                ['title' => 'How to Ace Your Next Tech Interview at Safaricom', 'excerpt' => 'A step-by-step guide on what recruiters are looking for in developers...'],
                ['title' => 'The Rise of Freelancing in Ethiopia: Getting Started', 'excerpt' => 'Everything you need to know about Upwork and Fiverr in Ethiopia...'],
                ['title' => '5 Common Resume Mistakes That Are Costing You Jobs', 'excerpt' => 'Stop making these simple errors and start getting more interviews...'],
                ['title' => 'Top Hiring Sectors in Ethiopia This Quarter', 'excerpt' => 'A report on which industries are actively looking for new talent...'],
            ],
            'tech-tips' => [
                ['title' => '10 VS Code Extensions Every Developer Needs', 'excerpt' => 'Boost your productivity with these must-have extensions...'],
                ['title' => 'Understanding React Server Components in 5 Minutes', 'excerpt' => 'A simple breakdown of the latest tech trend in web development...'],
                ['title' => 'How to Secure Your Telegram Account from Hackers', 'excerpt' => 'Essential security settings you should enable right now...'],
                ['title' => 'Python vs. JavaScript: Which Should You Learn First?', 'excerpt' => 'Choosing the right language for your career path in 2026...'],
                ['title' => 'Mastering Git: 5 Commands That Will Save Your Life', 'excerpt' => 'Move beyond git push and git pull with these expert commands...'],
            ],
            'healthy' => [
                ['title' => 'Managing Exam Stress: 5 Science-Backed Relaxing Tips', 'excerpt' => 'Don\'t let anxiety ruin your grades. Try these proven methods...'],
                ['title' => 'Best Ethiopian Superfoods for Brain Power', 'excerpt' => 'Traditional foods that can help boost your memory and focus...'],
                ['title' => 'The Importance of Sleep During Finals Week', 'excerpt' => 'Why pulling an all-nighter might actually be hurting your score...'],
                ['title' => 'Desk Exercises for Long Study Sessions', 'excerpt' => 'Stay active even when you\'re stuck at your desk for hours...'],
                ['title' => 'Hydration Hacks: Why Water is Your Best Study Bud', 'excerpt' => 'How staying hydrated affects your cognitive performance...'],
            ],
            'finance' => [
                ['title' => 'Student Budgeting: How to Live on 2000 Birr a Month', 'excerpt' => 'Practical tips for managing your allowance in Addis Ababa...'],
                ['title' => 'Understanding CBE Student Loans: A Full Guide', 'excerpt' => 'How to apply and what you need to know about repayments...'],
                ['title' => 'Side Hustles for Students: Earning While Learning', 'excerpt' => 'Legal and easy ways to make extra money on campus...'],
                ['title' => 'Saving for Your First Laptop: A 6-Month Plan', 'excerpt' => 'How to put aside money consistently for essential tech...'],
                ['title' => 'Crypto for Beginners: What Every Student Should Know', 'excerpt' => 'A basic introduction to digital currency and blockchain...'],
            ],
            'scholarship-opportunities' => [
                ['title' => 'Full Funding: Mastercard Foundation Scholarship 2026', 'excerpt' => 'Application dates and requirements for this prestige award...'],
                ['title' => 'Study in Turkey: The Turkiye Burslari Guide 2026', 'excerpt' => 'How to prepare your documents for a successful application...'],
                ['title' => 'DAAD Scholarship for Masters in Germany: Open Now', 'excerpt' => 'Everything you need to know about studying in Europe for free...'],
                ['title' => 'How to Write a Winning Motivation Letter', 'excerpt' => 'Tips from successful scholarship winners on standing out...'],
                ['title' => 'Top 5 Undergrad Scholarships for African Students', 'excerpt' => 'Unlock global education opportunities with these programs...'],
            ],
            'exam-tips' => [
                ['title' => 'Mastering the Exit Exam: A 30-Day Study Plan', 'excerpt' => 'Break down your preparation into manageable daily tasks...'],
                ['title' => 'The Spaced Repetition Method for Hard Subjects', 'excerpt' => 'How to remember complex formulas for months, not days...'],
                ['title' => 'Cheat Sheets: How to Summarize 500 Pages into 1', 'excerpt' => 'Effective note-taking techniques for last-minute revision...'],
                ['title' => 'Exam Morning Routine: How to Peak at the Right Time', 'excerpt' => 'What to eat and how to think before you enter the hall...'],
                ['title' => 'Common Mistakes in Multiple Choice Questions', 'excerpt' => 'How to eliminate wrong answers and find the right one fast...'],
            ],
        ];

        foreach ($contentData as $categorySlug => $posts) {
            $category = Category::where('slug', $categorySlug)->first();
            
            if (!$category) {
                $category = Category::create([
                    'slug' => $categorySlug,
                    'name' => str_replace('-', ' ', ucwords($categorySlug, '-')),
                ]);
            }

            foreach ($posts as $postData) {
                $post = Post::firstOrCreate(
                    ['slug' => Str::slug($postData['title'])],
                    [
                        'title' => $postData['title'],
                        'content' => 'Full body content for: ' . $postData['title'] . '. ' . str_repeat('This is placeholder content that will be replaced with real, high-quality blog text in production. It describes the key points and provides valuable insights for our readers. ', 5),
                        'excerpt' => $postData['excerpt'],
                        'featured_image' => 'https://images.unsplash.com/photo-' . (1400000000000 + rand(0, 999999999)) . '?q=80&w=800&auto=format&fit=crop',
                        'author_id' => $admin->id,
                        'status' => 'published',
                        'is_featured' => rand(0, 1),
                        'published_at' => now()->subDays(rand(0, 30)),
                    ]
                );

                $post->categories()->syncWithoutDetaching([$category->id]);
            }
        }

        $this->command->info('Social Hub data seeded successfully!');
    }
}
