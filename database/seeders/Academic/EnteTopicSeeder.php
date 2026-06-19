<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EnteTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 88 (The Nature of Entrepreneurship)
            ['id' => 6140, 'topic_name' => 'Historical Origin of Entrepreneurship', 'chapter_id' => 88, 'course_id' => 22, 'description' => 'Evolution of the term entrepreneur across economic eras.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6141, 'topic_name' => 'Definitions of Entrepreneurship and Entrepreneur', 'chapter_id' => 88, 'course_id' => 22, 'description' => 'Behavioral, economic, and managerial perspectives.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6142, 'topic_name' => 'Types of Entrepreneurs', 'chapter_id' => 88, 'course_id' => 22, 'description' => 'Innovating, imitating, Fabian, and drone entrepreneurs.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6143, 'topic_name' => 'Role of Entrepreneurs in Economic Development', 'chapter_id' => 88, 'course_id' => 22, 'description' => 'Wealth creation, employment generation, and industrialization.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6144, 'topic_name' => 'Entrepreneurial Competence and Environment', 'chapter_id' => 88, 'course_id' => 22, 'description' => 'Core competencies and external environmental factors.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6145, 'topic_name' => 'Entrepreneurial Mindset', 'chapter_id' => 88, 'course_id' => 22, 'description' => 'Traits, characteristics, and attitudes of successful entrepreneurs.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6146, 'topic_name' => 'Creativity, Innovation and Entrepreneurship', 'chapter_id' => 88, 'course_id' => 22, 'description' => 'Creativity process, types of innovation, and turning ideas into ventures.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 89 (Business Planning)
            ['id' => 6147, 'topic_name' => 'Concept of Business Planning', 'chapter_id' => 89, 'course_id' => 22, 'description' => 'Importance and purpose of the planning phase.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6148, 'topic_name' => 'Components of a Business Plan', 'chapter_id' => 89, 'course_id' => 22, 'description' => 'Executive summary, market analysis, operational, organizational, and financial plans.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6149, 'topic_name' => 'Feasibility Analysis', 'chapter_id' => 89, 'course_id' => 22, 'description' => 'Technical, commercial, and financial feasibility.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 90 (New Venture Creation)
            ['id' => 6150, 'topic_name' => 'Forms of Business Ownership', 'chapter_id' => 90, 'course_id' => 22, 'description' => 'Sole proprietorship, partnership, corporations, and cooperatives.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6151, 'topic_name' => 'Financing the New Venture', 'chapter_id' => 90, 'course_id' => 22, 'description' => 'Debt vs equity financing; internal and external sources.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6152, 'topic_name' => 'Legal and Regulatory Frameworks', 'chapter_id' => 90, 'course_id' => 22, 'description' => 'Business registration, licensing, taxation, and intellectual property rights in Ethiopia.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 91 (Product/Service Development)
            ['id' => 6153, 'topic_name' => 'Product Life Cycle (PLC)', 'chapter_id' => 91, 'course_id' => 22, 'description' => 'Introduction, growth, maturity, and decline stages.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6154, 'topic_name' => 'New Product Development Process', 'chapter_id' => 91, 'course_id' => 22, 'description' => 'Idea generation, screening, concept testing, business analysis, prototyping, and test marketing.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 92 (Marketing the New Venture)
            ['id' => 6155, 'topic_name' => 'Marketing Mix (4 Ps)', 'chapter_id' => 92, 'course_id' => 22, 'description' => 'Product, price, place (distribution), and promotion strategies.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6156, 'topic_name' => 'Market Segmentation and Targeting', 'chapter_id' => 92, 'course_id' => 22, 'description' => 'Customer demographics, geographic segmentation, and buying behavior.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 93 (Business Growth and Transition Strategies)
            ['id' => 6157, 'topic_name' => 'Strategies for Growth', 'chapter_id' => 93, 'course_id' => 22, 'description' => 'Internal expansion; external growth (franchising, joint ventures, mergers, acquisitions).', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6158, 'topic_name' => 'Managing Transitions', 'chapter_id' => 93, 'course_id' => 22, 'description' => 'Leadership transitions, scaling operations, and exit strategies.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 94 (Business Ethics and Social Responsibility)
            ['id' => 6159, 'topic_name' => 'Business Ethics', 'chapter_id' => 94, 'course_id' => 22, 'description' => 'Moral principles, transparency, and fairness in operations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6160, 'topic_name' => 'Corporate Social Responsibility (CSR)', 'chapter_id' => 94, 'course_id' => 22, 'description' => 'Stakeholder theory, triple bottom line (People, Planet, Profit), and community contribution.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'topics'.");
    }
}
