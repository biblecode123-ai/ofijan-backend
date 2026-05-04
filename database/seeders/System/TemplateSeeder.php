<?php

namespace Database\Seeders\System;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TemplateSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => '1', 'title' => 'Corporate Annual Report', 'description' => 'Professional annual report template with charts and graphs', 'category_id' => '1', 'file_path' => 'templates/business/corporate_annual_report.pptx', 'preview_images' => '["previews\\/business\\/report_1.jpg","previews\\/business\\/report_2.jpg"]', 'is_premium' => '1', 'downloads_count' => '438', 'created_at' => '2026-04-25 03:50:04', 'updated_at' => '2026-04-25 03:50:04'],
            ['id' => '2', 'title' => 'Business Pitch Deck', 'description' => 'Investor pitch deck template for startups', 'category_id' => '1', 'file_path' => 'templates/business/pitch_deck.pptx', 'preview_images' => '["previews\\/business\\/pitch_1.jpg","previews\\/business\\/pitch_2.jpg"]', 'is_premium' => '1', 'downloads_count' => '43', 'created_at' => '2026-04-25 03:50:04', 'updated_at' => '2026-04-25 03:50:04'],
            ['id' => '3', 'title' => 'Company Profile', 'description' => 'Clean company profile presentation template', 'category_id' => '1', 'file_path' => 'templates/business/company_profile.pptx', 'preview_images' => '["previews\\/business\\/profile_1.jpg"]', 'is_premium' => '0', 'downloads_count' => '233', 'created_at' => '2026-04-25 03:50:05', 'updated_at' => '2026-04-25 03:50:05'],
            ['id' => '4', 'title' => 'Academic Research Presentation', 'description' => 'Research paper defense template with data visualization', 'category_id' => '2', 'file_path' => 'templates/education/research_presentation.pptx', 'preview_images' => '["previews\\/education\\/research_1.jpg","previews\\/education\\/research_2.jpg"]', 'is_premium' => '1', 'downloads_count' => '168', 'created_at' => '2026-04-25 03:50:05', 'updated_at' => '2026-04-25 03:50:05'],
            ['id' => '5', 'title' => 'Lesson Plan Template', 'description' => 'Educational lesson plan presentation for teachers', 'category_id' => '2', 'file_path' => 'templates/education/lesson_plan.pptx', 'preview_images' => '["previews\\/education\\/lesson_1.jpg"]', 'is_premium' => '0', 'downloads_count' => '378', 'created_at' => '2026-04-25 03:50:05', 'updated_at' => '2026-04-25 03:50:05'],
            ['id' => '6', 'title' => 'Social Media Strategy', 'description' => 'Social media marketing plan template', 'category_id' => '3', 'file_path' => 'templates/marketing/social_strategy.pptx', 'preview_images' => '["previews\\/marketing\\/social_1.jpg","previews\\/marketing\\/social_2.jpg"]', 'is_premium' => '1', 'downloads_count' => '404', 'created_at' => '2026-04-25 03:50:05', 'updated_at' => '2026-04-25 03:50:05'],
            ['id' => '7', 'title' => 'Product Launch Campaign', 'description' => 'Product launch marketing campaign template', 'category_id' => '3', 'file_path' => 'templates/marketing/product_launch.pptx', 'preview_images' => '["previews\\/marketing\\/launch_1.jpg","previews\\/marketing\\/launch_2.jpg"]', 'is_premium' => '1', 'downloads_count' => '361', 'created_at' => '2026-04-25 03:50:05', 'updated_at' => '2026-04-25 03:50:05'],
            ['id' => '8', 'title' => 'Tech Startup Pitch', 'description' => 'Technology startup investor presentation', 'category_id' => '4', 'file_path' => 'templates/technology/startup_pitch.pptx', 'preview_images' => '["previews\\/tech\\/pitch_1.jpg","previews\\/tech\\/pitch_2.jpg"]', 'is_premium' => '1', 'downloads_count' => '148', 'created_at' => '2026-04-25 03:50:05', 'updated_at' => '2026-04-25 03:50:05'],
            ['id' => '9', 'title' => 'Software Demo', 'description' => 'Software product demonstration template', 'category_id' => '4', 'file_path' => 'templates/technology/software_demo.pptx', 'preview_images' => '["previews\\/tech\\/demo_1.jpg"]', 'is_premium' => '0', 'downloads_count' => '436', 'created_at' => '2026-04-25 03:50:05', 'updated_at' => '2026-04-25 03:50:05'],
            ['id' => '10', 'title' => 'Portfolio Showcase', 'description' => 'Creative portfolio presentation template', 'category_id' => '5', 'file_path' => 'templates/creative/portfolio.pptx', 'preview_images' => '["previews\\/creative\\/portfolio_1.jpg","previews\\/creative\\/portfolio_2.jpg"]', 'is_premium' => '1', 'downloads_count' => '153', 'created_at' => '2026-04-25 03:50:05', 'updated_at' => '2026-04-25 03:50:05'],
            ['id' => '11', 'title' => 'Financial Analysis', 'description' => 'Financial report and analysis template', 'category_id' => '6', 'file_path' => 'templates/finance/financial_analysis.pptx', 'preview_images' => '["previews\\/finance\\/finance_1.jpg","previews\\/finance\\/finance_2.jpg"]', 'is_premium' => '1', 'downloads_count' => '85', 'created_at' => '2026-04-25 03:50:05', 'updated_at' => '2026-04-25 03:50:05'],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
<<<<<<< HEAD
            DB::table('templates')->insert($chunk);
=======
            DB::table('templates')->insertOrIgnore($chunk);
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
        }
        $this->command->info("Seeded " . count($data) . " records into 'templates'.");
    }
}
