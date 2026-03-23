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

        $categoryExitExam = Category::where('slug', 'exit-exam-tips')->first();
        $categoryGrade12 = Category::where('slug', 'grade-12-study-materials')->first();
        $categoryScholarship = Category::where('slug', 'scholarship-opportunities')->first();
        $categoryScience = Category::where('slug', 'science-subjects')->first();
        $categoryMath = Category::where('slug', 'mathematics')->first();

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
                'title' => 'Top 20 Grade 12 Exit Exam Mathematics Questions and Answers',
                'slug' => 'grade-12-exit-exam-mathematics-questions',
                'content' => '<h2>Introduction</h2><p>Preparing for your Grade 12 Exit Exam in Mathematics? Here are the top 20 questions that frequently appear in the exam along with detailed solutions.</p><h2>Question 1: Algebra</h2><p>Solve for x: 2x + 5 = 15</p><p><strong>Solution:</strong> 2x = 10, x = 5</p><h2>Question 2: Geometry</h2><p>Calculate the area of a circle with radius 7cm.</p><p><strong>Solution:</strong> A = πr² = π(7)² = 49π cm²</p><h2>Question 3: Trigonometry</h2><p>Find sin(30°).</p><p><strong>Solution:</strong> sin(30°) = 1/2</p>',
                'excerpt' => 'Master the most important mathematics questions for your Grade 12 Exit Exam with this comprehensive guide.',
                'featured_image' => 'https://example.com/images/math-exam.jpg',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->subDays(5),
                'seo_title' => 'Top 20 Grade 12 Exit Exam Mathematics Questions | Free Guide',
                'seo_description' => 'Download free Grade 12 Exit Exam Mathematics questions and answers. Perfect for exam preparation.',
                'seo_keywords' => 'grade 12 math, exit exam, mathematics questions, exam prep',
                'categories' => [$categoryMath?->id, $categoryGrade12?->id],
                'tags' => [$tagMath?->id, $tagGrade12?->id, $tagPastPapers?->id],
            ],
            [
                'title' => 'Grade 12 Biology Exit Exam Tips: How to Pass Fast',
                'slug' => 'grade-12-biology-exit-exam-tips',
                'content' => '<h2>Biology Exam Preparation Guide</h2><p>The Grade 12 Biology Exit Exam covers Cell Biology, Genetics, Ecology, and Human Anatomy. Here are our top tips for success.</p><h2>Tip 1: Understand Key Concepts</h2><p>Focus on understanding rather than memorization. The exam tests your ability to apply biological concepts.</p><h2>Tip 2: Practice Diagrams</h2><p>Many questions require you to label diagrams. Practice drawing and labeling cell structures, DNA, and organ systems.</p><h2>Tip 3: Review Past Papers</h2><p>Past papers are the best indicator of what to expect. Solve at least 5 past papers before the exam.</p>',
                'excerpt' => 'Discover the best strategies to pass your Biology Exit Exam quickly and effectively.',
                'featured_image' => 'https://example.com/images/biology-exam.jpg',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->subDays(3),
                'seo_title' => 'Grade 12 Biology Exit Exam Tips | Pass Fast',
                'seo_description' => 'Expert tips for passing the Grade 12 Biology Exit Exam. Includes study strategies and common topics.',
                'seo_keywords' => 'biology exit exam, grade 12 biology, exam tips, biology revision',
                'categories' => [$categoryScience?->id, $categoryExitExam?->id],
                'tags' => [$tagBiology?->id, $tagExamStrategy?->id, $tagStudyTips?->id],
            ],
            [
                'title' => 'Free Ethiopian University Entrance Questions Download',
                'slug' => 'free-ethiopian-university-entrance-questions',
                'content' => '<h2>University Entrance Exam Resources</h2><p>Preparing for Ethiopian University Entrance Exams? We have compiled a comprehensive collection of past questions to help you succeed.</p><h2>What\'s Included</h2><ul><li>Mathematics past questions</li><li>Physics past questions</li><li>Chemistry past questions</li><li>Biology past questions</li><li>English language questions</li></ul><h2>How to Use These Resources</h2><p>Start with the subjects you find most challenging. Practice under timed conditions to build exam stamina.</p>',
                'excerpt' => 'Download free Ethiopian University Entrance Exam questions for all subjects.',
                'featured_image' => 'https://example.com/images/university-entrance.jpg',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->subDays(1),
                'seo_title' => 'Free Ethiopian University Entrance Questions | Download PDF',
                'seo_description' => 'Download free university entrance exam questions for Ethiopian students. All subjects included.',
                'seo_keywords' => 'university entrance exam, Ethiopian exam, free questions, download',
                'categories' => [$categoryScholarship?->id, $categoryGrade12?->id],
                'tags' => [$tagPastPapers?->id, $tagGrade12?->id, $tagExamStrategy?->id],
            ],
            [
                'title' => 'Complete Physics Formula Sheet for Grade 12',
                'slug' => 'complete-physics-formula-sheet-grade-12',
                'content' => '<h2>Essential Physics Formulas</h2><p>Here\'s your complete physics formula sheet for the Grade 12 Exit Exam.</p><h2>Mechanics</h2><p>F = ma (Newton\'s Second Law)</p><p>v = u + at</p><p>s = ut + ½at²</p><p>KE = ½mv²</p><h2>Electricity</h2><p>V = IR (Ohm\'s Law)</p><p>P = IV</p><p>Q = It</p><h2>Waves</h2><p>v = fλ</p><p>T = 1/f</p>',
                'excerpt' => 'Download the complete physics formula sheet for Grade 12 Exit Exam preparation.',
                'featured_image' => 'https://example.com/images/physics-formulas.jpg',
                'status' => 'published',
                'is_featured' => false,
                'published_at' => now()->subDays(7),
                'seo_title' => 'Grade 12 Physics Formula Sheet | Free Download',
                'seo_description' => 'Complete physics formula sheet for Grade 12 students. All essential formulas in one place.',
                'seo_keywords' => 'physics formulas, grade 12 physics, formula sheet, exam prep',
                'categories' => [$categoryScience?->id, $categoryMath?->id],
                'tags' => [$tagPhysics?->id, $tagGrade12?->id, $tagStudyTips?->id],
            ],
            [
                'title' => 'Scholarship Alert: Apply for These Opportunities in 2026',
                'slug' => 'scholarship-alert-apply-2026',
                'content' => '<h2>Latest Scholarship Opportunities 2026</h2><p>Don\'t miss these scholarship opportunities for Ethiopian students!</p><h2>1. Government Scholarship Program</h2><p>Full tuition coverage for students with excellent academic performance.</p><h2>2. International University Scholarships</h2><p>Several international universities offering scholarships for African students.</p><h2>3. Private Sector Scholarships</h2><p>Various companies offering merit-based scholarships.</p>',
                'excerpt' => 'Stay updated with the latest scholarship opportunities for Ethiopian students.',
                'featured_image' => 'https://example.com/images/scholarship.jpg',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->subHours(12),
                'seo_title' => 'Scholarship Opportunities 2026 | Apply Now',
                'seo_description' => 'Latest scholarship opportunities for Ethiopian students. Apply now for full tuition scholarships.',
                'seo_keywords' => 'scholarship, Ethiopia, student funding, education',
                'categories' => [$categoryScholarship?->id],
                'tags' => [$tagScholarship?->id, $tagGrade12?->id],
            ],
            [
                'title' => 'How to Manage Your Time During Exam: Expert Strategies',
                'slug' => 'time-management-during-exam',
                'content' => '<h2>Exam Time Management Tips</h2><p>Proper time management can make the difference between passing and failing. Here\'s how to manage your time effectively during exams.</p><h2>1. Read All Questions First</h2><p>Spend 5 minutes reading through all questions before answering.</p><h2>2. Answer Easy Questions First</h2><p>Build confidence by answering questions you know well first.</p><h2>3. Allocate Time Proportionally</h2><p>Give more time to questions worth more marks.</p><h2>4. Keep Track of Time</h2><p>Check your watch regularly to stay on schedule.</p>',
                'excerpt' => 'Learn effective time management strategies to ace your exams.',
                'featured_image' => 'https://example.com/images/time-management.jpg',
                'status' => 'published',
                'is_featured' => false,
                'published_at' => now()->subDays(10),
                'seo_title' => 'Exam Time Management Tips | Expert Guide',
                'seo_description' => 'Learn how to manage your time effectively during exams. Expert strategies for better performance.',
                'seo_keywords' => 'time management, exam tips, study strategies, productivity',
                'categories' => [$categoryExitExam?->id],
                'tags' => [$tagExamStrategy?->id, $tagStudyTips?->id],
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
