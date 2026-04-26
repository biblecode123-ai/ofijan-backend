<?php

namespace Database\Seeders\System;

use App\Models\Template;
use App\Models\TemplateCategory;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = TemplateCategory::all();

        if ($categories->isEmpty()) {
            $this->command->error('No template categories found. Please run TemplateCategorySeeder first.');
            return;
        }

        $templates = [
            // Business Templates (Premium)
            [
                'title' => 'Corporate Annual Report',
                'description' => 'Professional annual report template with charts and graphs',
                'category_slug' => 'business',
                'is_premium' => true,
                'file' => 'templates/business/corporate_annual_report.pptx',
                'previews' => ['previews/business/report_1.jpg', 'previews/business/report_2.jpg'],
            ],
            [
                'title' => 'Business Pitch Deck',
                'description' => 'Investor pitch deck template for startups',
                'category_slug' => 'business',
                'is_premium' => true,
                'file' => 'templates/business/pitch_deck.pptx',
                'previews' => ['previews/business/pitch_1.jpg', 'previews/business/pitch_2.jpg'],
            ],
            [
                'title' => 'Company Profile',
                'description' => 'Clean company profile presentation template',
                'category_slug' => 'business',
                'is_premium' => false, // Free template
                'file' => 'templates/business/company_profile.pptx',
                'previews' => ['previews/business/profile_1.jpg'],
            ],

            // Education Templates
            [
                'title' => 'Academic Research Presentation',
                'description' => 'Research paper defense template with data visualization',
                'category_slug' => 'education',
                'is_premium' => true,
                'file' => 'templates/education/research_presentation.pptx',
                'previews' => ['previews/education/research_1.jpg', 'previews/education/research_2.jpg'],
            ],
            [
                'title' => 'Lesson Plan Template',
                'description' => 'Educational lesson plan presentation for teachers',
                'category_slug' => 'education',
                'is_premium' => false, // Free template
                'file' => 'templates/education/lesson_plan.pptx',
                'previews' => ['previews/education/lesson_1.jpg'],
            ],

            // Marketing Templates
            [
                'title' => 'Social Media Strategy',
                'description' => 'Social media marketing plan template',
                'category_slug' => 'marketing',
                'is_premium' => true,
                'file' => 'templates/marketing/social_strategy.pptx',
                'previews' => ['previews/marketing/social_1.jpg', 'previews/marketing/social_2.jpg'],
            ],
            [
                'title' => 'Product Launch Campaign',
                'description' => 'Product launch marketing campaign template',
                'category_slug' => 'marketing',
                'is_premium' => true,
                'file' => 'templates/marketing/product_launch.pptx',
                'previews' => ['previews/marketing/launch_1.jpg', 'previews/marketing/launch_2.jpg'],
            ],

            // Technology Templates
            [
                'title' => 'Tech Startup Pitch',
                'description' => 'Technology startup investor presentation',
                'category_slug' => 'technology',
                'is_premium' => true,
                'file' => 'templates/technology/startup_pitch.pptx',
                'previews' => ['previews/tech/pitch_1.jpg', 'previews/tech/pitch_2.jpg'],
            ],
            [
                'title' => 'Software Demo',
                'description' => 'Software product demonstration template',
                'category_slug' => 'technology',
                'is_premium' => false, // Free template
                'file' => 'templates/technology/software_demo.pptx',
                'previews' => ['previews/tech/demo_1.jpg'],
            ],

            // Creative Templates
            [
                'title' => 'Portfolio Showcase',
                'description' => 'Creative portfolio presentation template',
                'category_slug' => 'creative',
                'is_premium' => true,
                'file' => 'templates/creative/portfolio.pptx',
                'previews' => ['previews/creative/portfolio_1.jpg', 'previews/creative/portfolio_2.jpg'],
            ],

            // Finance Templates
            [
                'title' => 'Financial Analysis',
                'description' => 'Financial report and analysis template',
                'category_slug' => 'finance',
                'is_premium' => true,
                'file' => 'templates/finance/financial_analysis.pptx',
                'previews' => ['previews/finance/finance_1.jpg', 'previews/finance/finance_2.jpg'],
            ],
        ];

        foreach ($templates as $templateData) {
            $category = $categories->firstWhere('slug', $templateData['category_slug']);
            
            if (!$category) {
                continue;
            }

            Template::updateOrCreate(
                [
                    'title' => $templateData['title'],
                    'category_id' => $category->id,
                ],
                [
                    'description' => $templateData['description'],
                    'file_path' => $templateData['file'],
                    'preview_images' => $templateData['previews'],
                    'is_premium' => $templateData['is_premium'],
                    'downloads_count' => rand(10, 500),
                ]
            );
        }

        $this->command->info('Templates seeded successfully!');
        $this->command->info('Total templates: ' . Template::count());
        $this->command->info('Premium templates: ' . Template::where('is_premium', true)->count());
        $this->command->info('Free templates: ' . Template::where('is_premium', false)->count());
    }
}
