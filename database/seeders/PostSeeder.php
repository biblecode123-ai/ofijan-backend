<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create an admin user
        $author = User::firstOrCreate(
            ['email' => 'admin@ofijan.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );

        $categoryNews = Category::where('slug', 'news')->first();
        $categoryJobs = Category::where('slug', 'jobs')->first();
        $categoryBusiness = Category::where('slug', 'business')->first();
        $categoryFinance = Category::where('slug', 'finance')->first();
        $categoryTechTips = Category::where('slug', 'tech-tips')->first();
        $categoryScience = Category::where('slug', 'science')->first();
        $categoryResearch = Category::where('slug', 'research')->first();
        $categorySport = Category::where('slug', 'sport')->first();
        $categorySoftwareApp = Category::where('slug', 'software and App')->first();
        $categoryExamsTips = Category::where('slug', 'exams-tips')->first();

        $tagMath = Tag::where('slug', 'mathematics')->first();
        $tagBiology = Tag::where('slug', 'biology')->first();
        $tagPhysics = Tag::where('slug', 'physics')->first();
        $tagExamStrategy = Tag::where('slug', 'exam-strategy')->first();
        $tagStudyTips = Tag::where('slug', 'study-tips')->first();
        $tagScholarship = Tag::where('slug', 'scholarship')->first();
        $tagGrade12 = Tag::where('slug', 'grade-12')->first();
        $tagPastPapers = Tag::where('slug', 'past-papers')->first();

        $posts = [
            [
                'title' => 'Breaking: Latest Technology Trends in 2026',
                'slug' => 'latest-technology-trends-2026',
                'content' => '<h2>Technology Trends Shaping 2026</h2><p>The technology landscape is evolving rapidly with AI, quantum computing, and sustainable tech leading the way.</p><h2>Artificial Intelligence Revolution</h2><p>AI continues to transform industries with breakthrough applications in healthcare, finance, and education.</p><h2>Quantum Computing Breakthrough</h2><p>Major advances in quantum computing promise to solve complex problems previously thought impossible.</p><h2>Sustainable Technology</h2><p>Green tech solutions are becoming mainstream as companies focus on environmental impact.</p>',
                'excerpt' => 'Discover the groundbreaking technology trends that will define 2026 and beyond.',
                'featured_image' => 'https://example.com/images/tech-trends.jpg',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->subDays(1),
                'seo_title' => 'Latest Technology Trends 2026 | AI & Quantum Computing',
                'seo_description' => 'Explore the top technology trends for 2026 including AI, quantum computing, and sustainable tech innovations.',
                'seo_keywords' => 'technology trends 2026, AI, quantum computing, sustainable tech',
                'shares_count' => 245,
                'share_platforms' => ['facebook' => 120, 'twitter' => 80, 'linkedin' => 45],
                'categories' => [$categoryTechTips?->id, $categoryNews?->id],
                'tags' => [$tagStudyTips?->id],
            ],
            [
                'title' => 'Top 10 High-Paying Jobs in Technology Sector',
                'slug' => 'high-paying-tech-jobs-2026',
                'content' => '<h2>Career Opportunities in Tech</h2><p>The technology sector continues to offer some of the highest-paying jobs in the market. Here are the top 10 positions to consider.</p><h2>1. AI Engineer</h2><p>AI engineers are in high demand with salaries ranging from $120,000 to $200,000.</p><h2>2. Data Scientist</h2><p>Data scientists help companies make data-driven decisions with competitive compensation packages.</p><h2>3. Cloud Architect</h2><p>Cloud computing expertise commands premium salaries in the current market.</p>',
                'excerpt' => 'Explore the most lucrative career opportunities in the technology sector for 2026.',
                'featured_image' => 'https://example.com/images/tech-jobs.jpg',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->subDays(3),
                'seo_title' => 'High-Paying Tech Jobs 2026 | Career Guide',
                'seo_description' => 'Discover the top 10 highest-paying jobs in technology with salary information and career requirements.',
                'seo_keywords' => 'tech jobs, high paying jobs, technology careers, AI engineer salary',
                'shares_count' => 189,
                'share_platforms' => ['facebook' => 95, 'twitter' => 60, 'linkedin' => 34],
                'categories' => [$categoryJobs?->id, $categoryTechTips?->id],
                'tags' => [$tagStudyTips?->id],
            ],
            [
                'title' => 'Business Strategy: How to Scale Your Startup in 2026',
                'slug' => 'scale-startup-business-strategy-2026',
                'content' => '<h2>Startup Growth Strategies</h2><p>Scaling a startup requires careful planning and execution. Here are proven strategies for sustainable growth.</p><h2>Market Expansion</h2><p>Identify new markets and customer segments to expand your reach.</p><h2>Product Diversification</h2><p>Diversify your product offerings to reduce dependency on single revenue streams.</p><h2>Strategic Partnerships</h2><p>Form partnerships with complementary businesses to enhance value propositions.</p>',
                'excerpt' => 'Learn proven strategies to scale your startup business effectively in 2026.',
                'featured_image' => 'https://example.com/images/business-growth.jpg',
                'status' => 'published',
                'is_featured' => false,
                'published_at' => now()->subDays(5),
                'seo_title' => 'Scale Your Startup 2026 | Business Growth Strategies',
                'seo_description' => 'Essential business strategies for scaling your startup in 2026. Expert tips for sustainable growth.',
                'seo_keywords' => 'business strategy, startup growth, scaling business, entrepreneurship',
                'shares_count' => 156,
                'share_platforms' => ['facebook' => 78, 'twitter' => 50, 'linkedin' => 28],
                'categories' => [$categoryBusiness?->id],
                'tags' => [$tagStudyTips?->id],
            ],
            [
                'title' => 'Personal Finance Tips: How to Build Wealth in Your 20s',
                'slug' => 'personal-finance-tips-20s',
                'content' => '<h2>Building Wealth Early</h2><p>Your 20s are the perfect time to start building wealth. Here are essential finance tips for young professionals.</p><h2>Start Investing Early</h2><p>The power of compound interest works best when you start young.</p><h2>Budget Wisely</h2><p>Create a budget that allows for both saving and enjoying life.</p><h2>Emergency Fund</h2><p>Build an emergency fund covering 3-6 months of expenses.</p><h2>Retirement Planning</h2><p>Start contributing to retirement accounts as early as possible.</p>',
                'excerpt' => 'Essential personal finance tips for building wealth in your 20s and securing your financial future.',
                'featured_image' => 'https://example.com/images/personal-finance.jpg',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->subDays(2),
                'seo_title' => 'Personal Finance Tips for 20s | Build Wealth Guide',
                'seo_description' => 'Learn how to build wealth in your 20s with expert personal finance tips and investment strategies.',
                'seo_keywords' => 'personal finance, wealth building, investing tips, financial planning',
                'shares_count' => 312,
                'share_platforms' => ['facebook' => 156, 'twitter' => 102, 'linkedin' => 54],
                'categories' => [$categoryFinance?->id],
                'tags' => [$tagStudyTips?->id],
            ],
            [
                'title' => 'Scientific Breakthrough: New Cancer Treatment Shows Promise',
                'slug' => 'new-cancer-treatment-breakthrough',
                'content' => '<h2>Revolutionary Cancer Treatment</h2><p>Scientists have developed a groundbreaking cancer treatment that shows remarkable success rates in clinical trials.</p><h2>How It Works</h2><p>The new treatment uses targeted immunotherapy to attack cancer cells while sparing healthy tissue.</p><h2>Clinical Trial Results</h2><p>Early results show an 85% success rate with minimal side effects compared to traditional chemotherapy.</p><h2>Future Implications</h2><p>This breakthrough could revolutionize cancer treatment and save millions of lives worldwide.</p>',
                'excerpt' => 'Revolutionary cancer treatment breakthrough shows promise with 85% success rate in clinical trials.',
                'featured_image' => 'https://example.com/images/cancer-research.jpg',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->subHours(6),
                'seo_title' => 'New Cancer Treatment Breakthrough | Medical Research',
                'seo_description' => 'Revolutionary cancer treatment shows 85% success rate in clinical trials. Latest medical research breakthrough.',
                'seo_keywords' => 'cancer treatment, medical breakthrough, immunotherapy, cancer research',
                'shares_count' => 428,
                'share_platforms' => ['facebook' => 214, 'twitter' => 138, 'linkedin' => 76],
                'categories' => [$categoryScience?->id, $categoryNews?->id],
                'tags' => [$tagStudyTips?->id],
            ],
            [
                'title' => 'Research Study: Impact of Remote Work on Productivity',
                'slug' => 'remote-work-productivity-research',
                'content' => '<h2>Remote Work Productivity Study</h2><p>A comprehensive research study reveals the impact of remote work on employee productivity and well-being.</p><h2>Study Methodology</h2><p>Researchers analyzed data from 10,000 employees across 500 companies over a 2-year period.</p><h2>Key Findings</h2><p>Remote workers showed a 23% increase in productivity and reported higher job satisfaction.</p><h2>Challenges Identified</h2><p>Communication and collaboration challenges were the main concerns for remote teams.</p><h2>Recommendations</h2><p>Hybrid models appear to offer the best balance of flexibility and collaboration.</p>',
                'excerpt' => 'Comprehensive research study reveals remote work increases productivity by 23% with proper implementation.',
                'featured_image' => 'https://example.com/images/remote-work.jpg',
                'status' => 'published',
                'is_featured' => false,
                'published_at' => now()->subDays(4),
                'seo_title' => 'Remote Work Productivity Research | Study Results',
                'seo_description' => 'Research study shows 23% productivity increase with remote work. Comprehensive analysis of remote work impact.',
                'seo_keywords' => 'remote work, productivity research, workplace study, remote work statistics',
                'shares_count' => 267,
                'share_platforms' => ['facebook' => 134, 'twitter' => 86, 'linkedin' => 47],
                'categories' => [$categoryResearch?->id, $categoryBusiness?->id],
                'tags' => [$tagStudyTips?->id],
            ],
            [
                'title' => 'Exam Preparation: 10 Study Tips That Actually Work',
                'slug' => 'exam-preparation-study-tips',
                'content' => '<h2>Effective Study Techniques</h2><p>These scientifically-backed study tips will help you prepare for exams more effectively.</p><h2>1. Spaced Repetition</h2><p>Study material at increasing intervals for better retention.</p><h2>2. Active Recall</h2><p>Test yourself instead of just re-reading material.</p><h2>3. Pomodoro Technique</h2><p>Study in focused 25-minute sessions with 5-minute breaks.</p><h2>4. Mind Mapping</h2><p>Create visual connections between concepts for better understanding.</p><h2>5. Practice Testing</h2><p>Take practice tests under exam conditions.</p>',
                'excerpt' => 'Discover 10 scientifically-proven study tips that will improve your exam preparation and performance.',
                'featured_image' => 'https://example.com/images/study-tips.jpg',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->subDays(1),
                'seo_title' => 'Exam Preparation Tips | Study Techniques That Work',
                'seo_description' => '10 scientifically-proven study tips for effective exam preparation. Boost your academic performance.',
                'seo_keywords' => 'exam preparation, study tips, study techniques, academic success',
                'shares_count' => 534,
                'share_platforms' => ['facebook' => 267, 'twitter' => 172, 'linkedin' => 95],
                'categories' => [$categoryExamsTips?->id],
                'tags' => [$tagStudyTips?->id, $tagExamStrategy?->id],
            ],
            [
                'title' => 'Breaking: Championship Finals Results 2026',
                'slug' => 'championship-finals-results-2026',
                'content' => '<h2>Championship Finals Highlights</h2><p>The 2026 championship finals delivered thrilling performances across all major sports categories.</p><h2>Football Championship</h2><p>The final match ended with a dramatic penalty shootout after extra time.</p><h2>Basketball Finals</h2><p>Underdogs claimed victory in a stunning upset against the defending champions.</p><h2>Tennis Grand Slam</h2><p>The championship match showcased incredible skill and sportsmanship.</p>',
                'excerpt' => 'Complete coverage of 2026 championship finals results and highlights.',
                'featured_image' => 'https://example.com/images/championship.jpg',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->subHours(6),
                'seo_title' => 'Championship Finals 2026 | Sports Results',
                'seo_description' => 'Complete results and highlights from the 2026 championship finals across all major sports.',
                'seo_keywords' => 'championship, sports, finals, results, highlights',
                'shares_count' => 189,
                'share_platforms' => ['facebook' => 95, 'twitter' => 62, 'linkedin' => 32],
                'categories' => [$categorySport?->id],
                'tags' => [$tagStudyTips?->id],
            ],
            [
                'title' => 'Top 10 Productivity Apps for 2026',
                'slug' => 'top-productivity-apps-2026',
                'content' => '<h2>Essential Productivity Apps</h2><p>Discover the best apps and software to boost your productivity in 2026.</p><h2>1. Task Management Apps</h2><p>Stay organized with these powerful task management applications.</p><h2>2. Note-Taking Software</h2><p>Capture and organize your thoughts with advanced note-taking tools.</p><h2>3. Time Tracking Apps</h2><p>Monitor your productivity and optimize your time management.</p><h2>4. Collaboration Tools</h2><p>Work better with your team using these collaboration platforms.</p>',
                'excerpt' => 'Discover the best productivity apps and software to boost your efficiency in 2026.',
                'featured_image' => 'https://example.com/images/productivity-apps.jpg',
                'status' => 'published',
                'is_featured' => false,
                'published_at' => now()->subDays(2),
                'seo_title' => 'Top Productivity Apps 2026 | Software Reviews',
                'seo_description' => 'Discover the best productivity apps and software to boost your efficiency in 2026.',
                'seo_keywords' => 'productivity apps, software, tools, efficiency, time management',
                'shares_count' => 267,
                'share_platforms' => ['facebook' => 134, 'twitter' => 86, 'linkedin' => 47],
                'categories' => [$categorySoftwareApp?->id],
                'tags' => [$tagStudyTips?->id],
            ],
        ];

        foreach ($posts as $postData) {
            $categories = $postData['categories'] ?? [];
            $tags = $postData['tags'] ?? [];
            unset($postData['categories'], $postData['tags']);

            $postData['author_id'] = $author->id;
            
            $post = Post::firstOrCreate(
                ['slug' => $postData['slug']],
                $postData
            );

            // Attach categories (only if post was just created)
            if (! empty($categories) && $post->wasRecentlyCreated) {
                $post->categories()->attach(array_filter($categories));
            }

            // Attach tags (only if post was just created)
            if (! empty($tags) && $post->wasRecentlyCreated) {
                $post->tags()->attach(array_filter($tags));
            }
        }
        
        $this->command->info('Posts seeded successfully!');
    }
}
